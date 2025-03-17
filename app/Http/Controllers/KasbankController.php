<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class KasbankController extends Controller
{
    //     sp_webreportmutasi	
    // sp_webreportbiaya	
    // sp_webreportjurnal	
    // sp_webreportaktiva


    public function getperkiraan()
    {
        $query = DB::select("exec sp_browskas");
        return response()->json($query);
    }
    public function getperkiraanbank()
    {
        $query = DB::select("exec sp_browsbank");
        return response()->json($query);
    }

    public function bukukasbank(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $perkiraan = $request->perkiraan;

        $query  = DB::select("exec sp_webreportbukukasbank :perkiraan,:tglawal,:tglakhir", ['perkiraan' => $perkiraan, 'tglawal' => $mulaitgl, 'tglakhir' => $sampaitgl]);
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
