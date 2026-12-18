<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run the alert engine hourly to evaluate rule conditions
        $schedule->command('alerts:evaluate')->hourly();
        
        // Process greetings at 7 AM every day
        $schedule->command('greetings:process')->dailyAt('07:00');

        // Process scheduled HR notifications every 5 minutes
        $schedule->command('notifications:send-scheduled')->everyFiveMinutes();

        // Auto-confirm employees whose confirmation date has arrived every morning
        $schedule->command('confirmations:auto-process')->dailyAt('06:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
