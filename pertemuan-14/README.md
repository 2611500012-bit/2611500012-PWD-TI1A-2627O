# PWD Pertemuan 14

## Identitas & Ruang Lingkup
- **Mata kuliah:** Pemrograman Web Dasar
- **Proyek:** `pertemuan-14/` (berbasis `pertemuan-13/`)
- **Basis data & tabel:** `db_pwd_2611500012` / `tbl_kontak_2611500012`
- **Cakupan:** Melanjutkan `UPDATE` dari P13 dengan pengiriman formulir edit via `POST`, normalisasi & validasi sisi peladen, penyimpanan menggunakan MySQLi Prepared Statement, pola PRG dan flash message session, pemertahanan nilai masukan (`old_input`), serta verifikasi perubahan melalui `READ`. Fitur `CREATE` dan `READ` tetap dipertahankan; `DELETE` tidak dibahas di P14.

---

## Catatan Tahapan Pengembangan

### Bagian A — Pendahuluan
Memahami posisi P14 sebagai lanjutan proses `UPDATE` setelah pemilihan record dan formulir edit di P13. Belum ada perubahan kode pada tahap ini.

### Bagian B — Persiapan Direktori & Basis Data
- Memastikan aplikasi di `pertemuan-13/` berjalan normal (profil, navigasi, `READ`, form edit, dan `CREATE`).
- Menyalin berkas utama (`index.php`, `fungsi.php`, `koneksi.php`, `script.js`, `style.css`) serta folder `img/` ke `pertemuan-14/` tanpa mengubah folder P13.
- Memverifikasi database `db_pwd_2611500012` dan tabel `tbl_kontak_2611500012` (`id` bertipe `INT`, `PRIMARY KEY`, `AUTO_INCREMENT`) beserta data uji di phpMyAdmin.

### Bagian C — Konsep Alur Validasi & Penyimpanan Perubahan
Memahami alur kerja `UPDATE` tahap dua: pengiriman `POST`, pemeriksaan metode & aksi (`tambah`/`update`), validasi primary key `id`, normalisasi dan validasi data masukan, penyimpanan via MySQLi Prepared Statement, penerapan PRG & flash message session, pemertahanan `old_input` saat gagal, serta verifikasi lewat `READ`. Belum ada perubahan kode pada tahap ini.

### Bagian D — Penyiapan Formulir Edit melalui POST
- Mengaktifkan pengiriman `POST` ke `index.php` pada `#contactForm` (menghapus `onsubmit="return false;"` pada mode edit).
- Menambahkan input tersembunyi `aksi` (`update` pada mode edit, `tambah` pada mode tambah) dan `id` pada mode edit.
- Memisahkan tombol aksi: `Simpan Perubahan` dan tautan `Batal` (`index.php#contact`) pada mode edit, serta `Kirim` dan `Batal` pada mode tambah.

### Bagian E — Pemeriksaan Metode Permintaan, Aksi & Primary Key
- Memeriksa `$_SERVER["REQUEST_METHOD"] === "POST"` agar proses hanya jalan saat permintaan `POST`.
- Membaca dan memvalidasi `$aksi` (`tambah` atau `update`); menolak nilai yang tidak dikenali ke `$errors`.
- Saat `$aksi === "update"`, memvalidasi `$idUpdate` sebagai bilangan bulat positif (`FILTER_VALIDATE_INT`, `min_range => 1`).

### Bagian F — Normalisasi & Validasi Data Masukan
- Mengambil dan menormalisasi field teks (`nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `prodi`, `pesan`) dengan `trim()`, serta menyaring checkbox `minat` (`HTML` / `CSS`) dengan `array_values(array_unique(...))`.
- Menjalankan validasi sisi peladen untuk seluruh field dan menyusun 8 elemen `$oldInput`.
- Menyimpan error dan `$oldInput` ke session jika validasi gagal, lalu memisahkan cabang `elseif ($aksi === "update")` dan `else` (`INSERT` / `CREATE`).

### Bagian G — Penyimpanan Perubahan dengan MySQLi Prepared Statement
- Memeriksa keberadaan record target lebih dulu lewat `SELECT id FROM tbl_kontak_2611500012 WHERE id = ?` dengan parameter integer `$idUpdate`.
- Menyusun kueri `UPDATE tbl_kontak_2611500012 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?`.
- Menyiapkan, mengikat 9 parameter (`"ssisssssi"`), mengeksekusi, dan menutup statement memakai `mysqli_prepare()`, `mysqli_stmt_bind_param()`, `mysqli_stmt_execute()`, dan `mysqli_stmt_close()`, sambil menyimpan pesan status/error ke session dan mempertahankan `CREATE`.

### Bagian H — Pola PRG dan Flash Message Session
- Menerapkan redirect `header("Location: ...")` diikuti `exit` setelah memproses `POST` agar refresh tidak memicu pengiriman ulang.
- Mengarahkan ke `index.php?id={id}#contact` jika `UPDATE` gagal (`$updateGagal` dan `$idUpdateValid`), dan ke `index.php#contact` jika `UPDATE` berhasil atau saat `CREATE`.
- Menampilkan flash message (`form-feedback-error` / `form-feedback-success`) sebelum formulir menggunakan `bersihkan()`, lalu menghapus data session sementara setelah diambil.

### Bagian I — Pemertahanan Nilai Masukan Saat Gagal
- Menyimpan `$oldInput` ke `$_SESSION["old_input"]` pada berbagai kondisi kegagalan (validasi, record tidak ditemukan, statement gagal disiapkan, atau eksekusi gagal).
- Mengambil `$oldInput` dan `$hasOldInput = isset($_SESSION["old_input"])` sebelum `unset($_SESSION["old_input"])`, lalu menggunakan `($recordDitemukan && !$hasOldInput)` pada `$nilaiForm` dan `$minatForm`.
- Menangani ID tidak valid (`$_SESSION["old_input"] = []`, `$_SESSION["blokir_form"] = true`) dan record tidak ditemukan.

### Bagian J — Penyempurnaan Alur Formulir & Verifikasi READ
- Membungkus `#contactForm` dengan `if (!$blokirForm)` sehingga formulir tersembunyi ketika `$blokirForm` aktif tanpa menyisakan baris uji sementara.
- Memastikan pemisahan aksi & tombol antar-mode (tambah, edit ditemukan, dan edit tidak ditemukan).
- Menguji perubahan data secara langsung dan memverifikasi hasil `UPDATE` tersimpan di basis data serta tampil benar pada daftar `READ`.

### Bagian K — Penugasan Pertemuan 14
- Proyek tersimpan di `pertemuan-14/` (`pertemuan-13/` tetap utuh).
- Basis data diekspor ke `pertemuan-14/db_pwd_2611500012.sql`.
- Dokumentasi `pertemuan-14/README.md` lengkap dari Bagian A sampai K, siap di-push ke GitHub dan dikumpulkan.

**Status akhir:** Selesai, tanpa kendala.