<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian Fitur B: Data mahasiswa.
 */
class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    // Dijalankan sebelum setiap test: login dulu sebagai admin
    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    // Contoh isian form yang benar
    private function dataMahasiswa(array $ubah = []): array
    {
        return array_merge([
            'nim' => '2023999',
            'nama' => 'Mahasiswa Uji',
            'email' => 'uji@mahasiswa.test',
            'jurusan' => 'Sistem Informasi',
            'semester' => 5,
        ], $ubah);
    }

    public function test_daftar_mahasiswa_tampil(): void
    {
        Mahasiswa::create($this->dataMahasiswa());

        $this->get('/mahasiswa')
            ->assertOk()
            ->assertSee('Mahasiswa Uji');
    }

    public function test_tambah_mahasiswa_berhasil(): void
    {
        $this->post('/mahasiswa', $this->dataMahasiswa())
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseHas('mahasiswa', ['nim' => '2023999']);
    }

    public function test_tambah_mahasiswa_gagal_jika_kosong(): void
    {
        $this->post('/mahasiswa', [])
            ->assertSessionHasErrors(['nim', 'nama', 'email', 'jurusan', 'semester']);
    }

    public function test_nim_tidak_boleh_sama(): void
    {
        Mahasiswa::create($this->dataMahasiswa());

        $this->post('/mahasiswa', $this->dataMahasiswa(['email' => 'lain@mahasiswa.test']))
            ->assertSessionHasErrors('nim');
    }

    public function test_semester_harus_antara_1_sampai_14(): void
    {
        $this->post('/mahasiswa', $this->dataMahasiswa(['semester' => 15]))
            ->assertSessionHasErrors('semester');
    }

    public function test_ubah_mahasiswa_berhasil_dengan_nim_sendiri(): void
    {
        $mahasiswa = Mahasiswa::create($this->dataMahasiswa());

        // NIM tidak diubah, hanya nama: tidak boleh dianggap duplikat
        $this->put('/mahasiswa/' . $mahasiswa->id, $this->dataMahasiswa(['nama' => 'Nama Baru']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseHas('mahasiswa', ['id' => $mahasiswa->id, 'nama' => 'Nama Baru']);
    }

    public function test_hapus_mahasiswa_berhasil(): void
    {
        $mahasiswa = Mahasiswa::create($this->dataMahasiswa());

        $this->delete('/mahasiswa/' . $mahasiswa->id)
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseMissing('mahasiswa', ['id' => $mahasiswa->id]);
    }
}
