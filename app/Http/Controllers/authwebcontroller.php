<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class authwebcontroller extends Controller
{
    public function login()
    {
        return view('auth.signin');
    }

    public function dologin(Request $request)
    {
        // dd($request);

        // $user = Auth::user();
        // validasi
        $credentials = $request->validate([
            'email' => 'required|email',
            // 'username' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'email harus diisi',
            // 'username.required' => 'username harus diisi',
            'email.email' => 'email tidak valid',
            'password' => 'password harus diisi'
        ]);

        if (auth()->attempt($credentials)) {
            // dd(auth()->user()->role);
            // return;

            // buat ulang session login
            $request->session()->regenerate();
            // return redirect()->route('dashboard');
            // return "berhasil login";
            return redirect()->intended('/siapsoft');
        }
        return back()->with('error', 'email atau password salah');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
        // return redirect('/login');
    }


    public function cekrole()
    {



        // if (auth()->user()->role === 1) {
        //     // jika user admin
        //     return redirect()->intended('/admin');
        // } else if (auth()->user()->role === 0) {
        //     // jika user siswa
        //     return redirect()->intended('/siswa');
        // }
    }
}
