<?php

namespace App\Http\Controllers;

use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\payments;
use App\Models\checkouts;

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
        $input = $request->all();
        $mulaitgl = $input["mulaitgl"];
        $sampaitgl = $input["sampaitgl"];
        $epochmulaitgl = strtotime($mulaitgl);
        $epochsampaitgl = strtotime($sampaitgl);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer " . $token;
        $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions";
        // $apiUrl = "https://api.mokapos.com/v3/outlets/473479/reports/get_latest_transactions?access_token=&per_page&reorder_type=desc&time_filter=created_at&include_promo=false&outlet_id=473479&since=1693526400.0&until=1693566581.729";
        $param = [
            // "per_page" => "100",
            "since" => $epochmulaitgl,
            "until" => $epochsampaitgl
        ];
        // $param = null;
        $allPayments = [];

        // echo "mulai : ".$mulaitgl . " epoch format : ". $epochmulaitgl . "<br/>"; 
        // echo "sampai : ".$sampaitgl . " epoch format : ". $epochsampaitgl . "<br/>"; 
        // echo $auth;

        // $response = Http::withHeaders([
        //     'content-type' => "application/json",
        //     'Authorization'=> $auth
        // ])->get($apiUrl,$param);
        // $jsonData = $response->json();

        // $strjson = json_encode($jsonData['data']['payments']);
        // if ($jsonData['data']['next_url'] == "") {
        //     echo "data sudah diberikan semua";
        // }else{
        //     echo "data selanjutnya berada pada link : ".$jsonData['data']['next_url'];
        // }


        //memasukkan api json ke tabel yang benar
        // $response = Http::withHeaders([
        //     'content-type' => "application/json",
        //     'Authorization' => $auth
        // ])->get($apiUrl, $param);
        // $payments = $response->json()['data']['payments'];
        // for ($i = 0; $i < count($payments); $i++) {
        //     foreach ($payments[$i]['checkouts'] as $paymentData) {
        //         // echo $paymentData['created_at'];
        //         checkouts::create([
        //             'created_at' => $paymentData['created_at'],
        //             'updated_at' => $paymentData['updated_at'],
        //             'item_discount' => $paymentData['item_discount'],
        //             'parent_checkout_id' => $paymentData['parent_checkout_id'], 'parent_checkout_uuid' => $paymentData['parent_checkout_uuid'],
        //             'id' => $paymentData['id'],
        //             'uuid' => $paymentData['uuid'],
        //             'gross_sales' => $paymentData['gross_sales'],
        //             'item_name' => $paymentData['item_name'],
        //             'refunded_quantity' => $paymentData['refunded_quantity'],
        //             'item_id' => $paymentData['item_id'],
        //             'sales_type_name' => $paymentData['sales_type_name'],
        //             'tax_amount' => $paymentData['tax_amount'],
        //             'item_variant_name' => $paymentData['item_variant_name'],
        //             'is_deleted' => $paymentData['is_deleted'],
        //             'track_stock' => $paymentData['track_stock'],
        //             'payment_id' => $paymentData['payment_id'],
        //             'payment_uuid' => $paymentData['payment_uuid'],
        //             'is_program_item' => $paymentData['is_program_item'],
        //             'sales_type_id' => $paymentData['sales_type_id'],
        //             'item_variant_id' => $paymentData['item_variant_id'],
        //             'item_price_library' => $paymentData['item_price_library'],
        //             'category_name' => $paymentData['category_name'],
        //             'position' => $paymentData['position'],
        //             'net_sales' => $paymentData['net_sales'],
        //             'cogs' => $paymentData['cogs'],
        //             'sku' => $paymentData['sku'],
        //             'is_recipe' => $paymentData['is_recipe'],
        //             'redeem_amount' => $paymentData['redeem_amount'],
        //             'quantity' => $paymentData['quantity'],
        //             'price' => $paymentData['price'],
        //             'item_price_discount' => $paymentData['item_price_discount'], 'item_price_discount_gratuity' => $paymentData['item_price_discount_gratuity'],
        //             'custom_amount' => $paymentData['custom_amount'],
        //             'business_id' => $paymentData['business_id'],
        //             'item_price' => $paymentData['item_price'],
        //             'total_price' => $paymentData['total_price'],
        //             'outlet_id' => $paymentData['outlet_id'],
        //             // 'item_image' => $paymentData['item_image'],
        //             'category_id' => $paymentData['category_id'],
        //             'item_price_quantity' => $paymentData['item_price_quantity'],
        //             'discount_amount' => $paymentData['discount_amount'],
        //             'gratuity_amount' => $paymentData['gratuity_amount'],
        //             'note' => $paymentData['note'],
        //             // 'gratuities' => $paymentData['gratuities'],
        //             // 'discounts' => $paymentData['discounts'],
        //             // 'modifiers' => $paymentData['modifiers'],
        //             'bundle_id' => $paymentData['bundle_id'],
        //             'item_type' => $paymentData['item_type']
        //         ]);
        //     }
        //     // echo json_encode($payments[$i]['checkouts']);
        // }



        // echo count($payments);


        // var_dump(json_decode($payments));
        // $jsonen = json_encode($response['data']['payments']);
        // $payments = json_decode($jsonen);
        // foreach ($payments as $key => $value) {
        //     echo $key . " - " . json_encode($value) . "<br/><br/>";
        // }
        // foreach ($payments as $value) {
        //     echo $value;
        // }
        // echo $payment;
        // var_dump(json_decode($jsonen, true));
        // echo $payments->Peter;
        // echo json_encode($response['data']['payments']);

        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization' => $auth
            ])->get($apiUrl, $param);
            $jsonData = $response->json();
            $allPayments = array_merge($allPayments, $jsonData['data']['payments']);
            if ($jsonData['data']['next_url'] == "") {
                // echo "Data sudah diberikan semua.\n";
                break; // Keluar dari loop jika next_url kosong
            } else {
                // echo "Data selanjutnya berada pada link: " . $jsonData['data']['next_url'] . "\n";
                $apiUrl = $jsonData['data']['next_url']; // Ubah URL menjadi next_url
                $param = null;
            }
        } while (true);

        // $strjson = json_encode($allPayments[0]["checkouts"]);
        // echo count($allPayments);
        // echo "<br/>";
        for ($i = 0; $i < count($allPayments); $i++) {
            $cekouts = $allPayments[$i]["checkouts"];
            echo $i . "-" . count($cekouts) . "<br/>";
            // echo count($cekouts);
            foreach ($cekouts as $cekout) {
                // echo json_encode($key) . "<br/>";
                // echo json_encode($value);
                // echo "key " . $key . " value:" . $value;
                // $cekoutjson = json_encode($cekout);
                checkouts::create([
                    'created_at' => $cekout['created_at'],
                    'updated_at' => $cekout['updated_at'],
                    'item_discount' => $cekout['item_discount'],
                    'parent_checkout_id' => $cekout['parent_checkout_id'], 'parent_checkout_uuid' => $cekout['parent_checkout_uuid'],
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
                    'item_price_discount' => $cekout['item_price_discount'], 'item_price_discount_gratuity' => $cekout['item_price_discount_gratuity'], 'custom_amount' => $cekout['custom_amount'],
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
                ]);
                // echo $cekout["uuid"] . "<br/>";
            }


            // for ($j = 0; $j < count($cekouts[$i]); $j++) {
            //     echo $cekouts[0]["uuid"] . "br";
            // }
            // echo count($cekout[0]);
            // $strjson = json_encode($cekout);
            // echo $strjson;
            // echo "<br/> <br/>";
        }
        echo "sukses";
        // echo $strjson . "<br/>";
        // echo count($allPayments[0]["checkouts"]) . "<br/>";
        // return $allPayments[0]["checkouts"];
        // foreach ($allPayments as $paymentData) {
        //     // return $paymentData;
        // }
        // checkouts::create($allPayments);





        // echo $strjson;
        // return $jsonData;
        // echo json_decode($response);
        // dd($sampaitgl);
    }
}
