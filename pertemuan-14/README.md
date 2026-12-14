# PWD Pertemuan 14 

## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar

## Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_2611500012`.

Ruang lingkup pengembangan meliputi:
1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan P14.

## Catatan Tahapan Pengembangan

**Tahap A: Pendahuluan**
- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.
## B.1 Pemeriksaan Artefak P13
- Direktori sumber: `pertemuan-13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Berhasil

**Catatan hasil pemeriksaan:**
Aplikasi pada direktori `pertemuan-13/` berhasil dijalankan melalui Laragon. Tampilan profil dan navigasi berfungsi baik, daftar data kontak tampil melalui READ, klik tombol Edit menampilkan data record lama ke dalam formulir edit, dan fitur tambah data baru (CREATE) tetap berjalan normal.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada.
## B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2611500012`
- Nama tabel: `tbl_kontak_2611500012`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 2
- Record yang tersedia untuk pengujian: ID 1, ID 2

**Hasil pemeriksaan:**
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya
- Primary key dan `AUTO_INCREMENT` sesuai: Ya
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**
Basis data `db_pwd_2611500012` dan tabel `tbl_kontak_2611500012` tersedia di phpMyAdmin. Kolom `id` sudah bertipe `INT`, `PRIMARY KEY`, dan `AUTO_INCREMENT`, serta memiliki data kontak untuk bahan uji P14.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada.
## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:
1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post-Redirect-Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**
Proses UPDATE pada P14 melanjutkan formulir edit dari P13 agar dapat dikirim melalui metode POST. Peladen memeriksa metode permintaan, memvalidasi nilai `aksi` (`tambah` atau `update`) dan primary key `id`, melakukan normalisasi serta validasi seluruh input, memeriksa keberadaan record di tabel `tbl_kontak_2611500012`, lalu memperbarui data menggunakan MySQLi Prepared Statement. Setelah itu, aplikasi menerapkan pola PRG dan flash message session (serta mempertahankan `old_input` jika validasi atau UPDATE gagal) sebelum hasil perubahan diverifikasi lewat operasi READ[cite: 33, 34, 35, 36, 37].

**Status pembelajaran:** Selesai

**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.
## D.1 Pemeriksaan Struktur Formulir Edit
- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**
Struktur awal `#contactForm` dari P13 sudah memakai `method="post"` dan menampilkan data lama, namun masih memakai `onsubmit="return false;"` pada mode edit.

**Status pemeriksaan:** Selesai

## D.2 Mengaktifkan Pengiriman Formulir Edit
- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**
Atribut `onsubmit="return false;"` pada pembuka `#contactForm` sudah dihapus sehingga formulir edit siap mengirimkan data lewat metode POST.

**Status:** Selesai

**Catatan:** Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key ditambahkan pada tahap berikutnya.

## D.3 Menambahkan Aksi Formulir dan Primary Key
- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form-feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan

**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: `update`
- Nilai `id`: `1`

**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: `tambah`

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## D.4 Pemisahan Tombol Formulir Tambah dan Edit
**Hasil pemeriksaan formulir tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Hasil pemeriksaan formulir edit:**
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai

**Hasil pemeriksaan record tidak ditemukan:**
- Tombol pengiriman formulir: Tidak ditampilkan

**Catatan hasil pengujian:**
Pada mode tambah tampil tombol Kirim dan Batal. Saat klik Edit pada ID yang ada, muncul tombol Simpan Perubahan dan tautan Batal menuju `index.php#contact`. Saat dicoba URL `index.php?id=0#contact`, tombol pengiriman tidak ditampilkan.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.
## E.1 Pemeriksaan Metode Permintaan
- Berkas yang diperiksa: `index.php`
- Pemeriksaan metode POST: Tersedia (`$_SERVER["REQUEST_METHOD"] === "POST"`)
- Penanganan request selain POST: Aman (tidak diproses sebagai pengiriman formulir)

**Hasil pemeriksaan aktual:**
Pemeriksaan `$_SERVER["REQUEST_METHOD"] === "POST"` sudah tersedia sehingga data hanya diproses saat permintaan dikirim lewat POST.

**Status pemeriksaan:** Selesai

## E.2 Pembacaan dan Validasi Aksi Formulir
- Input tersembunyi `aksi`: Diperiksa
- Nilai aksi yang didukung: `tambah`, `update`
- Penanganan aksi tidak valid: Ditolak dengan pesan error pada `$errors`

**Hasil pemeriksaan aktual:**
Nilai `$_POST["aksi"]` dibaca dan divalidasi dengan `in_array($aksi, ["tambah", "update"], true)`. Jika kosong atau tidak dikenal, muncul pesan kesalahan validasi.

**Status:** Selesai

## E.3 Pembacaan dan Validasi Primary Key pada Aksi Update
- Nama input primary key: `id`
- Tipe validasi: Bilangan bulat positif (`FILTER_VALIDATE_INT`, `min_range => 1`)
- Penanganan ID tidak valid: Ditolak dengan pesan error

**Hasil pemeriksaan aktual:**
Saat `aksi === "update"`, nilai `$_POST["id"]` diambil dan divalidasi sebagai bilangan bulat positif. Jika tidak valid, status validasi ID bernilai `false` dan error dicatat.

**Status:** Selesai

## E.4 Pengujian Pemeriksaan Metode, Aksi, dan Primary Key
**Hasil pengujian:**
- Pengiriman mode edit dengan ID valid: Diterima dan status ID valid `true`
- Pengiriman mode edit dengan ID tidak valid / kosong: Ditolak dengan pesan ID tidak valid
- Pengiriman aksi tidak valid: Ditolak dengan pesan aksi tidak dikenali
- Akses langsung `index.php` (GET): Aman, tidak memicu blok proses POST

**Catatan hasil pengujian:**
Pengujian dilakukan langsung lewat peramban pada formulir edit dan percobaan parameter yang tidak valid.

**Status:** Selesai

## E.5 Ringkasan Bagian E
- Pemeriksaan metode permintaan: Selesai
- Validasi aksi formulir (`tambah` / `update`): Selesai
- Validasi primary key `id`: Selesai
- Penyimpanan perubahan ke basis data: Belum dilakukan (dilanjutkan pada tahap berikutnya)

**Catatan:** Seluruh pemeriksaan awal pada Bagian E berfungsi sesuai alur sebelum masuk ke penyimpanan UPDATE.
## F.1 Pengambilan Data Masukan Formulir
- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `prodi`, dan `pesan`
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda: `array_unique()`

**Hasil pemeriksaan aktual:**
Seluruh field formulir diambil dari `$_POST` menggunakan `is_string()` + `trim()`, dan `minat` disaring agar hanya menerima `HTML` atau `CSS` tanpa duplikasi[cite: 24, 25].

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## F.2 Normalisasi Data Masukan
- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`

**Hasil pemeriksaan aktual:**
Spasi berlebih pada input teks dibersihkan dengan `trim()`, dan larik checkbox dinormalisasi memakai `array_values(array_unique($minatValid))` di dalam blok POST[cite: 25].

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## F.3 Validasi Data Masukan
- Validasi sisi peladen telah disesuaikan untuk memeriksa `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`[cite: 26, 27].

**Hasil pemeriksaan aktual:**
- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Jenis pesan: Sesuai
- Minat: Sesuai
- Program studi: Sesuai
- Pesan: Sesuai

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## F.4 Penyusunan Nilai Masukan
- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`[cite: 27].

**Hasil pemeriksaan aktual:**
Larik `$oldInput` memuat lengkap 8 kunci sesuai nama field formulir menggunakan `$semesterForm` dan `$minatValid`[cite: 27].

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## F.5 Penanganan Kesalahan Validasi
- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan[cite: 28].

**Hasil pemeriksaan aktual:**
Percabangan `if (count($errors) > 0) ... elseif ($aksi === "update") ... else ...` sudah tersusun rapi sehingga error dan `$oldInput` disimpan ke session sebelum redirect[cite: 28].

**Status:** Selesai

**Catatan kendala:**
Tidak ada.
## G.1 Pemeriksaan Keberadaan Record
- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_2611500012`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**
Keberadaan record diperiksa lebih dulu lewat `SELECT id FROM tbl_kontak_2611500012 WHERE id = ?` dengan binding integer `$idUpdate` sebelum kueri UPDATE dijalankan.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## G.2 Penyusunan Kueri UPDATE
- Nama tabel: `tbl_kontak_2611500012`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8 (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`)
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**
Kueri UPDATE menyasar satu tabel `tbl_kontak_2611500012` dengan 8 kolom yang diubah dan filter `WHERE id = ?`.

**Status:** Selesai

## G.3 Persiapan Kueri UPDATE
- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**
Statement UPDATE disiapkan memakai `mysqli_prepare($koneksi, $sqlUpdate)` dan disimpan ke `$stmtUpdate`.

**Status:** Selesai

## G.4 Pengikatan Parameter UPDATE
- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**
Seluruh 9 parameter terikat sesuai urutan placeholder SQL dengan tipe `"ssisssssi"`.

**Status:** Selesai

## G.5 Eksekusi Kueri UPDATE
- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`

**Hasil pemeriksaan aktual:**
Eksekusi UPDATE dicek dengan `mysqli_stmt_execute($stmtUpdate)` lalu statement ditutup dengan `mysqli_stmt_close($stmtUpdate)`.

**Status:** Selesai

## G.6 Penanganan Hasil dan Kegagalan UPDATE
**Hasil pemeriksaan kode:**
- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya

**Catatan hasil pemeriksaan:**
Seluruh kondisi berhasil maupun gagal pada pemeriksaan record, `mysqli_prepare()`, dan `mysqli_stmt_execute()` sudah ditangani dengan menyimpan pesan ke session dan mempertahankan `$oldInput`, sementara blok `INSERT` pada cabang `else` tetap aman.

**Status:** Selesai

**Catatan kendala:**
Tidak ada.
## H.1 Memahami Pola PRG
- Metode pengiriman formulir: `POST`
- Metode setelah redirect: `GET`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session

**Hasil pemeriksaan aktual:**
Pemrosesan POST berjalan di awal `index.php` sebelum output HTML, lalu mengarahkan browser ke `GET` memakai `header("Location: ...")` diikuti `exit` agar refresh halaman tidak mengirim ulang data POST[cite: 35].

**Status:** Selesai

## H.2 Penentuan Tujuan Redirect
- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**
Tujuan redirect diatur dinamis menggunakan `$updateGagal` sehingga kegagalan UPDATE kembali ke `index.php?id={id}#contact` dan keberhasilan atau CREATE mengarah ke `index.php#contact`[cite: 36].

**Status:** Selesai

**Catatan kendala:**
Tidak ada.

## H.3 Pemertahanan Konteks Edit
**Hasil pemeriksaan kode:**
- Kondisi kegagalan UPDATE: Sesuai
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`

**Catatan hasil pemeriksaan:**
Saat UPDATE gagal dan `$idUpdateValid` bernilai `true`, parameter `id` tetap disertakan pada URL redirect agar konteks edit record tersebut tidak hilang[cite: 37].

**Status:** Selesai

## H.4 Penampilan Flash Message
- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form-feedback-error`
- Tampilan pesan keberhasilan: `form-feedback-success`
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:**
- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir

**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session
**Hasil pemeriksaan aktual:**
- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Akan dilengkapi pada Bagian I
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai

**Status:** Selesai

**Catatan kendala:**
Tidak ada.
## I.1 Penyimpanan Nilai Masukan ke Session
**Hasil pemeriksaan kode:**
- Validasi gagal: Tersedia
- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia

**Catatan hasil pemeriksaan:**
Setiap jalur kegagalan validasi maupun proses UPDATE menyimpan `$oldInput` ke `$_SESSION["old_input"]` agar nilai yang baru diketik pengguna tidak hilang saat redirect.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.2 Pengambilan Nilai Masukan dari Session
**Hasil pemeriksaan kode:**
- Pengambilan `$oldInput`: Sesuai
- Deklarasi `$hasOldInput`: Sesuai
- Penghapusan `$_SESSION["old_input"]`: Sesuai
- Urutan penempatan kode: Sesuai

**Catatan hasil pemeriksaan:**
`$oldInput` dan `$hasOldInput = isset($_SESSION["old_input"])` diambil sebelum `unset($_SESSION["old_input"])` dan sebelum penentuan sumber nilai formulir.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.3 Penentuan Sumber Nilai Formulir
**Hasil pemeriksaan kode:**
- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input: Sesuai
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: Sesuai
- `$minatForm` menggunakan sumber nilai yang sesuai: Sesuai

**Catatan hasil pemeriksaan:**
`$nilaiForm` dan `$minatForm` memakai kondisi `($recordDitemukan && !$hasOldInput)` sehingga nilai session diprioritaskan setelah proses gagal.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada.

## I.4 Pengujian Pemertahanan Nilai Formulir
**Data record yang diuji:**
- ID record: 1
- Nama: Record Uji

**Hasil pengujian:**
- Nama: Sesuai
- Email: Sesuai
- Semester: Sesuai
- Tanggal: Sesuai
- Radio jenis pesan: Sesuai
- Checkbox minat: Sesuai
- Select program studi: Sesuai
- Pesan: Sesuai

**Catatan hasil pengujian:**
Saat dikirim nilai semester tidak valid (misalnya `0`) pada formulir edit, browser kembali ke halaman edit dengan pesan error dan seluruh nilai input, radio, checkbox, serta select tetap bertahan.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada.

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan
**Hasil pengujian primary key tidak valid:**
- ID yang diuji: `0` / `-90`
- Pesan kesalahan: Ditampilkan
- Formulir: Diblokir

**Hasil pengujian record tidak ditemukan:**
- ID yang diuji: `999`
- Pesan kesalahan: Ditampilkan
- Formulir edit: Ditampilkan
- Tombol Simpan Perubahan: Tidak ditampilkan

**Catatan hasil pengujian:**
Primary key tidak valid memunculkan pesan error dan memblokir formulir, sedangkan ID positif yang tidak ada di tabel menampilkan pesan data tidak ditemukan tanpa tombol `Simpan Perubahan`.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada.
## J.1 Memastikan Pemisahan Aksi Formulir
**Hasil pemeriksaan formulir tambah:**
- Nilai `aksi`: `tambah`
- Primary key: Tidak dikirimkan

**Hasil pemeriksaan formulir edit:**
- Nilai `aksi`: `update`
- Primary key: ID record yang dipilih

**Hasil pemeriksaan record tidak ditemukan:**
- Aksi UPDATE: Tidak dikirimkan
- Primary key UPDATE: Tidak dikirimkan

**Catatan hasil pemeriksaan:**
Mode tambah mengirimkan `aksi=tambah` tanpa `id`, mode edit dengan record ditemukan mengirimkan `aksi=update` dan `id`, sedangkan mode edit tanpa record tidak mengirim input hidden `update`[cite: 45, 47].

**Status:** Selesai

## J.2 Memastikan Formulir Edit Berdasarkan Record
**Hasil pemeriksaan record ditemukan:**
- Data awal formulir: Ditampilkan
- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan

**Hasil pemeriksaan record tidak ditemukan:**
- Pesan data tidak ditemukan: Ditampilkan
- Tombol pengiriman formulir: Tidak ditampilkan

**Hasil pemeriksaan mode tambah:**
- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Catatan hasil pengujian:**
Perilaku tombol dan tautan Batal (`index.php#contact`) pada mode tambah, mode edit ditemukan, dan mode edit tidak ditemukan sudah sesuai[cite: 48].

**Status:** Selesai

## J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir
- Kondisi penampilan: `if (!$blokirForm)`
- Pengujian kondisi normal: Formulir ditampilkan
- Pengujian kondisi blokir aktif (`$blokirForm = true`): Formulir disembunyikan
- Perintah pengujian sementara: Tidak ditinggalkan di kode akhir

**Catatan hasil pengujian:**
Formulir tampil normal saat `$blokirForm` bernilai `false` dan disembunyikan ketika `$blokirForm` aktif, tanpa menyisakan baris uji sementara pada kode final[cite: 48, 49].

**Status:** Selesai

## J.4 Memverifikasi Hasil UPDATE melalui READ
**Data record yang diuji:**
- ID record: 1
- Nama sebelum UPDATE: Data Awal
- Nama setelah UPDATE: Data Terbarui

**Hasil pengujian:**
- Proses UPDATE: Berhasil
- Pesan keberhasilan: Ditampilkan
- Data terbaru pada READ: Ditampilkan
- Kesesuaian data hasil READ: Sesuai

**Catatan hasil pengujian:**
Perubahan pada record tersimpan ke `tbl_kontak_2611500012` melalui MySQLi Prepared Statement, memunculkan flash message keberhasilan lewat PRG, dan tampil sesuai pada daftar READ saat halaman dimuat ulang[cite: 15, 50].

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada.

## K. Penugasan Pertemuan 14
- Direktori proyek: `pertemuan-14/` (baseline `pertemuan-13/` tetap utuh)[cite: 51]
- Ekspor basis data: `pertemuan-14/db_pwd_2611500012.sql`[cite: 51]
- Dokumentasi: `pertemuan-14/README.md` lengkap dari Bagian A sampai K[cite: 51]
- Status akhir: Selesai dan siap di-push ke GitHub serta dikumpulkan di LMS Atma Luhur[cite: 51].