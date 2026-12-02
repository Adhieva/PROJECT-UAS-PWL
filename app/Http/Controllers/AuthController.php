<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'usertype' => 'required|in:admin,kasir',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek username, password, tipe user sesuai tab, dan akun harus aktif
        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
            'usertype' => $request->usertype,
            'status'   => 'Aktif',
        ])) {
                $request->session()->regenerate();

                return Auth::user()->usertype === 'admin'
                    ? redirect()->intended(route('admin.dashboard'))
                    : redirect()->intended(route('kasir.katalog'));
                        }

        return back()->withErrors([
            'username' => 'Username, password, atau pilihan peran Anda salah.',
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