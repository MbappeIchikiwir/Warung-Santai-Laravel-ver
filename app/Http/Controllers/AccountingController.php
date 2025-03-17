<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AccountingController extends Controller
{
//     sp_webreportmutasi	
// sp_webreportbiaya	
// sp_webreportjurnal	
// sp_webreportaktiva


    public function getperkiraan()
    {
        //         select * from dbPerkiraan
        // where Pemakai = 'sa'

        $query = DB::table("dbPerkiraan")->select('Perkiraan', 'Keterangan')->get();
        return response()->json($query);
    }

    public function bukubesar(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan1 = $request->perkiraan1;
        $perkiraan2 = $request->perkiraan2;
        $jurnal = $request->jurnal;

        // @perkiraan1 Nvarchar(20),  
        // @perkiraan2 Nvarchar(20),   
        // @tglawal datetime,   
        // @tglakhir datetime,  
        // @Jurnal int    
        // $query  = DB::select("exec sp_WebReportBukuTambahan :perkiraan1,:perkiraan2,:tglawal,:tglakhir,:jurnal", ['perkiraan1' => $perkiraan1, 'perkiraan2' => $perkiraan2, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl, 'jurnal' => $jurnal]);
        $query  = DB::select("exec sp_webreportbukubesar :perkiraan1,:tglawal,:tglakhir", ['perkiraan1' => $perkiraan1,'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
        return response()->json($query);
    }

    public function jurnal(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $tipe = $request->tipe;

        // @tglawal datetime, @tglakhir datetime, @tipe int  
        $query  = DB::select("exec sp_webreportjurnal :tglawal,:tglakhir,:tipe", ['tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl, 'tipe' => $tipe]);
        return response()->json($query);
    }

    public function aktivatetap(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("exec sp_webreportaktiva :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
        return response()->json($query);
    }

    public function biaya(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("exec sp_webreportbiaya :bulan,:tahun,:tipe", ['bulan' => $bulan, 'tahun' => $tahun,'tipe'=>1]);
        return response()->json($query);
    }

    public function mutasi(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("exec sp_webreportmutasi :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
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
