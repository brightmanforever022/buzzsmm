<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Models\ServiceApi;
use App\Models\{ClientReport, Currency, PanelOrder};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrdersCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Orders description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
		$domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();
		
		DB::purge('mysql');

		DB::setDefaultConnection('mysql');
		
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', $web_details->id)->pluck('currency');
        // $settings = DB::connection('primary')->table('settings')->where('website_id',$web_details->id)->first();
		DB::enableQueryLog();

		$limit = 100;
		$offset = 0; 
		$page = 0;

		do {
			$offset = $page * $limit;
			$orders = Order::select(
				'orders.*',
				'services.service_id as service_id',
				'services.service_api as api_id'
			)
			->leftJoin('clients', 'clients.client_id', '=', 'orders.client_id')
			->leftJoin('services', 'services.service_id', '=', 'orders.service_id')
			->leftJoin('service_api', 'service_api.id', '=', 'orders.order_api')
			->where('orders.dripfeed', 1)
			->where('orders.website_id', $web_details->id)
			->where('clients.website_id', $web_details->id)
			->where('orders.subscriptions_type', 1)
			->where('services.service_api', '!=', 0)
			->whereIn('orders.order_status', ['pending', 'inprogress', 'processing'])
			->where(function ($query) {
				$query->whereNull('orders.order_error')
					->orWhere('orders.order_error', '-')
					->orWhere('orders.order_error', 'NOT LIKE', '%error%');
			})
			->where(function ($query) {
                $query->whereNull('orders.order_detail')
                      ->orWhere('orders.order_detail', 'LIKE', '%"Panel not active"%')
                      ->orWhere('orders.order_detail', 'LIKE', '%"Requests too fast"%')
                      ->orWhere('orders.order_detail', 'NOT LIKE', '%"error"%');
            })
			->orderBy('orders.order_id', 'asc')
			->skip($offset)
			->take($limit)
			->cursor();

			if($orders->isNotEmpty()){
				foreach( $orders as $order ){
					try {
						if($order->order_id != 0){
							$user = User::where("client_id",$order["client_id"])->first();
							$rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
							$admin = PanelOrder::where('id', $web_details->id)->first();
							$currency = Currency::where('currency_get', $admin->currency)->first();
							$admin_currency = $currency->currency_get;

							$user_currency_d = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $user->currency)->first();
							$user_currency = $user_currency_d->currency_get;
							
							if(!empty($user)){
								$order["balance"] =   $user->balance;
								$clientBalance    =   $user->balance;
								$orderid          =   $order["order_id"];

								$api_detail = ServiceApi::where("id", $order["api_id"])->where("website_id", WEBSITE_ID)->first();
								$start = $remains = "";
								$api_charge = 0;
								$statu = $order->order_status;
								
								if( isset($api_detail->api_type) && $api_detail->api_type == 1 ){
									
									$orderstatus= smm_action(array('key' =>$api_detail->api_key,'action' =>'status','order'=>$order["api_orderid"]),$api_detail->api_url);
									
									if(isset($orderstatus->charge)){
											
										$balance = smm_action(array('key' =>$api_detail->api_key,'action' =>'balance'),$api_detail->api_url);
									
										$api_charge = $orderstatus->charge;
										
										if($admin_currency != $user_currency){
											$api_charge = convertCurrency($api_charge, $user_currency, $admin_currency, $rates);
										}elseif($admin_currency != $orderstatus->currency){
											$api_charge = convertCurrency($api_charge, $orderstatus->currency, $admin_currency, $rates);
										}
										
										// $api_charge = $api_charge;
										$statu      = str_replace(" ", "", strtolower($orderstatus->status));
										$start      = $orderstatus->start_count;
										$remains    = $orderstatus->remains;

										if( !$api_charge ){
											$api_charge = 0;
										}
										$currency   = isset($balance->currency) ? $balance->currency : $admin_currency;
									
										$orderstatus->current_charge = $api_charge;
										$orderstatus->current_currency = $admin_currency;
									}
									
								}elseif( isset($api_detail->api_type) &&  $api_detail->api_type == 3 ){

									$orderstatus= fapi_query(array('cmd'=>'orderstatus','token' => $api_detail->api_key,'apiurl'=>$api_detail->api_url,'orderid'=>[$order["api_orderid"]]));

									$balance    = fapi_query(array('cmd'=>'profile','token' =>$api_detail->api_key,'apiurl'=>$api_detail->api_url));

									$api_charge = $orderstatus[$order["api_orderid"]]["order"]["price"];

									$statu      = str_replace(" ", "", strtolower($orderstatus[$order["api_orderid"]]["order"]["status"]));

									$start      = $orderstatus[$order["api_orderid"]]["order"]["counter"]["start_count"];
									$remains    = str_replace("+","-",$orderstatus[$order["api_orderid"]]["order"]["counter"]["remains"]);

									if($admin_currency != $user_currency){
										$api_charge = convertCurrency($api_charge, $user_currency, $admin_currency, $rates);
									}

									$orderId = $order["api_orderid"];
									$orderstatus[$orderId]["order"]["charge"] = $api_charge;
									$orderstatus[$orderId]["order"]["currency"] = $admin_currency;


									if( !$api_charge ){
										$api_charge = 0;
									}
									$currency   = $balance->currency;
								}

								if($start == ""){
									$start    = 0;
								}
								if( empty( $remains ) ){
									$remains  = 0;
								}
								if( $remains > $order["order_quantity"] ){
									$remains  = $order["order_quantity"];
								}
								if( empty( $finish ) || !$finish ){
									$finish   = 0;
								}
								
								if( $statu == "canceled" || $statu == "cancel" ){
									
									$updateArr = [
										'balance' => $user->balance+$order["order_charge"],
										"spent" => $user->spent-$order["order_charge"]
									];
									
									User::where("client_id",$order["client_id"])->where("website_id",WEBSITE_ID)->update($updateArr);

									// Clients::where('client_id', $order["client_id"])
                                    // ->update([
                                    //     'balance' => $user->balance+$order["order_charge"],
                                    //     'spent' => $user->spent-$order["order_charge"]
                                    // ]);

									// $user = User::where("client_id",$order["client_id"])->first();

									$insertArr = [
										"client_id" => $order["client_id"],
										"action" => "Order number #".$orderid." was canceled and $".$order["order_charge"]." fee was refunded. Old balance:".$clientBalance." / New balance:".$updateArr["balance"],
										"report_ip" => GetIP(),
										"report_date" => date("Y-m-d H:i:s"),
										"website_id" => WEBSITE_ID
									];
									ClientReport::create($insertArr);

									$updateArr = [
										"order_detail" => isset($orderstatus)?json_encode($orderstatus):"Invalid Request",
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "canceled",
										"order_charge" => 0,
										"api_charge" => 0,
										"order_profit" => 0,
									];

									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								} elseif( $statu == 'complete' || $statu == 'completed' ){

									$insertArr = [
										"client_id" => $order["client_id"],
										"action" => "Order number #".$orderid." is completed.",
										"report_ip" => GetIP(),
										"report_date" => date("Y-m-d H:i:s"),
										"website_id" => WEBSITE_ID
									];
									ClientReport::create($insertArr);

									$updateArr = [
										"order_detail" => json_encode($orderstatus),
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "completed",
										"api_charge" => $api_charge,
										// "order_profit" => (float) $order["api_currencycharge"] * (float) $api_charge,
										"order_profit" => (float) $order["order_charge"] - (float) $api_charge,
										"order_complete" => date("Y-m-d H:i:s")
									];

									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								} elseif( $statu == 'pending' ){
									if( $start == 0 ){
										$start = $order["order_start"];
									}

									$updateArr = [
										"order_detail" => json_encode($orderstatus),
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "pending",
										"api_charge" => $api_charge,
										// "order_profit" => $order["api_currencycharge"]*$api_charge,
										"order_profit" => (float) $order["order_charge"] - (float) $api_charge,
									];

									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								} elseif( $statu == 'inprogress' ){

									if( $start == 0 ){
										$start = $order["order_start"];
									}

									$updateArr = [
										"order_detail" => json_encode($orderstatus),
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "inprogress",
										"api_charge" => $api_charge,
										"order_profit" => (float) $order["order_charge"] - (float) $api_charge,
									];

									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								} elseif( $statu == 'processing' ){

									if( $start == 0 ){
										$start = $order["order_start"];
									}
									$updateArr = [
										"order_detail" => json_encode($orderstatus),
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "processing",
										"api_charge" => $api_charge,
										"order_profit" => (float) $order["order_charge"] - (float) $api_charge,
									];
									
									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								} elseif( $statu == "partial" ){

									$return_price = ($order["order_charge"]/$order["order_quantity"])*$remains;

									$updateArr = [
										'balance' => $user->balance+$return_price,
										"spent" => $user->balance-$return_price
									];

									User::where("client_id",$order["client_id"])->where("website_id",WEBSITE_ID)->update($updateArr);

									// Clients::where('client_id', $order["client_id"])
                                    // ->update([
                                    //     'balance' => $user->balance+$return_price,
                                    //     'spent' => $user->balance-$return_price
                                    // ]);

									// $user = User::where("client_id",$order["client_id"])->first();

									$insertArr = [
										"client_id" => $order["client_id"],
										"action" => "Order number #".$orderid." was marked as partial and $".$return_price." fee was refunded. Old balance:".$clientBalance." / New balance:".$updateArr["balance"],
										"report_ip" => GetIP(),
										"report_date" => date("Y-m-d H:i:s"),
										"website_id" => WEBSITE_ID
									];
									ClientReport::create($insertArr);

									$updateArr = [
										"order_detail" => json_encode($orderstatus),
										"order_start" => $start,
										"order_finish" => $finish,
										"order_remains" => $remains,
										"order_status" => "partial",
										"api_charge" => $api_charge,
										"order_profit" => (float) $order["order_charge"] - (float) $api_charge,
										"order_charge" => $order["order_charge"]-$return_price
									];

									Order::where("order_id",$order->order_id)->where("website_id",WEBSITE_ID)->update($updateArr);

								}

								$updateArr = [
									"last_check" => date("Y-m-d H:i:s")
								];

								Order::where("order_id",$orderid)->where("website_id",WEBSITE_ID)->update($updateArr);

							}
							
						}						
						$this->info("page-->> ".$page);
					} catch (\Throwable $e) {
						Log::error("Error processing order ID {$order->order_id}: " . $e->getMessage());
					}
				}
			}

			$page++;

			$this->info("page-->> ".$page);
		} while ($orders->count() === $limit);

// 		DB::connection('primary')->table("test_cron")->insert(['title'=>"orders cron"]);

        $this->info("Orders checked");

    }
}
