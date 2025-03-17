<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class UtangPiutangController extends Controller
{
    public function browscustomer()
    {
        $query  = DB::select("select KodeCust,NamaCust from dbCustomer");
        return response()->json($query);
    }

    public function browssalesman()
    {
        $query  = DB::select("select KodeSls,NamaSls from dbsalesman");
        return response()->json($query);
    }

    public function browspiutang()
    {
        $query  = DB::select("exec sp_browspiutang");
        return response()->json($query);
    }

    public function browsutang()
    {
        $query  = DB::select("exec sp_browshutang");
        return response()->json($query);
    }

    public function saldopiutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webreportpiutangsaldo :tglawal,:tglakhir ,:perkiraan", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }
    

    public function agingpiutang(Request $request)
    {
        // $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webpiutangaging :perkiraan,:tglakhir", ['perkiraan' => $perkiraan, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }


    public function pelunasanpiutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webpiutangpelunasan :tglawal,:tglakhir ,:perkiraan", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }


    public function piutangtext(Request $request)
    {
        // $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;
        $query  = DB::select("exec sp_webregisterpiutangtext :tglakhir,:perkiraan", ['perkiraan' => $perkiraan, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }


    public function kartupiutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodecust = $request->kodecust;
        $perkiraan = $request->perkiraan;
        $tipelaporan = $request->tipelaporan;
        //sp_webreportpiutangkartu '2024/10/01','2024/10/31','c001','c001','115.01.01','idr',0,0
        //
        $query  = DB::select("exec sp_webreportpiutangkartu :awal,:akhir,:kodecust,:kodecust1,:perkiraan,:valas,:urut,:radiogrup", [
            'awal' => $mulaitgl,
            'akhir' => $sampaitgl,
            'kodecust' => $kodecust,
            'kodecust1' => $kodecust,
            'perkiraan' => $perkiraan,
            'valas' => 'IDR',
            'urut' => $tipelaporan,
            'radiogrup' => 0
        ]);
        return response()->json($query);
    }

    public function kartuutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodecust = $request->kodecust;
        $perkiraan = $request->perkiraan;
        $tipelaporan = $request->tipelaporan;

        $query  = DB::select("exec sp_webreporthutangkartu :awal,:akhir,:kodecust,:kodecust1,:perkiraan,:valas,:urut", [
            'awal' => $mulaitgl,
            'akhir' => $sampaitgl,
            'kodecust' => $kodecust,
            'kodecust1' => $kodecust,
            'perkiraan' => $perkiraan,
            'valas' => 'IDR',
            'urut' => $tipelaporan
        ]);
        return response()->json($query);
    }









    public function saldoutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webhutangsaldo :tglawal,:tglakhir ,:perkiraan", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }

    public function agingutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webhutangaging :tglawal,:tglakhir ,:perkiraan", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }

    public function pelunasanutang(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webutangpelunasan :tglawal,:tglakhir ,:perkiraan", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }


    public function aruskas(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("exec sp_webreportaruskas :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
        return response()->json($query);
    }


    // public function insertusers(Request $request)
    // {
    //     $input = $request->all();
    //     DB::table('users')
    //         ->insert([
    //             'name' => $input['nama'],
    //             'email' => $input['email'],
    //             // 'role' => $input['role'],
    //             'password' => Hash::make($input['password']) ?? Hash::make("12345")
    //         ]);
    //     return response()->json([
    //         'msg' => 'insert data berhasil',
    //         'data' => $input
    //     ]);
    // }

    // public function updusers(Request $request)
    // {
    //     $input = $request->all();
    //     $id = $request->query('id');
    //     $oldPassword = DB::table('users')->where('id', $id)->value('password');
    //     DB::table('users')
    //         ->where('id', $id)
    //         ->update([
    //             'name' => $input['nama'],
    //             'email' => $input['email'],
    //             // 'role' => $input['role'],
    //             'password' => $input['password'] !== null ? Hash::make($input['password']) : $oldPassword
    //         ]);
    //     return response()->json([
    //         'msg' => 'edit data berhasil',
    //         'input' =>  $input,
    //         'id' => $id
    //     ]);
    // }

    // public function deleteusers(Request $request)
    // {
    //     // $input = $request->all();
    //     $id = $request->query('id');
    //     DB::table('users')->where('id', '=', $id)->delete();
    //     return response()->json([
    //         'msg' => 'delete data berhasil',
    //         'data' => $id
    //     ]);
    // }
}
