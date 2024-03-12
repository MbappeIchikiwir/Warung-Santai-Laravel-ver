<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Authcontroller extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response([
                'success'   => false,
                'message' => [['These credentials do not match our records.']]
            ], 404);
        }
        $token = $user->createToken($user->name)->plainTextToken;

        $response = [
            'success'   => true,
            // 'user'      => $user,
            'token'     => $token
        ];
        // return $user->createToken($user->name)->plainTextToken;
        return response($response, 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        // auth()->logout();
        return response()->json([
            'success'    => true
        ], 200);
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'umur' => 'required'
        ]);
        $input = $request->all();
        return response()->json($input);
    }
}
