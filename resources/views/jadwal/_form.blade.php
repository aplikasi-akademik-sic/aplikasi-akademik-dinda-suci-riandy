{{-- Isian form jadwal. Dipakai bersama oleh halaman tambah dan ubah. --}}

<label for="kode_mk">Kode Mata Kuliah</label>
<input type="text" id="kode_mk" name="kode_mk" value="{{ old('kode_mk', $jadwal->kode_mk ?? '') }}">
@error('kode_mk')
    <div class="error">{{ $message }}</div>
@enderror

<label for="mata_kuliah">Mata Kuliah</label>
<input type="text" id="mata_kuliah" name="mata_kuliah" value="{{ old('mata_kuliah', $jadwal->mata_kuliah ?? '') }}">
@error('mata_kuliah')
    <div class="error">{{ $message }}</div>
@enderror

<label for="sks">SKS</label>
<input type="number" id="sks" name="sks" value="{{ old('sks', $jadwal->sks ?? '') }}">
@error('sks')
    <div class="error">{{ $message }}</div>
@enderror

<label for="dosen">Dosen Pengampu</label>
<input type="text" id="dosen" name="dosen" value="{{ old('dosen', $jadwal->dosen ?? '') }}">
@error('dosen')
    <div class="error">{{ $message }}</div>
@enderror

<label for="hari">Hari</label>
<select id="hari" name="hari">
    <option value="">-- Pilih hari --</option>
    @foreach ($daftarHari as $hari)
        <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? '') == $hari)>{{ $hari }}</option>
    @endforeach
</select>
@error('hari')
    <div class="error">{{ $message }}</div>
@enderror

{{-- Nilai jam dari database berformat 08:00:00, diambil 5 karakter pertama saja --}}
<label for="jam_mulai">Jam Mulai</label>
<input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
@error('jam_mulai')
    <div class="error">{{ $message }}</div>
@enderror

<label for="jam_selesai">Jam Selesai</label>
<input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}">
@error('jam_selesai')
    <div class="error">{{ $message }}</div>
@enderror

<label for="ruang">Ruang</label>
<input type="text" id="ruang" name="ruang" value="{{ old('ruang', $jadwal->ruang ?? '') }}">
@error('ruang')
    <div class="error">{{ $message }}</div>
@enderror
