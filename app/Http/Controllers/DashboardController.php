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

class DashboardController extends Controller
{

    public function index()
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
        return view('dashboard', ['getdatadashboard' => $data]);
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

    public function dtdashboardapp(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $query  = DB::select("exec sp_webdashboard :mulaitgl,:sampaitgl", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl]);
        $query2 = json_decode(json_encode($query, JSON_NUMERIC_CHECK | JSON_UNESCAPED_UNICODE), true);
        $data = [
            // "fromsp" => $query,
            "afterreg" => $query2,
        ];
        return response()->json($query2);
    }
}
