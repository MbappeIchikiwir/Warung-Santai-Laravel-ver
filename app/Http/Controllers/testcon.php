<?php

namespace App\Http\Controllers;

use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\payments;
use App\Models\checkouts;
use App\Models\cheoutdisc;
use App\Models\paymentstaxes;
use App\Models\items;
use App\Models\categories;
use App\Jobs\syncpaymentsmoka;
use App\Helpers\TelegramHelper;
use App\Jobs\genpemakaian;




class testcon extends Controller
{

    public function init()
    {
        return response()->json([
            'message' => 'API Init berhasil dipanggil!',
            'status' => true
        ]);
    }

    public function index(Request $request)
    {

        $aksi = $request->query('aksi');
        switch ($aksi) {
            case 'routecache':
                \Illuminate\Support\Facades\Artisan::call('route:cache');
                $rl = \Illuminate\Support\Facades\Artisan::output();
                dd($rl);
                break;
            case 'routelist':
                \Illuminate\Support\Facades\Artisan::call('route:list');
                $rl = \Illuminate\Support\Facades\Artisan::output();
                dd($rl);
                break;
            case 'configcache':
                \Illuminate\Support\Facades\Artisan::call('config:cache');
                $rl = \Illuminate\Support\Facades\Artisan::output();
                dd($rl);
                break;
            case 'configclear':
                \Illuminate\Support\Facades\Artisan::call('config:clear');
                $rl = \Illuminate\Support\Facades\Artisan::output();
                dd($rl);
                break;
            case 'cacheclear':
                \Illuminate\Support\Facades\Artisan::call('cache:clear');
                $rl = \Illuminate\Support\Facades\Artisan::output();
                dd($rl);
                break;
            case 'genpemakaian':
                genpemakaian::dispatch();
                dd("proses berjalan");
                break;
            case 'tampildatausers':
                $query = DB::select("select * from users");
                dd($query);
                break;
            default:
                try {
                    $dbconnect = DB::connection()->getPDO();
                    $dbname = DB::connection()->getDatabaseName();
                    $msg = "Connected successfully to the database. Database name is :" . $dbname;
                    echo $msg;
                    TelegramHelper::sendMessage($msg);
                } catch (Error) {
                    $msger = "Error in connecting to the database";
                    echo $msger;
                    TelegramHelper::sendMessage($msger);
                }
                break;
        }
        // dd($request->query('aksi'));
        // $countitemdb = items::all()->count();
        // $countitemdb = categories::all()->count();
        // return $countitemdb;
        // $param = [];
        // $syncdata = new SyncdataController;
        // $syncdata->syncitem($request);

    }

    public function cari(Request $request)
    {
        ini_set('max_execution_time', 600);
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        // $input = $request->all();
        // $mulaitgl = $input["mulaitgl"];
        // $sampaitgl = $input["sampaitgl"];
        $since = $request->mulaitgl . "T00:00";
        $util = $request->sampaitgl . "T23:59";
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($util);

        // $epochmulaitgl = 1693530000;
        // $epochsampaitgl = 1693612620;

        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions";
        $param = [
            // "per_page" => "100",
            "since" => $epochmulaitgl,
            "until" => $epochsampaitgl
        ];
        $allPayments = [];

        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($apiUrl, $param);
            $jsonData = $response->json();
            // var_dump($jsonData);
            $allPayments = array_merge($allPayments, $jsonData['data']['payments']);
            if ($jsonData['data']['next_url'] == "") {
                break; // Keluar dari loop jika next_url kosong
            } else {
                $apiUrl = $jsonData['data']['next_url']; // Ubah APIURL lama menjadi api baru
                $param = null;
            }
        } while (true);

        echo count($allPayments);

        // return response()->json($allPayments);
    }

    public function testing(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;

        return $mulaitgl;
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions";
        // $param = [
        //     // "per_page" => "100",
        //     "since" => $epochmulaitgl,
        //     "until" => $epochsampaitgl
        // ];
    }

    private function getData($url, $since, $until)
    {
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;

        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($url);
        $jsonData = $response->json();
        $nexturl = ($jsonData['data']['next_url']) ?? '';

        // $hasil = [0, '', ''];
        $hasil = [];
        $newJson = json_encode($jsonData['data']['payments']);
        $command = "EXEC sp_simpanjasondata '" . $newJson . "','" . $since . "','" . $until . "'";
        $hasil[3] = $command;
        DB::beginTransaction();
        try {
            $submit = DB::select(DB::Raw($command));
            if (count($submit) > 0) {
                $id_order = $submit[0]->id_order;
                $item_count = $submit[0]->item_count;
                DB::commit();
                $hasil[0] = [$item_count];
            }
        } catch (\Illuminate\Database\QueryException $ex) {
            DB::rollback();
            $hasil[2] = $ex->getMessage();
        }
        $hasil[1] = $nexturl;
        return $hasil;
    }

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

    public function countdata()
    {
        $countpayments = payments::count();
        $countpaytaks = paymentstaxes::count();
        $countcheckouts = checkouts::count();
        $countdisccheckouts = cheoutdisc::count();
        return response()->json([
            "countpayments" => $countpayments,
            "countpaytaks" => $countpaytaks,
            "countcheckouts" => $countcheckouts,
            "countdisccheckouts" => $countdisccheckouts,
        ]);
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
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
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
                "dataapi" => $newJson
            ]
        );
    }

    public function coba()
    {
        $epochmulaitgl = "1701475200";
        $epochsampaitgl = "1701561540";
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page=200&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $epochmulaitgl . "&until=" . $epochsampaitgl;
        $nexturl = $apiUrl;
        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($nexturl);
            $resjson = $response->json();
            $allpayments = $resjson['data']['payments'];
            $newJson = json_encode($allpayments);
            echo $newJson;
            $hasil = [];
            // DB::beginTransaction();
            // try {
            //     $submit = DB::select('EXEC sp_simpanjasondata    ?, ?, ?', array($newJson, $epochmulaitgl, $epochsampaitgl));
            //     if (count($submit) > 0) {
            //         // $id_order = $submit[0]->id_order;
            //         $item_count = $submit[0]->item_count;
            //         DB::commit();
            //         $hasil[0] = "data berhasil diambil sebesar " . $item_count;
            //         // return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
            //     }
            //     // return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
            // } catch (\Illuminate\Database\QueryException $ex) {
            //     DB::rollback();
            //     $hasil[1] = $ex->getMessage();
            //     // return response()->json(['message' => $ex->getMessage()], 500);
            // }
            $nexturl = $resjson['data']['next_url'];
        } while (strlen($nexturl) > 0);
        // dd(DB::Table('checkouts')->whereDate('created_at', '2023-11-01')->get());
        // TelegramHelper::sendMessage("hai");
    }

    public function importdtt(Request $request)
    {
        // ini_set('max_execution_time', 600);
        $allPaymentsss = [];
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $since = $request->mulaitgl . "T00:00";
        $util = $request->sampaitgl . "T23:59";
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($util);
        self::deletedata($mulaitgl, $sampaitgl);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $mulaitgl . "&until=" . $sampaitgl;
        $nexturl = $apiUrl;
        // echo $mulaitgl . "<br/>" . $sampaitgl . "<br/>";
        // echo $since . "<br/>";
        // $input = $request->all();
        // $mulaitgl = $input["mulaitgl"];
        // $sampaitgl = $input["sampaitgl"];
        // echo $epochmulaitgl . "<br/>" . $epochsampaitgl;
        // $epochmulaitgl = 1693530000;
        // $epochsampaitgl = 1693612620;

        //return $since;
        // $param = [
        //     // "per_page" => "100",
        //     // "since" => $epochmulaitgl,
        //     // "until" => $epochsampaitgl
        //     "since" => $mulaitgl,
        //     "until" => $sampaitgl
        // ];
        // $nexturl = $apiUrl;
        $jmldata = 0;
        do {
            //echo $nexturl . '<br>';
            // $hasil = self::getData($nexturl, $mulaitgl, $sampaitgl);
            // $nexturl = $hasil[1];
            // $jmldata = $hasil[0];
            //$errormsg = $hasil[1];
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($nexturl);
            $resjson = $response->json();
            $allpayments = $resjson['data']['payments'];
            $newJson = json_encode($allpayments);
            // $command = "EXEC sp_simpanjasondata '" . $newJson . "','" . $mulaitgl . "','" . $sampaitgl . "'";
            // $con->select($command);
            DB::beginTransaction();
            try {
                $submit = DB::select('EXEC sp_simpanjasondata    ?, ?, ?', array($newJson, $mulaitgl, $sampaitgl));
                if (count($submit) > 0) {
                    $id_order = $submit[0]->id_order;
                    $item_count = $submit[0]->item_count;
                    DB::commit();
                    // return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
                }
                // return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
            } catch (\Illuminate\Database\QueryException $ex) {
                DB::rollback();
                // return response()->json(['message' => $ex->getMessage()], 500);
            }

            $nexturl = $resjson['data']['next_url'];
            // foreach ($allpayments as $payment) {
            //     $paymentss = [
            //         'id' => $payment["id"],
            //         'payment_no' => $payment["payment_no"],
            //         'created_at' => $payment["created_at"],
            //         'updated_at' => $payment["updated_at"],
            //         'parent_payment_created_at' => $payment["parent_payment_created_at"],
            //         'total_collected' => $payment["total_collected"],
            //         'total_item_price_amount' => $payment["total_item_price_amount"],
            //         'name' => $payment["name"],
            //         'parent_payment_id' => $payment["parent_payment_id"],
            //         'payment_type' => $payment["payment_type"],
            //         'payment_type_label' => $payment["payment_type_label"],
            //         'customer_id' => $payment["customer_id"],
            //         'payment_note' => $payment["payment_note"],
            //         'discounts' => $payment["discounts"],
            //         'subtotal' => $payment["subtotal"],
            //         'gratuities' => $payment["gratuities"],
            //         'taxes' => $payment["taxes"],
            //         'tendered' => $payment["tendered"],
            //         'change' => $payment["change"],
            //         'include_gratuity_tax' => $payment["include_gratuity_tax"],
            //         'enable_tax' => $payment["enable_tax"],
            //         'enable_gratuity' => $payment["enable_gratuity"],
            //         'card_type' => $payment["card_type"],
            //         'card_no' => $payment["card_no"],
            //         'transaction_date' => $payment["transaction_date"],
            //         'transaction_time' => $payment["transaction_time"],
            //         'collected_by' => $payment["collected_by"],
            //         'served_by' => $payment["served_by"],
            //         'synchronized_at' => $payment["synchronized_at"],
            //         'outlet_id' => $payment["outlet_id"],
            //         'pg_mid' => $payment["pg_mid"],
            //         'mpos_device_id' => $payment["mpos_device_id"],
            //         'transaction_certificate' => $payment["transaction_certificate"],
            //         'transaction_status_info' => $payment["transaction_status_info"],
            //         'mpos_transaction_date' => $payment["mpos_transaction_date"],
            //         'merchant_id' => $payment["merchant_id"],
            //         'transaction_reference' => $payment["transaction_reference"],
            //         'transaction_number' => $payment["transaction_number"],
            //         'order_info' => $payment["order_info"],
            //         'cc_name' => $payment["cc_name"],
            //         'pii' => $payment["pii"],
            //         'guid' => $payment["guid"],
            //         'uniq_id' => $payment["uniq_id"],
            //         'invoice_due_date' => $payment["invoice_due_date"],
            //         'invoice_no' => $payment["invoice_no"],
            //         'invoice_deposit_amount' => $payment["invoice_deposit_amount"],
            //         'invoice_payment_records' => $payment["invoice_payment_records"],
            //         //  'payment_discounts'=> $payment["payment_discounts"],
            //         //  'payment_taxes'=> $payment["payment_taxes"],
            //         //  'payments_gratuities'=> $payment["payments_gratuities"],
            //         //  'checkouts'=> $payment["checkouts"],
            //         //  'payment_refunds'=> $payment["payment_refunds"],
            //         'is_refund_breakdown' => $payment["is_refund_breakdown"],
            //         'total_refund' => $payment["total_refund"],
            //         'is_refunded' => $payment["is_refunded"],
            //         'refund_amount' => $payment["refund_amount"],
            //         'customer_name' => $payment["customer_name"],
            //         'customer_phone' => $payment["customer_phone"],
            //         'customer_email' => $payment["customer_email"],
            //         'table_name' => $payment["table_name"],
            //         'total_rounding_amount' => $payment["total_rounding_amount"],
            //         'order_id' => $payment["order_id"],
            //         'since' => $mulaitgl,
            //         'until' => $sampaitgl
            //     ];
            //     payments::create($paymentss);
            //     $paytax = $payment["payment_taxes"];
            //     foreach ($paytax as $ptax) {
            //         $arrptax = [
            //             'created_at' => $ptax["created_at"],
            //             'updated_at' => $ptax["updated_at"],
            //             'amount' => $ptax["amount"],
            //             'tax_id' => $ptax["tax_id"],
            //             'payment_id' => $ptax["payment_id"],
            //             'payment_uuid' => $ptax["payment_uuid"],
            //             'id' => $ptax["id"],
            //             'uuid' => $ptax["uuid"],
            //             'taxable_amount' => $ptax["taxable_amount"],
            //             'total' => $ptax["total"],
            //             'name' => $ptax["name"],
            //             'since' => $mulaitgl,
            //             'until' => $sampaitgl
            //         ];
            //         paymentstaxes::create($arrptax);
            //     }
            //     $cekouts = $payment["checkouts"];
            //     foreach ($cekouts as $cekout) {
            //         $checkouts = [
            //             'created_at' => $cekout['created_at'],
            //             'updated_at' => $cekout['updated_at'],
            //             'item_discount' => $cekout['item_discount'],
            //             'parent_checkout_id' => $cekout['parent_checkout_id'],
            //             'parent_checkout_uuid' => $cekout['parent_checkout_uuid'],
            //             'id' => $cekout['id'],
            //             'uuid' => $cekout['uuid'],
            //             'gross_sales' => $cekout['gross_sales'],
            //             'item_name' => $cekout['item_name'],
            //             'refunded_quantity' => $cekout['refunded_quantity'],
            //             'item_id' => $cekout['item_id'],
            //             'sales_type_name' => $cekout['sales_type_name'],
            //             'tax_amount' => $cekout['tax_amount'],
            //             'item_variant_name' => $cekout['item_variant_name'],
            //             'is_deleted' => $cekout['is_deleted'],
            //             'track_stock' => $cekout['track_stock'],
            //             'payment_id' => $cekout['payment_id'],
            //             'payment_uuid' => $cekout['payment_uuid'],
            //             'is_program_item' => $cekout['is_program_item'],
            //             'sales_type_id' => $cekout['sales_type_id'],
            //             'item_variant_id' => $cekout['item_variant_id'],
            //             'item_price_library' => $cekout['item_price_library'],
            //             'category_name' => $cekout['category_name'],
            //             'position' => $cekout['position'],
            //             'net_sales' => $cekout['net_sales'],
            //             'cogs' => $cekout['cogs'],
            //             'sku' => $cekout['sku'],
            //             'is_recipe' => $cekout['is_recipe'],
            //             'redeem_amount' => $cekout['redeem_amount'],
            //             'quantity' => $cekout['quantity'],
            //             'price' => $cekout['price'],
            //             'item_price_discount' => $cekout['item_price_discount'],
            //             'item_price_discount_gratuity' => $cekout['item_price_discount_gratuity'],
            //             'custom_amount' => $cekout['custom_amount'],
            //             'business_id' => $cekout['business_id'],
            //             'item_price' => $cekout['item_price'],
            //             'total_price' => $cekout['total_price'],
            //             'outlet_id' => $cekout['outlet_id'],
            //             // 'item_image' => $cekout['item_image'],
            //             'category_id' => $cekout['category_id'],
            //             'item_price_quantity' => $cekout['item_price_quantity'],
            //             'discount_amount' => $cekout['discount_amount'],
            //             'gratuity_amount' => $cekout['gratuity_amount'],
            //             'note' => $cekout['note'],
            //             // 'gratuities' => $cekout['gratuities'],
            //             // 'discounts' => $cekout['discounts'],
            //             // 'modifiers' => $cekout['modifiers'],
            //             'bundle_id' => $cekout['bundle_id'],
            //             'item_type' => $cekout['item_type'],
            //             'since' => $mulaitgl,
            //             'until' => $sampaitgl
            //         ];
            //         checkouts::create($checkouts);
            //         $cekoutsdisc = $cekout["discounts"];
            //         $payid = $cekout["payment_id"];
            //         $payuuid = $cekout["payment_uuid"];
            //         $cekoutuuid = $cekout["uuid"];
            //         foreach ($cekoutsdisc as $ceoutdisc) {
            //             $disc = [
            //                 'discount_id' => $ceoutdisc['discount_id'],
            //                 'discount_type' => $ceoutdisc['discount_type'],
            //                 'discount_name' => $ceoutdisc['discount_name'],
            //                 'discount_percentage' => $ceoutdisc['discount_percentage'],
            //                 'discount_cash' => $ceoutdisc['discount_cash'],
            //                 'discount_amount' => $ceoutdisc['discount_amount'],
            //                 'payment_id' => $payid,
            //                 'payment_uuid' => $payuuid,
            //                 'checkouts_uuid' => $cekoutuuid,
            //                 'since' => $mulaitgl,
            //                 'until' => $sampaitgl
            //             ];
            //             cheoutdisc::create($disc);
            //         }
            //     }
            // }
            // echo $hasil[1] . "<br/>";
        } while (strlen($nexturl) > 0);
        // return $jmldata;
        return "berhasil import";

        // var_dump($jsonData);
        // do {
        //     $response = Http::withHeaders([
        //         'content-type' => "application/json",
        //         'Authorization' => $auth
        //     ])->get($nexturl, $param);
        //     $jsonData = $response->json();
        //     $nexturl = ($jsonData['data']['next_url']) ?? '';
        //     // $nexturl = $jsonData['data']['next_url'];
        //     //     // echo $nexturl;
        //     $param = null;

        //     $newJson = json_encode($jsonData['data']['payments']);
        //     $command = "EXEC sp_simpanjasondata '" . $newJson . "'";
        //     DB::beginTransaction();
        //     try {
        //         $submit = DB::select(DB::Raw($command));
        //         if (count($submit) > 0) {
        //             $id_order = $submit[0]->id_order;
        //             $item_count = $submit[0]->item_count;
        //             DB::commit();
        //             return response()->json(['message' => 'OK', 'id_order' => $id_order, 'item_count' => $item_count], 200);
        //         }
        //         return response()->json(['message' => 'Tidak ada data tersimpan'], 400);
        //     } catch (\Illuminate\Database\QueryException $ex) {
        //         DB::rollback();
        //         return response()->json(['message' => $ex->getMessage()], 500);
        //     }
        //     //     echo $a++;
        //     //     // echo $a;
        //     //     echo $nexturl . '<br>';
        //     //     // $a++;
        // } while (strlen($nexturl) > 0);
        // } while ($a < 2);
        // return 'SELESAI';



        //kodingan pak henri
        // $nexturl = $apiUrl;
        // do {
        //     $response = Http::withHeaders([
        //         'content-type' => "application/json",
        //         'Authorization' => $auth
        //     ])->get($nexturl, $param);
        //     $jsonData = $response->json();
        //     // $allPayments = array_merge($allPayments, $jsonData['data']['payments']);
        //     // var_dump($jsonData);
        //     // echo json_encode($jsonData);
        //     $nexturl = $jsonData['data']['next_url'];
        //     $selesai = true;
        //     $param = [];  // dikosonkan setelah pertama
        //     if ($nexturl != null && strlen($nexturl) > 0) {
        //         $selesai = false;
        //     }
        // } while ($selesai == false);

        // echo count($allPayments);

        // var_dump($allPayments);

        // echo count($allPaymentsss);
        // var_dump($allPaymentsss);

        // return response()->json(["msg" => "berhasil import"]);
    }

    public function importdt(Request $request)
    {
        payments::truncate();
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $alldata = [];

        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=" . $mulaitgl . "&until=" . $sampaitgl;

        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($apiUrl);
            $jsonData = $response->json();
            $allpayments = $jsonData['data']['payments'];
            foreach ($allpayments as $payment) {
                $paymentss = [
                    'id' => $payment["id"],
                    'payment_no' => $payment["payment_no"],
                    'created_at' => $payment["created_at"],
                    'updated_at' => $payment["updated_at"],
                    'parent_payment_created_at' => $payment["parent_payment_created_at"],
                    'total_collected' => $payment["total_collected"],
                    'total_item_price_amount' => $payment["total_item_price_amount"],
                    'name' => $payment["name"],
                    'parent_payment_id' => $payment["parent_payment_id"],
                    'payment_type' => $payment["payment_type"],
                    'payment_type_label' => $payment["payment_type_label"],
                    'customer_id' => $payment["customer_id"],
                    'payment_note' => $payment["payment_note"],
                    'discounts' => $payment["discounts"],
                    'subtotal' => $payment["subtotal"],
                    'gratuities' => $payment["gratuities"],
                    'taxes' => $payment["taxes"],
                    'tendered' => $payment["tendered"],
                    'change' => $payment["change"],
                    'include_gratuity_tax' => $payment["include_gratuity_tax"],
                    'enable_tax' => $payment["enable_tax"],
                    'enable_gratuity' => $payment["enable_gratuity"],
                    'card_type' => $payment["card_type"],
                    'card_no' => $payment["card_no"],
                    'transaction_date' => $payment["transaction_date"],
                    'transaction_time' => $payment["transaction_time"],
                    'collected_by' => $payment["collected_by"],
                    'served_by' => $payment["served_by"],
                    'synchronized_at' => $payment["synchronized_at"],
                    'outlet_id' => $payment["outlet_id"],
                    'pg_mid' => $payment["pg_mid"],
                    'mpos_device_id' => $payment["mpos_device_id"],
                    'transaction_certificate' => $payment["transaction_certificate"],
                    'transaction_status_info' => $payment["transaction_status_info"],
                    'mpos_transaction_date' => $payment["mpos_transaction_date"],
                    'merchant_id' => $payment["merchant_id"],
                    'transaction_reference' => $payment["transaction_reference"],
                    'transaction_number' => $payment["transaction_number"],
                    'order_info' => $payment["order_info"],
                    'cc_name' => $payment["cc_name"],
                    'pii' => $payment["pii"],
                    'guid' => $payment["guid"],
                    'uniq_id' => $payment["uniq_id"],
                    'invoice_due_date' => $payment["invoice_due_date"],
                    'invoice_no' => $payment["invoice_no"],
                    'invoice_deposit_amount' => $payment["invoice_deposit_amount"],
                    'invoice_payment_records' => $payment["invoice_payment_records"],
                    //  'payment_discounts'=> $payment["payment_discounts"],
                    //  'payment_taxes'=> $payment["payment_taxes"],
                    //  'payments_gratuities'=> $payment["payments_gratuities"],
                    //  'checkouts'=> $payment["checkouts"],
                    //  'payment_refunds'=> $payment["payment_refunds"],
                    'is_refund_breakdown' => $payment["is_refund_breakdown"],
                    'total_refund' => $payment["total_refund"],
                    'is_refunded' => $payment["is_refunded"],
                    'refund_amount' => $payment["refund_amount"],
                    'customer_name' => $payment["customer_name"],
                    'customer_phone' => $payment["customer_phone"],
                    'customer_email' => $payment["customer_email"],
                    'table_name' => $payment["table_name"],
                    'total_rounding_amount' => $payment["total_rounding_amount"],
                    'order_id' => $payment["order_id"]
                ];
                payments::create($paymentss);

                $paytax = $payment["payment_taxes"];
                foreach ($paytax as $ptax) {
                    $arrptax = [
                        'created_at' => $ptax["created_at"],
                        'updated_at' => $ptax["updated_at"],
                        'amount' => $ptax["amount"],
                        'tax_id' => $ptax["tax_id"],
                        'payment_id' => $ptax["payment_id"],
                        'payment_uuid' => $ptax["payment_uuid"],
                        'id' => $ptax["id"],
                        'uuid' => $ptax["uuid"],
                        'taxable_amount' => $ptax["taxable_amount"],
                        'total' => $ptax["total"],
                        'name' => $ptax["name"]
                    ];
                    paymentstaxes::create($arrptax);
                }

                $cekouts = $payment["checkouts"];
                foreach ($cekouts as $cekout) {
                    $checkouts = [
                        'created_at' => $cekout['created_at'],
                        'updated_at' => $cekout['updated_at'],
                        'item_discount' => $cekout['item_discount'],
                        'parent_checkout_id' => $cekout['parent_checkout_id'],
                        'parent_checkout_uuid' => $cekout['parent_checkout_uuid'],
                        'id' => $cekout['id'],
                        'uuid' => $cekout['uuid'],
                        'gross_sales' => $cekout['gross_sales'],
                        'item_name' => $cekout['item_name'],
                        'refunded_quantity' => $cekout['refunded_quantity'],
                        'item_id' => $cekout['item_id'],
                        'sales_type_name' => $cekout['sales_type_name'],
                        'tax_amount' => $cekout['tax_amount'],
                        'item_variant_name' => $cekout['item_variant_name'],
                        'is_deleted' => $cekout['is_deleted'],
                        'track_stock' => $cekout['track_stock'],
                        'payment_id' => $cekout['payment_id'],
                        'payment_uuid' => $cekout['payment_uuid'],
                        'is_program_item' => $cekout['is_program_item'],
                        'sales_type_id' => $cekout['sales_type_id'],
                        'item_variant_id' => $cekout['item_variant_id'],
                        'item_price_library' => $cekout['item_price_library'],
                        'category_name' => $cekout['category_name'],
                        'position' => $cekout['position'],
                        'net_sales' => $cekout['net_sales'],
                        'cogs' => $cekout['cogs'],
                        'sku' => $cekout['sku'],
                        'is_recipe' => $cekout['is_recipe'],
                        'redeem_amount' => $cekout['redeem_amount'],
                        'quantity' => $cekout['quantity'],
                        'price' => $cekout['price'],
                        'item_price_discount' => $cekout['item_price_discount'],
                        'item_price_discount_gratuity' => $cekout['item_price_discount_gratuity'],
                        'custom_amount' => $cekout['custom_amount'],
                        'business_id' => $cekout['business_id'],
                        'item_price' => $cekout['item_price'],
                        'total_price' => $cekout['total_price'],
                        'outlet_id' => $cekout['outlet_id'],
                        // 'item_image' => $cekout['item_image'],
                        'category_id' => $cekout['category_id'],
                        'item_price_quantity' => $cekout['item_price_quantity'],
                        'discount_amount' => $cekout['discount_amount'],
                        'gratuity_amount' => $cekout['gratuity_amount'],
                        'note' => $cekout['note'],
                        // 'gratuities' => $cekout['gratuities'],
                        // 'discounts' => $cekout['discounts'],
                        // 'modifiers' => $cekout['modifiers'],
                        'bundle_id' => $cekout['bundle_id'],
                        'item_type' => $cekout['item_type']
                    ];

                    checkouts::create($checkouts);
                    $cekoutsdisc = $cekout["discounts"];
                    $payid = $cekout["payment_id"];
                    $payuuid = $cekout["payment_uuid"];
                    $cekoutuuid = $cekout["uuid"];
                    foreach ($cekoutsdisc as $ceoutdisc) {
                        $disc = [
                            'discount_id' => $ceoutdisc['discount_id'],
                            'discount_type' => $ceoutdisc['discount_type'],
                            'discount_name' => $ceoutdisc['discount_name'],
                            'discount_percentage' => $ceoutdisc['discount_percentage'],
                            'discount_cash' => $ceoutdisc['discount_cash'],
                            'discount_amount' => $ceoutdisc['discount_amount'],
                            'payment_id' => $payid,
                            'payment_uuid' => $payuuid,
                            'checkouts_uuid' => $cekoutuuid
                        ];
                        cheoutdisc::create($disc);
                    }
                }
            }
            // array_push($alldata, $jsonData);




            if ($jsonData['data']['next_url'] == "") {
                break; // Keluar dari loop jika next_url kosong
            } else {
                $apiUrl = $jsonData['data']['next_url']; // Ubah APIURL lama menjadi api baru
            }
        } while (true);
        // var_dump($alldata);




        // $allPayments = $request->all();
        // paymentstaxes::truncate();
        // checkouts::truncate();
        // cheoutdisc::truncate();
        // return response()->json($allPayments);

        // memasukkan semua data payments kedalam tabel
        // for ($i = 0; $i < count($allPayments); $i++) {
        //     $paymentss = [
        //         'id' => $allPayments[$i]["id"],
        //         'payment_no' => $allPayments[$i]["payment_no"],
        //         'created_at' => $allPayments[$i]["created_at"],
        //         'updated_at' => $allPayments[$i]["updated_at"],
        //         'parent_payment_created_at' => $allPayments[$i]["parent_payment_created_at"],
        //         'total_collected' => $allPayments[$i]["total_collected"],
        //         'total_item_price_amount' => $allPayments[$i]["total_item_price_amount"],
        //         'name' => $allPayments[$i]["name"],
        //         'parent_payment_id' => $allPayments[$i]["parent_payment_id"],
        //         'payment_type' => $allPayments[$i]["payment_type"],
        //         'payment_type_label' => $allPayments[$i]["payment_type_label"],
        //         'customer_id' => $allPayments[$i]["customer_id"],
        //         'payment_note' => $allPayments[$i]["payment_note"],
        //         'discounts' => $allPayments[$i]["discounts"],
        //         'subtotal' => $allPayments[$i]["subtotal"],
        //         'gratuities' => $allPayments[$i]["gratuities"],
        //         'taxes' => $allPayments[$i]["taxes"],
        //         'tendered' => $allPayments[$i]["tendered"],
        //         'change' => $allPayments[$i]["change"],
        //         'include_gratuity_tax' => $allPayments[$i]["include_gratuity_tax"],
        //         'enable_tax' => $allPayments[$i]["enable_tax"],
        //         'enable_gratuity' => $allPayments[$i]["enable_gratuity"],
        //         'card_type' => $allPayments[$i]["card_type"],
        //         'card_no' => $allPayments[$i]["card_no"],
        //         'transaction_date' => $allPayments[$i]["transaction_date"],
        //         'transaction_time' => $allPayments[$i]["transaction_time"],
        //         'collected_by' => $allPayments[$i]["collected_by"],
        //         'served_by' => $allPayments[$i]["served_by"],
        //         'synchronized_at' => $allPayments[$i]["synchronized_at"],
        //         'outlet_id' => $allPayments[$i]["outlet_id"],
        //         'pg_mid' => $allPayments[$i]["pg_mid"],
        //         'mpos_device_id' => $allPayments[$i]["mpos_device_id"],
        //         'transaction_certificate' => $allPayments[$i]["transaction_certificate"],
        //         'transaction_status_info' => $allPayments[$i]["transaction_status_info"],
        //         'mpos_transaction_date' => $allPayments[$i]["mpos_transaction_date"],
        //         'merchant_id' => $allPayments[$i]["merchant_id"],
        //         'transaction_reference' => $allPayments[$i]["transaction_reference"],
        //         'transaction_number' => $allPayments[$i]["transaction_number"],
        //         'order_info' => $allPayments[$i]["order_info"],
        //         'cc_name' => $allPayments[$i]["cc_name"],
        //         'pii' => $allPayments[$i]["pii"],
        //         'guid' => $allPayments[$i]["guid"],
        //         'uniq_id' => $allPayments[$i]["uniq_id"],
        //         'invoice_due_date' => $allPayments[$i]["invoice_due_date"],
        //         'invoice_no' => $allPayments[$i]["invoice_no"],
        //         'invoice_deposit_amount' => $allPayments[$i]["invoice_deposit_amount"],
        //         'invoice_payment_records' => $allPayments[$i]["invoice_payment_records"],
        //         //  'payment_discounts'=> $allPayments[$i]["payment_discounts"],
        //         //  'payment_taxes'=> $allPayments[$i]["payment_taxes"],
        //         //  'payments_gratuities'=> $allPayments[$i]["payments_gratuities"],
        //         //  'checkouts'=> $allPayments[$i]["checkouts"],
        //         //  'payment_refunds'=> $allPayments[$i]["payment_refunds"],
        //         'is_refund_breakdown' => $allPayments[$i]["is_refund_breakdown"],
        //         'total_refund' => $allPayments[$i]["total_refund"],
        //         'is_refunded' => $allPayments[$i]["is_refunded"],
        //         'refund_amount' => $allPayments[$i]["refund_amount"],
        //         'customer_name' => $allPayments[$i]["customer_name"],
        //         'customer_phone' => $allPayments[$i]["customer_phone"],
        //         'customer_email' => $allPayments[$i]["customer_email"],
        //         'table_name' => $allPayments[$i]["table_name"],
        //         'total_rounding_amount' => $allPayments[$i]["total_rounding_amount"],
        //         'order_id' => $allPayments[$i]["order_id"]
        //     ];

        //     payments::create($paymentss);


        //     //memasukkan payment_taxes pada payments
        //     $paytax = $allPayments[$i]["payment_taxes"];
        //     foreach ($paytax as $ptax) {
        //         $arrptax = [
        //             'created_at' => $ptax["created_at"],
        //             'updated_at' => $ptax["updated_at"],
        //             'amount' => $ptax["amount"],
        //             'tax_id' => $ptax["tax_id"],
        //             'payment_id' => $ptax["payment_id"],
        //             'payment_uuid' => $ptax["payment_uuid"],
        //             'id' => $ptax["id"],
        //             'uuid' => $ptax["uuid"],
        //             'taxable_amount' => $ptax["taxable_amount"],
        //             'total' => $ptax["total"],
        //             'name' => $ptax["name"]
        //         ];
        //         // echo json_encode($arrptax);

        //         paymentstaxes::create($arrptax);
        //     }


        //     //chekouts
        //     // memasukkan data checkout pada payments
        //     $cekouts = $allPayments[$i]["checkouts"];
        //     foreach ($cekouts as $cekout) {
        //         $checkouts = [
        //             'created_at' => $cekout['created_at'],
        //             'updated_at' => $cekout['updated_at'],
        //             'item_discount' => $cekout['item_discount'],
        //             'parent_checkout_id' => $cekout['parent_checkout_id'],
        //             'parent_checkout_uuid' => $cekout['parent_checkout_uuid'],
        //             'id' => $cekout['id'],
        //             'uuid' => $cekout['uuid'],
        //             'gross_sales' => $cekout['gross_sales'],
        //             'item_name' => $cekout['item_name'],
        //             'refunded_quantity' => $cekout['refunded_quantity'],
        //             'item_id' => $cekout['item_id'],
        //             'sales_type_name' => $cekout['sales_type_name'],
        //             'tax_amount' => $cekout['tax_amount'],
        //             'item_variant_name' => $cekout['item_variant_name'],
        //             'is_deleted' => $cekout['is_deleted'],
        //             'track_stock' => $cekout['track_stock'],
        //             'payment_id' => $cekout['payment_id'],
        //             'payment_uuid' => $cekout['payment_uuid'],
        //             'is_program_item' => $cekout['is_program_item'],
        //             'sales_type_id' => $cekout['sales_type_id'],
        //             'item_variant_id' => $cekout['item_variant_id'],
        //             'item_price_library' => $cekout['item_price_library'],
        //             'category_name' => $cekout['category_name'],
        //             'position' => $cekout['position'],
        //             'net_sales' => $cekout['net_sales'],
        //             'cogs' => $cekout['cogs'],
        //             'sku' => $cekout['sku'],
        //             'is_recipe' => $cekout['is_recipe'],
        //             'redeem_amount' => $cekout['redeem_amount'],
        //             'quantity' => $cekout['quantity'],
        //             'price' => $cekout['price'],
        //             'item_price_discount' => $cekout['item_price_discount'],
        //             'item_price_discount_gratuity' => $cekout['item_price_discount_gratuity'],
        //             'custom_amount' => $cekout['custom_amount'],
        //             'business_id' => $cekout['business_id'],
        //             'item_price' => $cekout['item_price'],
        //             'total_price' => $cekout['total_price'],
        //             'outlet_id' => $cekout['outlet_id'],
        //             // 'item_image' => $cekout['item_image'],
        //             'category_id' => $cekout['category_id'],
        //             'item_price_quantity' => $cekout['item_price_quantity'],
        //             'discount_amount' => $cekout['discount_amount'],
        //             'gratuity_amount' => $cekout['gratuity_amount'],
        //             'note' => $cekout['note'],
        //             // 'gratuities' => $cekout['gratuities'],
        //             // 'discounts' => $cekout['discounts'],
        //             // 'modifiers' => $cekout['modifiers'],
        //             'bundle_id' => $cekout['bundle_id'],
        //             'item_type' => $cekout['item_type']
        //         ];

        //         checkouts::create($checkouts);
        //     }


        //     //memasukkan discount pada checkout
        //     for ($j = 0; $j < count($cekouts); $j++) {
        //         $cekoutsdisc = $cekouts[$j]["discounts"];
        //         $payid = $cekouts[$j]["payment_id"];
        //         $payuuid = $cekouts[$j]["payment_uuid"];
        //         foreach ($cekoutsdisc as $ceoutdisc) {
        //             $disc = [
        //                 'discount_id' => $ceoutdisc['discount_id'],
        //                 'discount_type' => $ceoutdisc['discount_type'],
        //                 'discount_name' => $ceoutdisc['discount_name'],
        //                 'discount_percentage' => $ceoutdisc['discount_percentage'],
        //                 'discount_cash' => $ceoutdisc['discount_cash'],
        //                 'discount_amount' => $ceoutdisc['discount_amount'],
        //                 'payment_id' => $payid,
        //                 'payment_uuid' => $payuuid
        //             ];
        //             cheoutdisc::create($disc);
        //         }
        //     }
        // }

        //     // for ($i = 0; $i < count($allPayments); $i++) {
        //     //     $paymentss = [
        //     //         'id' => $allPayments[$i]["id"],
        //     //         'payment_no' => $allPayments[$i]["payment_no"],
        //     //         'created_at' => $allPayments[$i]["created_at"],
        //     //         'updated_at' => $allPayments[$i]["updated_at"],
        //     //         'parent_payment_created_at' => $allPayments[$i]["parent_payment_created_at"],
        //     //         'total_collected' => $allPayments[$i]["total_collected"],
        //     //         'total_item_price_amount' => $allPayments[$i]["total_item_price_amount"],
        //     //         'name' => $allPayments[$i]["name"],
        //     //         'parent_payment_id' => $allPayments[$i]["parent_payment_id"],
        //     //         'payment_type' => $allPayments[$i]["payment_type"],
        //     //         'payment_type_label' => $allPayments[$i]["payment_type_label"],
        //     //         'customer_id' => $allPayments[$i]["customer_id"],
        //     //         'payment_note' => $allPayments[$i]["payment_note"],
        //     //         'discounts' => $allPayments[$i]["discounts"],
        //     //         'subtotal' => $allPayments[$i]["subtotal"],
        //     //         'gratuities' => $allPayments[$i]["gratuities"],
        //     //         'taxes' => $allPayments[$i]["taxes"],
        //     //         'tendered' => $allPayments[$i]["tendered"],
        //     //         'change' => $allPayments[$i]["change"],
        //     //         'include_gratuity_tax' => $allPayments[$i]["include_gratuity_tax"],
        //     //         'enable_tax' => $allPayments[$i]["enable_tax"],
        //     //         'enable_gratuity' => $allPayments[$i]["enable_gratuity"],
        //     //         'card_type' => $allPayments[$i]["card_type"],
        //     //         'card_no' => $allPayments[$i]["card_no"],
        //     //         'transaction_date' => $allPayments[$i]["transaction_date"],
        //     //         'transaction_time' => $allPayments[$i]["transaction_time"],
        //     //         'collected_by' => $allPayments[$i]["collected_by"],
        //     //         'served_by' => $allPayments[$i]["served_by"],
        //     //         'synchronized_at' => $allPayments[$i]["synchronized_at"],
        //     //         'outlet_id' => $allPayments[$i]["outlet_id"],
        //     //         'pg_mid' => $allPayments[$i]["pg_mid"],
        //     //         'mpos_device_id' => $allPayments[$i]["mpos_device_id"],
        //     //         'transaction_certificate' => $allPayments[$i]["transaction_certificate"],
        //     //         'transaction_status_info' => $allPayments[$i]["transaction_status_info"],
        //     //         'mpos_transaction_date' => $allPayments[$i]["mpos_transaction_date"],
        //     //         'merchant_id' => $allPayments[$i]["merchant_id"],
        //     //         'transaction_reference' => $allPayments[$i]["transaction_reference"],
        //     //         'transaction_number' => $allPayments[$i]["transaction_number"],
        //     //         'order_info' => $allPayments[$i]["order_info"],
        //     //         'cc_name' => $allPayments[$i]["cc_name"],
        //     //         'pii' => $allPayments[$i]["pii"],
        //     //         'guid' => $allPayments[$i]["guid"],
        //     //         'uniq_id' => $allPayments[$i]["uniq_id"],
        //     //         'invoice_due_date' => $allPayments[$i]["invoice_due_date"],
        //     //         'invoice_no' => $allPayments[$i]["invoice_no"],
        //     //         'invoice_deposit_amount' => $allPayments[$i]["invoice_deposit_amount"],
        //     //         'invoice_payment_records' => $allPayments[$i]["invoice_payment_records"],
        //     //         //  'payment_discounts'=> $allPayments[$i]["payment_discounts"],
        //     //         //  'payment_taxes'=> $allPayments[$i]["payment_taxes"],
        //     //         //  'payments_gratuities'=> $allPayments[$i]["payments_gratuities"],
        //     //         //  'checkouts'=> $allPayments[$i]["checkouts"],
        //     //         //  'payment_refunds'=> $allPayments[$i]["payment_refunds"],
        //     //         'is_refund_breakdown' => $allPayments[$i]["is_refund_breakdown"],
        //     //         'total_refund' => $allPayments[$i]["total_refund"],
        //     //         'is_refunded' => $allPayments[$i]["is_refunded"],
        //     //         'refund_amount' => $allPayments[$i]["refund_amount"],
        //     //         'customer_name' => $allPayments[$i]["customer_name"],
        //     //         'customer_phone' => $allPayments[$i]["customer_phone"],
        //     //         'customer_email' => $allPayments[$i]["customer_email"],
        //     //         'table_name' => $allPayments[$i]["table_name"],
        //     //         'total_rounding_amount' => $allPayments[$i]["total_rounding_amount"],
        //     //         'order_id' => $allPayments[$i]["order_id"]
        //     //     ];
        //     //     payments::create($paymentss);

        //     //     //memasukkan payment_taxes pada payments
        //     //     $paytax = $allPayments[$i]["payment_taxes"];
        //     //     foreach ($paytax as $ptax) {
        //     //         $arrptax = [
        //     //             'created_at' => $ptax["created_at"],
        //     //             'updated_at' => $ptax["updated_at"],
        //     //             'amount' => $ptax["amount"],
        //     //             'tax_id' => $ptax["tax_id"],
        //     //             'payment_id' => $ptax["payment_id"],
        //     //             'payment_uuid' => $ptax["payment_uuid"],
        //     //             'id' => $ptax["id"],
        //     //             'uuid' => $ptax["uuid"],
        //     //             'taxable_amount' => $ptax["taxable_amount"],
        //     //             'total' => $ptax["total"],
        //     //             'name' => $ptax["name"]
        //     //         ];
        //     //         // echo json_encode($arrptax);

        //     //         paymentstaxes::create($arrptax);
        //     //     }


        //     //     //chekouts
        //     //     // memasukkan data checkout pada payments
        //     //     $cekouts = $allPayments[$i]["checkouts"];
        //     //     foreach ($cekouts as $cekout) {
        //     //         $checkouts = [
        //     //             'created_at' => $cekout['created_at'],
        //     //             'updated_at' => $cekout['updated_at'],
        //     //             'item_discount' => $cekout['item_discount'],
        //     //             'parent_checkout_id' => $cekout['parent_checkout_id'],
        //     //             'parent_checkout_uuid' => $cekout['parent_checkout_uuid'],
        //     //             'id' => $cekout['id'],
        //     //             'uuid' => $cekout['uuid'],
        //     //             'gross_sales' => $cekout['gross_sales'],
        //     //             'item_name' => $cekout['item_name'],
        //     //             'refunded_quantity' => $cekout['refunded_quantity'],
        //     //             'item_id' => $cekout['item_id'],
        //     //             'sales_type_name' => $cekout['sales_type_name'],
        //     //             'tax_amount' => $cekout['tax_amount'],
        //     //             'item_variant_name' => $cekout['item_variant_name'],
        //     //             'is_deleted' => $cekout['is_deleted'],
        //     //             'track_stock' => $cekout['track_stock'],
        //     //             'payment_id' => $cekout['payment_id'],
        //     //             'payment_uuid' => $cekout['payment_uuid'],
        //     //             'is_program_item' => $cekout['is_program_item'],
        //     //             'sales_type_id' => $cekout['sales_type_id'],
        //     //             'item_variant_id' => $cekout['item_variant_id'],
        //     //             'item_price_library' => $cekout['item_price_library'],
        //     //             'category_name' => $cekout['category_name'],
        //     //             'position' => $cekout['position'],
        //     //             'net_sales' => $cekout['net_sales'],
        //     //             'cogs' => $cekout['cogs'],
        //     //             'sku' => $cekout['sku'],
        //     //             'is_recipe' => $cekout['is_recipe'],
        //     //             'redeem_amount' => $cekout['redeem_amount'],
        //     //             'quantity' => $cekout['quantity'],
        //     //             'price' => $cekout['price'],
        //     //             'item_price_discount' => $cekout['item_price_discount'],
        //     //             'item_price_discount_gratuity' => $cekout['item_price_discount_gratuity'],
        //     //             'custom_amount' => $cekout['custom_amount'],
        //     //             'business_id' => $cekout['business_id'],
        //     //             'item_price' => $cekout['item_price'],
        //     //             'total_price' => $cekout['total_price'],
        //     //             'outlet_id' => $cekout['outlet_id'],
        //     //             // 'item_image' => $cekout['item_image'],
        //     //             'category_id' => $cekout['category_id'],
        //     //             'item_price_quantity' => $cekout['item_price_quantity'],
        //     //             'discount_amount' => $cekout['discount_amount'],
        //     //             'gratuity_amount' => $cekout['gratuity_amount'],
        //     //             'note' => $cekout['note'],
        //     //             // 'gratuities' => $cekout['gratuities'],
        //     //             // 'discounts' => $cekout['discounts'],
        //     //             // 'modifiers' => $cekout['modifiers'],
        //     //             'bundle_id' => $cekout['bundle_id'],
        //     //             'item_type' => $cekout['item_type']
        //     //         ];

        //     //         checkouts::create($checkouts);
        //     //     }


        //     //     //memasukkan discount pada checkout
        //     //     for ($j = 0; $j < count($cekouts); $j++) {
        //     //         $cekoutsdisc = $cekouts[$j]["discounts"];
        //     //         $payid = $cekouts[$j]["payment_id"];
        //     //         $payuuid = $cekouts[$j]["payment_uuid"];
        //     //         $cekoutuuid = $cekouts[$j]["uuid"];
        //     //         foreach ($cekoutsdisc as $ceoutdisc) {
        //     //             $disc = [
        //     //                 'discount_id' => $ceoutdisc['discount_id'],
        //     //                 'discount_type' => $ceoutdisc['discount_type'],
        //     //                 'discount_name' => $ceoutdisc['discount_name'],
        //     //                 'discount_percentage' => $ceoutdisc['discount_percentage'],
        //     //                 'discount_cash' => $ceoutdisc['discount_cash'],
        //     //                 'discount_amount' => $ceoutdisc['discount_amount'],
        //     //                 'payment_id' => $payid,
        //     //                 'payment_uuid' => $payuuid,
        //     //                 'checkouts_uuid' => $cekoutuuid
        //     //             ];
        //     //             cheoutdisc::create($disc);
        //     //         }
        //     //     }
        //     // }

        //     // echo json_encode($jsonData);




        return response()->json("sudah diimport");
    }

    public function getitem()
    {
        $items = items::all();
        return response()->json($items);
    }

    public function syncitem(Request $request)
    {
        items::truncate();
        // $mulaitgl = $request->mulaitgl;
        // $sampaitgl = $request->sampaitgl;
        // $since = $request->mulaitgl . "T00:00";
        // $epochmulaitgl = strtotime($since);
        $util = $request->sampaitgl . "T23:59";
        $epochsampaitgl = strtotime($util);
        $param = [
            "per_page" => "1000",
            // "since" => $epochmulaitgl,
            "until" => $epochsampaitgl
            // "since" => $mulaitgl,
            // "until" => $sampaitgl
        ];
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/items";
        // $param = null;
        $response = Http::withHeaders([
            'content-type' => "application/json",
            'Authorization' => $auth
        ])->get($apiUrl, $param);
        $jsonData = $response->json();
        $items = $jsonData["data"]["items"];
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
        return response()->json(["msg" => "synchronisasi item berhasil"]);
    }

    public function getkateg()
    {
        $kategs = categories::all();
        return response()->json($kategs);
    }

    public function synccategories(Request $request)
    {
        categories::truncate();
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/categories";
        $util = $request->sampaitgl . "T23:59";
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
        $counttbkategori = categories::all()->count();
        $countapikategori = count($rowss);

        // echo $counttbkategori ."<br/>";
        // echo $countapikategori ."<br/>";
        // $b = 1;
        foreach ($rowss as $rows) {
            # code...
            // echo $b++ . " ";

            // for ($a=0; $a < count($rows); $a++) {
            //     echo $a ." ";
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
            // }
            // echo json_encode($row) ."<br/><br/>";
            if ($counttbkategori !== $countapikategori) {
                // echo "data tidak sama";
                // echo "data sudah diupdate";
            } else {
                // echo "data sama <br/> <br/>";
            }
        }
        // echo count($rows) . "<br/><br/>";
        return response()->json(["msg" => "synchronisasi kategori berhasil"]);
    }

    public function getpayments(Request $request)
    {
        // return response()->json($request->all());
        $tglpilihan = $request->tanggalfrweb;
        $payments = DB::select("select * from payments where created_at like ?", [$tglpilihan . "%"]);
        return response()->json($payments);
        // $payments = payments::all();
        // $payments = payments::orderBy('created_at', 'desc')->paginate(10);
    }

    public function getpaymentaxes(Request $request)
    {
        // $paytaxes = paymentstaxes::all();
        // $paytaxes = paymentstaxes::orderBy('created_at', 'desc')->paginate(10);
        $tglpilihan = $request->tanggalfrweb;
        $paytaxes = DB::select("select * from payment_taxes where created_at like ?", [$tglpilihan . "%"]);
        return response()->json($paytaxes);
    }

    public function getcheckouts(Request $request)
    {
        // $checkouts = checkouts::orderBy('created_at', 'desc')->paginate(10);
        $tglpilihan = $request->tanggalfrweb;
        $checkouts = DB::select("select * from checkouts where created_at like ?", [$tglpilihan . "%"]);
        return response()->json($checkouts);
    }

    public function getcheodisc(Request $request)
    {
        // $cheodisc = cheoutdisc::paginate(10);
        $tglpilihan = $request->tanggalfrweb;
        $cheodisc = DB::select("select * from cheoutdisc where created_at like ?", [$tglpilihan . "%"]);
        return response()->json($cheodisc);
    }

    public function cekcount()
    {
        $a = categories::all()->count();
        $b = items::all()->count();
        echo "kategori - > " . $a . "<br/><br/>";
        echo "item - > " . $b . "<br/><br/>";
    }

    public function jbinsert()
    {
        // $result = dispatch_now(new syncpaymentsmoka);
        $job = new syncpaymentsmoka;
        $jhandle = $job->handle();
        return $jhandle;
        // syncpaymentsmoka
    }

    public function sendtelegrammsg(Request $request)
    {
        // $token = config('services.telegram.bot_token');
        // $token = env('TELEGRAM_BOT_TOKEN');
        // $chatId = env('TELEGRAM_CHAT_ID');
        // $chatId = config('services.telegram.chat_id');
        $msg = $request->query('pesan');
        // echo $msg;
        // echo $token . '<br/> chat id =>' . $chatId;
        return TelegramHelper::sendMessage($msg);
    }

    public function dtdashboard()
    {
        $tanggal = date('Y-m-d');
        // $tanggal = '2024-02-25';
        $kategori = DB::select("select COUNT(*) as total from category");
        $item = DB::select("select COUNT(*) as total from items");
        $payments = DB::select("select count(*) as total from payments where created_at like ?", [$tanggal . "%"]);

        $data = [
            'tanggal' => $tanggal,
            'kategori' => $kategori[0]->total,
            'item' => $item[0]->total,
            'payments' => $payments[0]->total
        ];
        return response()->json($data);
    }
}
