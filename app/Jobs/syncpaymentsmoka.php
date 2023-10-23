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
        DB::delete('delete from payments where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payment_taxes where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from checkouts where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from cheoutdisc where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        return;
    }


    /*
     *
     * Execute the job.
     *
     * @return void
     */

    public function handle()
    {
        $currentdt = date('Y-m-d');
        // $currentdt = '2023-10-02';
        $since = $currentdt . 'T00:00';
        $until = $currentdt . 'T23:59';
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($until);
        self::deletedata($since, $until);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
        // $hasill = [];
        $err = [];
        do {
            // TelegramHelper::sendMessage($nexturl);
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
                    TelegramHelper::sendMessage("syncmoka berhasil");
                    // return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
                }
                // TelegramHelper::sendMessage("tidak ada data yang dimasukkan");
                // return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
            } catch (\Throwable $t) {
                TelegramHelper::sendMessage($t);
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
        } while (strlen($nexturl) > 0);
        // array_push($hasill,$hasil);
        // TelegramHelper::sendMessage("tidak ada data yang dimasukkan");
        // return $hasil;
        // if ($err) {
        //     // TelegramHelper::sendMessage(json_encode($err));
        //     // TelegramHelper::sendMessage($err);
        //     return;
        // }
        return;
    }
}
