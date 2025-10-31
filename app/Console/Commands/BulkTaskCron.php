<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BulkTask;
use App\Models\Order;
use App\Models\Refill;
use App\Models\BulkTaskLogs;
use DB;

class BulkTaskCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:bulk-task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bulk Task Cron Scheduler';

    /**
     * Execute the console command.
     */
    public function handle()
    {

		$domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();

        $web_id = $web_details->id;

        $tasks = BulkTask::where("website_id",$web_id)->where("task_status",0)->get();

        //$extras = json_decode($task->task_extras,true);
		
        // print_r($extras);

		
        if(!empty($tasks)){
			foreach($tasks as $task){
				
				if($task->task_type != "bulk_refill" && $task->task_type != "bulk_order_resend"){

					$insertArr = [
						"log_task_id" => $task->task_id,
						"log_task_type" => $task->task_type,
						"task_desc" => "Error 404",
						"log_date" => date("Y-m-d H:i:s"),
						"website_id" => $web_id
					];

					$insert = BulkTaskLogs::create($insertArr);

					if($insert){

						$updateArr = ['task_status' => 1];
						BulkTask::where("task_id",$task->task_id)->where("website_id",$web_id)->update($updateArr);
					}    
				} else {
                   
					if($task->task_type == "bulk_refill"){

						$success = 0;  
    					$error = 0;  
						$api_charge = 0;
						$currencycharge = 1;
						$orders = Order::select('*')
										->leftjoin('clients', 'orders.client_id', '=', 'clients.client_id')
										->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
										->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
										->where('orders.order_create','>', 'DATE_SUB(CURDATE(), INTERVAL 30 DAY)')
										->where('services.service_refill',1)
										->where('orders.website_id', $web_id)
										->where('orders.order_status', 'completed')
										->get();
	
						$nodes = array();
						
						$i = 0;
						
						foreach($orders as $order){
							
							$data = array('key' =>$order->api_key,'action' =>'refill','order' =>$order->api_orderid,'url' =>$order->api_url, 'order_id' => $order->order_id, 'client_id' => $order->client_id, 'service_id' => $order->service_id);
							$nodes[$i] = $data;
							$i = $i+1;
							
						}
						$node_count = count($nodes);
						
						$curl_arr = array();
						$master = curl_multi_init();
						
						for($i = 0; $i < $node_count; $i++)
						{
							$data =$nodes[$i];
							$post_data = array('key' =>$data['key'],'action' =>'refill','order' =>$data['order']);
							$curl_arr[$i] = curl_init($data['url']);
							curl_setopt($curl_arr[$i], CURLOPT_RETURNTRANSFER, true);
							curl_setopt($curl_arr[$i], CURLOPT_USERAGENT , 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
							curl_setopt($curl_arr[$i], CURLOPT_URL , $data['url']);
							curl_setopt($curl_arr[$i], CURLOPT_SSL_VERIFYPEER, true);
							curl_setopt($curl_arr[$i], CURLOPT_POST , true);
							curl_setopt($curl_arr[$i], CURLOPT_POSTFIELDS, http_build_query($data));
							curl_multi_add_handle($master, $curl_arr[$i]);
						}
						
						do {
							curl_multi_exec($master,$running);
						} while($running > 0);
						
						
						for($i = 0; $i < $node_count; $i++)
						{
						    $data =$nodes[$i];
							$result = curl_multi_getcontent  ( $curl_arr[$i] );
							$result = json_decode($result, true);
                            
							if(isset($result['error']) && $result['error']!=""){
								$error = $error+1;
							}else{
						  
								if(isset($result['refill']) && $result['refill']!=""){
									 
									$insertArr = [
										'refill_order_id' => $data['order_id'],
										'refill_api_order_id' => $result['refill'],
										'refill_client_id' => $data['client_id'],
										'refill_service_id' => $data['service_id'],
										'refill_mode' => 'auto',
										'refill_status' => 'pending',
										'last_updated' => date("Y-m-d H:i:s"),
										'refill_created' => date("Y-m-d H:i:s"),
										'website_id' => $web_id
									];
									
									Refill::create($insertArr);

									$success = $success+1;
								}
							}
						}

						
						$result = "";
						if($orders){
							$result = "Failed refills: ".$error.", Successful refills: ".$success;
						}else{
							$result = "No refillable orders found";
						} 
						
						$insertArr = [
							"log_task_id" => $task->task_id,
							"log_task_type" => $task->task_type,
							"task_desc" => $result,
							"log_date" => date("Y-m-d H:i:s"),
							"website_id" => $web_id
						];

						$insert = BulkTaskLogs::create($insertArr);

						if($insert){

							$updateArr = ['task_status' => 1];
							BulkTask::where("task_id",$task->task_id)->where("website_id",$web_id)->update($updateArr);
						}  

						
					}
					
					if($task->task_type == "bulk_order_resend"){
						
						$successes = 0;  
    					$errors = 0; 
						$api_charge = 0;
						$currencycharge = 1;
						$error = "-";
						$comments = "";
						if($task->task_extras != ""){
							$extras = json_decode($task->task_extras,true);
							foreach ($extras as $id){
								
								$order = Order::select('*')
										->leftjoin('services', 'orders.service_id', '=', 'services.service_id')
										->leftjoin('service_api', 'orders.order_api', '=', 'service_api.id')
										->where('orders.order_id',$id)
										->where('orders.website_id', $web_id)
										->first();
										
									$order_id = "-";
									
									if(!empty($order)){
										if( $order->api_type == 1 ){
										  
											if( $order->service_package == 1 || $order->service_package == 2  || $order->service_package == 11 || $order->service_package == 12 ){
											
												$get_order    = smm_action(array('key' =>$order->api_key,'action' =>'add','service'=>$order->api_service,'link'=>$order->order_url,'quantity'=>$order->order_quantity),$order->api_url);
												if( @!$get_order->order ){
													$error    = json_encode($get_order);
													$order_id = "";
												} else {
													$error    = "-";
													$order_id = @$get_order->order;
												}
											} else if( $order->service_package == 3 ){
												
												$comments = json_decode($order->order_extras);
												if(isset($comments->comments)){
													$get_order    = smm_action(array('key' =>$order->api_key,'action' =>'add','service'=>$order->api_service,'link'=>$order->order_url,'comments'=>$comments),$order->api_url);
													if( @!$get_order->order ){
														$error    = json_encode($get_order);
														$order_id = "";
													} else {
														$error    = "-";
														$order_id = @$get_order->order;
													}
												} else {
													$error    = "Comments not found";
													$order_id = "";
												}
												
											} 
										
											if($order_id > 0){
												$orderstatus= smm_action(array('key' =>$order->api_key,'action' =>'status','order'=>$order_id),$order->api_url);
												$balance    = smm_action(array('key' =>$order->api_key,'action' =>'balance'),$order->api_url);
												
												$api_charge = 0; 
												if(isset($orderstatus->charge)){
												    $api_charge = $orderstatus->charge;
												}
												
												if(isset($balance->currency)){
                                                    $currency   = $balance->currency;
												}
												
												$settings = DB::connection('mysql')->table('settings')->where('website_id', $web_id)->first();
												
												$currencycharge = 1;
												if( $currency == "TRY" ){
													$currencycharge = 1;
												} elseif( $currency == "USD" ){
													$currencycharge = $settings->dolar_charge;
												} elseif( $currency == "EUR" ){
													$currencycharge = $settings->euro_charge;
												}
											
											}
											
										}elseif( $order->api_type == 3 ){
											if( $order->service_package == 1 || $order->service_package == 2 ){
												
												$get_order    = fapi_query(array('cmd'=>'orderadd','token' =>$order->api_key,'apiurl'=>$order->api_url,'orders'=>[['service'=>$order->api_service,'amount'=>$order->order_quantity,'data'=>$order->order_url]] ));
												if( @!$get_order[0][0]['status'] == "error" ){
												  $error    = json_encode($get_order);
												  $order_id = "";
												  $api_charge = "0";
												  $currencycharge = 1;
												} else {
													$error    = "-";
													$order_id = @$get_order[0][0]["id"];
													$orderstatus= fapi_query(array('cmd'=>'orderstatus','token' => $order->api_key,'apiurl'=>$order->api_url,'orderid'=>[$order_id]));
													$balance    = fapi_query(array('cmd'=>'profile','token' =>$order->api_key,'apiurl'=>$order->api_url));
													$api_charge = $orderstatus[$order_id]["order"]["price"];
													$currency   = $balance->currency;
													$settings = DB::connection('mysql')->table('settings')->where('website_id', $web_id)->first();
													
													if( $currency == "TRY" ){
														$currencycharge = 1;
													} elseif( $currency == "USD" ){
														$currencycharge = $settings->dolar_charge;
													} elseif( $currency == "EUR" ){
														$currencycharge = $settings->euro_charge;
													}
												}
											}
										}

										if($error == "-"){
											$successes = $successes+1;
										}else{
											$errors = $errors+1;
										}
										
										if($order_id > 0){
											$updateArr = [
												"order_api" => $order->id,
												"api_serviceid" => $order->api_service,
												"order_error" => $error,
												"api_orderid" => $order_id,
												"order_detail" => json_encode($get_order),
												"api_charge" => $api_charge,
												"api_currencycharge" => $currencycharge,
												"order_profit" => $api_charge * $currencycharge
											];

											Order::where("order_id", $order->order_id)->where("website_id", $web_id)->update($updateArr);
										}
										
									}
									
							}

							$result = "Failed resents: ".$errors.", Successful resents: ".$successes;    
							
							$insertArr = [
								"log_task_id" => $task->task_id,
								"log_task_type" => $task->task_type,
								"task_desc" => $result,
								"log_date" => date("Y-m-d H:i:s"),
								"website_id" => $web_id
							];

							$insert = BulkTaskLogs::create($insertArr);

							if($insert){

								$updateArr = ['task_status' => 1];
								BulkTask::where("task_id",$task->task_id)->where("website_id",$web_id)->update($updateArr);
							}  
						}
						
					}
				}
			}
        }

// 		DB::connection('primary')->table("test_cron")->insert(['title'=>"bulk task"]);

        $this->info('Bulk Task has been done successfully');
    }

}
