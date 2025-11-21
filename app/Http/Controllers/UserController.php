<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $data = DB::select("select * from users");
        return response()->json($data);
    }
    public function updateUser(Request $request)
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();


    return response()->json([
        'message' => 'User berhasil diupdate',
        'user' => $user
    ]);
}

    public function storeKapal(Request $request)
{
    // Validasi data kapal jika perlu
    $validated = $request->validate([
        'nama_kapal' => 'required|string|max:255',
        'tipe' => 'required|string|max:100',
        'kapasitas' => 'nullable|integer'
    ]);

    // Simulasikan penyimpanan (nanti bisa diganti dengan model Kapal)
    return response()->json([
        'message' => 'Data kapal berhasil disimpan',
        'data' => $validated
    ]);
}
    public function getKapalByUserId()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['message' => 'User tidak ditemukan'], 404);
    }

    // Jika kamu punya relasi User->kapal, misal: $user->kapal
    // $kapalList = $user->kapal;

    // Untuk simulasi:
    $kapalList = [
        ['id' => 1, 'nama_kapal' => 'Kapal Laut 1'],
        ['id' => 2, 'nama_kapal' => 'Kapal Laut 2'],
    ];

    return response()->json([
        'message' => 'Data kapal berhasil diambil',
        'data' => $kapalList
    ]);
}
    public function adduserskapal(Request $request)
{
    // Validasi atau proses penyimpanan data
    return response()->json(['message' => 'Berhasil menambahkan kapal user']);
}

}

