<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Models\ServiceApi;
use App\Models\{ClientReport, Currency, PanelOrder, Setting};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ErrorOrderRun extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:error-order-run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'which order has error';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();
		
		DB::purge('mysql');

		DB::setDefaultConnection('mysql');
		
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', $web_details->id)->pluck('currency')->toArray();
        $currency = isset($currency[0]) ? $currency[0] : null;

        DB::enableQueryLog();
        $order_id = 0;

        // Order::select(
		// 			'orders.*',
		// 			'services.service_id as service_id',
		// 			'services.service_api as api_id'
		// 		)
		// 		->leftJoin('clients', 'clients.client_id', '=', 'orders.client_id')
		// 		->leftJoin('services', 'services.service_id', '=', 'orders.service_id')
		// 		->leftJoin('service_api', 'service_api.id', '=', 'orders.order_api')
		// 		->where('orders.dripfeed', 1)
		// 		->where('orders.website_id', $web_details->id)
		// 		->where('clients.website_id', $web_details->id)
		// 		->where('orders.subscriptions_type', 1)
		// 		->where('services.service_api', '!=', 0)
		// 		->whereIn('orders.order_status', ['pending', 'inprogress', 'processing'])
        //         ->where(function ($query) {
        //             $query->where(function ($subQuery) {
        //                 $subQuery->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(orders.order_error, '$.error')) IS NOT NULL");
        //             });
        //         })
		// 		->orderBy('orders.order_id', 'asc')
        
		$limit = 100;
		$offset = 0; 
		$page = 0;

		do {
			$offset = $page * $limit;
            
            $orders = Order::where("orders.website_id", WEBSITE_ID)
                    ->leftjoin("services", "services.service_id", "=", "orders.service_id")
                    ->leftjoin("service_api", "services.service_api", "=", "service_api.id")
                    ->whereIn('orders.order_status', ['pending', 'inprogress', 'processing'])
                    ->where(function ($query) {
                        $query->where(function ($subQuery) {
                            $subQuery->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(orders.order_error, '$.error')) IS NOT NULL");
                        });
                    })
                    ->where(function ($query) {
                        $query->where(function ($subQuery) {
                            $subQuery->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(orders.order_detail, '$.error')) IS NOT NULL");
                        });
                    })
                    ->orderBy('orders.order_id', 'asc')
                    ->skip($offset)
                    ->take($limit)
                    ->cursor();
                    foreach ($orders as $order) {
                        try {
                            $error = '';
                            $get_order = '';
                            $api_charge = 0;
                            if ($order->api_type == 1) {
                                if ($order->service_package == 1 || $order->service_package == 2 || $order->service_package == 11 || $order->service_package == 12 || $order->service_package == 18) {
                                    $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity), $order->api_url);
                                    if (!isset($get_order->order)) {
                                        $error    = json_encode($get_order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = $get_order->order;
                                    }
                                } else if ($order->service_package == 3 || $order->service_package == 4) {

                                    $comments = json_decode($order->order_extras, true)['comments'];

                                    $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'comments' => $comments), $order->api_url);
                                    if (!isset($get_order->order)) {
                                        $error    = json_encode($get_order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$get_order->order;
                                    }
                                } else if ($order->service_package == 5) {
                                    $custom_mention = isset($order->order_extras) && $order->order_extras != "" ? json_decode($order->order_extras, true)['comments'] : "";

                                    $order = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'custom_mention' => $custom_mention), $order->api_url);
                                    // dd($order);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = $order->error;
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 6) {

                                    $hashtags = json_decode($order->order_extras, true)['comments'];

                                    $get_order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'hashtag' => $hashtags), $order->api_url);
                                    if (!isset($get_order->order)) {
                                        $error    = json_encode($get_order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$get_order->order;
                                    }
                                } else if ($order->service_package == 7) {

                                    $usernames = json_decode($order->order_extras, true)['comments'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'usernames' => $usernames), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 9 || $order->service_package == 22) {

                                    $username = json_decode($order->order_extras, true)['comments'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'username' => $username), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 10) {

                                    $media = json_decode($order->order_extras, true)['comments'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'media' => $media), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 16 || $order->service_package == 17) {
                                    $usernames = json_decode($order->order_extras, true)['usernames'];
                                    $hashtags = json_decode($order->order_extras, true)['hashtags'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'usernames' => $usernames, 'hashtags' => $hashtags), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 19) {

                                    $keywords = json_decode($order->order_extras, true)['keywords'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'keywords' => $keywords), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 20) {

                                    $answer_number = json_decode($order->order_extras, true)['answer_number'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'quantity' => $order->order_quantity, 'answer_number' => $answer_number), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 21) {

                                    $comments = json_decode($order->order_extras, true)['comments'];
                                    $username = json_decode($order->order_extras, true)['username'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'username' => $username, 'comments' => $comments), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } else if ($order->service_package == 23) {

                                    $group = json_decode($order->order_extras, true)['comments'];

                                    $order    = smm_action(array('key' => $order->api_key, 'action' => 'add', 'service' => $order->api_service, 'link' => $order->order_url, 'group' => $group), $order->api_url);
                                    if (!isset($order->order)) {
                                        $error    = json_encode($order);
                                        $order_id = 0;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                }

                                $orderstatus = null;
                                $balance = null;
                                if(!isset($order->error)){
                                    $orderstatus = smm_action(array('key' => $order->api_key, 'action' => 'status', 'order' => $order_id), $order->api_url);
                                    $balance    = smm_action(array('key' => $order->api_key, 'action' => 'balance'), $order->api_url);
                                }

                                $api_charge = 0;
                                if (isset($orderstatus->charge)) {
                                    $api_charge = $orderstatus->charge;
                                }

                                $currency = isset($balance->currency) ? $balance->currency : null;

                            } elseif ($order->api_type == 3) {

                                if ($order->service_package == 1 || $order->service_package == 2) {

                                    $get_order    = fapi_query(array('cmd' => 'orderadd', 'token' => $order->api_key, 'apiurl' => $order->api_url, 'orders' => [['service' => $order->api_service, 'amount' => $order->order_quantity, 'data' => $order->order_url]]));

                                    if (!$get_order[0][0]['status'] == "error") {
                                        $error    = json_encode($get_order);
                                        $order_id = "";
                                        $api_charge = "0";
                                        $currencycharge = 1;
                                    } else {
                                        $error    = "-";
                                        $order_id = $get_order[0][0]["id"];
                                        $orderstatus = fapi_query(array('cmd' => 'orderstatus', 'token' => $order->api_key, 'apiurl' => $order->api_url, 'orderid' => [$order_id]));
                                        $balance    = fapi_query(array('cmd' => 'profile', 'token' => $order->api_key, 'apiurl' => $order->api_url));
                                        $api_charge = $orderstatus[$order_id]["order"]["price"];
                                        $currency = isset($balance->currency) ? $balance->currency : null;
                                    }
                                }
                            }

                            $currency_data = Currency::where('currency_get', $currency)->first();
                            $currencycharge = isset($currency_data->currency_value) ? $currency_data->currency_value : null;
                            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                            $current_setting = Setting::where('website_id', WEBSITE_ID)->first();
                            $toCurrency = $current_setting->site_currency;
                            $fromCurrency = $currency;
                            
                            $apiCharge = convertCurrency($api_charge, $toCurrency, $fromCurrency, $rates);

                            if(isset($order) && !isset($order->error)){
                                $updateArr = [
                                    "order_api" => $order->id,
                                    "api_serviceid" => $order->api_service,
                                    "order_error" => $error,
                                    "api_orderid" => $order_id,
                                    "order_detail" => json_encode($get_order),
                                    "api_charge" => $api_charge,
                                    "api_currencycharge" => $currencycharge,
                                    "order_profit" => isset($apiCharge) ? $apiCharge : 0
                                ];
                                Order::where("order_id", $order->order_id)->where("website_id", WEBSITE_ID)->update($updateArr);
                            }
                        } catch (\Throwable $e) {
                            Log::error("Error processing order ID {$order->order_id}: " . $e->getMessage());
                        }
                    }
                    // ->chunk(100, function ($orders) use ( $currency, $order_id ) {
                    // });

            $page++;

			$this->info("page-->> ".$page);
		} while ($orders->count() === $limit);

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"orders resend cron"]);

        $this->info("Orders resend updated");
        
    }
}
