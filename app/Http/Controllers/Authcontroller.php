<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;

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
            'token'     => $token,
            'message' => 'Login Berhasil'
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

    public function loginuser(Request $request)
    {
        // Buat validator manual
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Username harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        // Jika validasi gagal, gabungkan semua pesan error jadi satu
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->all()], 400);
        }

        $credentials = $request->only('email', 'password');
        // $user = User::where('email', $request->email)->first();

        // // Pastikan $user adalah objek model User, bukan array
        // if (! $user || ! Hash::check($request->password, $user->password)) {
        //     return response()->json(['error' => 'Unauthorized'], 401);
        // }

        // $token = auth()->attempt($credentials);
        // $token = auth('api')->attempt($credentials);
        try {
            if (!$token = auth('api')->attempt($credentials)) {
                return response()->json(['message' => ['Kredensial tidak valid']], 599);
            }
        } catch (JWTException $e) {
            return response()->json(['message' => ['tidak dapat membuat token']], 599);
        }

        // $user = Auth::user();
        return response()->json(['success'   => true, 'token' => $token,'message'=>'Login Berhasil']);
    }


    public function logoutuser(Request $request)
    {
        auth('api')->logout();
        return response()->json([
            'success'    => true
        ], 200);
    }
}
