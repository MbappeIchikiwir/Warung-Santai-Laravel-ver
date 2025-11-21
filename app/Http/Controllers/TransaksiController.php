<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class TransaksiController extends Controller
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

    
}
