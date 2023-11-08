<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\syncpaymentsmoka;
use App\Jobs\inserttoitemsdetails;
use App\Http\Controllers\testcon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->job(new inserttoitemsdetails)->dailyAt('23:59');
        // $testcon = new testcon;
        // $schedule->call([$testcon, 'coba'])->everyTwoMinutes();
        // $schedule->command('inspire')->hourly();
        $schedule->job(new syncpaymentsmoka)->everyTwoHours();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
