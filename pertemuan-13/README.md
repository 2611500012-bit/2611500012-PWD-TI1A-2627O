# Pertemuan 13 - CRUD - UPDATE I: Pemilihan Data dan Formulir Edit

- **Nama:** Indra Heriansyah
- **NIM:** 2611500012
- **Program Studi:** Sistem Informasi
- **Mata Kuliah:** Pemrograman Web Dasar (IS205)

## B.1 Pemeriksaan Artefak Baseline P12
- **Direktori sumber:** `pertemuan-12/`
- **Status aplikasi:** Dapat dijalankan
- **Tampilan profil dan navigasi:** Berfungsi
- **Formulir Kontak:** Dapat ditampilkan
- **Fitur READ:** Data kontak berhasil ditampilkan
- **Fitur CREATE:** Data kontak baru berhasil disimpan
- **Catatan hasil pemeriksaan:** Halaman `pertemuan-12/` berjalan lancar di Laragon. Data dari tabel `tbl_kontak_2611500012` tampil semua dan form tambah masih bisa simpan data baru.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
- **Lokasi direktori proyek:** `C:\laragon\www\pwd\2611500012-PWD-SI-26270\pertemuan-13\`
- **Hasil pemeriksaan struktur direktori:**
  - `index.php`: Sesuai
  - `fungsi.php`: Tersedia
  - `koneksi.php`: Tersedia
  - `script.js`: Tersedia
  - `style.css`: Tersedia
  - `README.md`: Tersedia
  - `db_pwd_2611500012.sql`: Tersedia
  - Direktori `img/` dan berkas foto profil: Tersedia
- **Hasil pemeriksaan layanan:**
  - Apache: Berjalan
  - MySQL: Berjalan
- **Alamat aplikasi P13:** `http://localhost/pwd/2611500012-PWD-SI-26270/pertemuan-13/`
- **Hasil pengujian aplikasi:**
  - Halaman utama: Dapat diakses
  - Tampilan profil dan navigasi: Sesuai
  - Formulir Kontak: Dapat ditampilkan
  - Penyajian data kontak: Data berhasil ditampilkan
- **Catatan hasil pemeriksaan:** Semua file dari `pertemuan-12/` sudah disalin ke `pertemuan-13/` tanpa mengubah folder P12. Saat dibuka lewat localhost, halaman tampil normal tanpa error.
- **Status pemeriksaan:** Berhasil
- **Catatan kendala:** Tidak ada.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- **Nama basis data:** `db_pwd_2611500012`
- **Nama tabel:** `tbl_kontak_2611500012`
- **Atribut primary key:** `id`
- **Tipe data id:** `INT`
- **AUTO_INCREMENT:** Ya
- **Jumlah record saat pemeriksaan:** 2
- **Record yang tersedia untuk pengujian:** ID 1, ID 2
- **Hasil pemeriksaan:**
  - Basis data tersedia: Ya
  - Tabel kontak tersedia: Ya
  - Primary key dan AUTO_INCREMENT sesuai: Ya
  - Record kontak tersedia: Ya
- **Catatan:** Tabel `tbl_kontak_2611500012` dicek lewat phpMyAdmin, kolom `id` sudah primary key auto_increment dan data uji siap dipakai.

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key
**Hasil pemeriksaan tautan Edit:**

| ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
| :--- | :--- | :--- | :--- |
| 1 | Dipilih | `id=1` | Sesuai |
| 2 | Dipilih | `id=2` | Sesuai |

**Contoh URL yang dihasilkan:**
- Record ID 1: `index.php?id=1#contact`
- Record ID 2: `index.php?id=2#contact`

**Catatan hasil pengujian:** Setiap kartu data kontak sudah memiliki link Edit masing-masing. Saat diklik, URL otomatis membawa parameter `id` sesuai record yang dipilih dan layar langsung diarahkan ke bagian `#contact`.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada.

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET
**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| :--- | :--- | :--- |
| `1` | Bilangan bulat positif | Lolos validasi |
| `abc` | Bukan bilangan bulat | Ditolak |
| `0` | Di bawah batas minimal 1 | Ditolak |

**Contoh URL yang diuji:**
- ID valid: `index.php?id=1#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:** Parameter `id` yang valid (angka bulat positif >= 1) lolos validasi tanpa pesan error. Sedangkan saat URL diganti ke `id=abc` atau `id=0`, halaman langsung menampilkan pesan `ID data tidak valid.`.
**Status pengujian:** Berhasil
**Catatan kendala:** Tidak ada.

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT
```sql
SELECT * FROM tbl_kontak_2611500012 WHERE id = ?