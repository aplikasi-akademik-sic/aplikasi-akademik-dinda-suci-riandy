<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian fitur tambahan: ganti bahasa dan tema.
 */
class PreferensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ganti_bahasa_disimpan_di_cookie(): void
    {
        $this->from('/login')
            ->post('/preferensi', ['bahasa' => 'en'])
            ->assertRedirect('/login')
            ->assertCookie('bahasa', 'en');
    }

    public function test_halaman_mengikuti_bahasa_yang_dipilih(): void
    {
        $this->withCookie('bahasa', 'en')->get('/login')
            ->assertOk()
            ->assertSee('Sign in to Academic App with your account.');

        $this->withCookie('bahasa', 'su')->get('/login')
            ->assertOk()
            ->assertSee('Asup ka Aplikasi Akademik nganggo akun Anjeun.');
    }

    public function test_pesan_validasi_ikut_diterjemahkan(): void
    {
        $this->withCookie('bahasa', 'en')
            ->post('/login', ['email' => '', 'password' => ''])
            ->assertSessionHasErrors(['email' => 'Email is required.']);
    }

    public function test_bahasa_bawaan_tetap_indonesia(): void
    {
        // Tanpa memilih bahasa, teks jumlah tetap Bahasa Indonesia (tidak ikut bahasa Inggris)
        $this->actingAs(User::factory()->create());
        Mahasiswa::create([
            'nim' => '2025999', 'nama' => 'Mahasiswa Uji', 'email' => 'uji@mahasiswa.ac.id',
            'jurusan' => 'Sistem Informasi', 'semester' => 1,
        ]);

        $this->get('/mahasiswa')->assertSee('1 mahasiswa terdaftar');
        $this->get('/dashboard')->assertSee('dari 1 jurusan');
    }

    public function test_ganti_tema_disimpan_dan_diterapkan(): void
    {
        $this->from('/login')
            ->post('/preferensi', ['tema' => 'dark'])
            ->assertRedirect('/login')
            ->assertCookie('tema', 'dark');

        $this->withCookie('tema', 'dark')->get('/login')
            ->assertSee('data-mode="dark"', false);
    }

    public function test_pilihan_yang_tidak_dikenal_ditolak(): void
    {
        $this->from('/login')
            ->post('/preferensi', ['bahasa' => 'fr', 'tema' => 'pink'])
            ->assertSessionHasErrors(['bahasa', 'tema'])
            ->assertCookieMissing('bahasa')
            ->assertCookieMissing('tema');
    }
}
