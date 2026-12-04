<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Mahasiswa;

/**
 * Halaman pertama setelah login.
 */
class DashboardController extends Controller
{
    public function index()
    {
        // Angka ringkasan untuk kartu di bagian atas
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahJadwal = Jadwal::count();
        $totalSks = (int) Jadwal::sum('sks');
        $jumlahDosen = Jadwal::distinct()->count('dosen');

        // Jumlah mahasiswa per jurusan, dari yang terbanyak. Contoh: ['Sistem Informasi' => 2, ...]
        $perJurusan = Mahasiswa::pluck('jurusan')->countBy()->sortDesc();

        // Jadwal minggu ini, dikelompokkan per hari
        $daftarHari = Jadwal::HARI;
        $jadwalPerHari = Jadwal::orderBy('jam_mulai')->get()->groupBy('hari');

        // Nama hari ini dalam Bahasa Indonesia (Senin = 1 ... Minggu = 7). Hari Minggu tidak ada kuliah.
        $hariIni = $daftarHari[now()->dayOfWeekIso - 1] ?? null;

        // Lima mahasiswa yang terakhir ditambahkan
        $mahasiswaTerbaru = Mahasiswa::latest('id')->take(5)->get();

        // Tanggal hari ini, misalnya "Jumat, 4 Desember 2026".
        // Nama hari dan bulan diambil dalam Bahasa Indonesia lalu diterjemahkan lewat file lang/*.json,
        // karena library tanggal (Carbon) belum punya Bahasa Sunda.
        $sekarang = now()->locale('id');
        $tanggal = __($sekarang->dayName) . ', ' . $sekarang->day . ' ' . __($sekarang->monthName) . ' ' . $sekarang->year;

        return view('dashboard', compact(
            'jumlahMahasiswa', 'jumlahJadwal', 'totalSks', 'jumlahDosen',
            'perJurusan', 'daftarHari', 'jadwalPerHari', 'hariIni', 'mahasiswaTerbaru', 'tanggal'
        ));
    }
}
