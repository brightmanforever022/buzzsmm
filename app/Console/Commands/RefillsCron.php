<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Refill;
use App\Models\ClientReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RefillsCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:refills';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refill All Orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $domain = explode('/', env('APP_URL'));
		$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $domain[2])->first();

        $web_id = $web_details->id;

        
        $refills = Refill::join("orders", "orders.order_id", "=", "refill.refill_order_id")
            ->join("clients", "clients.client_id", "=", "refill.refill_client_id")
            ->join("services", "services.service_id", "refill.refill_service_id")
            ->join("service_api", "service_api.id", "=", "services.service_api")
            ->where("refill.refill_mode", "auto")
            ->where("refill.website_id", $web_id)
            ->where(function ($query) {
                $query->where('refill.refill_status', "pending");
                $query->orwhere('refill.refill_status', "inprogress");
                $query->orwhere('refill.refill_status', "processing");
            })
            ->get()
            ->toArray();


        if (!empty($refills)) {
            foreach ($refills as $refill) {
                $refillid = $refill["refill_id"];

                $client = User::where("client_id", $refill['client_id'])->first();

                if ($refill["api_type"] == 1) {

                    $refillstatus = smm_action(array('key' => $refill["api_key"], 'action' => 'refill_status', 'refill' => $refill["refill_api_order_id"]), $refill["api_url"]);

                    $statu = isset($refillstatus->status) ? str_replace(" ", "", strtolower($refillstatus->status)) : null;
                } elseif ($refill["api_type"] == 3) {

                    $refillstatus = fapi_query(array('cmd' => 'refillstatus', 'token' => $refill["api_key"], 'apiurl' => $refill["api_url"], 'refillid' => [$refill["refill_api_order_id"]]));

                    $statu = isset($refillstatus[$refill["refill_api_order_id"]]["refill"]["status"]) ? str_replace(" ", "", strtolower($refillstatus[$refill["refill_api_order_id"]]["refill"]["status"])) : null;
                }

                if ($statu == "canceled" || $statu == "cancel") {

                    $insertArr = [
                        "client_id" => $refill['client_id'],
                        "action" => "refill_status" . $refillid . " refill has been cancelled ", $client->balance,
                        "report_ip" => GetIP(),
                        "report_date" => date("Y-m-d H:i:s"),
                        "website_id" => $web_id
                    ];
                    ClientReport::create($insertArr);

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "canceled"]);
                } elseif ($statu == "reject" || $statu == "rejected") {

                    $insertArr = [
                        "client_id" => $refill['client_id'],
                        "action" => "refill_status" . $refillid . " refill has been cancelled ", $client->balance,
                        "report_ip" => GetIP(),
                        "report_date" => date("Y-m-d H:i:s"),
                        "website_id" => $web_id
                    ];
                    ClientReport::create($insertArr);

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "rejected"]);
                } elseif ($statu == "fail" || $statu == "failed") {

                    $insertArr = [
                        "client_id" => $refill['client_id'],
                        "action" => "refill_status" . $refillid . " refill has been failed ", $client->balance,
                        "report_ip" => GetIP(),
                        "report_date" => date("Y-m-d H:i:s"),
                        "website_id" => $web_id
                    ];
                    ClientReport::create($insertArr);

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "fail"]);
                } elseif ($statu == 'complete' || $statu == 'completed') {

                    $insertArr = [
                        "client_id" => $refill['client_id'],
                        "action" => "refill_status" . $refillid . " refill has been completed ", $client->balance,
                        "report_ip" => GetIP(),
                        "report_date" => date("Y-m-d H:i:s"),
                        "website_id" => $web_id
                    ];
                    ClientReport::create($insertArr);

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "completed"]);
                } elseif ($statu == 'pending') {

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "pending"]);
                } elseif ($statu == 'inprogress') {

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "fail"]);
                } elseif ($statu == 'processing') {

                    Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["refill_status" => "processing"]);
                }

                Refill::where("refill_id", $refillid)->where("website_id", $web_id)->update(["last_updated" => date("Y-m-d H:i:s")]);
            }
        }

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"refills cron"]);

        $this->info('Refills Updated');
    }
}
