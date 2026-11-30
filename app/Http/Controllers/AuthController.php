<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dengan pesan bahasa Indonesia
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. DITARUH DI SINI: Cek username, password, dan role sesuai tab yang dipilih
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
            'role'     => $request->role,
        ])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // 3. Pesan jika username, password, atau tab role tidak cocok
        return back()->withErrors([
            'username' => 'Username, password, atau pilihan role Anda salah.',
        ])->onlyInput('username');
    }

     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}