<?php

namespace App\Http\Controllers;

use App\Helpers\TelegramHelper;
use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\payments;
use App\Models\checkouts;
use App\Models\cheoutdisc;
use App\Models\paymentstaxes;
use App\Models\items;
use App\Models\categories;
use App\Jobs\syncpaymentsmoka;

class SyncdataController extends Controller
{

    private $token;


    public function __construct()
    {
        $this->token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
    }


    // item 
    public function getitem()
    {
        $items = items::all();
        return response()->json($items);
    }

    public function syncitem(Request $request)
    {
        $util = $request->sampaitgl . "T23:59";
        $epochsampaitgl = strtotime($util);
        $param = [
            "per_page" => "1000",
            "until" => $epochsampaitgl
        ];
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $this->token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/items";
        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($apiUrl, $param);
        $jsonData = $response->json();
        $items = $jsonData["data"]["items"];
        items::truncate();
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
    }


    //kategori
    public function getkateg()
    {
        $kategs = categories::all();
        return response()->json($kategs);
    }

    public function synccategories(Request $request)
    {

        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $this->token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/categories";
        $util = $request->sampaitgl . "T23:59";
        $epochsampaitgl = strtotime($util);
        $param = [
            "per_page" => "1000",
            "until" => $epochsampaitgl
        ];

        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($apiUrl, $param);
        $jsonData = $response->json();
        $rowss = $jsonData["data"]["category"];
        categories::truncate();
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
        return response()->json(["msg" => "synchronisasi kategori berhasil", "kategori" => $rowss]);
    }



    //payments 
    private function deletedata($mulaitgl, $sampaitgl)
    {
        DB::delete('delete from payments where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payment_taxes where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from checkouts where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from cheoutdisc where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payments_refunds where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from checkoutspayrfnd where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from payment_taxespayrfnd where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        DB::delete('delete from loyaltypayrfnd where created_at >= ? AND created_at >= ?', [$mulaitgl, $sampaitgl]);
        return;
    }

    public function importdat(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $since = $request->mulaitgl . "T00:00";
        $util = $request->sampaitgl . "T23:59";
        $utill = $request->sampaitgl . "T00:00";
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($util);
        $epochsampaiitgl = strtotime($utill);
        self::deletedata($mulaitgl, $sampaitgl);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $this->token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
        $datapaymentapi = [];
        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($nexturl);
            $resjson = $response->json();
            $allpayments = $resjson['data']['payments'];
            $newJson = json_encode($allpayments);
            $hasil = [];
            // DB::beginTransaction();
            try {
                $submit = DB::select('EXEC sp_simpanjasondata    ?, ?, ?', array($newJson, $epochmulaitgl, $epochsampaitgl));
                if (count($submit) > 0) {
                    // $id_order = $submit[0]->id_order;
                    $item_count = $submit[0]->item_count;
                    // DB::commit();
                    $hasil[0] = "data berhasil diambil sebesar " . $item_count;
                    // return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
                }
                // return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
            } catch (\Illuminate\Database\QueryException $ex) {
                // DB::rollback();
                $hasil[1] = $ex->getMessage();
                // return response()->json(['message' => $ex->getMessage()], 500);
            }
            array_push($datapaymentapi, $allpayments);
            $nexturl = $resjson['data']['next_url'];
        } while (strlen($nexturl) > 0);

        $submitt = DB::statement('EXEC sp_InsertToItemsDetail_New ?', array($mulaitgl));
        if ($submitt) {
            $msg = "proses " . $mulaitgl . " InsertToItemsDetail berhasil";
            TelegramHelper::sendMessage($msg);
        }

        return response()->json(
            [
                "hasil" => $hasil,
                "dataapi" => $datapaymentapi
            ]
        );
    }
}
