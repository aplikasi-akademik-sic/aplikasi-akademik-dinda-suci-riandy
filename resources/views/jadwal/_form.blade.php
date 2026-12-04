{{-- Isian form jadwal. Dipakai bersama oleh halaman tambah dan ubah. --}}

<div class="form-section">
    <div class="form-section-head">
        <h2>{{ __('Mata kuliah') }}</h2>
        <p>{{ __('Kode, nama, bobot SKS, dan dosen pengampu.') }}</p>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="kode_mk">{{ __('Kode Mata Kuliah') }}</label>
            <input type="text" id="kode_mk" name="kode_mk" value="{{ old('kode_mk', $jadwal->kode_mk ?? '') }}"
                   placeholder="{{ __('Contoh: :isi', ['isi' => 'SI102']) }}" @error('kode_mk') aria-invalid="true" @enderror>
            @error('kode_mk')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="sks">{{ __('SKS') }}</label>
            <input type="number" id="sks" name="sks" value="{{ old('sks', $jadwal->sks ?? '') }}"
                   min="1" max="6" placeholder="1–6" @error('sks') aria-invalid="true" @enderror>
            @error('sks')
                <p class="error">{{ $message }}</p>
            @else
                <p class="hint">{{ __('Angka :min sampai :max.', ['min' => 1, 'max' => 6]) }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="mata_kuliah">{{ __('Mata Kuliah') }}</label>
            <input type="text" id="mata_kuliah" name="mata_kuliah" value="{{ old('mata_kuliah', $jadwal->mata_kuliah ?? '') }}"
                   placeholder="{{ __('Contoh: :isi', ['isi' => 'Pengantar Sistem Informasi']) }}" @error('mata_kuliah') aria-invalid="true" @enderror>
            @error('mata_kuliah')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full">
            <label for="dosen">{{ __('Dosen Pengampu') }}</label>
            <input type="text" id="dosen" name="dosen" value="{{ old('dosen', $jadwal->dosen ?? '') }}"
                   placeholder="{{ __('Nama dan gelar, contoh: :isi', ['isi' => 'Andi Saputra, M.Kom.']) }}" @error('dosen') aria-invalid="true" @enderror>
            @error('dosen')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

<div class="form-section">
    <div class="form-section-head">
        <h2>{{ __('Waktu & ruang') }}</h2>
        <p>{{ __('Kuliah hanya Senin sampai Sabtu. Jam selesai harus setelah jam mulai.') }}</p>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="hari">{{ __('Hari') }}</label>
            <select id="hari" name="hari" @error('hari') aria-invalid="true" @enderror>
                <option value="">-- {{ __('Pilih hari') }} --</option>
                {{-- Nilai yang dikirim tetap Bahasa Indonesia (Senin, Selasa, ...), hanya teksnya yang diterjemahkan --}}
                @foreach ($daftarHari as $hari)
                    <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? '') == $hari)>{{ __($hari) }}</option>
                @endforeach
            </select>
            @error('hari')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="ruang">{{ __('Ruang') }}</label>
            <input type="text" id="ruang" name="ruang" value="{{ old('ruang', $jadwal->ruang ?? '') }}"
                   placeholder="{{ __('Contoh: :isi', ['isi' => 'Ruang 105']) }}" @error('ruang') aria-invalid="true" @enderror>
            @error('ruang')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nilai jam dari database berformat 08:00:00, diambil 5 karakter pertama saja --}}
        <div class="field">
            <label for="jam_mulai">{{ __('Jam Mulai') }}</label>
            <input type="time" id="jam_mulai" name="jam_mulai"
                   value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
                   @error('jam_mulai') aria-invalid="true" @enderror>
            @error('jam_mulai')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="jam_selesai">{{ __('Jam Selesai') }}</label>
            <input type="time" id="jam_selesai" name="jam_selesai"
                   value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
                   @error('jam_selesai') aria-invalid="true" @enderror>
            @error('jam_selesai')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
