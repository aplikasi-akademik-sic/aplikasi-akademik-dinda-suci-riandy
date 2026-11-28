# Pengujian Aplikasi Akademik

Bagian D: Dokumentasi & pengujian (Riandy Fauzi)

Pengujian dilakukan dengan dua cara:

1. **Pengujian otomatis** dengan fitur testing bawaan Laravel (PHPUnit).
2. **Pengujian manual black box** lewat browser, mengikuti tabel test case di bawah.

---

## 1. Pengujian Otomatis

Jalankan perintah berikut di folder proyek:

```
php artisan test
```

Pengujian otomatis memakai database SQLite di memori, jadi **tidak mengubah data di MySQL**.
Syaratnya, extension `pdo_sqlite` aktif di PHP (lihat Tutorial bagian 1).

| File test | Fitur yang diuji | Jumlah test |
|---|---|---|
| `tests/Feature/LoginTest.php` | A. Login & autentikasi | 7 |
| `tests/Feature/MahasiswaTest.php` | B. Data mahasiswa | 7 |
| `tests/Feature/JadwalTest.php` | C. Jadwal perkuliahan | 7 |

Jika semua berhasil, hasil akhirnya kira-kira seperti ini:

```
Tests:    21 passed
```

---

## 2. Pengujian Manual (Black Box)

Black box testing artinya aplikasi diuji dari sisi pengguna: masukkan input lewat browser,
lalu cocokkan hasilnya dengan hasil yang diharapkan, tanpa melihat kode.

Jenis uji:
- **Positif**: input benar, proses harus berhasil.
- **Negatif**: input salah, proses harus ditolak dengan pesan error.

Sebelum menguji, jalankan aplikasi sesuai `docs/TUTORIAL.md` dan login dengan
`admin@akademik.test` / `password`. Isi kolom **Hasil Aktual** dan **Status** (Lulus/Gagal) saat menguji.

### A. Login & autentikasi

| ID | Skenario | Langkah / Data | Hasil yang Diharapkan | Jenis | Hasil Aktual | Status |
|---|---|---|---|---|---|---|
| TC-A01 | Login dengan data benar | Email `admin@akademik.test`, password `password`, klik Login | Masuk ke halaman Dashboard | Positif | | |
| TC-A02 | Login dengan password salah | Email `admin@akademik.test`, password `salah123` | Tetap di halaman login, muncul "Email atau password salah." | Negatif | | |
| TC-A03 | Login dengan isian kosong | Kosongkan email dan password, klik Login | Muncul pesan "Email wajib diisi." dan "Password wajib diisi." | Negatif | | |
| TC-A04 | Buka dashboard tanpa login | Logout, lalu buka `http://127.0.0.1:8000/dashboard` | Diarahkan ke halaman login | Negatif | | |
| TC-A05 | Logout | Setelah login, klik tombol Logout di header | Kembali ke halaman login, muncul "Anda berhasil logout." | Positif | | |

### B. Data mahasiswa

| ID | Skenario | Langkah / Data | Hasil yang Diharapkan | Jenis | Hasil Aktual | Status |
|---|---|---|---|---|---|---|
| TC-B01 | Lihat daftar mahasiswa | Klik menu Mahasiswa | Tabel berisi NIM, nama, email, jurusan, semester | Positif | | |
| TC-B02 | Tambah mahasiswa | NIM `2025001`, nama `Dewi Anggraini`, email `dewi@mahasiswa.test`, jurusan `Sistem Informasi`, semester `1` | Data muncul di tabel, pesan "Data mahasiswa berhasil ditambahkan." | Positif | | |
| TC-B03 | Tambah dengan isian kosong | Klik Simpan tanpa mengisi apa pun | Muncul pesan wajib diisi di setiap kolom | Negatif | | |
| TC-B04 | NIM sudah dipakai | Tambah dengan NIM `2023001` (sudah ada) | Muncul pesan "NIM sudah digunakan." | Negatif | | |
| TC-B05 | Semester di luar batas | Tambah dengan semester `15` | Muncul pesan "Semester harus antara 1 sampai 14." | Negatif | | |
| TC-B06 | Ubah mahasiswa | Klik Ubah, ganti nama, klik Simpan Perubahan | Nama di tabel berubah, pesan "Data mahasiswa berhasil diubah." | Positif | | |
| TC-B07 | Hapus mahasiswa | Klik Hapus, pilih OK pada konfirmasi | Data hilang dari tabel, pesan "Data mahasiswa berhasil dihapus." | Positif | | |

### C. Jadwal perkuliahan

| ID | Skenario | Langkah / Data | Hasil yang Diharapkan | Jenis | Hasil Aktual | Status |
|---|---|---|---|---|---|---|
| TC-C01 | Lihat daftar jadwal | Klik menu Jadwal | Tabel berisi kode, mata kuliah, SKS, dosen, hari, jam, ruang | Positif | | |
| TC-C02 | Tambah jadwal | Kode `SI102`, mata kuliah `Pengantar Sistem Informasi`, SKS `2`, dosen `Andi Saputra, M.Kom.`, hari `Kamis`, jam `08:00` - `09:40`, ruang `Ruang 105` | Jadwal muncul di tabel, pesan "Jadwal berhasil ditambahkan." | Positif | | |
| TC-C03 | Tambah dengan isian kosong | Klik Simpan tanpa mengisi apa pun | Muncul pesan wajib diisi di setiap kolom | Negatif | | |
| TC-C04 | Jam selesai lebih awal | Jam mulai `10:00`, jam selesai `09:00` | Muncul pesan "Jam selesai harus lebih besar dari jam mulai." | Negatif | | |
| TC-C05 | Ubah jadwal | Klik Ubah, ganti ruang, klik Simpan Perubahan | Ruang di tabel berubah, pesan "Jadwal berhasil diubah." | Positif | | |
| TC-C06 | Hapus jadwal | Klik Hapus, pilih OK pada konfirmasi | Jadwal hilang dari tabel, pesan "Jadwal berhasil dihapus." | Positif | | |

---

## 3. Ringkasan Hasil

| Fitur | Jumlah test case | Lulus | Gagal |
|---|---|---|---|
| A. Login & autentikasi | 5 | | |
| B. Data mahasiswa | 7 | | |
| C. Jadwal perkuliahan | 6 | | |
| **Total** | **18** | | |

Penguji: ............................ Tanggal: ............................
