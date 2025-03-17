<?php

namespace App\Console;

use App\Http\Controllers\SyncdataController;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\syncpaymentsmoka;
use App\Jobs\inserttoitemsdetails;
use App\Http\Controllers\testcon;
use App\Jobs\genpemakaian;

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
        $syncdataapi = new SyncdataController;
        $schedule->call([$syncdataapi, 'synccategories'])->everyFourHours();
        $schedule->call([$syncdataapi, 'syncitem'])->everyFourHours();
        $schedule->call([$syncdataapi, 'syncpayments'])->everyTwoHours();
        $schedule->call([$syncdataapi, 'getrefreshtokenmokasae'])->monthly();
        $schedule->job(new genpemakaian)->dailyAt('16:59'); //dijalankan setiap jam 12 malam 
        // $schedule->job(new inserttoitemsdetails)->everyTwoHours();
        // $schedule->job(new syncpaymentsmoka)->everyMinute();
        // $schedule->timezone('Asia/Jakarta');
        // $schedule->job(new inserttoitemsdetails)->dailyAt('16:59');   
        // $schedule->job(new inserttoitemsdetails)->everyMinute();
        $testcon = new testcon;
        $schedule->call([$testcon, 'index'])->daily();
        // $schedule->command('inspire')->hourly();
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
