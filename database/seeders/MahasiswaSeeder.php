<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

/**
 * Fitur B: contoh data mahasiswa.
 */
class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim' => '2023001', 'nama' => 'Andi Pratama', 'email' => 'andi@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 5],
            ['nim' => '2023002', 'nama' => 'Bunga Lestari', 'email' => 'bunga@mahasiswa.test', 'jurusan' => 'Sistem Informasi', 'semester' => 5],
            ['nim' => '2024001', 'nama' => 'Cahya Nugraha', 'email' => 'cahya@mahasiswa.test', 'jurusan' => 'Teknik Informatika', 'semester' => 3],
        ];

        foreach ($data as $mhs) {
            // updateOrCreate: jika NIM sudah ada, datanya diperbarui (tidak dobel)
            Mahasiswa::updateOrCreate(['nim' => $mhs['nim']], $mhs);
        }
    }
}
