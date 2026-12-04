<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Fitur A: Login & autentikasi.
 * Mengatur proses masuk (login) dan keluar (logout) dari aplikasi.
 */
class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses isian form login
    public function login(Request $request)
    {
        // 1. Cek isian form: email dan password wajib diisi
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cocokkan email dan password dengan data di tabel users
        if (Auth::attempt($data)) {
            // 3. Login berhasil: buat ulang session demi keamanan, lalu buka dashboard
            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        // 4. Login gagal: kembali ke form login dengan pesan error
        return back()
            ->withErrors(['email' => __('Email atau password salah.')])
            ->onlyInput('email');
    }

    // Keluar dari aplikasi
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session lama supaya halaman sebelumnya tidak bisa dibuka lagi
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', __('Anda berhasil logout.'));
    }
}
