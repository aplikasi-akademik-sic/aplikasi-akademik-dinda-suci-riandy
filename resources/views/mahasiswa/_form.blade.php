{{--
    Isian form mahasiswa. Dipakai bersama oleh halaman tambah dan ubah.
    old('...') menampilkan lagi isian sebelumnya jika validasi gagal.
--}}

<label for="nim">NIM</label>
<input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}">
@error('nim')
    <div class="error">{{ $message }}</div>
@enderror

<label for="nama">Nama</label>
<input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama ?? '') }}">
@error('nama')
    <div class="error">{{ $message }}</div>
@enderror

<label for="email">Email</label>
<input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email ?? '') }}">
@error('email')
    <div class="error">{{ $message }}</div>
@enderror

<label for="jurusan">Jurusan</label>
<input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan ?? '') }}">
@error('jurusan')
    <div class="error">{{ $message }}</div>
@enderror

<label for="semester">Semester</label>
<input type="number" id="semester" name="semester" value="{{ old('semester', $mahasiswa->semester ?? '') }}">
@error('semester')
    <div class="error">{{ $message }}</div>
@enderror
