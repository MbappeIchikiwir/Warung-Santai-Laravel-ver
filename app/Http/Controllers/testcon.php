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

class testcon extends Controller
{
    public function index()
    {
        try {
            $dbconnect = DB::connection()->getPDO();
            $dbname = DB::connection()->getDatabaseName();
            echo "Connected successfully to the database. Database name is :" . $dbname;
        } catch (Error) {
            echo "Error in connecting to the database";
        }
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


    public function importdat(Request $request)
    {
        // ini_set('max_execution_time', 600);
        payments::truncate();
        paymentstaxes::truncate();
        checkouts::truncate();
        cheoutdisc::truncate();
        $allPaymentsss = [];
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $since = $request->mulaitgl . "T00:00";
        $util = $request->sampaitgl . "T23:59";
        // echo $mulaitgl . "<br/>" . $sampaitgl . "<br/>";
        // echo $since . "<br/>";
        // $input = $request->all();
        // $mulaitgl = $input["mulaitgl"];
        // $sampaitgl = $input["sampaitgl"];
        $epochmulaitgl = strtotime($since);
        $epochsampaitgl = strtotime($util);
        // echo $epochmulaitgl . "<br/>" . $epochsampaitgl;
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
        // echo count($payments);

        //kodingan pak henri
        // $nexturl = $apiUrl;
        // do {
        //     $response = Http::withHeaders([
        //         'content-type' => "application/json",
        //         'Authorization' => $auth
        //     ])->get($nexturl, $param);
        //     $jsonData = $response->json();
        //     $allPayments = array_merge($allPayments, $jsonData['data']['payments']);
        //     // var_dump($jsonData);
        //     // echo json_encode($jsonData);
        //     $nexturl = $jsonData['data']['next_url'];
        //     $selesai = false;
        //     $param = [];  // dikosonkan setelah pertama
        //     // if ($nexturl != null && strlen($nexturl) > 0) {
        //     //     $selesai = false;
        //     // }
        //     if ($nexturl == null && strlen($nexturl) < 0) {
        //         $selesai = true;
        //     }
        // } while ($selesai == false);

        // echo count($allPayments);

        // var_dump($allPayments);



        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($apiUrl, $param);
            $jsonData = $response->json();
            $allPayments = $jsonData['data']['payments'];
            // var_dump($jsonData['data']);

            foreach ($allPayments as $payment) {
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

                //memasukkan payment_taxes pada payments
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

                // memasukkan data checkout pada payments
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
                    $cekoutsdisc = $cekout['discounts'];
                    $payid = $cekout['payment_id'];
                    $payuuid = $cekout['payment_uuid'];
                    $cekoutuuid = $cekout['uuid'];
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
                        // array_push($allPaymentsss, $disc);
                    }
                }
            }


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
            //         $cekoutuuid = $cekouts[$j]["uuid"];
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
            //                 'checkouts_uuid' => $cekoutuuid
            //             ];
            //             cheoutdisc::create($disc);
            //         }
            //     }
            // }

            // echo json_encode($jsonData);





            if ($jsonData['data']['next_url'] == "") {
                break; // Keluar dari loop jika next_url kosong
            } else {
                $apiUrl = $jsonData['data']['next_url']; // Ubah APIURL lama menjadi api baru
                $param = null;
            }
        } while (true);
        echo count($allPaymentsss);
        var_dump($allPaymentsss);

        return response()->json(["msg" => "berhasil import"]);
    }

    public function importdt(Request $request)
    {

        $allPayments = $request->all();
        // payments::truncate();
        // paymentstaxes::truncate();
        // checkouts::truncate();
        // cheoutdisc::truncate();
        // return response()->json($allPayments);

        // memasukkan semua data payments kedalam tabel
        for ($i = 0; $i < count($allPayments); $i++) {
            $paymentss = [
                'id' => $allPayments[$i]["id"],
                'payment_no' => $allPayments[$i]["payment_no"],
                'created_at' => $allPayments[$i]["created_at"],
                'updated_at' => $allPayments[$i]["updated_at"],
                'parent_payment_created_at' => $allPayments[$i]["parent_payment_created_at"],
                'total_collected' => $allPayments[$i]["total_collected"],
                'total_item_price_amount' => $allPayments[$i]["total_item_price_amount"],
                'name' => $allPayments[$i]["name"],
                'parent_payment_id' => $allPayments[$i]["parent_payment_id"],
                'payment_type' => $allPayments[$i]["payment_type"],
                'payment_type_label' => $allPayments[$i]["payment_type_label"],
                'customer_id' => $allPayments[$i]["customer_id"],
                'payment_note' => $allPayments[$i]["payment_note"],
                'discounts' => $allPayments[$i]["discounts"],
                'subtotal' => $allPayments[$i]["subtotal"],
                'gratuities' => $allPayments[$i]["gratuities"],
                'taxes' => $allPayments[$i]["taxes"],
                'tendered' => $allPayments[$i]["tendered"],
                'change' => $allPayments[$i]["change"],
                'include_gratuity_tax' => $allPayments[$i]["include_gratuity_tax"],
                'enable_tax' => $allPayments[$i]["enable_tax"],
                'enable_gratuity' => $allPayments[$i]["enable_gratuity"],
                'card_type' => $allPayments[$i]["card_type"],
                'card_no' => $allPayments[$i]["card_no"],
                'transaction_date' => $allPayments[$i]["transaction_date"],
                'transaction_time' => $allPayments[$i]["transaction_time"],
                'collected_by' => $allPayments[$i]["collected_by"],
                'served_by' => $allPayments[$i]["served_by"],
                'synchronized_at' => $allPayments[$i]["synchronized_at"],
                'outlet_id' => $allPayments[$i]["outlet_id"],
                'pg_mid' => $allPayments[$i]["pg_mid"],
                'mpos_device_id' => $allPayments[$i]["mpos_device_id"],
                'transaction_certificate' => $allPayments[$i]["transaction_certificate"],
                'transaction_status_info' => $allPayments[$i]["transaction_status_info"],
                'mpos_transaction_date' => $allPayments[$i]["mpos_transaction_date"],
                'merchant_id' => $allPayments[$i]["merchant_id"],
                'transaction_reference' => $allPayments[$i]["transaction_reference"],
                'transaction_number' => $allPayments[$i]["transaction_number"],
                'order_info' => $allPayments[$i]["order_info"],
                'cc_name' => $allPayments[$i]["cc_name"],
                'pii' => $allPayments[$i]["pii"],
                'guid' => $allPayments[$i]["guid"],
                'uniq_id' => $allPayments[$i]["uniq_id"],
                'invoice_due_date' => $allPayments[$i]["invoice_due_date"],
                'invoice_no' => $allPayments[$i]["invoice_no"],
                'invoice_deposit_amount' => $allPayments[$i]["invoice_deposit_amount"],
                'invoice_payment_records' => $allPayments[$i]["invoice_payment_records"],
                //  'payment_discounts'=> $allPayments[$i]["payment_discounts"],
                //  'payment_taxes'=> $allPayments[$i]["payment_taxes"],
                //  'payments_gratuities'=> $allPayments[$i]["payments_gratuities"],
                //  'checkouts'=> $allPayments[$i]["checkouts"],
                //  'payment_refunds'=> $allPayments[$i]["payment_refunds"],
                'is_refund_breakdown' => $allPayments[$i]["is_refund_breakdown"],
                'total_refund' => $allPayments[$i]["total_refund"],
                'is_refunded' => $allPayments[$i]["is_refunded"],
                'refund_amount' => $allPayments[$i]["refund_amount"],
                'customer_name' => $allPayments[$i]["customer_name"],
                'customer_phone' => $allPayments[$i]["customer_phone"],
                'customer_email' => $allPayments[$i]["customer_email"],
                'table_name' => $allPayments[$i]["table_name"],
                'total_rounding_amount' => $allPayments[$i]["total_rounding_amount"],
                'order_id' => $allPayments[$i]["order_id"]
            ];

            payments::create($paymentss);


            //memasukkan payment_taxes pada payments
            $paytax = $allPayments[$i]["payment_taxes"];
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
                // echo json_encode($arrptax);

                paymentstaxes::create($arrptax);
            }


            //chekouts
            // memasukkan data checkout pada payments
            $cekouts = $allPayments[$i]["checkouts"];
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
            }


            //memasukkan discount pada checkout
            for ($j = 0; $j < count($cekouts); $j++) {
                $cekoutsdisc = $cekouts[$j]["discounts"];
                $payid = $cekouts[$j]["payment_id"];
                $payuuid = $cekouts[$j]["payment_uuid"];
                foreach ($cekoutsdisc as $ceoutdisc) {
                    $disc = [
                        'discount_id' => $ceoutdisc['discount_id'],
                        'discount_type' => $ceoutdisc['discount_type'],
                        'discount_name' => $ceoutdisc['discount_name'],
                        'discount_percentage' => $ceoutdisc['discount_percentage'],
                        'discount_cash' => $ceoutdisc['discount_cash'],
                        'discount_amount' => $ceoutdisc['discount_amount'],
                        'payment_id' => $payid,
                        'payment_uuid' => $payuuid
                    ];
                    cheoutdisc::create($disc);
                }
            }
        }
        return response()->json("sudah diimport");
    }

    public function getitem()
    {
        $items = items::all();
        return response()->json($items);
    }

    public function syncitem()
    {
        items::truncate();
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/items";
        $param = null;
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

    public function synccategories()
    {
        categories::truncate();
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v1/outlets/473479/categories";
        $param = null;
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

    public function getpayments()
    {
        // $payments = payments::all();
        $payments = payments::orderBy('created_at', 'desc')->paginate(10);
        return response()->json($payments);
    }

    public function getpaymentaxes()
    {
        // $paytaxes = paymentstaxes::all();
        $paytaxes = paymentstaxes::orderBy('created_at', 'desc')->paginate(10);

        return response()->json($paytaxes);
    }

    public function getcheckouts()
    {
        $checkouts = checkouts::orderBy('created_at', 'desc')->paginate(10);
        return response()->json($checkouts);
    }

    public function getcheodisc()
    {
        $cheodisc = cheoutdisc::paginate(10);
        return response()->json($cheodisc);
    }

    public function cekcount()
    {
        $a = categories::all()->count();
        $b = items::all()->count();
        echo "kategori - > " . $a . "<br/><br/>";
        echo "item - > " . $b . "<br/><br/>";
    }
}
