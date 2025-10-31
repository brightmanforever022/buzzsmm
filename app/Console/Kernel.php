<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
       /**
    * The Artisan commands provided by your application.
    *
    * @var array
    */
    protected $commands = [
        Commands\BulkTaskCron::class
    ];

    /**
    * Define the application's command schedule.
    *
    * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
    * @return void
    */
   protected function schedule(Schedule $schedule)
   {
        // $schedule->command('cron:test-cron')->everyMinute();

        $schedule->command('cron:bulk-task')->everyMinute();

        $schedule->command('cron:bulk-refill')->everyMinute();

        $schedule->command('cron:check-to-api')->everyTwoMinutes();

        $schedule->command('cron:error-order-run')->everyMinute();

        $schedule->command('cron:provider-services')->everyFiveMinutes();

        $schedule->command('cron:refills')->everyFiveMinutes();

        $schedule->command('cron:orders')->everyFiveMinutes();

        $schedule->command('cron:dripfeeds')->everyFiveMinutes();

        $schedule->command('cron:autolike')->everyFiveMinutes();

        $schedule->command('cron:child-panel')->everyFifteenMinutes();

        $schedule->command('cron:clean-client-logs')->daily();
   }


    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
