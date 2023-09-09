<?php

namespace App\Http\Controllers;

use Error;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\payments;

class testcon extends Controller
{
    public function index() {
        try {
           $dbconnect = DB::connection()->getPDO();
           $dbname = DB::connection()->getDatabaseName();
           echo "Connected successfully to the database. Database name is :".$dbname;
        } catch(Error) {
           echo "Error in connecting to the database";
        }
     
    }

    public function cari(Request $request){
        $input = $request->all();
        $mulaitgl = $input["mulaitgl"];
        $sampaitgl = $input["sampaitgl"];
        $epochmulaitgl = strtotime($mulaitgl);
        $epochsampaitgl = strtotime($sampaitgl);
        $token = "4badcb1824847df24aa4b12786b5f6df3f9bf537446a3ecfc42a587f0624bd81";
        $auth = "Bearer ".$token;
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


        // $response = Http::withHeaders([
        //     'content-type' => "application/json",
        //     'Authorization'=> $auth
        // ])->get($apiUrl, $param);
        
        do {
            $response = Http::withHeaders([
                'content-type' => "application/json",
                'Authorization'=> $auth
            ])->get($apiUrl,$param);
        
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
        // $strjson = jsofan_encode($allPayments[0]["payment_no"]);
        // echo $strjson."<br/>";
        echo $allPayments;
        foreach ($allPayments as $paymentData) {
            // return $paymentData;
        }
        // payments::create($allPayments);
        
        
        
        
        
        // echo $strjson;
        // return $jsonData;
        // echo json_decode($response);
        // dd($sampaitgl);
    }
}
