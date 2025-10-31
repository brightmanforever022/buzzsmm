<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\Refill;
use Illuminate\Support\Facades\DB;

class BulkRefillCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:bulk-refill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Running Bulk Refill scheduler';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();

        $web_id = $web_details->id;

        $success = 0;  
        $error = 0;  

        $orders = Order::join("service_api","service_api.id","=","orders.order_api")->take(400)->get();
       
        $nodes = array();

        $i = 0;

        foreach($orders as $order){
            
            $data = [
                'api_key' =>$order->api_key,
                'action' =>'refill',
                'api_orderid' =>$order->api_orderid,
                'url' =>$order->api_url,
                "order_id" => $order->order_id,
                "client_id" => $order->client_id
            ];
            $nodes[] = $data;
            
        }

        $node_count = count($nodes);

        $curl_arr = array();
        $master = curl_multi_init();

        for($i = 0; $i < $node_count; $i++)
        {
            $data =$nodes[$i];
            $post_data = array('key' =>$data['api_key'],'action' =>'refill','order' =>$data['api_orderid']);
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
            $order =$nodes[$i];
            $result = curl_multi_getcontent  ( $curl_arr[$i] );

            if(!empty($result['error'])){
                $error = $error+1;
            }else{
        
                if(!empty($result['refill'])){

                    $insertArr = [
                        'refill_order_id' => $order['order_id'],
                        "refill_api_order_id" => $result['refill'],
                        "refill_client_id" => $order['client_id'],
                        'refill_service_id' => $order['service_id'],
                        "refill_mode" => "auto",
                        "refill_status" => "pending",
                        "last_updated" => date("Y-m-d H:i:s"),
                        "refill_created" => date("Y-m-d H:i:s"),
                        "website_id" => $web_id
                    ];

                    $insert = Refill::create($insertArr);
                    if( $insert ){
                        $success = $success+1;
                    }else{
                        $error = $error+1;
                    }
                }else{
                    $error = $error+1;
                }
            }
        }
        $result = '';
        if($orders){
            $result = "<strong>Command executed successfuly</strong> <br> <strong>Failed refills:</strong> $error <br> <strong>Successful refills:</strong> $success";    
        }else{
            $result = "<strong>Command executed successfuly</strong> <br> <strong>No refillable orders found</strong>";
        }    

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"bulk refill cron"]);

        $this->info($result);
    }
}
