<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Helpers\TelegramHelper;
use Illuminate\Support\Facades\DB;

class genpemakaian implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     //
    // }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // date_default_timezone_set("Asia/Jakarta");
        $currentdt = date('Y-m-d', strtotime('now'));
        $bulan = date('m', strtotime($currentdt));
        $tahun = date('Y', strtotime($currentdt));
        // TelegramHelper::sendMessage($currentdt);
        try {
            $submit = DB::statement('set nocount on ;EXEC sp_GenPemakaian :bulan,:tahun', ["bulan" => $bulan, "tahun" => $tahun]);
            if ($submit) {
                $msg = "proses " . $currentdt . " sp_GenPemakaian bulan ".$bulan."tahun " .$tahun." berhasil";
            }
            TelegramHelper::sendMessage($msg);
        } catch (\Throwable $t) {
            TelegramHelper::sendMessage($t);
        }
        return;
    }
}
