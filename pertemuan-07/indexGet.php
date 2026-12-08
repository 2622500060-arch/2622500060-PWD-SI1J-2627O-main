
<?php
// P7: penggunaan GET
if (isset($_GET['nama'])) {
    $nama = $_GET['nama'];
    echo "Nama yang diterima: " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
}

// P6: PHP dasar dan pemrograman sisi peladen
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
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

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

// P7: Mengambil data form menggunakan GET
$dataDikirim = isset($_GET['nama']);

if ($dataDikirim) {
    $namaPengunjung = $_GET['nama'] ?? '';
    $email = $_GET['email'] ?? '';
    $semesterPengunjung = $_GET['semester'] ?? '';
    $tanggal = $_GET['tanggal'] ?? '';
    $jenisPesan = $_GET['jenis_pesan'] ?? '';
    $minat = $_GET['minat'] ?? [];
    $prodi = $_GET['prodi'] ?? '';
    $pesan = $_GET['pesan'] ?? '';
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
                Halo, saya <strong><?php echo htmlspecialchars($namaMahasiswa, ENT_QUOTES, 'UTF-8'); ?></strong>.
                Saya sedang mempelajari mata kuliah
                <strong><?php echo NAMA_MATA_KULIAH; ?></strong>
                pada tahun akademik <?php echo $tahunAkademik; ?>.
            </p>

            <img
                src="img/foto-profil.jpg"
                width="200"
                height="250"
                alt="Foto Profil Nama Mahasiswa">
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>

            <article>
                <h3>Profil Singkat</h3>

                <p>
                    Program Studi:
                    <?php echo $namaProdi . " (" . $programStudi . ")"; ?>
                </p>

                <p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>

                <p>
                    Status mahasiswa:
                    <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?>
                </p>

                <p>
                    Semester:
                    <?php echo $semester . " (" . $keteranganSemester . ")"; ?>
                </p>

                <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>

                <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>

                <p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>

                <p>
                    Catatan tambahan:
                    <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?>
                </p>

                <h3>Target Belajar (Perulangan for)</h3>

                <ol>
                    <?php
                    // Perulangan for tanpa array; materi larik dibahas pada P9.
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
                <a
                    href="https://github.com/<?php echo PROFIL_GITHUB; ?>"
                    target="_blank"
                    rel="noopener noreferrer">
                    Profil GitHub Saya
                </a>
            </p>

            <form id="contactForm" action="indexGet.php" method="get">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label><br>

                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label><br>

                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        required>
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label><br>

                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        min="1"
                        max="8"
                        required>
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label><br>

                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        required>
                </div>

                <div class="form-group">
                    <p>Jenis Pesan</p>

                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        required>

                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran">

                    <label for="saran">Saran</label>
                </div>

                <div class="form-group">
                    <p>Topik yang diminati</p>

                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML">

                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS">

                    <label for="minat-css">CSS</label>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label><br>

                    <select
                        class="input-form"
                        id="prodi"
                        name="prodi"
                        required>

                        <option value="">-- Pilih Program Studi --</option>
                        <option value="SI">Sistem Informasi</option>
                        <option value="TI">Teknik Informatika</option>

                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label><br>

                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required></textarea>
                </div>

                <button type="submit">Kirim</button>
                <button type="reset">Batal</button>

                <p id="formFeedback"></p>

            </form>
        </section>

        <?php if ($dataDikirim): ?>

            <section id="hasil">
                <h2>Data Pengunjung</h2>

                <p>Nama: <?php echo htmlspecialchars($namaPengunjung, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>Email: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>Semester: <?php echo htmlspecialchars($semesterPengunjung, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>Tanggal kunjungan: <?php echo htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>Jenis pesan: <?php echo htmlspecialchars($jenisPesan, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>
                    Minat:
                    <?php
                    if (is_array($minat) && !empty($minat)) {
                        $minat = array_map(function ($item) {
                            return htmlspecialchars($item, ENT_QUOTES, 'UTF-8');
                        }, $minat);

                        echo implode(", ", $minat);
                    } else {
                        echo "Belum memilih topik";
                    }
                    ?>
                </p>

                <p>Program studi: <?php echo htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8'); ?></p>

                <p>Pesan: <?php echo htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?></p>
            </section>

        <?php endif; ?>

    </main>

    <footer>
        <p>
            &copy; <?php echo date("Y"); ?>
            <?php echo htmlspecialchars($namaMahasiswa, ENT_QUOTES, 'UTF-8'); ?>
            [<?php echo $nim; ?>]
        </p>
    </footer>

    <script src="script.js"></script>

</body>
</html>
