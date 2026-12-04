<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

/**
 * Fitur C: contoh data jadwal perkuliahan.
 *
 * Data dibuat supaya semua bagian tampilan terisi:
 * - setiap hari Senin sampai Sabtu ada 2 kelas (jadwal mingguan di dashboard tidak ada yang kosong)
 * - urutan input sengaja diacak, untuk menunjukkan daftar tetap urut per hari lalu jam mulai
 * - SKS 2 dan 3, beberapa dosen mengajar lebih dari satu mata kuliah
 * - nama mata kuliah panjang untuk menguji tampilan kartu jadwal
 *
 * Kode SI102 sengaja TIDAK dipakai karena untuk test case manual TC-C02 di docs/PENGUJIAN.md.
 * IF101 dipakai TC-C01, jangan dihapus.
 */
class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Data awal
            ['kode_mk' => 'IF101', 'mata_kuliah' => 'Algoritma dan Pemrograman', 'sks' => 3, 'dosen' => 'Rina Wulandari, M.Kom.', 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '10:30', 'ruang' => 'Lab 1'],
            ['kode_mk' => 'SI201', 'mata_kuliah' => 'Basis Data', 'sks' => 3, 'dosen' => 'Budi Hartono, M.Kom.', 'hari' => 'Selasa', 'jam_mulai' => '10:00', 'jam_selesai' => '12:30', 'ruang' => 'Ruang 201'],
            ['kode_mk' => 'SI301', 'mata_kuliah' => 'Pemrograman Web', 'sks' => 3, 'dosen' => 'Sari Dewi, M.Kom.', 'hari' => 'Rabu', 'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'ruang' => 'Lab 2'],

            // Tambahan, supaya setiap hari terisi
            ['kode_mk' => 'SI202', 'mata_kuliah' => 'Analisis dan Perancangan Sistem Informasi', 'sks' => 3, 'dosen' => 'Rina Wulandari, M.Kom.', 'hari' => 'Senin', 'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'ruang' => 'Ruang 202'],
            ['kode_mk' => 'IF103', 'mata_kuliah' => 'Matematika Diskrit', 'sks' => 2, 'dosen' => 'Agus Setiawan, M.T.', 'hari' => 'Selasa', 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'ruang' => 'Ruang 203'],
            ['kode_mk' => 'SI303', 'mata_kuliah' => 'Interaksi Manusia dan Komputer', 'sks' => 3, 'dosen' => 'Sari Dewi, M.Kom.', 'hari' => 'Rabu', 'jam_mulai' => '08:00', 'jam_selesai' => '10:30', 'ruang' => 'Ruang 201'],
            ['kode_mk' => 'SI305', 'mata_kuliah' => 'Manajemen Proyek Sistem Informasi', 'sks' => 3, 'dosen' => 'Budi Hartono, M.Kom.', 'hari' => 'Kamis', 'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'ruang' => 'Ruang 204'],
            ['kode_mk' => 'SI304', 'mata_kuliah' => 'Collaborative Computing', 'sks' => 2, 'dosen' => 'Lina Marlina, M.Kom.', 'hari' => 'Kamis', 'jam_mulai' => '10:00', 'jam_selesai' => '11:40', 'ruang' => 'Lab 2'],
            ['kode_mk' => 'SI306', 'mata_kuliah' => 'Statistika dan Probabilitas', 'sks' => 2, 'dosen' => 'Agus Setiawan, M.T.', 'hari' => 'Jumat', 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'ruang' => 'Ruang 202'],
            // Jumat siang dimulai setelah istirahat salat Jumat
            ['kode_mk' => 'IF204', 'mata_kuliah' => 'Jaringan Komputer', 'sks' => 3, 'dosen' => 'Hendra Gunawan, M.Kom.', 'hari' => 'Jumat', 'jam_mulai' => '13:30', 'jam_selesai' => '16:00', 'ruang' => 'Lab 3'],
            ['kode_mk' => 'SI402', 'mata_kuliah' => 'Kewirausahaan', 'sks' => 2, 'dosen' => 'Yuni Kartika, M.M.', 'hari' => 'Sabtu', 'jam_mulai' => '10:00', 'jam_selesai' => '11:40', 'ruang' => 'Ruang 101'],
            ['kode_mk' => 'SI401', 'mata_kuliah' => 'Etika Profesi', 'sks' => 2, 'dosen' => 'Yuni Kartika, M.M.', 'hari' => 'Sabtu', 'jam_mulai' => '08:00', 'jam_selesai' => '09:40', 'ruang' => 'Ruang 101'],
        ];

        foreach ($data as $item) {
            // Jika kode mata kuliah dan hari yang sama sudah ada, datanya diperbarui
            Jadwal::updateOrCreate(['kode_mk' => $item['kode_mk'], 'hari' => $item['hari']], $item);
        }
    }
}
