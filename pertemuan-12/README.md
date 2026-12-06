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
  - Masukan valid lolos validasi sisi peladen dan halaman diarahkan kembali melalui PRG (`header("Location: index.php#contact")`).
  - Pengujian validasi PHP secara langsung (dengan menonaktifkan sementara atribut `data-validation` pada formulir, lalu mengembalikannya ke `contact`) berhasil menampilkan daftar kesalahan saat masukan kosong/tidak sesuai serta mempertahankan nilai masukan sebelumnya (`old_input`).

### Tahap 2: Penyimpanan Data dengan MySQLi Prepared Statement, PRG, Flash Message, dan Old Input (Bagian E – G)
- **Implementasi MySQLi Prepared Statement:** Menyusun kueri `INSERT INTO tbl_kontak_2611500012 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)`, menyiapkan statement dengan `mysqli_prepare()`, mengikat delapan parameter dengan `mysqli_stmt_bind_param()` bertipe `"ssisssss"`, menjalankan eksekusi dengan `mysqli_stmt_execute()`, serta menutup statement dengan `mysqli_stmt_close()`.
- **PRG, Flash Message, Old Input, & Keamanan Keluaran:**
  - Menggunakan pola Post-Redirect-Get (`header("Location: index.php#contact"); exit;`) sehingga refresh halaman tidak mengirim ulang data POST.
  - Menyimpan pesan berhasil (`$_SESSION["status_validasi"]`) maupun pesan gagal (`$_SESSION["form_errors"]`) serta mempertahankan nilai masukan sebelumnya (`$_SESSION["old_input"]`) yang diamankan dengan `htmlspecialchars(..., ENT_QUOTES, "UTF-8")` dan `bersihkan()`.
- **Hasil Pengujian Aktual:**
  - Pengiriman formulir dengan data valid menampilkan pesan `"Data berhasil disimpan ke database."`, menambahkan satu record baru pada tabel `tbl_kontak_2611500012` di phpMyAdmin, serta langsung tampil pada bagian **Data Kontak dari Basis Data** melalui operasi READ.
  - Muat ulang halaman (`F5`) setelah penyimpanan berhasil tidak menambahkan record duplikat.
  - Pemeriksaan kode penanganan kegagalan persiapan statement (`if ($stmt) ... else`) dan kegagalan eksekusi (`if (mysqli_stmt_execute($stmt)) ... else`) telah diverifikasi sesuai ketentuan modul tanpa mengubah struktur tabel.
  - Berkas `pertemuan-12\db_pwd_2611500012.sql` telah diperbarui dengan hasil ekspor struktur dan data terbaru.