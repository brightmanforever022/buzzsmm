<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Services, Currency, PanelOrder, ServiceApi};
use Illuminate\Support\Facades\DB;

class ProviderServicesCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:provider-services';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $services = Services::join("service_api", "service_api.id", "=", "services.service_api")
            ->where("services.service_api", "!=", 0)
            ->get();

        $there_change = 0;
        $there = [];
        if (!empty($services)) {
            foreach ($services as $service) {

                $there[$service->service_id] = 0;

                $apiServices  = smm_action(array('key' => $service->api_key, 'action' => 'services'), $service->api_url);

                $balance      = smm_action(array('key' => $service->api_key, 'action' => 'balance'), $service->api_url);

                $apiServices  = json_decode(json_encode($apiServices), true);

                $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value', 'currency_get')->toArray();
                $admin = PanelOrder::where('id', WEBSITE_ID)->first();
                $currency = Currency::where('currency_get', $admin->currency)->first();

                $user_currency_data = ServiceApi::where('api_url', $service->api_url)->first();
                $admin_currency = $currency->currency_get;
                $user_currency = $user_currency_data->currency;

                if (!empty($apiServices)) {
                    foreach ($apiServices as $apiService) {

                        if (isset($apiService["service"]) && $service->api_service == $apiService["service"]) {

                            $detail = [];

                            // $detail["currency"] = "USD";
                            $there[$service->service_id] = 1;
                            $extras = json_decode($service->api_detail, true);
                            $detail = $extras;
                          
                            $api_rate = $apiService["rate"]; // default if currencies match added 
                            if ($admin_currency != $user_currency) {
                                $api_rate = convertCurrency($apiService["rate"], $user_currency, $admin_currency, $rates);
                            }
                            $detail["min"] = $apiService["min"];
                            $detail["max"] = $apiService["max"];
                            $detail["rate"] = $api_rate;
                            // $detail["sync_status"]=$extras["sync_status"];
                            // $detail["sync_rate"]=$extras["sync_rate"];
                            // $detail["sync_min"]=$extras["sync_min"];
                            // $detail["sync_max"]=$extras["sync_max"];
                            // $detail["auto_status"]=$extras["auto_status"];
                            // $detail["auto_rate"]=$extras["auto_rate"];
                            // $detail["auto_min"]=$extras["auto_min"];
                            // $detail["auto_max"]=$extras["auto_max"];
                            if (isset($apiService['service_type']) && $apiService['service_type'] != null) {
                                Services::where("service_id", $service->service_id)->update(['service_type' => $apiService['service_type']]);
                            }

                            if (isset($balance->currency)) {
                                $detail["currency"] = $balance->currency;
                            }
                            $detail = json_encode($detail);

                            if ($apiService["rate"] != $extras["rate"]) {
                                if ($extras["sync_rate"] == "1") {

                                    $price = $apiService["rate"];
                                    $percent_inc = ($price / 100) * $extras["percent_inc"];
                                    $price = $price + $extras["fixed_inc"] + $percent_inc;

                                    if ($admin_currency != $user_currency) {
                                        $price = convertCurrency($price, $user_currency, $admin_currency, $rates);
                                    }

                                    Services::where("service_id", $service->service_id)->update(['service_price' => $price]);

                                    $there_change = $there_change + 1;
                                }
                            }
                            if ($apiService["min"] != $extras["min"]) {
                                if ($extras["sync_min"] == "1") {

                                    $min = $apiService["min"];
                                    Services::where("service_id", $service->service_id)->update(['service_min' => $min]);

                                    $there_change = $there_change + 1;
                                }
                            }
                            if ($apiService["max"] != $extras["max"]) {
                                if ($extras["sync_max"] == "1") {
                                    $max = $apiService["max"];
                                    Services::where("service_id", $service->service_id)->update(['service_max' => $max]);

                                    $there_change = $there_change + 1;
                                }
                            }
                            if ($service->api_servicetype == 1 && $there[$service->service_id]) {
                                if ($extras["sync_status"] == "1") {

                                    Services::where("service_id", $service->service_id)->update(['api_servicetype' => 2]);

                                    $there_change = $there_change + 1;
                                }
                            }

                            Services::where("service_id", $service->service_id)->update(['api_detail' => $detail]);
                        }
                    }
                }
            }
        }

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"providers service cron"]);


        $this->info('Provider Services Updated');
    }
}
