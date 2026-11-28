<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

/**
 * Halaman pertama setelah login.
 */
class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan jumlah data untuk ditampilkan di dashboard
        $jumlahMahasiswa = Mahasiswa::count();

        return view('dashboard', compact('jumlahMahasiswa'));
    }
}
