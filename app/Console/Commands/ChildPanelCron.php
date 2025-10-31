<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\ChildPanel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ChildPanelCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:child-panel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Child Panel Cron';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $renewal_date = Carbon::now()->format('Y-m-d');

        $childorders = ChildPanel::join("clients","clients.client_id","=","childpanels.client_id")
                                ->where("childpanels.renewal_date","<",$renewal_date)
                                ->where("childpanels.status","!=","disabled")
                                ->orderBy("childpanels.id","DESC")
                                ->get();

        if(!empty($childorders)){
            foreach( $childorders as $order ){

                if($order->balance < $order->charge){

                    ChildPanel::where("id",$order->id)->update(['status' => "terminated"]);
                   
                }else{
                    $renewal_date = Carbon::now()->addMonth()->format('Y-m-d');
                    
                    $price = $order->charge;

                    ChildPanel::where("id",$order->id)->update(['status' => "active","renewal_date" => $renewal_date]);
                    
                    User::where("client_id",$order->client_id)->update(['balance'=> $order->balance - $price, "spent" => $order->balance + $price]);

                    $insertArr = [
                        "client_id" => $order->client_id,
                        "action" => "Child Panel Renewed with id : ".$order->id.".",
                        "report_ip" => GetIP(),
                        "report_date" => date("Y-m-d H:i:s")
                    ];
                   
                }
            }
        }

        // DB::connection('primary')->table("test_cron")->insert(['title'=>"child panel cron"]);

        $this->info("Child Panels updated");
        
    }
}
