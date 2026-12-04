{{--
    Tombol ganti tema dan bahasa. Dipakai di header (setelah login) dan di halaman login.
    Setiap tombol mengirim form ke route "preferensi", lalu pilihan disimpan di cookie.
--}}
@php
    $temaAktif = $tema ?? 'system';
    $bahasaAktif = app()->getLocale();
    $pilihanTema = [
        'light' => ['ikon' => 'sun', 'label' => __('Terang')],
        'dark' => ['ikon' => 'moon', 'label' => __('Gelap')],
        'system' => ['ikon' => 'monitor', 'label' => __('Ikuti sistem')],
    ];
@endphp

<div class="prefs">
    {{-- Tema: tiga tombol, yang sedang dipakai ditandai aria-pressed="true" --}}
    <form action="{{ route('preferensi') }}" method="POST" class="segmented" role="group" aria-label="{{ __('Tema') }}">
        @csrf
        @foreach ($pilihanTema as $nilai => $pilihan)
            <button type="submit" name="tema" value="{{ $nilai }}"
                    title="{{ __('Tema') }}: {{ $pilihan['label'] }}" aria-label="{{ __('Tema') }}: {{ $pilihan['label'] }}"
                    aria-pressed="{{ $temaAktif === $nilai ? 'true' : 'false' }}">
                <x-icon :name="$pilihan['ikon']" size="15" />
            </button>
        @endforeach
    </form>

    {{-- Bahasa: menu dropdown memakai elemen <details> bawaan HTML --}}
    <details class="dropdown">
        <summary class="dropdown-toggle" title="{{ __('Bahasa') }}" aria-label="{{ __('Bahasa') }}">
            <x-icon name="globe" size="16" />
            <span>{{ strtoupper($bahasaAktif) }}</span>
            <x-icon name="chevron-down" size="14" />
        </summary>

        <form action="{{ route('preferensi') }}" method="POST" class="dropdown-menu">
            @csrf
            <p class="dropdown-label">{{ __('Bahasa') }}</p>
            @foreach (\App\Http\Controllers\PreferensiController::BAHASA as $kode => $nama)
                <button type="submit" name="bahasa" value="{{ $kode }}" lang="{{ $kode }}"
                        @class(['dropdown-item', 'active' => $bahasaAktif === $kode])
                        aria-current="{{ $bahasaAktif === $kode ? 'true' : 'false' }}">
                    <span>{{ $nama }}</span>
                    @if ($bahasaAktif === $kode)
                        <x-icon name="check" size="15" />
                    @endif
                </button>
            @endforeach
        </form>
    </details>
</div>
