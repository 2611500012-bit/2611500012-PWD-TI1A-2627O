# Pertemuan 12 - CRUD CREATE: Penyimpanan Data dengan MySQLi Prepared Statement

- **Nama:** Indra Heriansyah
- **NIM:** 2611500012
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)

## Log Pengembangan dan Pengujian Bertahap

### Tahap 0: Persiapan Baseline, Direktori, dan Basis Data (Bagian B.1 – B.3)
- **Kondisi Awal & Direktori:** Seluruh berkas dari `pertemuan-11\` telah disalin ke direktori `pertemuan-12\` (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `db_pwd_2611500012.sql`, dan folder `img\`). Direktori `pertemuan-11\` dipertahankan tanpa perubahan sebagai baseline.
- **Konfigurasi Koneksi & Tampilan:** Memperbarui `pertemuan-12\koneksi.php` dengan menambahkan pengaturan charset `utf8mb4` serta menambahkan styling `.form-feedback-success` dan `.form-feedback-error` pada `pertemuan-12\style.css`.
- **Pemeriksaan Layanan & Aplikasi:** Layanan Apache dan MySQL dijalankan melalui Laragon. Halaman `http://localhost/pwd/2611500012-PWD-TI1A-26270/pertemuan-12/` berhasil diakses dan menampilkan profil serta data kontak baseline.
- **Pemeriksaan Basis Data (phpMyAdmin):** Basis data `db_pwd_2611500012` dan tabel `tbl_kontak_2611500012` tersedia dengan 9 atribut (`id` sebagai `PRIMARY KEY` dengan `AUTO_INCREMENT`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) dan data awal tampil normal pada tab Browse.
# Pertemuan 12 - CRUD CREATE: Penyimpanan Data dengan MySQLi Prepared Statement

- **Nama:** Indra Heriansyah
- **NIM:** 2611500012
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)

## Log Pengembangan dan Pengujian Bertahap

### Tahap 0: Persiapan Baseline, Direktori, dan Basis Data (Bagian B.1 – B.3)
- **Kondisi Awal & Direktori:** Seluruh berkas dari `pertemuan-11\` telah disalin ke direktori `pertemuan-12\` (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`, `db_pwd_2611500012.sql`, dan folder `img\`). Direktori `pertemuan-11\` dipertahankan tanpa perubahan sebagai baseline.
- **Konfigurasi Koneksi & Tampilan:** Memperbarui `pertemuan-12\koneksi.php` dengan menambahkan pengaturan charset `utf8mb4` serta menambahkan styling `.form-feedback-success` dan `.form-feedback-error` pada `pertemuan-12\style.css`.
- **Pemeriksaan Layanan & Aplikasi:** Layanan Apache dan MySQL dijalankan melalui Laragon. Halaman `http://localhost/pwd/2611500012-PWD-TI1A-26270/pertemuan-12/` berhasil diakses dan menampilkan profil serta data kontak baseline.
- **Pemeriksaan Basis Data (phpMyAdmin):** Basis data `db_pwd_2611500012` dan tabel `tbl_kontak_2611500012` tersedia dengan 9 atribut (`id` sebagai `PRIMARY KEY` dengan `AUTO_INCREMENT`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) dan data awal tampil normal pada tab Browse.

### Tahap 1: Session, Normalisasi, dan Validasi Sisi Peladen (Bagian D.1 – D.6)
- **Implementasi Session & POST:** Mengaktifkan `session_start()` di awal `index.php` sebelum keluaran HTML dan memeriksa metode permintaan `$_SERVER["REQUEST_METHOD"] === "POST"`.
- **Normalisasi & Validasi PHP:** Mengambil masukan formulir menggunakan `is_string()` dan `trim()`, memvalidasi panjang nama (3–50 karakter), format email (`FILTER_VALIDATE_EMAIL`), rentang semester (`FILTER_VALIDATE_INT` 1–14), format tanggal (`YYYY-MM-DD` dan `checkdate()`), jenis pesan (`pertanyaan`/`saran`), checkbox minat (`HTML`/`CSS` minimal 1 pilihan lalu digabung dengan `implode(", ")`), program studi (`SI`/`TI`), dan pesan (wajib diisi, maksimal 300 karakter).
- **Hasil Pengujian Validasi:**
  - Masukan valid menghasilkan pesan sukses sementara dan halaman diarahkan kembali melalui PRG (`header("Location: index.php#contact")`).
  - Pengujian validasi PHP secara langsung (dengan menonaktifkan sementara atribut `data-validation` pada formulir, lalu mengembalikannya ke `contact`) berhasil menampilkan daftar kesalahan saat masukan kosong/tidak sesuai serta mempertahankan nilai masukan sebelumnya (`old_input`).