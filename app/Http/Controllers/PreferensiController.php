<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * Pengaturan tampilan: ganti bahasa dan tema (terang / gelap / ikuti sistem).
 * Pilihan disimpan di cookie supaya tetap teringat walaupun pengguna sudah logout.
 * Pilihan diterapkan di setiap halaman oleh middleware TerapkanPreferensi.
 */
class PreferensiController extends Controller
{
    // Bahasa yang tersedia: kode => nama bahasa (ditulis dalam bahasanya sendiri)
    public const BAHASA = [
        'id' => 'Bahasa Indonesia',
        'en' => 'English',
        'su' => 'Basa Sunda',
    ];

    // Tema yang tersedia. "system" artinya mengikuti pengaturan terang/gelap di perangkat.
    public const TEMA = ['light', 'dark', 'system'];

    public function update(Request $request)
    {
        $data = $request->validate([
            'bahasa' => 'nullable|in:' . implode(',', array_keys(self::BAHASA)),
            'tema' => 'nullable|in:' . implode(',', self::TEMA),
        ]);

        // Simpan setiap pilihan yang dikirim ke cookie, berlaku 1 tahun (dalam menit)
        foreach ($data as $nama => $nilai) {
            if ($nilai) {
                Cookie::queue($nama, $nilai, 60 * 24 * 365);
            }
        }

        // Kembali ke halaman sebelumnya
        return back();
    }
}
