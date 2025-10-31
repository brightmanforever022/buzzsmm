<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\User;
use App\Models\ServiceApi;
use App\Models\ClientService;
use App\Models\Services;
use App\Models\ClientReport;
use Illuminate\Support\Facades\DB;

class DripfeedsCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:dripfeeds';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'dripfeeds description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();

        $web_id = $web_details->id;

        $orders = Order::select("orders.*", "services.service_id as service_id", "service_api.id as api_id")
            ->join("clients", "clients.client_id", "=", "orders.client_id")
            ->join("service_api", "service_api.id", "=", "orders.order_api")
            ->leftjoin("services", "services.service_id", "=", "orders.service_id")
            ->where("orders.dripfeed", 2)
            ->where("orders.dripfeed_status", "active")
            ->where("orders.website_id", $web_id)
            ->where("clients.website_id", $web_id)
            ->get()
            ->toArray();

        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', $web_id)->pluck('currency');
        $settings = DB::connection('mysql')->table('settings')->where('website_id', $web_id)->first();
        
        if (!empty($orders)) {
            foreach ($orders as $order) {
                $orderid  = $order["order_id"];
                $service_detail = Services::where("service_id", $order['service_id'])->where("website_id", $web_id)->first();

                if ($order["dripfeed_runs"] == $order["dripfeed_delivery"]) {
                    $updateArr = [
                        "dripfeed_status" => "completed",
                        "order_status" => "completed"
                    ];
                    Order::where("client_id", $orderid)->where("website_id", $web_id)->update($updateArr);
                } else {
                    $create_date  = strtotime($order["order_create"]);
                    $last_check   = strtotime($order["last_check"]);
                    $now          = date("Y-m-d H:i:s");
                    $now = strtotime($now);

                    $order = Order::select("orders.*", "services.service_id as service_id", "service_api.id as api_id")
                        ->join("clients", "clients.client_id", "=", "orders.client_id")
                        ->join("service_api", "service_api.id", "=", "orders.order_api")
                        ->leftjoin("services", "services.service_id", "=", "orders.service_id")
                        ->where("orders.order_id", $orderid)
                        ->where("orders.website_id", $web_id)
                        ->where("clients.website_id", $web_id)
                        ->first()
                        ->toArray();

                    $link       = $order["order_url"];
                    $quantity   = $order["order_quantity"];
                    $now        = date("Y-m-d H:i:s");
                    $now = strtotime($now);

                    if (round(($now - $last_check) / 60)  < $order["dripfeed_interval"]) {
                    } elseif ($order["dripfeed_delivery"] >= $order["dripfeed_runs"]) {
                    } else {
                        $api_detail = ServiceApi::where("id", $order["api_id"])->where("website_id", $web_id)->first();

                        if ($api_detail->api_type == 1) {
                            $getOrder    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $quantity), $api_detail->api_url);

                            $order_id = "";
                            if (isset($getOrder->order) && !$getOrder->order) {
                                $error    = json_encode($getOrder);
                                $order_id = "";
                            } else {
                                $error    = "-";
                                $order_id = isset($getOrder->order) ? $getOrder->order : 0;
                            }
                            $balance    = smm_action(array('key' => $api_detail->api_key, 'action' => 'balance'), $api_detail->api_url);
                            $orderstatus = smm_action(array('key' => $api_detail->api_key, 'action' => 'status', 'order' => $order_id), $api_detail->api_url);

                            $api_charge = 0;
                            if (isset($orderstatus->charge)) {
                                $api_charge = $orderstatus->charge;
                            }

                            $currency = 'USD';
                            if(isset($balance->currency)){
                                $currency   = $balance->currency;
                            }
                            
                            if ($currency == "TRY") {
                                $currencycharge = 1;
                            } elseif ($currency == "USD") {
                                $currencycharge = $settings->dolar_charge;
                            } elseif ($currency == "EUR") {
                                $currencycharge = $settings->euro_charge;
                            }
                        } else if ($api_detail->api_type == 3) {
                            $getOrder    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $quantity), $api_detail->api_url);
                            if (isset($getOrder->order) && !$getOrder->order) {
                                $error    = json_encode($getOrder);
                                $order_id = "";
                            } else {
                                $error    = "-";
                                $order_id = isset($getOrder->order) ? $getOrder->order : 0;
                            }

                            $balance    = smm_action(array('key' => $api_detail->api_key, 'action' => 'balance'), $api_detail->api_url);
                            $orderstatus = smm_action(array('key' => $api_detail->api_key, 'action' => 'status', 'order' => $order_id), $api_detail->api_url);

                            $api_charge = 0;
                            if (isset($orderstatus->charge)) {
                                $api_charge = $orderstatus->charge;
                            }
                            
                            $currency = 'USD';
                            
                            if(isset($balance->currency)){
                                $currency   = $balance->currency;
                            }
                            
                            if ($currency == "TRY") {
                                $currencycharge = 1;
                            } elseif ($currency == "USD") {
                                $currencycharge = $settings->dolar_charge;
                            } elseif ($currency == "EUR") {
                                $currencycharge = $settings->euro_charge;
                            }
                        }

                        $now_order_id = 1;
                        $last_order = Order::orderBy("order_id", "DESC")->first();

                        if (!empty($last_order)) {
                            $now_order_id = $last_order->order_id + 1;
                        }

                        $extras = "";

                        $insertArr = [
                            "order_error" => $error,
                            "order_detail" => json_encode($getOrder),
                            "client_id" => $order["client_id"],
                            "api_orderid" => $order_id,
                            "service_id" => $order["service_id"],
                            "order_quantity" => $quantity,
                            "order_charge" => $order["dripfeed_totalcharges"] / $order["dripfeed_runs"],
                            "order_url" => $link,
                            "order_create" => date("Y.m.d H:i:s"),
                            "order_extras" => $extras,
                            "last_check" => date("Y.m.d H:i:s"),
                            "order_api" => $order["api_id"],
                            "api_serviceid" => $service_detail->api_service,
                            "dripfeed_id" => $order["order_id"],
                            "api_charge" => $api_charge,
                            "api_currencycharge" => $currencycharge,
                            "order_profit" => $api_charge * $currencycharge,
                            "website_id" => $web_id,
                            "order_id" => $now_order_id
                        ];

                        $insert = Order::create($insertArr);
                        $last_id = $insert->order_id;

                        Order::where("order_id", $orderid)->where("website_id", $web_id)->update(["dripfeed_delivery" => $order["dripfeed_delivery"] + 1, "last_check" => date("Y-m-d H:i:s")]);
                    }
                }
            }
        }

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"dripfeeds cron"]);

        $this->info("Dripfeeds checked");
    }
}
