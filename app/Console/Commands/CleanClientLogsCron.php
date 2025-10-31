<?php

namespace App\Console\Commands;

use App\Models\ClientReport;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanClientLogsCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:clean-client-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete client logs older than 30 days for a specific website';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        // Get the current date and subtract 30 days
        $thirtyDaysAgo = Carbon::now()->subDays(30);

        // Get distinct client_ids for the specified website_id
        $clientIds = ClientReport::where('website_id', WEBSITE_ID)
            ->distinct('client_id')
            ->pluck('client_id');

        // Delete logs older than 30 days for each client_id
        foreach ($clientIds as $clientId) {
            ClientReport::where('website_id', WEBSITE_ID)
                ->where('client_id', $clientId)
                ->where('report_date', '<', $thirtyDaysAgo)
                ->delete();
        }

        // Output a success messazge
        $this->info('Client logs older than 30 days deleted successfully.');
    }
}
