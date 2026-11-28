<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Mengisi data awal ke database.
 * Dijalankan dengan: php artisan db:seed (atau php artisan migrate --seed)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin untuk login pertama kali.
        // Password otomatis diubah menjadi hash oleh model User.
        User::updateOrCreate(
            ['email' => 'admin@akademik.test'],
            ['name' => 'Administrator', 'password' => 'password']
        );

        // Contoh data dari setiap fitur
        $this->call(MahasiswaSeeder::class);
        $this->call(JadwalSeeder::class);
    }
}
