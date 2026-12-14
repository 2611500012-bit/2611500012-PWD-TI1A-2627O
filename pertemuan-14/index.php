<?php
session_start(); # P12

require_once("fungsi.php");
require_once("koneksi.php");

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2611500012 ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}

$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

// P13 (Bagian E & F): Menerima, memvalidasi ID, dan mengambil satu record via Prepared Statement.
$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
    // Memastikan parameter ID berupa teks.
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

    // Memvalidasi ID sebagai bilangan bulat positif.
    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        // P13 (Bagian F): Mengambil satu record berdasarkan ID.
        $sqlEdit = "SELECT * FROM tbl_kontak_2611500012 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);

                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }

                    mysqli_free_result($hasilEdit);
                }
            }

            mysqli_stmt_close($stmtEdit);
        }
    }
}

// P14 (Bagian E, F, G, H, & I): Memproses permintaan POST, validasi, UPDATE, PRG, dan old_input.
$errors = [];
$aksi = "";
$idUpdateValid = false;
$idUpdate = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = is_string($_POST["aksi"] ?? null)
        ? trim($_POST["aksi"])
        : "";

    if (!in_array($aksi, ["tambah", "update"], true)) {
        $errors[] = "Aksi formulir tidak dikenali.";
    }

    if ($aksi === "update") {
        $idUpdateMentah = is_string($_POST["id"] ?? null)
            ? trim($_POST["id"])
            : "";

        $idUpdate = filter_var(
            $idUpdateMentah,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($idUpdate === false) {
            $errors[] = "ID data yang akan diperbarui tidak valid.";
        } else {
            $idUpdateValid = true;
        }
    }

    // F.1: Mengambil dan menormalisasi data teks dari formulir tambah maupun edit.
    $nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
    $tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
    $prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
    $pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

    // F.1 & F.2: Mengambil, membatasi pilihan, dan menghapus duplikasi checkbox minat.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];
    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
                $minatValid[] = $pilihan;
            }
        }
    }
    $minatValid = array_values(array_unique($minatValid));

    // F.3: Validasi sisi peladen (diperbarui di P14).
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    $semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
    if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    $tanggalValid = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);
        $tanggalValid = checkdate(
            (int) $bagianTanggal[1],
            (int) $bagianTanggal[2],
            (int) $bagianTanggal[0]
        );
    }
    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }

    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // F.4: Menyusun 8 nilai masukan untuk ditampilkan kembali jika validasi atau penyimpanan gagal.
    $oldInput = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minatValid,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    // I.5a: Jika aksi UPDATE namun primary key tidak valid, kosongkan old_input dan aktifkan blokir_form.
    if ($aksi === "update" && !$idUpdateValid) {
        $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
        $_SESSION["old_input"] = [];
        $_SESSION["blokir_form"] = true;
        unset($_SESSION["status_validasi"]);
        header("Location: index.php#contact");
        exit;
    }

    // F.5, G, & I.1: Penanganan hasil validasi, penyimpanan UPDATE, dan pemeliharaan CREATE.
    if (count($errors) > 0) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        unset($_SESSION["status_validasi"]);
    } elseif ($aksi === "update") {
        // G.1: Memastikan primary key valid benar-benar menunjuk record yang ada.
        $sqlCek = "SELECT id FROM tbl_kontak_2611500012 WHERE id = ?";
        $stmtCek = mysqli_prepare($koneksi, $sqlCek);
        $recordAda = false;

        if ($stmtCek) {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
            if (mysqli_stmt_execute($stmtCek)) {
                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = ($hasilCek && mysqli_num_rows($hasilCek) === 1);
                if ($hasilCek) {
                    mysqli_free_result($hasilCek);
                }
            }
            mysqli_stmt_close($stmtCek);
        }

        // I.5b: Jika record tidak ditemukan atau tidak dapat diperiksa.
        if (!$recordAda) {
            $_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        } else {
            // G.2: Menyusun kueri UPDATE pada satu tabel.
            $minat = implode(", ", $minatValid);
            $sqlUpdate = "UPDATE tbl_kontak_2611500012
                SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
                WHERE id = ?";

            // G.3: Menyiapkan kueri UPDATE menggunakan mysqli_prepare().
            $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

            if ($stmtUpdate) {
                // G.4: Mengikat 9 parameter menggunakan mysqli_stmt_bind_param().
                mysqli_stmt_bind_param(
                    $stmtUpdate,
                    "ssisssssi",
                    $nama,
                    $email,
                    $semesterValid,
                    $tanggal,
                    $jenisPesan,
                    $minat,
                    $prodi,
                    $pesan,
                    $idUpdate
                );

                // G.5: Menjalankan kueri UPDATE menggunakan mysqli_stmt_execute().
                if (mysqli_stmt_execute($stmtUpdate)) {
                    $_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
                    unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                } else {
                    $_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
                    $_SESSION["old_input"] = $oldInput;
                    unset($_SESSION["status_validasi"]);
                }

                mysqli_stmt_close($stmtUpdate);
            } else {
                // G.6: Menangani kegagalan persiapan statement UPDATE.
                $_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
                $_SESSION["old_input"] = $oldInput;
                unset($_SESSION["status_validasi"]);
            }
        }
    } else {
        // Proses CREATE tetap dipertahankan.
        $minat = implode(", ", $minatValid);

        $sqlInsert = "INSERT INTO tbl_kontak_2611500012
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if (!$stmt) {
            $_SESSION["form_errors"] = ["Gagal menyiapkan perintah penyimpanan data."];
            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "ssisssss",
                $nama,
                $email,
                $semesterValid,
                $tanggal,
                $jenisPesan,
                $minat,
                $prodi,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["status_validasi"] = "Data kontak berhasil disimpan ke basis data.";
                unset($_SESSION["form_errors"]);
                unset($_SESSION["old_input"]);
            } else {
                $_SESSION["form_errors"] = ["Data kontak gagal disimpan ke basis data."];
                $_SESSION["old_input"] = $oldInput;
                unset($_SESSION["status_validasi"]);
            }

            mysqli_stmt_close($stmt);
        }
    }

    // H.2 & H.3: PRG; pertahankan konteks edit jika proses UPDATE gagal.
    $updateGagal = ($aksi === "update" && count($_SESSION["form_errors"] ?? []) > 0);
    $tujuan = ($updateGagal && $idUpdateValid)
        ? "index.php?id=" . $idUpdate . "#contact"
        : "index.php#contact";
    header("Location: " . $tujuan);
    exit;
}

// I.2: Mengambil kembali pesan sementara dan nilai masukan dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = isset($_SESSION["old_input"]);
$blokirForm = $_SESSION["blokir_form"] ?? false;

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
unset($_SESSION["blokir_form"]);

// P13 (Bagian G.1 & G.2): Menentukan mode formulir, status record, dan sumber nilai awal.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// I.3: Menentukan sumber nilai awal formulir berdasarkan kondisi pemrosesan.
$nilaiForm = ($recordDitemukan && !$hasOldInput) ? $dataEdit : $oldInput;

// I.3: Mengubah data minat dari database menjadi larik bila tidak ada old_input.
$minatForm = ($recordDitemukan && !$hasOldInput)
    ? array_map("trim", explode(",", $dataEdit["minat"]))
    : ($oldInput["minat"] ?? []);

// P6: PHP dasar dan pemrograman sisi peladen
$nim = "2611500012";
$namaMahasiswa = "Indra Heriansyah";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 0.00;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "indraheriansyah";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;
    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;
    default:
        $fokusProgramStudi = "Belum ditentukan";
}

$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css?v=123" />
</head>

<body>
    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-controls="navMenu"
                aria-expanded="false">
                &#9776;
            </button>
        </div>

        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="home">
            <h2>Selamat Datang</h2>
            <p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

            <img src="img/foto-profil.jpeg" alt="Foto profil <?= bersihkan($namaMahasiswa); ?>" />
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>

            <article>
                <h3>Profil Singkat</h3>
                <p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
                <p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
                <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
                <p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
                <p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
                <p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
                <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
                <p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

                <h3>Target Belajar (Perulangan for)</h3>
                <ol>
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<li>Target belajar ke-" . $i . ": ";
                        switch ($i) {
                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;
                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;
                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;
                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;
                            default:
                                echo "Belum dipetakan";
                                break;
                        }
                        echo "</li>";
                    }
                    ?>
                </ol>

                <h3>Teknologi Web yang Dipelajari</h3>

                <p>
                    Teknologi pertama yang dipelajari:
                    <?= bersihkan($teknologiWeb[0]); ?>
                </p>

                <p>Daftar teknologi yang dipelajari:</p>

                <ul>
                    <?php foreach ($teknologiWeb as $teknologi): ?>
                        <li><?= bersihkan($teknologi); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3>Semester (Perulangan while):</h3>
                <ol>
                    <?php
                    $nomorSemester = 1;
                    while ($nomorSemester <= 3) {
                        echo "<li>Semester " . $nomorSemester . "</li>";
                        $nomorSemester++;
                    }
                    ?>
                </ol>
            </article>
        </section>

        <section id="contact">
            <h2>Kontak</h2>

            <p>
                Kunjungi
                <a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
            </p>

            <!-- H.4: Menampilkan flash message berdasarkan hasil pemrosesan -->
            <?php if (count($errors) > 0): ?>
                <ul class="form-feedback-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= bersihkan($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($statusValidasi !== ""): ?>
                <p class="form-feedback-success">
                    <?= bersihkan($statusValidasi); ?>
                </p>
            <?php endif; ?>

            <!-- J.3: Penampilan formulir diatur berdasarkan kondisi !$blokirForm -->
            <?php if (!$blokirForm): ?>
                <!-- P14 (Bagian D): Formulir edit & tambah siap kirim via POST -->
                <form
                    id="contactForm"
                    class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
                    <?= !$modeEdit ? 'data-validation="contact"' : '' ?>
                    action="index.php"
                    method="post"
                    novalidate>
                    <?php if ($modeEdit && $recordDitemukan): ?>
                        <input type="hidden" name="aksi" value="update" />
                        <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>" />
                    <?php elseif (!$modeEdit): ?>
                        <input type="hidden" name="aksi" value="tambah" />
                    <?php endif; ?>

                    <p class="form-feedback" data-form-feedback aria-live="polite"></p>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label><br />
                        <input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>" />
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label><br />
                        <input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required value="<?= bersihkan($nilaiForm["email"] ?? "") ?>" />
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester</label><br />
                        <input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>" />
                    </div>

                    <div class="form-group">
                        <label for="tanggal">Tanggal Kunjungan</label><br />
                        <input class="input-form" type="date" id="tanggal" name="tanggal" required value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>" />
                    </div>

                    <div class="form-group">
                        <p>Jenis Pesan</p>
                        <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?> />
                        <label for="pertanyaan">Pertanyaan</label>
                        <input type="radio" id="saran" name="jenis_pesan" value="saran" <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
                        <label for="saran">Saran</label>
                    </div>

                    <div class="form-group">
                        <p>Topik yang Diminati</p>
                        <input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
                        <label for="minat-html">HTML</label>
                        <input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
                        <label for="minat-css">CSS</label>
                    </div>

                    <div class="form-group">
                        <label for="prodi">Program Studi</label><br />
                        <select class="input-form" id="prodi" name="prodi" required>
                            <option value="">-- Pilih Program Studi --</option>
                            <option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
                            <option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan</label><br />
                        <textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm["pesan"] ?? "") ?></textarea>
                    </div>

                    <?php if ($modeEdit && $recordDitemukan): ?>
                        <button type="submit">Simpan Perubahan</button>
                        <a class="btn-batal" href="index.php#contact">Batal</a>
                    <?php elseif (!$modeEdit): ?>
                        <button type="submit">Kirim</button>
                        <button type="reset">Batal</button>
                    <?php endif; ?>
                </form>
            <?php endif; ?>

            <!-- P13 (Bagian E.3 & F.7): Pesan hasil validasi & pengambilan satu record -->
            <?php if (isset($_GET["id"])): ?>
                <p><?= bersihkan($pesanEdit); ?></p>
            <?php endif; ?>

            <article id="hasilKontak" class="submission-result" aria-live="polite">
                <h3>Data Kontak dari Basis Data</h3>
                <?php if (count($dataKontak) > 0): ?>
                    <?php foreach ($dataKontak as $data): ?>
                        <section>
                            <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
                            <!-- P13 (Bagian D.2): Tautan Edit berdasarkan Primary Key -->
                            <p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
                            <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                            <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                            <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                            <p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                            <p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                            <p><strong>Topik yang Diminati:</strong> <?= bersihkan($data["minat"]); ?></p>
                            <p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                            <p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>
                        </section>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Belum ada data kontak yang tersimpan.</p>
                <?php endif; ?>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
    </footer>
    <script src="script.js?v=123"></script>
</body>

</html>