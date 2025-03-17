<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class LabaRugiNeracaController extends Controller
{

    //     0602- sp_webreportlabarugi	
    // 0603- sp_webreportneraca	
    // 0604- sp_webreportneracalajurview

    public function labarugi(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        // $query = [
        //     "bulan" => $bulan,
        //     "tahun" => $tahun
        // ];
        $query  = DB::select("exec sp_webreportlabarugi :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
        return response()->json($query);
    }

    public function neraca(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("exec sp_webreportneraca :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
        return response()->json($query);
    }

    public function neracalajur(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $query  = DB::select("set nocount on ;exec sp_webreportneracalajurview :bulan,:tahun", ['bulan' => $bulan, 'tahun' => $tahun]);
        return response()->json($query);
    }

    public function reportbukubesardetail(Request $request)
    {

        $request->validate([
            'perkiraan' => 'required|string|max:50', // Validasi perkiraan sebagai string
            'bulan' => 'required|between:1,12', // Validasi bulan sebagai angka 1-12
            'tahun' => 'required|digits:4', // Validasi tahun dengan 4 digit
        ]);

        $perkiraan = $request->perkiraan;
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        // $query = [
        //     "perkiraan" => $perkiraan,
        //     "tahun" => $tahun
        // ];
        $query  = DB::select("exec sp_webreportbukubesardetail :perkiraan,:bulan,:tahun", ['perkiraan' => $perkiraan, 'bulan' => $bulan, 'tahun' => $tahun]);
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
