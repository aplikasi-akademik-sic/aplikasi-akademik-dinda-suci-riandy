<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PreferensiController;
use Illuminate\Support\Facades\Route;

// Daftar alamat (route) aplikasi ditulis di file ini.
// Route untuk setiap fitur ditambahkan oleh anggota yang mengerjakan fitur tersebut.

// Halaman awal langsung diarahkan ke halaman login
Route::redirect('/', '/login');

// Ganti bahasa dan tema. Bisa dipakai sebelum maupun sesudah login.
Route::post('/preferensi', [PreferensiController::class, 'update'])->name('preferensi');

// Fitur A: Login & autentikasi
// Hanya bisa dibuka oleh pengguna yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Semua route di dalam grup ini hanya bisa dibuka SETELAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Fitur B: Data mahasiswa
    // Satu baris ini membuat route daftar, tambah, simpan, ubah, perbarui, dan hapus
    Route::resource('mahasiswa', MahasiswaController::class)
        ->except('show')
        ->parameters(['mahasiswa' => 'mahasiswa']);

    // Fitur C: Jadwal perkuliahan
    Route::resource('jadwal', JadwalController::class)
        ->except('show')
        ->parameters(['jadwal' => 'jadwal']);
});
