<?php
session_start();

// P7: Penggunaan POST
$nama = trim((string) ($_POST['nama'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$semesterForm = trim((string) ($_POST['semester'] ?? ''));
$jenisPesan = trim((string) ($_POST['jenis_pesan'] ?? ''));
$prodi = trim((string) ($_POST['prodi'] ?? ''));
$pesan = trim((string) ($_POST['pesan'] ?? ''));
$tanggal = trim((string) ($_POST['tanggal'] ?? ''));
$minat = $_POST['minat'] ?? [];

$pesanKesalahan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($nama === '') {
        $pesanKesalahan .= 'Nama lengkap wajib diisi. ';
    } elseif (strlen($nama) < 3 || strlen($nama) > 50) {
        $pesanKesalahan .= 'Nama harus 3-50 karakter. ';
    }

    if ($email === '') {
        $pesanKesalahan .= 'Email wajib diisi. ';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanKesalahan .= 'Format email tidak valid. ';
    }

    if ($semesterForm === '') {
        $pesanKesalahan .= 'Semester wajib diisi. ';
    } else {
        $semesterValidasi = filter_var($semesterForm, FILTER_VALIDATE_INT);

        if ($semesterValidasi === false || $semesterValidasi < 1 || $semesterValidasi > 14) {
            $pesanKesalahan .= 'Semester harus berupa bilangan bulat antara 1 dan 14. ';
        }
    }

    if ($tanggal === '') {
        $pesanKesalahan .= 'Tanggal kunjungan wajib diisi. ';
    } else {
        $tanggalValidasi = DateTime::createFromFormat('Y-m-d', $tanggal);

        if (!$tanggalValidasi || $tanggalValidasi->format('Y-m-d') !== $tanggal) {
            $pesanKesalahan .= 'Format tanggal tidak valid. ';
        }
    }

    if (!in_array($jenisPesan, ['pertanyaan', 'saran'], true)) {
        $pesanKesalahan .= 'Jenis pesan tidak valid. ';
    }

    if (!in_array($prodi, ['SI', 'TI'], true)) {
        $pesanKesalahan .= 'Program studi tidak valid. ';
    }

    if (trim($pesan) === '') {
        $pesanKesalahan .= 'Pesan wajib diisi. ';
    } elseif (strlen($pesan) > 300) {
        $pesanKesalahan .= 'Pesan maksimal 300 karakter. ';
    }

    $minatDiizinkan = ['HTML', 'CSS'];

    if (!is_array($minat)) {
        $pesanKesalahan .= 'Format pilihan topik tidak valid. ';
        $minat = [];
    } else {
        foreach ($minat as $topik) {
            if (!in_array($topik, $minatDiizinkan, true)) {
                $pesanKesalahan .= 'Pilihan topik tidak valid. ';
                break;
            }
        }
    }

    if (empty($minat)) {
        $pesanKesalahan .= 'Minat wajib dipilih minimal satu. ';
    }

    // P7: Menyimpan data ke session
    $_SESSION['pesanKesalahan'] = $pesanKesalahan;
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;
    $_SESSION['semester'] = $semesterForm;
    $_SESSION['tanggal'] = $tanggal;
    $_SESSION['jenis_pesan'] = $jenisPesan;
    $_SESSION['prodi'] = $prodi;
    $_SESSION['minat'] = $minat;
    $_SESSION['pesan'] = $pesan;

    // Redirect setelah POST
    header('Location: index.php');
    exit;
}

// Mengambil data dari session
$pesanKesalahan = $_SESSION['pesanKesalahan'] ?? '';
$nama = $_SESSION['nama'] ?? '';
$email = $_SESSION['email'] ?? '';
$semesterForm = $_SESSION['semester'] ?? '';
$tanggal = $_SESSION['tanggal'] ?? date('Y-m-d');
$jenisPesan = $_SESSION['jenis_pesan'] ?? '';
$prodi = $_SESSION['prodi'] ?? '';
$minat = $_SESSION['minat'] ?? [];
$pesan = $_SESSION['pesan'] ?? '';

// Fungsi keamanan output HTML
function aman($data) {
    return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
}

// ==========================================
// P6: PHP DASAR DAN PEMROGRAMAN SISI PELADEN
// ==========================================

// Bagian 1: Variabel dan konstanta
$nim = "2622500060";
$namaMahasiswa = "bagus arizki ramadan";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2622500060-arch/2622500060-PWD-SI1J-2627O";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI")
    ? "Sistem Informasi"
    : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="Style.css">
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

        <p>
            Halo, saya <strong><?= aman($namaMahasiswa) ?></strong>.
            Saya sedang mempelajari mata kuliah
            <strong><?= aman(NAMA_MATA_KULIAH) ?></strong>
            pada tahun akademik <?= aman($tahunAkademik) ?>.
        </p>

        <img src="img/foto-profil.png"
             width="200"
             height="250"
             alt="Foto Profil Mahasiswa">
    </section>

    <section id="about">
        <h2>Tentang Saya</h2>

        <article>
            <h3>Profil Singkat</h3>

            <p>Program Studi: <?= aman($namaProdi . " (" . $programStudi . ")") ?></p>
            <p>Fokus program studi: <?= aman($fokusProgramStudi) ?></p>
            <p>Pemeriksaan rentang semester: <?= aman($statusSemester) ?></p>
            <p>Sisa semester hingga batas: <?= aman($sisaSemester) ?></p>
            <p>Semester: <?= aman($semester . " (" . $keteranganSemester . ")") ?></p>
            <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif" ?></p>
            <p>IPK: <?= number_format($ipk, 2, ',', '.') ?></p>
            <p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : aman($catatanTambahan) ?></p>

            <h3>Target Belajar</h3>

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
                            echo "Memahami pemrograman web.";
                            break;
                    }

                    echo "</li>";
                }
                ?>

                <li>Memahami struktur HTML5.</li>
                <li>Menyusun halaman web semantik.</li>
                <li>Memvalidasi dokumen HTML.</li>
            </ol>

            <h3>Semester (Perulangan while)</h3>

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
            <a target="_blank"
               rel="noopener noreferrer"
               href="https://github.com/<?= aman(PROFIL_GITHUB) ?>">
                Profil GitHub Saya
            </a>
        </p>

        <?php if ($pesanKesalahan !== ''): ?>
            <div class="error-message">
                <strong>Terjadi kesalahan:</strong>
                <?= aman($pesanKesalahan) ?>
            </div>
        <?php endif; ?>

        <form id="contactForm" action="index.php" method="post">

            <div class="form-group">
                <label for="nama">Nama Lengkap</label><br>
                <input class="input-form"
                       type="text"
                       id="nama"
                       name="nama"
                       placeholder="Masukkan nama lengkap"
                       minlength="3"
                       maxlength="50"
                       value="<?= aman($nama) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email</label><br>
                <input class="input-form"
                       type="email"
                       id="email"
                       name="email"
                       placeholder="nama@email.com"
                       value="<?= aman($email) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="semester">Semester</label><br>
                <input class="input-form"
                       type="number"
                       id="semester"
                       name="semester"
                       min="1"
                       max="14"
                       value="<?= aman($semesterForm) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Kunjungan</label><br>
                <input class="input-form"
                       type="date"
                       id="tanggal"
                       name="tanggal"
                       value="<?= aman($tanggal) ?>"
                       required>
            </div>

            <div class="form-group">
                <p>Jenis Pesan</p>

                <input type="radio"
                       id="pertanyaan"
                       name="jenis_pesan"
                       value="pertanyaan"
                       <?= $jenisPesan === 'pertanyaan' ? 'checked' : '' ?>
                       required>
                <label for="pertanyaan">Pertanyaan</label>

                <input type="radio"
                       id="saran"
                       name="jenis_pesan"
                       value="saran"
                       <?= $jenisPesan === 'saran' ? 'checked' : '' ?>>
                <label for="saran">Saran</label>
            </div>

            <div class="form-group">
                <p>Topik yang diminati</p>

                <input type="checkbox"
                       id="minat-html"
                       name="minat[]"
                       value="HTML"
                       <?= in_array('HTML', $minat, true) ? 'checked' : '' ?>>
                <label for="minat-html">HTML</label>

                <input type="checkbox"
                       id="minat-css"
                       name="minat[]"
                       value="CSS"
                       <?= in_array('CSS', $minat, true) ? 'checked' : '' ?>>
                <label for="minat-css">CSS</label>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label><br>

                <select class="input-form"
                        id="prodi"
                        name="prodi"
                        required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="SI" <?= $prodi === 'SI' ? 'selected' : '' ?>>
                        Sistem Informasi
                    </option>
                    <option value="TI" <?= $prodi === 'TI' ? 'selected' : '' ?>>
                        Teknik Informatika
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label><br>

                <textarea class="input-form"
                          id="pesan"
                          name="pesan"
                          maxlength="300"
                          placeholder="Tulis pesan Anda"
                          required><?= aman($pesan) ?></textarea>
            </div>

            <button type="submit">Kirim</button>
            <button type="reset">Batal</button>

            <p id="formFeedback"></p>
        </form>

        <?php if ($nama !== '' && $pesanKesalahan === ''): ?>

            <h3>Data yang Diterima Peladen</h3>

            <p>Nama: <?= aman($nama) ?></p>
            <p>Email: <?= aman($email) ?></p>
            <p>Semester: <?= aman($semesterForm) ?></p>
            <p>Tanggal Kunjungan: <?= aman($tanggal) ?></p>
            <p>Jenis Pesan: <?= aman($jenisPesan) ?></p>
            <p>Program Studi: <?= aman($prodi) ?></p>

            <p>Minat:</p>

            <?php if (is_array($minat) && count($minat) > 0): ?>
                <ul>
                    <?php foreach ($minat as $topik): ?>
                        <li><?= aman($topik) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Tidak ada minat yang dipilih.</p>
            <?php endif; ?>

            <p>Pesan:</p>
            <p><?= nl2br(aman($pesan)) ?></p>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>
        &copy; <?= date("Y") ?>
        <?= aman($namaMahasiswa) ?>
        [<?= aman($nim) ?>]
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>