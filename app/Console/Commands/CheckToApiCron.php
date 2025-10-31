<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Models\ServiceApi;
use App\Models\{ClientReport, Currency, Clients};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class CheckToApiCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:check-to-api';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check To API Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $currenturl = url()->full();

        if($currenturl != ""){
        	$domain = explode('/', $currenturl);
        	$domain = $domain[2];
        }
        
        $_SERVER['SERVER_NAME'] = '';
        if($currenturl != ""){
        	$domain = explode('/', $currenturl);
        	$_SERVER['SERVER_NAME'] = $domain[2];
        }

        $web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $_SERVER['SERVER_NAME'])->first();
        
        if (!empty($web_details)) {
            Config::set('database.connections.mysql.database', $web_details->database_name);
            Config::set('database.connections.mysql.username', $web_details->database_user);
            Config::set('database.connections.mysql.password', $web_details->database_password);
        
            DB::purge('mysql');
        
            DB::setDefaultConnection('mysql');
            define('WEBSITE_ID1', $web_details->id);
        } else {
            define('WEBSITE_ID1', '');
        }

        $currency1 = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID1)->first();
        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
        $admin_currency = $currency1->currency;
        
        // $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID1)->pluck('currency');
        // $settings = DB::connection('mysql')->table('settings')->where('website_id',WEBSITE_ID1)->first();
		// $count = 0;
        Order::select("orders.*","services.service_id as service_id","services.service_api as api_id","services.service_package")
                    ->join("clients","clients.client_id","=","orders.client_id")
                    ->join("services","services.service_id","=","orders.service_id")
                    ->join("categories","categories.category_id","=","services.category_id")
                    ->join("service_api","service_api.id","=","services.service_api")
                    ->where("orders.dripfeed",1)
                    ->where("orders.website_id",WEBSITE_ID1)
                    ->where("clients.website_id",WEBSITE_ID1)
                    ->where("orders.subscriptions_type",1)
                    ->where("orders.order_status","awaiting")
                    ->where("orders.order_error","-")
                    ->where("orders.order_detail","cronpending")
                    ->chunk(100, function ($orders) use ($rates, $admin_currency) {
                        foreach ($orders as $order) {
                            try {                  
                                $user = User::where("client_id",$order->client_id)->first();
                                $user_currency_d = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $user->currency)->first();
                                $user_currency = $user_currency_d->currency_get;

                                $price = $order->order_charge;
                                $clientBalance = $user->balance;
                                // $clientSpent	= $user->spent;
                                // $balance_type	= $order->balance_type;
                                $balance_limit = $order->debit_limit;
                                $link = $order->order_url;

                                if( (($price > $clientBalance)) || (($clientBalance - $price < $balance_limit)) ){

                                    $updateArr = [
                                        "order_detail" => "Not Enough Funds",
                                        "order_start" => 0,
                                        "order_finish" => 0,
                                        "order_remains" => $order->order_quantity,
                                        "order_status" => "canceled",
                                        "order_charge" => 0,
                                    ];

                                    Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID1)->update($updateArr);

                                    $insertArr = [
                                        'client_id' => $order->client_id,
                                        "action" => "Order with id #".$order->order_id." was canceled because the user did not have sufficient funds",
                                        "report_ip" => GetIP(),
                                        "report_date" => date("Y-m-d H:i:s"),
                                        "website_id" => WEBSITE_ID1
                                    ];

                                    ClientReport::create($insertArr);

                                } else {
                                    $private_type = "";
                                    if( $order->want_username == 2 ){
                                        $private_type = "username";
                                    } else {
                                        $private_type = "url";
                                    }
                                    
                                    $start_count = 0;
                                    
                                    if( $order->start_count == "none"  ){
                                        $start_count = "0";
                                    } else {
                                        $start_count = instagramCount(["type"=>$private_type,"url"=>$link,"search"=>$order->start_count]);
                                    }

                                    $api_detail = ServiceApi::where("id", $order["api_id"])->where("website_id", WEBSITE_ID1)->first();
                                    $error = "-";
                                    
                                    if( $api_detail->api_type == 1 ){
                                        $order_id = "";
                                        
                                        if( $order->service_package == 1 || $order->service_package == 2 ){
                                            
                                            $get_order = smm_action(array('key' =>$api_detail->api_key,'action' =>'add','service'=>$order->api_serviceid,'link'=>$order->order_url,'quantity'=>$order->order_quantity),$api_detail->api_url);
                                            
                                            if( !isset($get_order->order) ){
                                                $error    = json_encode($get_order);
                                                $order_id = isset($get_order->order) ? $get_order->order : null;
                                            } else {
                                                $error    = "-";
                                                $order_id = @$get_order->order;
                                            }
                                            
                                        } elseif( $order->service_package == 3 ){

                                            $comments = "";
                                            $get_order = smm_action(array('key' =>$api_detail->api_key,'action' =>'add','service'=>$order->api_serviceid,'link'=>$order->order_url,'comments'=>$comments),$api_detail->api_url);
                                            if( !$get_order->order ){
                                                $error    = json_encode($get_order);
                                                $order_id = isset($get_order->order) ? $get_order->order : null;
                                            } else {
                                                $error    = "-";
                                                $order_id = $get_order->order;
                                            }
                                        }

                                        $orderstatus = smm_action(array('key' =>$api_detail->api_key,'action' =>'status','order'=>$order_id),$api_detail->api_url);
                                        
                                        $balance = smm_action(array('key' =>$api_detail->api_key,'action' =>'balance'),$api_detail->api_url);
                                        $api_charge = isset($orderstatus->charge)? $orderstatus->charge : 0 ;

                                        $currency = isset($balance->currency) ? $balance->currency : null;
                                        $currency_data = Currency::where('currency_get', $currency)->first();
                                        $currencycharge = isset($currency_data->currency_value) ? $currency_data->currency_value : null;

                                    } elseif( $order->api_type == 3 ){
                                        if( $order->service_package == 1 || $order->service_package == 2 ){

                                            $get_order = fapi_query(array('cmd'=>'orderadd','token' =>$api_detail->api_key,'apiurl'=>$api_detail->api_url,'orders'=>[['service'=>$order->api_service,'amount'=>$order->order_quantity,'data'=>$order->order_url]] ));

                                            if( !$get_order[0][0]['status'] == "error" ){
                                                $error = json_encode($get_order);
                                                $order_id = isset($get_order->order) ? $get_order->order : null;
                                                $api_charge = "0";
                                                $currencycharge = 1;
                                            } else {
                                                $error = "-";
                                                $order_id = $get_order[0][0]["id"];
                                                $orderstatus= fapi_query(array('cmd'=>'orderstatus','token' => $api_detail->api_key,'apiurl'=>$api_detail->api_url,'orderid'=>[$order_id]));
                                                $balance = fapi_query(array('cmd'=>'profile','token' =>$api_detail->api_key,'apiurl'=>$api_detail->api_url));
                                                $api_charge = $orderstatus[$order_id]["order"]["price"];
                                                $currency = isset($balance->currency) ? $balance->currency : null;
                                                $currency_data = Currency::where('currency_get', $currency)->first();
                                                $currencycharge = isset($currency_data->currency_value) ? $currency_data->currency_value : null;
                                            }
                                        }
                                    }

                                    $api_charge = convertCurrency($api_charge, $user_currency, $admin_currency, $rates);

                                    $updateArr = [
                                        "order_start" => ($start_count == "")? 0 : $start_count,
                                        "order_error" => $error,
                                        "api_orderid" => ($order_id == "")? 0 : $order_id,
                                        "order_detail" => json_encode($get_order),
                                        "api_charge" => $api_charge,
                                        "api_currencycharge" => $currencycharge,
                                        // "order_profit" => $api_charge*$currencycharge,
                                        "order_profit" => $order->order_charge - $api_charge,
                                        "order_status" => "pending",
                                    ];
                                    
                                    Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID1)->update($updateArr);

                                    $client = User::where("client_id",$order->client_id)->first();
                                    $client->update([
                                        'balance' => $client->balance - $order->order_charge,
                                        'spent' => $client->spent + $order->order_charge
                                    ]);

                                    Clients::where('client_id', $order->client_id)
                                    ->update([
                                        'balance' => $client->balance - $order->order_charge,
                                        'spent' => $client->spent + $order->order_charge
                                    ]);

                                    // $updateArr_ = [
                                    //     'balance' => $clientBalance-$price,
                                    //     "spent" => $clientSpent+$price
                                    // ];

                                    // User::where("client_id",$order->client_id)->where("website_id",WEBSITE_ID1)->update($updateArr_);


                                    $insertArr = [
                                        "client_id" => $order->client_id,
                                        "action" => "New order of $".$price." placed via API #".$order->order_id." Old Balance: ".$clientBalance." / New Balance: ".$client->balance,
                                        "report_ip" => GetIP(),
                                        "report_date" => date("Y-m-d H:i:s"),
                                        "website_id" => WEBSITE_ID1
                                    ];

                                    ClientReport::create($insertArr);
                                }

                                $this->info($order->order_id." This checked");
                            } catch (\Throwable $e) {
                                Log::error("Error processing order ID {$order->order_id}: " . $e->getMessage());
                            }
                    }
                });

            // DB::connection('primary')->table("test_cron")->insert(['title'=>"check to api cron"]);

            $this->info(" Orders checked");
        }

    // public function handle()
    // {
    //     $domain = parse_url(url()->full(), PHP_URL_HOST);
    //     $_SERVER['SERVER_NAME'] = $domain;

    //     $web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)
    //         ->where('domain', $domain)
    //         ->first();

    //     define('WEBSITE_ID1', $web_details->id ?? '');

    //     if (!WEBSITE_ID1) return;

    //     Config::set('database.connections.mysql.database', $web_details->database_name);
    //     Config::set('database.connections.mysql.username', $web_details->database_user);
    //     Config::set('database.connections.mysql.password', $web_details->database_password);
    //     DB::purge('mysql');
    //     DB::setDefaultConnection('mysql');

    //     $orders = Order::with(['client', 'service.api'])
    //         ->select('orders.*')
    //         ->join('clients', 'clients.client_id', '=', 'orders.client_id')
    //         ->join('services', 'services.service_id', '=', 'orders.service_id')
    //         ->join('categories', 'categories.category_id', '=', 'services.category_id')
    //         ->join('service_api', 'service_api.id', '=', 'services.service_api')
    //         ->where('orders.dripfeed', 1)
    //         ->where('orders.website_id', WEBSITE_ID1)
    //         ->where('clients.website_id', WEBSITE_ID1)
    //         ->where('orders.subscriptions_type', 1)
    //         ->where('orders.order_status', 'awaiting')
    //         ->where('orders.order_error', '-')
    //         ->where('orders.order_detail', 'cronpending')
    //         ->get();

    //     $count = $orders->count();

    //     $currencyRates = Currency::pluck('currency_value', 'currency_get');
    //     $currencyMap = Currency::where('currency_status', 1)->get()->keyBy('currency_id');

    //     foreach ($orders as $order) {
    //         $client = $order->client;
    //         $userCurrency = $currencyMap[$client->currency]->currency_get ?? 'USD';
    //         $adminCurrency = $web_details->currency;

    //         $insufficientFunds = ($order->order_charge > $client->balance)
    //             || (($client->balance - $order->order_charge) < $order->debit_limit);

    //         if ($insufficientFunds) {
    //             $order->update([
    //                 'order_detail' => 'Not Enough Funds',
    //                 'order_status' => 'canceled',
    //                 'order_charge' => 0,
    //                 'order_start' => 0,
    //                 'order_finish' => 0,
    //                 'order_remains' => $order->order_quantity
    //             ]);

    //             ClientReport::create([
    //                 'client_id' => $client->client_id,
    //                 'action' => "Order #{$order->order_id} canceled due to insufficient funds",
    //                 'report_ip' => GetIP(),
    //                 'report_date' => now(),
    //                 'website_id' => WEBSITE_ID1
    //             ]);
    //             continue;
    //         }

    //         $linkType = $order->want_username == 2 ? 'username' : 'url';
    //         $startCount = $order->start_count === 'none' ? 0 : instagramCount([
    //             'type' => $linkType,
    //             'url' => $order->order_url,
    //             'search' => $order->start_count
    //         ]);

    //         $api = $order->service->api;
    //         $api_charge = 0;
    //         $order_id = 0;
    //         $error = '-';
    //         $response = null;
    //         $currencycharge = 1;

    //         try {
    //             if ($api->api_type == 1) {
    //                 $params = [
    //                     'key' => $api->api_key,
    //                     'action' => 'add',
    //                     'service' => $order->api_serviceid,
    //                     'link' => $order->order_url,
    //                     'quantity' => $order->order_quantity
    //                 ];

    //                 $response = smm_action($params, $api->api_url);
    //                 $order_id = $response->order ?? 0;
    //                 $error = isset($response->order) ? '-' : json_encode($response);

    //                 $orderstatus = smm_action([
    //                     'key' => $api->api_key,
    //                     'action' => 'status',
    //                     'order' => $order_id
    //                 ], $api->api_url);

    //                 $balance = smm_action([
    //                     'key' => $api->api_key,
    //                     'action' => 'balance'
    //                 ], $api->api_url);

    //                 $api_charge = $orderstatus->charge ?? 0;
    //                 $currencycharge = Currency::where('currency_get', $balance->currency)->value('currency_value') ?? 1;

    //             } elseif ($api->api_type == 3) {
    //                 $response = fapi_query([
    //                     'cmd' => 'orderadd',
    //                     'token' => $api->api_key,
    //                     'apiurl' => $api->api_url,
    //                     'orders' => [[
    //                         'service' => $order->api_service,
    //                         'amount' => $order->order_quantity,
    //                         'data' => $order->order_url
    //                     ]]
    //                 ]);

    //                 if (!isset($response[0][0]['status']) || $response[0][0]['status'] === 'error') {
    //                     $error = json_encode($response);
    //                 } else {
    //                     $order_id = $response[0][0]['id'];
    //                     $orderstatus = fapi_query([
    //                         'cmd' => 'orderstatus',
    //                         'token' => $api->api_key,
    //                         'apiurl' => $api->api_url,
    //                         'orderid' => [$order_id]
    //                     ]);
    //                     $balance = fapi_query([
    //                         'cmd' => 'profile',
    //                         'token' => $api->api_key,
    //                         'apiurl' => $api->api_url
    //                     ]);
    //                     $api_charge = $orderstatus[$order_id]['order']['price'] ?? 0;
    //                     $currencycharge = Currency::where('currency_get', $balance->currency)->value('currency_value') ?? 1;
    //                 }
    //             }
    //         } catch (\Throwable $e) {
    //             $error = $e->getMessage();
    //         }

    //         $converted_charge = convertCurrency($api_charge, $userCurrency, $adminCurrency, $currencyRates);

    //         $order->update([
    //             'order_start' => $startCount,
    //             'order_error' => $error,
    //             'api_orderid' => $order_id,
    //             'order_detail' => json_encode($response),
    //             'api_charge' => $converted_charge,
    //             'api_currencycharge' => $currencycharge,
    //             'order_profit' => $order->order_charge - $converted_charge,
    //             'order_status' => 'pending'
    //         ]);

    //         $client->update([
    //             'balance' => $client->balance - $order->order_charge,
    //             'spent' => $client->spent + $order->order_charge
    //         ]);

    //         ClientReport::create([
    //             'client_id' => $client->client_id,
    //             'action' => "New order of $order->order_charge placed via API #{$order->order_id}",
    //             'report_ip' => GetIP(),
    //             'report_date' => now(),
    //             'website_id' => WEBSITE_ID1
    //         ]);
    //     }

    //     DB::connection('primary')->table('test_cron')->insert(['title' => 'check to api cron']);

    //     $this->info("{$count} Orders checked");
    // }

}
