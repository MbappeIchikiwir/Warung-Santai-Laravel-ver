<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class RegisterController extends Controller
{
    public function __invoke(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user' // Tambah default role
        ]);

        if ($user) {
            try {
                $token = JWTAuth::fromUser($user);
                return response()->json([
                    'success' => true,
                    'user' => $user,
                    'token' => $token
                ], 201);
            } catch (JWTException $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat token'
                ], 500);
            }
        }

        return response()->json([
            'success' => false,
        ], 409);
    }
}
