<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class SyncdataController extends Controller
{
    public function syncitem(Request $request)
    {
        // Validasi input sebelum insert, pastiin KDSubGroup ada
        $validator = Validator::make($request->all(), [
            'KDSubGroup' => 'required|string|max:255', // Ganti sesuai field lo
            // Tambah field lain dari Moka sync, misal
            'nama_menu' => 'required|string',
            'harga' => 'required|numeric',
            // dst...
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->messages());
        }

        try {
            // Jalankan stored procedure dengan parameter dari request
            DB::statement('SET NOCOUNT ON; exec sp_insertMenuMoka @KDSubGroup = ?, @nama_menu = ?, @harga = ? /* tambah param lain */', [
                $request->KDSubGroup,
                $request->nama_menu,
                $request->harga,
                // Tambah param lain sesuai SP lo
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sync item berhasil'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error sync item: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal sync item: ' . $e->getMessage()
            ], 500);
        }
    }
}
