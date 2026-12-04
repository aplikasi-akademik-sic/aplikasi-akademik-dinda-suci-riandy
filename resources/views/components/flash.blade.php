{{-- Pesan berhasil atau gagal setelah sebuah aksi (dikirim controller lewat ->with(...)) --}}
@if (session('success'))
    <div class="alert alert-success" role="status">
        <x-icon name="check-circle" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <x-icon name="alert-circle" />
        <span>{{ session('error') }}</span>
    </div>
@endif
