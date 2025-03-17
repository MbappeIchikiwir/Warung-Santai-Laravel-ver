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
use Illuminate\Support\Facades\Cache;

class SyncdataController extends Controller
{
    private $token;
    private $outlet;
    private $datenow;

    private function deletedata($mulaitgl, $sampaitgl, $from)
    {
        if ($from == 'web') {
            DB::statement('EXEC sp_deletemoka ?,?', [$mulaitgl, $sampaitgl]);
        } else {
            DB::statement('EXEC sp_deletemoka ?,?', [$mulaitgl, $sampaitgl]);
        }
        return;
    }

    public function __construct()
    {
        $this->datenow = date('Y-m-d', strtotime('now'));
        //sae
        // $this->datenow = '';
        // 1002747,
        // 1007854
        $this->token = Cache::get('tokensae') ?? '007c11dc03b3aabf15da77d8af872072ecaaa87797fff5fdea1859f812e8c581';
        $this->outlet = "1002749";
    }

    public function getcodemokasae(Request $request)
    {
        Cache::forget('tokensae');
        Cache::forget('refreshtokensae');
        $code = $request->code;
        $apiUrl = "https://api.mokapos.com/oauth/token";
        $data = [
            "client_id"=> "6b08ae54613aec3068fa17d17b57430253bcb9d615f67b30bde69973814756e8",
    "client_secret"=> "eeccd64318c2b1f7ba3e83b547bb2b8a4ed71dd4ce3096080da353334ed16cd4",
            "code" => $code,
            "grant_type" => "authorization_code",
            "redirect_uri" => "https://saecoffeemoka.siapsoft.com/getcodemokasae"
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($apiUrl, $data);
        $jsondata = $response->json();
        Cache::forever('tokensae', $jsondata["access_token"]);
        Cache::forever('refreshtokensae', $jsondata["refresh_token"]);
        return "token soto berhasil disimpan";
    }


    public function getrefreshtokenmokasae()
    {
        $apiUrl = "https://api.mokapos.com/oauth/token";
        $data = [
            "client_id"=> "6b08ae54613aec3068fa17d17b57430253bcb9d615f67b30bde69973814756e8",
            "client_secret"=> "eeccd64318c2b1f7ba3e83b547bb2b8a4ed71dd4ce3096080da353334ed16cd4",
            "refresh_token" => Cache::get("refreshtokensae") ?? "0a1c376738ad08bd9b9af36fc80407b65df4345bc41339fa328d080905280a88",
            "grant_type" => "refresh_token",
        ];
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($apiUrl, $data);
        $jsondata = $response->json();
        Cache::forever('tokensae', $jsondata["access_token"]);
        Cache::forever('refreshtokensae', $jsondata["refresh_token"]);
        $msg = 'token sae berhasil diperbarui';
        TelegramHelper::sendMessage($msg);
        return $msg;
    }

    public function getGMT($date){
        $initialTimezone = 'Asia/Jakarta'; // Zona waktu awal
        $localDate = Carbon::parse($date, $initialTimezone);
        $gmtDate = $localDate->setTimezone('GMT');
        return $gmtDate->toDateTimeString();
    }

    public function syncpayments(Request $request)
    {
        // return response()->json($request->all());
        $mulaitgl = $request->mulaitanggal ?? $this->datenow;
        $sampaitgl = $request->sampaitanggal ?? $this->datenow;
        $from = $request->from;
        $since = $mulaitgl . "T01:00";
        $util = $sampaitgl . "T23:59";
        $sincegmt = $this->getGMT($since);
        $utilgmt = $this->getGMT($util);

        $epochmulaitgl = strtotime($sincegmt);
        $epochsampaitgl = strtotime($utilgmt);
        $auth = "Bearer " . $this->token;
        self::deletedata($mulaitgl, $sampaitgl, $from);
        $apiUrl = "https://api.mokapos.com/v3/outlets/".$this->outlet."/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=".$this->outlet."&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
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
            $newJson = json_encode($allpayments);
            
            try {
                // $submit = true;
                $submit = DB::statement('EXEC sp_simpanjasondata ?,?,?', [$newJson, $epochmulaitgl, $epochsampaitgl]);
                if ($submit) {
                    // $statuss = $submit[0]->status;
                    array_push($hasil, "sukses");
                }
            } catch (\Illuminate\Database\QueryException $ex) {
                array_push($hasil, $ex->getMessage());
            }
            $nexturl = $resjson['data']['next_url'];
        } while (strlen($nexturl) > 0);
        DB::statement('SET NOCOUNT ON;exec sp_insertoitemsdetail_New_tanggal ?,?', [$mulaitgl, $sampaitgl]);
        if ($from == 'web') {
            return response()->json(
                [
                    "hasil" => $hasil,
                    "dataapi" => $datapay
                ]
            );
        } else {
            // TelegramHelper::sendMessage("data payments " . $since . " - " . $util . " berhasil dimasukkan");
            return response()->json(
                [
                    "msg" => "data payments " . $since . " - " . $util . " berhasil dimasukkan"
                ]
            );
        }
    }

    public function syncitem(Request $request)
    {
        $mulaitgl = $request->mulaitgl ?? $this->datenow;
        $sampaitgl = $request->sampaitgl ?? $this->datenow;
        $from =  $request->from;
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
            DB::statement('SET NOCOUNT ON;exec sp_insertMenuMoka');
            return response()->json(["msg" => "synchronisasi item berhasil", "item" => $items]);
        } else {
            return;
        }
    }

    public function synccategories(Request $request)
    {
        // return response()->json($params['sampaitgl']);
        $input = $request->all();
        $params = $input['params'];
        $mulaitgl = $params['mulaitgl'] ?? $this->datenow;
        $sampaitgl = $params['sampaitgl'] ?? $this->datenow;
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
