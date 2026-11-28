# Tutorial Instalasi dan Menjalankan Aplikasi Akademik

Panduan ini menjelaskan langkah dari awal sampai akhir: menyiapkan tools, mengambil (clone) project
dari GitHub, menjalankan aplikasi, menjalankan pengujian, sampai alur kerja kelompok dengan Git
(Clone → Pull → Edit → Commit → Push).

Panduan ditulis untuk **Windows dengan XAMPP**. Perintah diketik di **Command Prompt**, **PowerShell**,
atau **Git Bash** (terminal bawaan Git). Jika ada perbedaan perintah, keduanya dituliskan.

Repository: `https://github.com/aplikasi-akademik-sic/aplikasi-akademik-dinda-suci-riandy`

## Daftar Isi

1. Install tools
2. Akun GitHub dan identitas Git
3. Clone repository
4. Menjalankan aplikasi
5. Menjalankan pengujian
6. Alur kerja kelompok: Pull, Edit, Commit, Push
7. Checklist praktikum
8. Masalah yang sering muncul
- Lampiran A: Cara project ini dibuat dari nol
- Lampiran B: Ringkasan perintah

---

## 1. Install Tools

Cukup dilakukan **sekali** di setiap laptop.

| Tools | Fungsi | Download |
|---|---|---|
| Git | Mengambil dan mengirim kode ke GitHub | https://git-scm.com/downloads |
| XAMPP (PHP 8.2 atau lebih baru) | PHP, MySQL, dan phpMyAdmin | https://www.apachefriends.org |
| Composer | Mengunduh library Laravel | https://getcomposer.org/download |
| Visual Studio Code (opsional) | Membuka dan mengedit kode | https://code.visualstudio.com |

### 1.1 Git
Jalankan installer Git. Semua pilihan boleh dibiarkan default, lalu klik Next sampai selesai.

### 1.2 XAMPP
Install XAMPP yang memakai **PHP 8.2 atau lebih baru**. Lokasi default: `C:\xampp`.

### 1.3 Composer
Jalankan `Composer-Setup.exe`. Saat diminta memilih PHP, pilih `C:\xampp\php\php.exe`
dan centang pilihan untuk menambahkan PHP ke PATH.

### 1.4 Aktifkan extension PHP
1. Buka file `C:\xampp\php\php.ini` dengan Notepad atau VS Code
   (atau dari XAMPP Control Panel: tombol **Config** di baris Apache → **PHP (php.ini)**).
2. Cari baris-baris berikut. Jika diawali titik koma (`;`), **hapus titik komanya**:
   ```
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_mysql
   extension=pdo_sqlite
   extension=zip
   ```
3. Simpan file.

### 1.5 Cek instalasi
**Tutup semua terminal**, buka terminal baru, lalu ketik:

```
git --version
php -v
composer -V
```

Ketiganya harus menampilkan nomor versi. `php -v` harus menunjukkan versi **8.2 atau lebih baru**.
Jika muncul `'php' is not recognized`, lihat bagian 8.

---

## 2. Akun GitHub dan Identitas Git

### 2.1 Akun GitHub
Buat akun di https://github.com jika belum punya.

### 2.2 Terima undangan repository
Repository ini **private** dan berada di organization `aplikasi-akademik-sic`.
Admin organization harus mengundang akun GitHub setiap anggota.
Terima undangannya lewat email atau di https://github.com/aplikasi-akademik-sic.

### 2.3 Atur identitas Git
Identitas ini dicatat di setiap commit, jadi isi dengan nama sendiri dan **email yang sama dengan akun GitHub**:

```
git config --global user.name "Nama Lengkap"
git config --global user.email "email-akun-github@contoh.com"
```

Cek hasilnya:

```
git config --global --list
```

---

## 3. Clone Repository

Clone artinya mengunduh repository dari GitHub ke laptop. Cukup dilakukan **sekali**.

1. Buka terminal, lalu masuk ke folder tempat project akan disimpan, misalnya folder Documents:
   ```
   cd Documents
   ```
2. Clone repository:
   ```
   git clone https://github.com/aplikasi-akademik-sic/aplikasi-akademik-dinda-suci-riandy.git
   ```
   Saat pertama kali, akan muncul jendela login GitHub. Login dengan akun yang sudah diundang,
   lalu klik **Authorize**.
3. Masuk ke folder project:
   ```
   cd aplikasi-akademik-dinda-suci-riandy
   ```
4. (Opsional) Buka di VS Code:
   ```
   code .
   ```

---

## 4. Menjalankan Aplikasi

Folder `vendor` (library Laravel) dan file `.env` (pengaturan) **tidak ikut tersimpan di GitHub**.
Karena itu setiap anggota membuatnya sendiri dengan langkah berikut.

### 4.1 Nyalakan MySQL
Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.

### 4.2 Buat database
1. Buka http://localhost/phpmyadmin
2. Klik **New** di panel kiri.
3. Isi nama database: `aplikasi_akademik`, lalu klik **Create**.

### 4.3 Install library Laravel
Di terminal (masih di folder project):

```
composer install
```

Perlu internet dan bisa memakan waktu beberapa menit.

### 4.4 Buat file pengaturan `.env`
Salin dari file contoh `.env.example`:

- Command Prompt:
  ```
  copy .env.example .env
  ```
- PowerShell atau Git Bash:
  ```
  cp .env.example .env
  ```

Pengaturan database di `.env` sudah disesuaikan untuk XAMPP:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aplikasi_akademik
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL di laptop memakai password, isi `DB_PASSWORD`.

### 4.5 Buat application key

```
php artisan key:generate
```

### 4.6 Buat tabel dan isi data awal

```
php artisan migrate --seed
```

Perintah ini membuat tabel `users`, `mahasiswa`, dan `jadwal`, lalu mengisi akun admin,
3 contoh mahasiswa, dan 3 contoh jadwal.

### 4.7 Jalankan aplikasi

```
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser, lalu login:

- Email: `admin@akademik.test`
- Password: `password`

Biarkan terminal tetap terbuka selama aplikasi dipakai. Untuk menghentikan, tekan **Ctrl + C** di terminal.

### 4.8 Menjalankan lagi di hari berikutnya
Cukup nyalakan MySQL di XAMPP, lalu jalankan `php artisan serve` di folder project.

Jika ingin mengembalikan data seperti awal (**semua data yang sudah diinput akan terhapus**):

```
php artisan migrate:fresh --seed
```

---

## 5. Menjalankan Pengujian

```
php artisan test
```

Hasil yang diharapkan: semua test lulus (`21 passed`).
Pengujian memakai database sementara (SQLite di memori), jadi **tidak mengubah data di MySQL**.

Daftar test case manual (black box) untuk diuji lewat browser ada di `docs/PENGUJIAN.md`.

---

## 6. Alur Kerja Kelompok: Pull, Edit, Commit, Push

Setiap anggota mengerjakan bagiannya, mencatat perubahan dengan commit, lalu mengirimnya ke repository bersama.

```
Clone → Pull → Edit → Commit → Push
```

| Langkah | Arti | Perintah |
|---|---|---|
| Clone | Mengunduh repository pertama kali (bagian 3) | `git clone <alamat-repo>` |
| Pull | Mengambil perubahan terbaru dari teman | `git pull` |
| Edit | Mengubah file di VS Code | (edit file seperti biasa) |
| Commit | Mencatat perubahan beserta keterangannya | `git add .` lalu `git commit -m "keterangan"` |
| Push | Mengirim commit ke GitHub | `git push` |

### 6.1 Latihan: setiap anggota membuat satu commit
Latihan ini sekaligus memenuhi checklist praktikum "minimal satu commit" dan "commit berhasil di-push".

1. Ambil perubahan terbaru:
   ```
   git pull
   ```
2. Buka `README.md`, cari tabel **Anggota Kelompok**, lalu isi kolom **Keterangan** di baris nama sendiri.
   Contoh: `Sudah clone, menjalankan aplikasi, dan push (29-11-2026)`.
3. Lihat file yang berubah:
   ```
   git status
   ```
4. Tandai file yang akan di-commit, lalu commit:
   ```
   git add README.md
   git commit -m "Isi keterangan anggota: Nama Sendiri"
   ```
5. Kirim ke GitHub:
   ```
   git push
   ```
6. Buka halaman repository di GitHub, klik **Commits**. Commit dengan nama sendiri harus muncul.

### 6.2 Jika push ditolak
Muncul pesan seperti `! [rejected] ... (fetch first)` artinya ada teman yang push lebih dulu.
Ambil perubahannya dulu, lalu push lagi:

```
git pull
git push
```

### 6.3 Jika terjadi conflict
Conflict terjadi jika dua orang mengubah baris yang sama. Git menandai bagian yang bentrok di file seperti ini:

```
<<<<<<< HEAD
isi versi sendiri
=======
isi versi teman
>>>>>>> ...
```

1. Buka file tersebut, pilih isi yang benar, lalu **hapus tanda** `<<<<<<<`, `=======`, dan `>>>>>>>`.
2. Simpan file, lalu:
   ```
   git add .
   git commit -m "Selesaikan conflict"
   git push
   ```

### 6.4 Kebiasaan yang baik
- Selalu `git pull` **sebelum** mulai mengedit.
- Tulis pesan commit yang jelas, misalnya `Tambah validasi jam selesai di form jadwal`.
- Jangan commit file `.env` (sudah otomatis diabaikan oleh `.gitignore`).
- Jika setelah `git pull` ada migration baru, jalankan `php artisan migrate`.
  Jika `composer.json` berubah, jalankan `composer install`.

---

## 7. Checklist Praktikum

| Checklist | Cara membuktikan |
|---|---|
| Akun GitHub siap | Bisa login di github.com dan sudah menerima undangan organization |
| Git terpasang dan identitas dikonfigurasi | `git --version` dan `git config --global --list` menampilkan nama dan email |
| Repository aplikasi kelompok dibuat | https://github.com/aplikasi-akademik-sic/aplikasi-akademik-dinda-suci-riandy |
| Repository lokal terhubung ke GitHub | `git remote -v` menampilkan alamat repository di atas |
| Minimal satu commit berhasil dibuat | `git log --oneline` menampilkan commit sendiri |
| Commit berhasil di-push ke GitHub | Commit muncul di halaman **Commits** repository |
| Anggota kelompok dapat melakukan clone/pull | Setiap anggota berhasil clone, dan `git pull` menampilkan `Already up to date.` |

---

## 8. Masalah yang Sering Muncul

| Pesan error | Penyebab | Solusi |
|---|---|---|
| `'php' is not recognized` | PHP belum ada di PATH | Tambahkan `C:\xampp\php` ke Environment Variables → Path, lalu buka terminal baru |
| `composer install` gagal karena `ext-fileinfo` atau `ext-zip` | Extension PHP belum aktif | Aktifkan di `php.ini` (bagian 1.4) |
| `could not find driver` | Extension `pdo_mysql` belum aktif | Aktifkan di `php.ini` |
| `SQLSTATE[HY000] [2002]` / `No connection could be made` | MySQL belum menyala | Start MySQL di XAMPP Control Panel |
| `Unknown database 'aplikasi_akademik'` | Database belum dibuat | Buat database (bagian 4.2) |
| `Access denied for user 'root'` | Password MySQL tidak cocok | Isi `DB_PASSWORD` di `.env` |
| `No application encryption key has been specified` | Key belum dibuat | `php artisan key:generate` |
| `Base table or view not found` | Tabel belum dibuat | `php artisan migrate --seed` |
| `Failed to listen on 127.0.0.1:8000` | Port 8000 sedang dipakai | `php artisan serve --port=8080`, lalu buka http://127.0.0.1:8080 |
| `php artisan test` gagal dengan `could not find driver` | Extension `pdo_sqlite` belum aktif | Aktifkan di `php.ini` |
| `Repository not found` saat clone | Belum diundang, undangan belum diterima, atau login dengan akun lain | Terima undangan, lalu coba lagi |
| MySQL tidak mau start di XAMPP | Port 3306 dipakai program lain | Tutup layanan MySQL lain, atau ubah port di XAMPP dan `DB_PORT` |

---

## Lampiran A: Cara Project Ini Dibuat dari Nol

Bagian ini menjelaskan bagaimana project dibuat, supaya setiap anggota memahami asal setiap file.

1. **Membuat project Laravel**
   ```
   composer create-project laravel/laravel:^12.0 aplikasi-akademik
   cd aplikasi-akademik
   ```
   Lalu pengaturan database di `.env` diubah ke MySQL (seperti bagian 4.4).

2. **Fitur A: Login & autentikasi**
   ```
   php artisan make:controller AuthController
   php artisan make:controller DashboardController
   ```
   Kemudian dibuat view `auth/login.blade.php`, `dashboard.blade.php`, layout `layouts/app.blade.php`,
   dan route login, logout, dashboard di `routes/web.php`.

3. **Fitur B: Data mahasiswa**
   ```
   php artisan make:migration create_mahasiswa_table
   php artisan make:model Mahasiswa
   php artisan make:controller MahasiswaController --resource
   php artisan make:seeder MahasiswaSeeder
   ```
   Kemudian dibuat view `mahasiswa/index`, `create`, `edit`, dan `_form`, lalu satu baris
   `Route::resource('mahasiswa', ...)` di `routes/web.php`.

4. **Fitur C: Jadwal perkuliahan**
   ```
   php artisan make:migration create_jadwal_table
   php artisan make:model Jadwal
   php artisan make:controller JadwalController --resource
   php artisan make:seeder JadwalSeeder
   ```
   Pola file dan route sama seperti fitur B.

5. **Bagian D: Pengujian**
   ```
   php artisan make:test LoginTest
   php artisan make:test MahasiswaTest
   php artisan make:test JadwalTest
   ```

6. **Menghubungkan project ke GitHub**
   ```
   git init
   git add .
   git commit -m "Buat project Laravel 12 sebagai dasar aplikasi akademik"
   git branch -M main
   git remote add origin https://github.com/aplikasi-akademik-sic/aplikasi-akademik-dinda-suci-riandy.git
   git push -u origin main
   ```
   Setelah itu setiap fitur di-commit terpisah, sehingga riwayatnya terlihat di halaman Commits.

---

## Lampiran B: Ringkasan Perintah

| Keperluan | Perintah |
|---|---|
| Clone repository | `git clone https://github.com/aplikasi-akademik-sic/aplikasi-akademik-dinda-suci-riandy.git` |
| Install library | `composer install` |
| Buat file `.env` | `copy .env.example .env` (CMD) atau `cp .env.example .env` |
| Buat application key | `php artisan key:generate` |
| Buat tabel dan data awal | `php artisan migrate --seed` |
| Reset data seperti awal | `php artisan migrate:fresh --seed` |
| Jalankan aplikasi | `php artisan serve` |
| Jalankan pengujian | `php artisan test` |
| Ambil perubahan terbaru | `git pull` |
| Lihat file yang berubah | `git status` |
| Commit | `git add .` lalu `git commit -m "keterangan"` |
| Kirim ke GitHub | `git push` |
| Lihat riwayat commit | `git log --oneline` |
| Lihat alamat repository | `git remote -v` |
