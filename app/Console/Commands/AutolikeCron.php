<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Models\ClientService;
use App\Models\ClientReport;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class AutolikeCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:autolike';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'autolike description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();

        $web_id = $web_details->id;
        
        $orders = Order::select("*","services.service_id as service_id","service_api.id as api_id")    
                        ->join("clients","clients.client_id","=","orders.client_id")
                        ->join("service_api","service_api.id","=","orders.order_api")    
                        ->leftjoin("services","services.service_id","=","orders.service_id")
                        ->where("orders.subscriptions_type",2)
                        ->where("orders.website_id",$web_id)
                        ->where("clients.website_id",$web_id)
                        ->where(function($query){
                            $query->where('orders.subscriptions_status', "active");
                            $query->orwhere('orders.subscriptions_status', "limit");
                        })
                        ->get()
                        ->toArray();
        
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', $web_id)->pluck('currency');
        $settings = DB::connection('mysql')->table('settings')->where('website_id',$web_id)->first();

        if(!empty($orders)){
            foreach( $orders as $order ){
                
                $orderid  = $order["order_id"];

                Order::where("order_id",$orderid)->where("website_id",$web_id)->update(["last_check" => date("Y-m-d H:i:s") ]);

                $category_detail = Category::where("category_id",$order["category_id"])->first();

                if( $order['service_type'] == 1 || (isset($category_detail->category_type) && $category_detail->category_type == 1) ){
                    
                } elseif( $order["subscriptions_delivery"] >= $order["subscriptions_posts"] ){

                    Order::where("order_id",$orderid)->where("website_id",$web_id)->update(["subscriptions_status" => "completed" ]);
                    
                } elseif( date("Y-m-d") >= $order["subscriptions_expiry"] && $order["subscriptions_expiry"] != "1970-01-01" ){

                    Order::where("order_id",$orderid)->where("website_id",$web_id)->update(["subscriptions_status" => "expired" ]);
                
                } else{

                    $create_date  = strtotime($order["order_create"]);
                    $last_check   = strtotime($order["last_check"]);
                    $ordername     = $order["subscriptions_username"];
                    $profile      = getBridgeDetails($ordername);
                    $is_private = 1;
                    if($profile != false){
                        $html         = file_get_contents($profile);
                        $arr          = explode('window._sharedData = ',$html);
                        $arr          = explode(';</script>',$arr[1]);
                        $obj          = json_decode($arr[0] , true);
    
                        $order       =  $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"];
                        $is_private=  $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["is_private"];
                        $photoCount=  $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_owner_to_timeline_media"]["count"];
                        $photos    =  $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_owner_to_timeline_media"]["edges"];
    
                    }
                   
                    if( $is_private ){

                    } else {
                        
                        for( $i=0; $i<=11; $i++ ){

                            $orders = Order::select("orders.*","services.service_id as service_id","service_api.id as api_id")    
                                ->join("clients","clients.client_id","=","orders.client_id")
                                ->join("service_api","service_api.id","=","orders.order_api")    
                                ->leftjoin("services","services.service_id","=","orders.service_id")
                                ->where("orders.website_id",$web_id)
                                ->where("clients.website_id",$web_id)
                                ->where("services.website_id",$web_id)
                                ->first()
                                ->toArray();

                            $share_date = $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_owner_to_timeline_media"]["edges"][$i]["node"]["taken_at_timestamp"];
                            $is_video   = $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_owner_to_timeline_media"]["edges"][$i]["node"]["is_video"];
                            $media_id   = $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_owner_to_timeline_media"]["edges"][$i]["node"]["shortcode"];
                            $link       = "https://www.instagram.com/p/".$media_id;
                            $delay      = $create_date - $share_date;
                            $quantity   = rand($order["subscriptions_min"],$order["subscriptions_max"]);
                            $price      = (client_price($order["service_id"],$order["client_id"])/1000)*$quantity;
                            $now        = date("Y-m-d H:i:s"); $now=strtotime($now);
                            if( $link == "https://www.instagram.com/p/" || $create_date > $share_date ||  $now - $share_date < $order["subscriptions_delay"]){
                                   
                            } else {

                                if( $order["service_package"] == 11 ){
                                    $send_order       = TRUE;
                                } elseif( $order["service_package"] == 12 && $is_video ){ 
                                    $send_order       = TRUE;
                                } elseif( $order["service_package"] == 14 ){ 
                                    $send_order       = TRUE;
                                    $price            = $price/$order["subscriptions_posts"];
                                    $order["balance"] = $order["balance"] + $price;
                                    $order["spent"]   = $order["spent"] - $price;
                                } elseif( $order["service_package"] == 15 && $is_video ){
                                    $send_order       = TRUE;
                                    $price            = $price/$order["subscriptions_posts"];
                                    $order["balance"] = $order["balance"] + $price;
                                    $order["spent"]   = $order["spent"] - $price;
                                } else{
                                    $send_order = FALSE;
                                }

                                if( $send_order == FALSE ){
                                  
                                } elseif( $order["subscriptions_delivery"] >= $order["subscriptions_posts"] ){ 

                                    Order::where("order_id",$orderid)->where("website_id",$web_id)->update(["subscriptions_status" => "completed" ]);
                                    
                                } elseif( ( $price > $order["balance"] ) && $order["balance_type"] == 2 ){

                                } elseif( ( $order["balance"] - $price < "-".$order["debit_limit"] ) && $order["balance_type"] == 1 ){ 
                                    
                                } elseif( $price == 0 ){
                                    
                                } else{ 
                                    $service_detail = Services::where("service_id", $order['service_id'])->where("website_id", $web_id)->first();

                                    $api_detail = ServiceApi::where("id", $order["api_id"])->where("website_id", $web_id)->first();

                                    if( $api_detail->api_type == 1 ){

                                        $getOrder    = smm_action(array('key' =>$api_detail->api_key,'action' =>'add','service'=>$service_detail->api_service,'link'=>$link,'quantity'=>$quantity),$api_detail->api_url);
                                        if( !$getOrder->order ){
                                            $error    = json_encode($getOrder);
                                            $order_id = "";
                                        } else{
                                            $error    = "-";
                                            $order_id = $getOrder->order;
                                        } 
                                        $balance    = smm_action(array('key' =>$api_detail->api_key,'action' =>'balance'),$api_detail->api_url);

                                        $orderstatus= smm_action(array('key' =>$api_detail->api_key,'action' =>'status','order'=>$order_id),$api_detail->api_url);

                                        $api_charge = 0;

                                        if(isset($orderstatus->charge)){
                                            $api_charge = $orderstatus->charge;
                                        }
                                        
                                        
                                        $currency   = $balance->currency;
                                        if( $currency == "TRY" ){
                                            $currencycharge = 1;
                                        }elseif( $currency == "USD" ){
                                            $currencycharge = $settings->dolar_charge;
                                        }elseif( $currency == "EUR" ){
                                            $currencycharge = $settings->euro_charge;
                                        }
                                        
                                    }
                                    $extras = "";

                                    $insertArr = [
                                        "order_error" => $error,
                                        "order_detail" => json_encode($getOrder),
                                        "client_id" => $order["client_id"],
                                        "api_orderid" => $order_id,
                                        "service_id" => $order["service_id"],
                                        "order_quantity" => $quantity,
                                        "order_charge" => $price,
                                        "order_url" => $link,
                                        "order_create" => date("Y.m.d H:i:s"),
                                        "order_extras" => $extras,
                                        "last_check" => date("Y.m.d H:i:s"),
                                        "order_api" => $order["api_id"],
                                        "api_serviceid" => $service_detail->api_service,
                                        "subscriptions_id" => $order["order_id"],
                                        "api_charge" => $api_charge,
                                        "api_currencycharge" => $currencycharge,
                                        "order_profit"=> $api_charge*$currencycharge,
                                        "website_id" => $web_id
                                    ];
            
                                    $insert = Order::create($insertArr);
                                    $last_id = $insert->order_id;

                                    Order::where("order_id",$orderid)->where("website_id",$web_id)->update(["balance" =>$order["balance"]-$price, "spent" =>$order["spent"]+$price, "subscriptions_delivery" => $order["subscriptions_delivery"] + 1  ]);

                                }
                            }
                        }
                    }
                }
            }
        }

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"auto like cron"]);

        $this->info('Autolikes checked');
    }
}
