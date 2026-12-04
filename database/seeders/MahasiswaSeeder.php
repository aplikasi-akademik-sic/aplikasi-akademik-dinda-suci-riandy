<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

/**
 * Fitur B: contoh data mahasiswa.
 *
 * Data dibuat cukup beragam supaya semua bagian tampilan terisi:
 * - 3 jurusan dengan jumlah berbeda (grafik "Mahasiswa per jurusan" di dashboard)
 * - semester 1, 3, 5, dan 7
 * - nama panjang dan nama dengan tanda petik (Ma'ruf) untuk menguji tampilan dan konfirmasi hapus
 *
 * Sengaja TIDAK dipakai karena untuk test case manual di docs/PENGUJIAN.md:
 * NIM 2025001 dan email dewi@mahasiswa.test (TC-B02). NIM 2023001 dipakai TC-B04, jangan dihapus.
 */
class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Data awal
            ['nim' => '2023001', 'nama' => 'Andi Pratama', 'email' => 'andi@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 5],
            ['nim' => '2023002', 'nama' => 'Bunga Lestari', 'email' => 'bunga@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 5],
            ['nim' => '2024001', 'nama' => 'Cahya Nugraha', 'email' => 'cahya@mahasiswa.test', 'jurusan' => 'Teknik Informatika', 'semester' => 3],

            // Angkatan 2022 (semester 7)
            ['nim' => '2022001', 'nama' => 'Dimas Saputra', 'email' => 'dimas@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 7],
            ['nim' => '2022002', 'nama' => 'Fitri Handayani', 'email' => 'fitri@mahasiswa.test', 'jurusan' => 'Teknik Informatika', 'semester' => 7],

            // Angkatan 2023 (semester 5)
            ['nim' => '2023003', 'nama' => 'Galih Prasetyo', 'email' => 'galih@mahasiswa.test', 'jurusan' => 'Manajemen Informatika', 'semester' => 5],
            ['nim' => '2023004', 'nama' => 'Hana Safitri', 'email' => 'hana@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 5],

            // Angkatan 2024 (semester 3)
            ['nim' => '2024002', 'nama' => 'Irfan Maulana', 'email' => 'irfan@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 3],
            ['nim' => '2024003', 'nama' => 'Jihan Ramadhani', 'email' => 'jihan@mahasiswa.test', 'jurusan' => 'Manajemen Informatika', 'semester' => 3],
            ['nim' => '2024004', 'nama' => 'Kevin Wijaya', 'email' => 'kevin@mahasiswa.test', 'jurusan' => 'Teknik Informatika', 'semester' => 3],
            ['nim' => '2024005', 'nama' => "Ahmad Ma'ruf Hidayat", 'email' => 'maruf@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 3],

            // Angkatan 2025 (semester 1). NIM 2025001 sengaja dikosongkan untuk TC-B02.
            ['nim' => '2025002', 'nama' => 'Laras Kusuma Wardhani', 'email' => 'laras@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 1],
            ['nim' => '2025003', 'nama' => 'Muhammad Rizky Ramadhan', 'email' => 'rizky@mahasiswa.test', 'jurusan' => 'Teknik Informatika', 'semester' => 1],
            ['nim' => '2025004', 'nama' => 'Nadia Putri Maharani', 'email' => 'nadia@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 1],
        ];

        foreach ($data as $mhs) {
            // updateOrCreate: jika NIM sudah ada, datanya diperbarui (tidak dobel)
            Mahasiswa::updateOrCreate(['nim' => $mhs['nim']], $mhs);
        }
    }
}
