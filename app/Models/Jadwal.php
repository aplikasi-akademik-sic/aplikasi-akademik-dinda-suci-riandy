<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk tabel "jadwal" (jadwal perkuliahan).
 */
class Jadwal extends Model
{
    // Pilihan hari kuliah, dipakai di form dan validasi
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    protected $table = 'jadwal';

    protected $fillable = [
        'kode_mk', 'mata_kuliah', 'sks', 'dosen', 'hari', 'jam_mulai', 'jam_selesai', 'ruang',
    ];
}
