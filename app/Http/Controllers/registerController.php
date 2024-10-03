<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class registerController extends Controller
{
    public function datadummy()
    {
        return [
            [
                "NoBukti" => "01240905001-PO",
                "Tanggal" => "2024-09-05 00:00:00.000",
                "Kodesupp" => "T00001",
                "NamaSupp" => "TIRTAKHLORINASI SUKSESINDO CV",
                "PPn" => "+",
                "Kodebrg" => "001003000001",
                "NAMABRG" => "AQUADES",
                "Satuan" => "PAIL",
                "Qnt" => "8.0000",
                "Harga" => "40000.00",
                "mdiskon" => "0.000000",
                "mdpp" => "320000.000000",
                "mppn" => "35200.000000",
                "mtotal" => "355200.000000"
            ],
            [
                "NoBukti" => "01240906001-PO",
                "Tanggal" => "2024-09-06 00:00:00.000",
                "Kodesupp" => "S00008",
                "NamaSupp" => "SINAR MULYA CV",
                "PPn" => "+",
                "Kodebrg" => "001003000001",
                "NAMABRG" => "AQUADES",
                "Satuan" => "PAIL",
                "Qnt" => "8.0000",
                "Harga" => "40000.00",
                "mdiskon" => "0.000000",
                "mdpp" => "320000.000000",
                "mppn" => "35200.000000",
                "mtotal" => "355200.000000"
            ],
        ];
    }

    public function getgudang()
    {
        
        $query = DB::table('dbgudang')->get();
        return response()->json($query);
    }

    public function registerpo(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $query  = DB::select("exec sp_RegisterPO :mulaitgl,:sampaitgl", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl]);
        return response()->json($query);
    }

    public function registerbeli(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;

        $query  = DB::select("exec sp_RegisterBeli :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerbelijasa(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;

        $query  = DB::select("exec sp_RegisterBeliJasa :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerreturbeli(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;
        // $query = $this->datadummy();
        $query  = DB::select("exec sp_RegisterRBeli :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerso(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $query = $this->datadummy();
        // $query  = DB::select("exec sp_RegisterSO :mulaitgl,:sampaitgl", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl]);
        return response()->json($query);
    }

    public function registerjual(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;

        // $query  = DB::select("exec sp_RegisterJual_sap :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        $query  = DB::select("exec sp_RegisterJualsap :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerreturjual(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;
        $query  = DB::select("exec sp_RegisterRjual :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        // $query  = DB::select("exec sp_RegisterJualsap :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerkoreksi(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;
        $query  = DB::select("exec sp_RegisterKoreksi :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registerrepacking(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $kodegdg = $request->kodegdg;
        $query  = DB::select("exec Sp_RegisterUkemas :mulaitgl,:sampaitgl,:kodegdg", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl, 'kodegdg' => $kodegdg]);
        return response()->json($query);
    }

    public function registercreditnote(Request $request)
    {
        $mulaitgl = $request->mulaitgl;
        $sampaitgl = $request->sampaitgl;
        $query  = DB::select("exec sp_RegisterKoreksi :mulaitgl,:sampaitgl", ["mulaitgl" => $mulaitgl, 'sampaitgl' => $sampaitgl]);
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
