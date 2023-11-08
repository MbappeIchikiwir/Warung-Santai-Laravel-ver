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
        $currentdt = date('Y-m-d');
        // TelegramHelper::sendMessage($currentdt);
        try {
            $submit = DB::statement('EXEC sp_InsertToItemsDetail_New    ?', array($currentdt));
            if ($submit) {
                TelegramHelper::sendMessage("proses InsertToItemsDetail berhasil");
            }
        } catch (\Throwable $t) {
            TelegramHelper::sendMessage($t);
        }
        return;
    }
}
