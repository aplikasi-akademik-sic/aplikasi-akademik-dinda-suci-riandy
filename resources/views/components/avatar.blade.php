{{--
    Lingkaran berisi inisial nama, misalnya "Andi Pratama" menjadi "AP".
    Warnanya dihitung dari nama, jadi orang yang sama selalu mendapat warna yang sama.
    Pemakaian: <x-avatar :name="$mhs->nama" />
--}}
@props(['name', 'size' => 'md'])

@php
    $inisial = collect(preg_split('/\s+/', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
    $warna = crc32($name) % 360;
@endphp

<span {{ $attributes->merge(['class' => 'avatar avatar-' . $size]) }} style="--hue: {{ $warna }}" aria-hidden="true">{{ $inisial }}</span>
