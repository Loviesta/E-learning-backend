<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Fungsi untuk memproses login
    public function login(Request $request)
    {
        // 1. Validasi input dari frontend
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek apakah email & password cocok dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Cek role untuk menentukan halaman redirect
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/beranda'); // Jalur khusus admin
            }

            return redirect()->intended('/user/beranda'); // Jalur khusus user biasa
        }

        // Jika gagal login, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // Fungsi untuk logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}