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