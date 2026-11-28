<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk tabel "mahasiswa".
 */
class Mahasiswa extends Model
{
    // Nama tabel ditulis jelas, karena Laravel otomatis memakai bentuk jamak bahasa Inggris
    protected $table = 'mahasiswa';

    // Kolom yang boleh diisi dari form
    protected $fillable = ['nim', 'nama', 'email', 'jurusan', 'semester'];
}
