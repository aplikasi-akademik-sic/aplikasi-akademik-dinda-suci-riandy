<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

/**
 * Fitur B: Data mahasiswa.
 * Menampilkan, menambah, mengubah, dan menghapus data mahasiswa (CRUD).
 */
class MahasiswaController extends Controller
{
    // Menampilkan daftar mahasiswa
    public function index()
    {
        $mahasiswa = Mahasiswa::orderBy('nim')->get();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan mahasiswa baru dari form tambah
    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|max:20|unique:mahasiswa,nim',
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100|unique:mahasiswa,email',
            'jurusan' => 'required|max:100',
            'semester' => 'required|integer|between:1,14',
        ]);

        Mahasiswa::create($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', __('Data mahasiswa berhasil ditambahkan.'));
    }

    // Menampilkan form ubah mahasiswa
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Menyimpan perubahan dari form ubah
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            // Data mahasiswa ini sendiri tidak dihitung sebagai duplikat
            'nim' => 'required|max:20|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama' => 'required|max:100',
            'email' => 'required|email|max:100|unique:mahasiswa,email,' . $mahasiswa->id,
            'jurusan' => 'required|max:100',
            'semester' => 'required|integer|between:1,14',
        ]);

        $mahasiswa->update($data);

        return redirect()->route('mahasiswa.index')
            ->with('success', __('Data mahasiswa berhasil diubah.'));
    }

    // Menghapus mahasiswa
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', __('Data mahasiswa berhasil dihapus.'));
    }
}
