<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

/**
 * Fitur C: Jadwal perkuliahan.
 * Menampilkan, menambah, mengubah, dan menghapus jadwal kuliah (CRUD).
 */
class JadwalController extends Controller
{
    // Menampilkan daftar jadwal, diurutkan dari Senin sampai Sabtu lalu jam mulai
    public function index()
    {
        $jadwal = Jadwal::orderBy('jam_mulai')->get()
            ->sortBy(fn ($item) => array_search($item->hari, Jadwal::HARI));

        return view('jadwal.index', compact('jadwal'));
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        return view('jadwal.create', ['daftarHari' => Jadwal::HARI]);
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        Jadwal::create($this->validasi($request));

        return redirect()->route('jadwal.index')
            ->with('success', __('Jadwal berhasil ditambahkan.'));
    }

    // Menampilkan form ubah jadwal
    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', ['jadwal' => $jadwal, 'daftarHari' => Jadwal::HARI]);
    }

    // Menyimpan perubahan jadwal
    public function update(Request $request, Jadwal $jadwal)
    {
        $jadwal->update($this->validasi($request));

        return redirect()->route('jadwal.index')
            ->with('success', __('Jadwal berhasil diubah.'));
    }

    // Menghapus jadwal
    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', __('Jadwal berhasil dihapus.'));
    }

    // Aturan isian form jadwal, dipakai saat tambah dan ubah
    private function validasi(Request $request): array
    {
        return $request->validate([
            'kode_mk' => 'required|max:20',
            'mata_kuliah' => 'required|max:100',
            'sks' => 'required|integer|between:1,6',
            'dosen' => 'required|max:100',
            'hari' => 'required|in:' . implode(',', Jadwal::HARI),
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruang' => 'required|max:50',
        ]);
    }
}
