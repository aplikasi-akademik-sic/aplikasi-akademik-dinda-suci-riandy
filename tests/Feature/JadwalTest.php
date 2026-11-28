<?php

namespace Tests\Feature;

use App\Models\Jadwal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian Fitur C: Jadwal perkuliahan.
 */
class JadwalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function dataJadwal(array $ubah = []): array
    {
        return array_merge([
            'kode_mk' => 'UJI01',
            'mata_kuliah' => 'Mata Kuliah Uji',
            'sks' => 3,
            'dosen' => 'Dosen Uji',
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:30',
            'ruang' => 'Ruang Uji',
        ], $ubah);
    }

    public function test_daftar_jadwal_tampil(): void
    {
        Jadwal::create($this->dataJadwal());

        $this->get('/jadwal')
            ->assertOk()
            ->assertSee('Mata Kuliah Uji')
            ->assertSee('08:00 - 10:30');
    }

    public function test_tambah_jadwal_berhasil(): void
    {
        $this->post('/jadwal', $this->dataJadwal())
            ->assertRedirect(route('jadwal.index'));

        $this->assertDatabaseHas('jadwal', ['kode_mk' => 'UJI01', 'hari' => 'Senin']);
    }

    public function test_tambah_jadwal_gagal_jika_kosong(): void
    {
        $this->post('/jadwal', [])
            ->assertSessionHasErrors(['kode_mk', 'mata_kuliah', 'sks', 'dosen', 'hari', 'jam_mulai', 'jam_selesai', 'ruang']);
    }

    public function test_jam_selesai_harus_lebih_besar_dari_jam_mulai(): void
    {
        $this->post('/jadwal', $this->dataJadwal(['jam_mulai' => '10:00', 'jam_selesai' => '09:00']))
            ->assertSessionHasErrors('jam_selesai');
    }

    public function test_hari_harus_senin_sampai_sabtu(): void
    {
        $this->post('/jadwal', $this->dataJadwal(['hari' => 'Minggu']))
            ->assertSessionHasErrors('hari');
    }

    public function test_ubah_jadwal_berhasil(): void
    {
        $jadwal = Jadwal::create($this->dataJadwal());

        $this->put('/jadwal/' . $jadwal->id, $this->dataJadwal(['ruang' => 'Lab Baru']))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('jadwal.index'));

        $this->assertDatabaseHas('jadwal', ['id' => $jadwal->id, 'ruang' => 'Lab Baru']);
    }

    public function test_hapus_jadwal_berhasil(): void
    {
        $jadwal = Jadwal::create($this->dataJadwal());

        $this->delete('/jadwal/' . $jadwal->id)
            ->assertRedirect(route('jadwal.index'));

        $this->assertDatabaseMissing('jadwal', ['id' => $jadwal->id]);
    }
}
