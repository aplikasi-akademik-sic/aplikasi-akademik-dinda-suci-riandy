# Aplikasi Akademik Sederhana

Proyek kelompok mata kuliah Collaborative Computing, Kelas SI C.
Aplikasi web sederhana untuk login, mengelola data mahasiswa, dan mengelola jadwal perkuliahan.

**Teknologi:** Laravel 12 (PHP 8.2 atau lebih baru), MySQL, Blade, dan CSS biasa (tanpa npm).

## Pembagian Tugas

| Bagian | Fitur | Penanggung jawab |
|---|---|---|
| A | Login & autentikasi | Dinda Tarwiyah |
| B | Data mahasiswa | Dinda Tarwiyah |
| C | Jadwal/perkuliahan | Suci Aura Puspitasari |
| D | Dokumentasi & pengujian | Riandy Fauzi |

## Cara Menjalankan

Langkah lengkap dari nol (install tools sampai aplikasi jalan) ada di **[docs/TUTORIAL.md](docs/TUTORIAL.md)**.

Ringkasnya, setelah repository di-clone dan database `aplikasi_akademik` dibuat di MySQL:

```
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu login dengan:

- Email: `admin@akademik.test`
- Password: `password`

## Pengujian

```
php artisan test
```

Daftar test case manual (black box) ada di **[docs/PENGUJIAN.md](docs/PENGUJIAN.md)**.

## Letak File Setiap Fitur

| Fitur | Route | Controller | View | Database |
|---|---|---|---|---|
| A. Login | `routes/web.php` | `app/Http/Controllers/AuthController.php` | `resources/views/auth/login.blade.php` | tabel `users` (bawaan Laravel) |
| B. Mahasiswa | `routes/web.php` | `app/Http/Controllers/MahasiswaController.php` | `resources/views/mahasiswa/` | `database/migrations/..._create_mahasiswa_table.php` |
| C. Jadwal | `routes/web.php` | `app/Http/Controllers/JadwalController.php` | `resources/views/jadwal/` | `database/migrations/..._create_jadwal_table.php` |

File bersama:
- `resources/views/layouts/app.blade.php`: kerangka halaman (header, menu, pesan)
- `public/css/app.css`: tampilan
- `lang/id/validation.php`: pesan error dalam Bahasa Indonesia
- `database/seeders/`: data awal (akun admin, contoh mahasiswa, contoh jadwal)

## Anggota Kelompok

Setiap anggota mengisi kolom Keterangan di bawah sebagai latihan alur Git
(lihat Tutorial bagian 6).

| Nama | Bagian | Keterangan |
|---|---|---|
| Dinda Tarwiyah | A, B | |
| Suci Aura Puspitasari | C | |
| Riandy Fauzi | D | |
