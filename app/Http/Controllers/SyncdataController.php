<?php

namespace App\Http\Controllers;

use App\Helpers\TelegramHelper;
use App\Models\categoriesjajananpodjok;
use App\Models\categories;
use App\Models\itemsjajananpodjok;
use App\Models\items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class SyncdataController extends Controller
{
    private $token;
    private $outlet;
    private $datenow;

    private function deletedata($mulaitgl, $sampaitgl)
    {
        DB::delete('delete from payments where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payment_taxes where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payments_refunds where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from checkouts where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from cheoutdisc where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from checkoutspayrfnd where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        return;
    }

    public function __construct()
    {
        $this->token = '4017f8148e563e92872865942c2cbe79b156d802f59d31d23b836c8882ce2718';
        // $this->datenow = date('Y-m-d', strtotime('now'));
        $this->datenow = '';
        $this->outlet = "879225";
    }


    public function syncpayments(Request $request)
    {
        $mulaitgl = $request->mulaitgl ?? $this->datenow;
        $sampaitgl = $request->sampaitgl ?? $this->datenow;
        $from = $request->from;
        $since = $mulaitgl . "T00:00";
        $util = $sampaitgl . "T23:59";
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($util);
        $auth = "Bearer " . $this->token;
        self::deletedata($mulaitgl, $sampaitgl);
        $apiUrl = "https://api.mokapos.com/v3/outlets/879225/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=879225&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
        $datapay = [];
        $hasil = [];
        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($nexturl);
            $resjson = $response->json();
            if ($resjson['meta']['code'] !== 200) {
                $msg = $resjson['meta']['error_message'];
                TelegramHelper::sendMessage($msg);
                return;
            };
            $allpayments = $resjson['data']['payments'];
            array_push($datapay, $allpayments);
            // $newJson = json_encode($allpayments);
            // try {
            //     $submit = DB::select('EXEC sp_simpanjasondata ?,?,?', [$newJson, $epochmulaitgl, $epochsampaitgl]);
            //     if (count($submit) > 0) {
            //         $statuss = $submit[0]->status;
            //         array_push($hasil, $statuss);
            //     }
            // } catch (\Illuminate\Database\QueryException $ex) {
            //     array_push($hasil, $ex->getMessage());
            // }
            $nexturl = $resjson['data']['next_url'];
        } while (strlen($nexturl) > 0);
        // if ($from == 'web') {
        //     $submitt = DB::statement('EXEC sp_insertoitemsdetail_New ?', [$mulaitgl]);
        //     if ($submitt) {
        //         $msg = "proses " . $mulaitgl . " InsertToItemsDetail berhasil";
        //         TelegramHelper::sendMessage($msg);
        //     }
        // } else {
        //     $carbonMulaiTgl = Carbon::parse($mulaitgl);
        //     $hasilKurangSatuHari = $carbonMulaiTgl->subDay();
        //     $tanggalDalamFormat = $hasilKurangSatuHari->toDateString();
        //     $submittt = DB::statement('EXEC sp_insertoitemsdetail_New ?', [$tanggalDalamFormat]);
        //     if ($submittt) {
        //         $msg = "proses " . $tanggalDalamFormat . " InsertToItemsDetail berhasil";
        //         TelegramHelper::sendMessage($msg);
        //     }
        //     // DB::statement('EXEC sp_insertoitemsdetail_New_ ?', [$mulaitgl]);
        // }
        return response()->json(
            [
                "hasil" => $hasil,
                "dataapi" => $datapay,
            ]
        );
    }

    public function syncitem(Request $request)
    {
        $mulaitgl = $request->mulaitgl ?? $this->datenow;
        $sampaitgl = $request->sampaitgl ?? $this->datenow;
        // return date('Y-m-d', strtotime('-1 day'));
        items::truncate();
        // $sampaitgl = $request['sampaitgl'];
        // $sampaitgl = "2024-02-01";
        $util = $sampaitgl . "T23:59";
        $epochsampaitgl = strtotime($util);
        $param = [
            "per_page" => "1000",
            // "since" => $epochmulaitgl,
            "until" => $epochsampaitgl
            // "since" => $mulaitgl,
            // "until" => $sampaitgl
        ];
        $auth = "Bearer " . $this->token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/" . $this->outlet . "/items";
        // $param = null;
        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($apiUrl, $param);
        $jsonData = $response->json();
        $items = $jsonData["data"]["items"];
        $countitemdb = items::all()->count();
        if (count($items) > $countitemdb) {
            for ($i = 0; $i < count($items); $i++) {
                // echo $i . " ";
                $item = [
                    'id' => $items[$i]['id'],
                    'name' => $items[$i]['name'],
                    // 'image' => $items[$i]['image'],
                    'business_id' => $items[$i]['business_id'],
                    'category_id' => $items[$i]['category_id'],
                    'created_at' => $items[$i]['created_at'],
                    'updated_at' => $items[$i]['updated_at'],
                    'outlet_id' => $items[$i]['outlet_id'],
                    'guid' => $items[$i]['guid'],
                    'synchronized_at' => $items[$i]['synchronized_at'],
                    // 'item_variants' => $items[$i]['item_variants'],
                    'category' => $items[$i]['category']['id'],
                    'is_sales_type_price' => $items[$i]['is_sales_type_price'],
                    'condition' => $items[$i]['condition'] ?? null,
                    'is_deleted' => $items[$i]['is_deleted'],
                    'is_recipe' => $items[$i]['is_recipe'],
                    'alert' => $items[$i]['alert'],
                    'background_color' => $items[$i]['background_color'],
                    'description' => $items[$i]['description'],
                    'uniq_id' => $items[$i]['uniq_id'],
                    // 'active_modifiers' => $items[$i]['active_modifiers']
                ];
                items::create($item);
            }
            return response()->json(["msg" => "synchronisasi item berhasil", "item" => $items]);
        } else {
            return;
        }
    }

    public function synccategories(Request $request)
    {
        // return "ok";
        $mulaitgl = $request->mulaitgl ?? $this->datenow;
        $sampaitgl = $request->sampaitgl ?? $this->datenow;
        categories::truncate();
        // $sampaitgl = "2023-02-01";
        $auth = "Bearer " . $this->token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/" . $this->outlet . "/categories";
        $util = $sampaitgl . "T23:59";
        $epochsampaitgl = strtotime($util);
        $param = [
            "per_page" => "1000",
            "until" => $epochsampaitgl
            // "since" => $epochmulaitgl,
            // "since" => $mulaitgl,
            // "until" => $sampaitgl
        ];

        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($apiUrl, $param);
        $jsonData = $response->json();
        $rowss = $jsonData["data"]["category"];
        $countkategoridb = categories::all()->count();
        if (count($rowss) > $countkategoridb) {
            foreach ($rowss as $rows) {
                $row = [
                    'id' => $rows['id'],
                    'created_at' => $rows['created_at'],
                    'updated_at' => $rows['updated_at'],
                    'synchronized_at' => $rows['synchronized_at'],
                    'is_deleted' => $rows['is_deleted'],
                    'name' => $rows['name'],
                    'description' => $rows['description'],
                    'business_id' => $rows['business_id'],
                    'outlet_id' => $rows['outlet_id'],
                    'guid' => $rows['guid'],
                    'uniq_id' => $rows['uniq_id'],
                    'has_business_level_entity' => $rows['has_business_level_entity'],
                    'gofood_sort_index' => $rows['gofood_sort_index']
                ];
                categories::create($row);
            }
            return response()->json(["msg" => "synchronisasi kategori berhasil", 'kategori' => $rowss]);
        } else {
            return;
        }
    }

    public function getitem()
    {
        $items = items::all();
        return response()->json($items);
    }

    public function getcategories()
    {
        $categories = categories::all();
        return response()->json($categories);
    }

    public function getchekouts(Request $request)
    {
        $paramtanggal = $request->tanggalfrweb ?? $this->datenow;
        // $categories = $paramtanggal;
        $categories = DB::select("select * from checkouts where created_at like ?", [$paramtanggal . '%']);
        return response()->json($categories);
    }

    public function getcheoutdisc(Request $request)
    {
        $paramtanggal = $request->tanggalfrweb ?? $this->datenow;
        $data = DB::select("select * from cheoutdisc where created_at like ?", [$paramtanggal . '%']);
        return response()->json($data);
    }

    public function getpayments(Request $request)
    {
        $paramtanggal = $request->tanggalfrweb ?? $this->datenow;
        // $data = $paramtanggal;
        $data = DB::select("select id,payment_no,created_at,updated_at,parent_payment_created_at,total_collected,total_item_price_amount,name,parent_payment_id,payment_type,payment_type_label,customer_id,payment_note,discounts,subtotal,gratuities,taxes,tendered,change,include_gratuity_tax,enable_tax,enable_gratuity,card_type,card_no,transaction_date,transaction_time,collected_by,served_by,synchronized_at,outlet_id,pg_mid,mpos_device_id,transaction_certificate,transaction_status_info,mpos_transaction_date,merchant_id,transaction_reference,transaction_number,order_info,cc_name,pii,guid,uniq_id,invoice_due_date,invoice_no,invoice_deposit_amount,invoice_payment_records,is_refund_breakdown,total_refund,is_refunded,refund_amount,customer_name,customer_phone,customer_email,table_name,total_rounding_amount,order_id from payments where created_at like ?", [$paramtanggal . '%']);
        return response()->json($data);
    }

    public function getpaymentaxes(Request $request)
    {
        $tglpilihan = $request->tanggalfrweb;
        $paytaxes = DB::select("select * from payment_taxes where created_at like ?", [$tglpilihan . "%"]);
        return response()->json($paytaxes);
    }

    public function countdata()
    {
        // $countpayments = payments::count();
        // $countpaytaks = paymentstaxes::count();
        // $countcheckouts = checkouts::count();
        // $countdisccheckouts = cheoutdisc::count();
        // return response()->json([
        //     "countpayments" => $countpayments,
        //     "countpaytaks" => $countpaytaks,
        //     "countcheckouts" => $countcheckouts,
        //     "countdisccheckouts" => $countdisccheckouts,
        // ]);
    }
}
