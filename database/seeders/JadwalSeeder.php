<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

/**
 * Fitur C: contoh data jadwal perkuliahan.
 */
class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_mk' => 'IF101', 'mata_kuliah' => 'Algoritma dan Pemrograman', 'sks' => 3, 'dosen' => 'Rina Wulandari, M.Kom.', 'hari' => 'Senin', 'jam_mulai' => '08:00', 'jam_selesai' => '10:30', 'ruang' => 'Lab 1'],
            ['kode_mk' => 'SI201', 'mata_kuliah' => 'Basis Data', 'sks' => 3, 'dosen' => 'Budi Hartono, M.Kom.', 'hari' => 'Selasa', 'jam_mulai' => '10:00', 'jam_selesai' => '12:30', 'ruang' => 'Ruang 201'],
            ['kode_mk' => 'SI301', 'mata_kuliah' => 'Pemrograman Web', 'sks' => 3, 'dosen' => 'Sari Dewi, M.Kom.', 'hari' => 'Rabu', 'jam_mulai' => '13:00', 'jam_selesai' => '15:30', 'ruang' => 'Lab 2'],
        ];

        foreach ($data as $item) {
            // Jika kode mata kuliah dan hari yang sama sudah ada, datanya diperbarui
            Jadwal::updateOrCreate(['kode_mk' => $item['kode_mk'], 'hari' => $item['hari']], $item);
        }
    }
}
