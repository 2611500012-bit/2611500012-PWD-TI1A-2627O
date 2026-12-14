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