<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class layoutmenuweb extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->email;
        // $querydbmenu2 = DB::table('dbvflmenuweb')->where('userid', '=', $user)->orderBy('L1')->get();
        $querydbmenu2 = DB::select("exec sp_webmenuuser ? ", [$user]);

        $result = [
            'dbmenu2' => $querydbmenu2,
            'user' => $request->user()->email

        ];
        return response()->json($result);
    }
}
