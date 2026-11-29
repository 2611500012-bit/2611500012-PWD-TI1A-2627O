
## Pertemuan 11 - Integrasi PHP-MySQL dengan MySQLi dan Operasi READ

### B.1. Verifikasi Artefak Baseline P11
- Menyalin seluruh direktori `pertemuan-10\` ke `pertemuan-11\` tanpa mengubah artefak asli P10.
- Kelengkapan berkas baseline terverifikasi (`index.php`, `fungsi.php`, `script.js`, `style.css`, `README.md`, `db_pwd_nim.sql`, dan folder `img\foto-profil.jpg`).
- Pengujian akses melalui browser pada alamat `http://localhost

### B.2. Persiapan Lingkungan Pengembangan
- Layanan peladen web lokal (Apache) dan basis data (MySQL) dijalankan melalui Laragon dan berstatus aktif.
- Direktori proyek `pertemuan-11\` berada pada direktori web lokal dan dapat diakses melalui browser.

### B.3. Pemeriksaan Ketersediaan Basis Data dan Tabel
- Basis data `db_pwd_nim` dan tabel `tbl_kontak_nim` terverifikasi tersedia di phpMyAdmin.
- Pemeriksaan tab *Structure* memastikan terdapat 9 atribut: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`.
- Pemeriksaan tab *Browse* memastikan data awal kontak tersimpan dan dapat ditampilkan.

### D.1 - D.4. Pembuatan Berkas koneksi.php
- Membuat berkas `koneksi.php` di dalam direktori `pertemuan-11\` sejajar dengan `index.php`.
- Menentukan parameter koneksi lokal (`$host = "localhost"`, `$user = "root"`, `$password = ""`, `$database = "db_pwd_nim"`).
- Mengatur pelaporan kesalahan menggunakan `mysqli_report(MYSQLI_REPORT_OFF);` dan membuat koneksi dengan `mysqli_connect()`.
- Menambahkan validasi kegagalan koneksi menggunakan `if (!$koneksi)` dengan pesan `"Koneksi ke basis data gagal."`.

### D.5. Pengujian Keberhasilan Koneksi
- Membuat berkas sementara `uji_koneksi.php` untuk menguji koneksi ke basis data.
- Pengujian melalui browser menampilkan pesan `Koneksi ke basis data berhasil.`.
- Berkas sementara `uji_koneksi.php` telah dihapus kembali setelah pengujian selesai.

### D.6 - D.7. Pengujian Penanganan Kegagalan Koneksi
- Mengubah sementara parameter `$database` menjadi `"db_tidak_tersedia"` dan mengakses `koneksi.php` melalui browser.
- Pengujian berhasil menampilkan pesan kegagalan `Koneksi ke basis data gagal.`.
- Mengembalikan nilai `$database` ke `"db_pwd_nim"` dan memastikan pesan kegagalan tidak lagi muncul saat `koneksi.php` diakses.

### E.1. Menyiapkan Pemuatan Berkas koneksi.php
- Memastikan berkas `koneksi.php` telah tersedia pada direktori `pertemuan-11\` sejajar dengan `index.php`.
- Menyiapkan penggunaan fungsi `require_once("koneksi.php");` untuk memuat berkas koneksi.
### E.2. Mengintegrasikan Koneksi pada index.php
- Menonaktifkan `session_start();` pada bagian awal `pertemuan-11\index.php`.
- Menambahkan `require_once("koneksi.php");` tepat setelah pemanggilan `fungsi.php` agar variabel `$koneksi` dapat digunakan pada halaman utama.
### E.3. Memeriksa Ketersediaan Koneksi pada Halaman Utama
- Memastikan urutan pemanggilan `require_once("koneksi.php");` pada `index.php` berada sebelum proses pengelolaan data basis data.
- Memastikan penanganan kegagalan koneksi tetap terpusat di dalam berkas `koneksi.php`. 
### E.4. Menguji Integrasi PHP dengan MySQL
- Mengakses halaman utama `http://localhost\pwd\2627o\ti1a\2611500012-PWD-TI1A-2627O\pertemuan-11` melalui peramban.
- Halaman berhasil ditampilkan secara normal tanpa pesan kegagalan koneksi.
### E.5. Dokumentasi Tahap Integrasi Koneksi
- Seluruh proses integrasi berkas `koneksi.php` ke dalam `index.php` telah selesai diuji dan tidak ditemukan galat.
- Aplikasi siap dilanjutkan ke tahap pengambilan data basis data menggunakan kueri `SELECT`.
### F.1 - F.2. Menentukan Kueri SELECT
- Menentukan perintah SQL `SELECT * FROM tbl_kontak_2611500012` pada `index.php` untuk mengambil seluruh kolom data kontak.
### F.4. Pemeriksaan dan Pengujian Keberhasilan Kueri SELECT
- Menambahkan pemeriksaan `if (!$hasil)` untuk menghentikan proses dengan pesan `"Kueri SELECT gagal dijalankan."` apabila kueri gagal.
- Melakukan pengujian gagal dengan mengubah nama tabel menjadi `tbl_tabel_tidak_tersedia`, dan pesan kegagalan berhasil ditampilkan.
- Mengembalikan nama tabel ke `tbl_kontak_2611500012` dan halaman kembali normal. 
### F.5. Mengambil Hasil Kueri Menggunakan mysqli_fetch_assoc()
- Mengambil seluruh baris hasil kueri ke dalam larik asosiatif `$dataKontak` menggunakan perulangan `while` dan fungsi `mysqli_fetch_assoc($hasil)`.
### G.1 - G.5. Menampilkan Data Basis Data pada Halaman Web
- Menggantikan penyajian data berbasis `$_SESSION["form_data"]` pada `index.php` dengan data hasil kueri dari larik `$dataKontak`.
- Menampilkan setiap atribut kontak menggunakan perulangan `foreach` serta menerapkan fungsi `bersihkan()` dan `nl2br()` untuk keamanan keluaran HTML.
- Menambahkan percabangan `if (count($dataKontak) > 0)` untuk menangani kondisi ketika tabel belum memiliki data.
- Pengujian melalui browser berhasil menampilkan seluruh data dari `tbl_kontak_2611500012`, serta berhasil menampilkan pesan `"Belum ada data kontak yang tersimpan."` saat data dikosongkan sementara di phpMyAdmin.

### H.1 - H.2. Mengekspor Basis Data dan Tabel Praktikum
- Mengekspor basis data `db_pwd_2611500012` melalui phpMyAdmin dengan metode *Quick* dan format *SQL*.
- Menempatkan berkas hasil ekspor `db_pwd_2611500012.sql` ke dalam direktori `pertemuan-11\` dan memverifikasi struktur tabel `tbl_kontak_2611500012` beserta data kontak di dalamnya.