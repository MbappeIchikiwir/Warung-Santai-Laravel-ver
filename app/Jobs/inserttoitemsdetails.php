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

class inserttoitemsdetails implements ShouldQueue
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
        $currentdt = date('Y-m-d', strtotime('-1 day'));
        // TelegramHelper::sendMessage($currentdt);
        try {
            // $msg = "proses " . $currentdt . " InsertToItemsDetail berhasil";
            $submit = DB::statement('EXEC sp_InsertToItemsDetail_New    ?', array($currentdt));
            if ($submit) {
                $msg = "proses " . $currentdt . " InsertToItemsDetail berhasil";
                TelegramHelper::sendMessage($msg);
            }
        } catch (\Throwable $t) {
            TelegramHelper::sendMessage($t);
        }
        return;
    }
}
