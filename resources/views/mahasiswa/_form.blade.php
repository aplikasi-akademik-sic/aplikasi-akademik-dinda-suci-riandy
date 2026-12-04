{{--
    Isian form mahasiswa. Dipakai bersama oleh halaman tambah dan ubah.
    old('...') menampilkan lagi isian sebelumnya jika validasi gagal.
    Jika ada error, pesan error ditampilkan menggantikan petunjuk (hint).
--}}

<div class="form-section">
    <div class="form-section-head">
        <h2>{{ __('Identitas') }}</h2>
        <p>{{ __('NIM dan email tidak boleh sama dengan mahasiswa lain.') }}</p>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="nim">{{ __('NIM') }}</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}"
                   placeholder="{{ __('Contoh: :isi', ['isi' => '2025001']) }}" inputmode="numeric" @error('nim') aria-invalid="true" @enderror>
            @error('nim')
                <p class="error">{{ $message }}</p>
            @else
                <p class="hint">{{ __('Maksimal :jumlah karakter.', ['jumlah' => 20]) }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="nama">{{ __('Nama') }}</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama ?? '') }}"
                   placeholder="{{ __('Nama lengkap') }}" @error('nama') aria-invalid="true" @enderror>
            @error('nama')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="email">{{ __('Email') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email', $mahasiswa->email ?? '') }}"
                   placeholder="nama@mahasiswa.ac.id" @error('email') aria-invalid="true" @enderror>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <div class="form-section-head">
        <h2>{{ __('Akademik') }}</h2>
        <p>{{ __('Program studi dan semester yang sedang ditempuh.') }}</p>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="jurusan">{{ __('Jurusan') }}</label>
            <input type="text" id="jurusan" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan ?? '') }}"
                   placeholder="{{ __('Contoh: :isi', ['isi' => 'Sistem Informasi']) }}" @error('jurusan') aria-invalid="true" @enderror>
            @error('jurusan')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="semester">{{ __('Semester') }}</label>
            <input type="number" id="semester" name="semester" value="{{ old('semester', $mahasiswa->semester ?? '') }}"
                   min="1" max="14" placeholder="1–14" @error('semester') aria-invalid="true" @enderror>
            @error('semester')
                <p class="error">{{ $message }}</p>
            @else
                <p class="hint">{{ __('Angka :min sampai :max.', ['min' => 1, 'max' => 14]) }}</p>
            @enderror
        </div>
    </div>
</div>
