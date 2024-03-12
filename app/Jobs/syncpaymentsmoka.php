<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Helpers\TelegramHelper;
// use App\Models\payments;

class syncpaymentsmoka implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // protected $alpayments;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    // public function __construct(payments $payment)
    // {
    //     $this->alpayments = $payment;
    // }

    private function deletedata($mulaitgl, $sampaitgl)
    {
        // DB::table('dbpayments')->where('since', '>=', $since)->where('until', '<=', $until)->delete();
        DB::table('payments')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('payment_taxes')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('checkouts')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('cheoutdisc')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('payments_refunds')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('checkoutspayrfnd')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('payment_taxespayrfnd')->whereDate('created_at', '=', $mulaitgl)->delete();
        DB::table('loyaltypayrfnd')->whereDate('created_at', '=', $mulaitgl)->delete();
        // DB::table('payments')->whereBetween(DB::raw('DATE(created_at)'), [$mulaitgl, $sampaitgl])->delete();
        // DB::delete('select * from payments where cast(created_at as date) BETWEEN  cast(? as date) and cast(? as date)', [$mulaitgl, $sampaitgl]);
        // DB::delete('select * from payment_taxes where cast(created_at as date) BETWEEN  cast(? as date) and cast(? as date)', [$mulaitgl, $sampaitgl]);
        // DB::delete('select * from checkouts where cast(created_at as date) BETWEEN  cast(? as date) and cast(? as date)', [$mulaitgl, $sampaitgl]);
        // DB::delete('select * from cheoutdisc where cast(created_at as date) BETWEEN  cast(? as date) and cast(? as date)', [$mulaitgl, $sampaitgl]);
    }


    /*
     *
     * Execute the job.
     *
     * @return void
     */

    public function handle()
    {
        $pastdt = date('Y-m-d', strtotime('-1 day'));
        $currentdt = date('Y-m-d');
        // $currentdt = '2023-11-30';
        $successFlag = false;
        // $currentdt = '2023-10-02';
        $since = $currentdt . 'T00:00';
        $until = $currentdt . 'T23:59';
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($until);
        self::deletedata($currentdt, $currentdt);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
        // $hasill = [];
        $err = [];

        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($nexturl);
            $resjson = $response->json();
            $allpayments = $resjson['data']['payments'];
            $newJson = json_encode($allpayments);
            $hasil = [];
            DB::beginTransaction();
            try {
                $submit = DB::select('EXEC sp_simpanjasondata    ?, ?, ?', array($newJson, $epochmulaitgl, $epochsampaitgl));
                if (count($submit) > 0) {
                    // $id_order = $submit[0]->id_order;
                    $item_count = $submit[0]->item_count;
                    DB::commit();
                    $hasil[0] = "data saat ini adalah " . $item_count;
                    $successFlag = true;
                    // return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
                }
                // TelegramHelper::sendMessage("tidak ada data yang dimasukkan");
                // return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
            } catch (\Throwable $t) {
                TelegramHelper::sendMessage($t);
                // return;
                // array_push($err, $t->getMessage());
            }
            // catch (\Illuminate\Database\QueryException $ex) {
            //     DB::rollback();
            //     $hasil[1] = $ex->getMessage();
            //     array_push($err, $ex->getMessage());
            //     // return response()->json(['message' => $ex->getMessage()], 500);
            // }
            // catch (\Exception $e) {
            //     array_push($err, $e->getMessage());
            // }

            $nexturl = $resjson['data']['next_url'];
            $complete = $resjson['data']['completed'];
            // } while ($complete == false);
        } while (strlen($nexturl) > 0);

        if ($successFlag) {
            TelegramHelper::sendMessage("sync moka berhasil");
        }
        // array_push($hasill,$hasil);
        // TelegramHelper::sendMessage("tidak ada data yang dimasukkan");
        // return $hasil;
        // if ($err) {
        //     // TelegramHelper::sendMessage(json_encode($err));
        //     // TelegramHelper::sendMessage($err);
        //     return;
        // }
        // TelegramHelper::sendMessage("syncmoka berhasil");
        return;
    }
}
