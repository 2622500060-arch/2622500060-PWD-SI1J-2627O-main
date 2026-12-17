<?php
session_start(); #P12
require_once("fungsi.php");
require_once("koneksi.php"); #P11

// P11: Mengambil data kontak dari basis data menggunakan operasi READ.
$sql = "SELECT * FROM tbl_kontak_2622500060";
$hasil = mysqli_query($koneksi, $sql);

// P11: Memeriksa keberhasilan kueri SELECT.
if (!$hasil) {
	die("Kueri SELECT gagal dijalankan.");
}
// P11: Mengambil hasil kueri sebagai larik asosiatif.
$dataKontak = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
	$dataKontak[] = $baris;
}

// P13: Mengambil dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {

	// Memastikan parameter ID berupa teks.
	$idInput = is_string($_GET["id"])
		? trim($_GET["id"])
		: "";

	// Memvalidasi ID sebagai bilangan bulat positif.
	$idValid = filter_var(
		$idInput,
		FILTER_VALIDATE_INT,
		["options" => ["min_range" => 1]]
	);

	if ($idValid === false) {

		$pesanEdit = "ID data tidak valid.";
	} else {

		// P13: Mengambil satu record berdasarkan ID.
		$sqlEdit = "SELECT * FROM tbl_kontak_2622500060 WHERE id = ?";
		$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

		if (!$stmtEdit) {

			$pesanEdit = "Kueri pengambilan data gagal disiapkan.";
		} else {

			// Mengikat parameter dan menjalankan statement.
			mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

			if (!mysqli_stmt_execute($stmtEdit)) {

				$pesanEdit = "Kueri pengambilan data gagal dijalankan.";
			} else {

				$hasilEdit = mysqli_stmt_get_result($stmtEdit);

				if ($hasilEdit === false) {

					$pesanEdit = "Hasil pengambilan data gagal dibaca.";
				} else {

					// Mengambil dan memeriksa record.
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



// P12: Mengambil dan memvalidasi data formulir.
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	// Pemrosesan data formulir dilakukan di dalam blok ini.
	// Mengambil data teks dari formulir.
	$nama = is_string($_POST["nama"] ?? null)
		? trim($_POST["nama"])
		: "";
	$email = is_string($_POST["email"] ?? null)
		? trim($_POST["email"])
		: "";
	$semesterForm = is_string($_POST["semester"] ?? null)
		? trim($_POST["semester"])
		: "";
	$tanggal = is_string($_POST["tanggal"] ?? null)
		? trim($_POST["tanggal"])
		: "";
	$jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
		? trim($_POST["jenis_pesan"])
		: "";
	$prodi = is_string($_POST["prodi"] ?? null)
		? trim($_POST["prodi"])
		: "";
	$pesan = is_string($_POST["pesan"] ?? null)
		? trim($_POST["pesan"])
		: "";

	// Mengambil data checkbox.
	$minatInput = $_POST["minat"] ?? [];
	$minatValid = [];
	if (is_array($minatInput)) {
		foreach ($minatInput as $pilihan) {
			if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
				$minatValid[] = $pilihan;
			}
		}
	}

	// Validasi nama.
	if (strlen($nama) < 3 || strlen($nama) > 50) {
		$errors[] = "Nama harus diisi 3 sampai 50 karakter.";
	}

	// Validasi email.
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors[] = "Alamat email tidak valid.";
	}

	// Validasi semester.
	$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
	if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
		$errors[] = "Semester harus berupa angka 1 sampai 14.";
	}

	// Validasi tanggal.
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

	// Validasi jenis pesan.
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$errors[] = "Jenis pesan tidak valid.";
	}

	// Validasi program studi.
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$errors[] = "Program studi tidak valid.";
	}

	// Validasi pesan.
	if ($pesan === "" || strlen($pesan) > 300) {
		$errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
	}

	// Validasi topik yang diminati.
	if (count($minatValid) === 0) {
		$errors[] = "Pilih minimal satu topik yang diminati.";
	}

	// Validasi program studi.
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$errors[] = "Program studi tidak valid.";
	}

	// Validasi pesan.
	if ($pesan === "" || strlen($pesan) > 300) {
		$errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
	}

	// Menyimpan input untuk ditampilkan kembali jika validasi gagal.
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

	if (count($errors) > 0) {
		// Menyimpan pesan kesalahan dan input lama ke session.
		$_SESSION["form_errors"] = $errors;
		$_SESSION["old_input"] = $oldInput;
		unset($_SESSION["status_validasi"]);
	} else {
		// Menggabungkan pilihan minat menjadi satu teks.
		$minat = implode(", ", $minatValid);

		// Menyiapkan kueri INSERT.
		$sqlInsert = "INSERT INTO tbl_kontak_2611500023
(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = mysqli_prepare($koneksi, $sqlInsert);

		if ($stmt) {
			// Mengikat nilai ke parameter kueri.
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
			// Menjalankan kueri INSERT.
			if (mysqli_stmt_execute($stmt)) {
				$_SESSION["status_validasi"] =
					"Data berhasil disimpan ke database.";
				unset($_SESSION["form_errors"]);
				unset($_SESSION["old_input"]);
			} else {
				$_SESSION["form_errors"] = [
					"Data gagal disimpan ke database."
				];
				$_SESSION["old_input"] = $oldInput;
				unset($_SESSION["status_validasi"]);
			}
			mysqli_stmt_close($stmt);
		} else {
			$_SESSION["form_errors"] = [
				"Kueri penyimpanan data gagal disiapkan."
			];
			$_SESSION["old_input"] = $oldInput;
			unset($_SESSION["status_validasi"]);
		}
	}

	// Mengarahkan kembali browser ke halaman GET.
	header("Location: index.php#contact");
	exit;
}

// P12: Mengambil pesan sementara dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];

// Menghapus data sementara agar hanya ditampilkan satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);

// P13: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// Menentukan sumber nilai awal formulir.
$nilaiForm = $recordDitemukan ? $dataEdit : $oldInput;

// Mengubah data minat dari database menjadi larik.
$minatForm = $recordDitemukan
	? array_map("trim", explode(",", $dataEdit["minat"]))
	: ($oldInput["minat"] ?? []);

// P8: Memproses data formulir rencana kegiatan dan menyimpannya ke session.
if (
	$_SERVER["REQUEST_METHOD"] === "POST"
	&& isset($_POST["kirim_rencana"])
) {
	$namaKegiatan = trim((string) ($_POST["nama_kegiatan"] ?? ""));
	$kategoriKegiatan = trim((string) ($_POST["kategori_kegiatan"] ?? ""));
	$tanggalPelaksanaan = trim((string) ($_POST["tanggal_pelaksanaan"] ?? ""));
	$lokasiKegiatan = trim((string) ($_POST["lokasi_kegiatan"] ?? ""));
	$deskripsiKegiatan = trim((string) ($_POST["deskripsi_kegiatan"] ?? ""));

	$errors = [];

	if ($namaKegiatan === "") {
		$errors[] = "Nama kegiatan wajib diisi.";
	}

	if (!in_array($kategoriKegiatan, [
		"Akademik",
		"Olahraga",
		"Seni dan Budaya",
		"Sosial",
		"Lainnya"
	], true)) {
		$errors[] = "Pilih kategori kegiatan yang valid.";
	}

	$tanggalValid = DateTime::createFromFormat("Y-m-d", $tanggalPelaksanaan);

	if (!$tanggalValid || $tanggalValid->format("Y-m-d") !== $tanggalPelaksanaan) {
		$errors[] = "Tanggal pelaksanaan tidak valid.";
	}

	if ($lokasiKegiatan === "") {
		$errors[] = "Lokasi kegiatan wajib diisi.";
	}

	if ($deskripsiKegiatan === "") {
		$errors[] = "Deskripsi kegiatan wajib diisi.";
	}

	if (empty($errors)) {
		$_SESSION["nama_kegiatan"] = $namaKegiatan;
		$_SESSION["kategori_kegiatan"] = $kategoriKegiatan;
		$_SESSION["tanggal_pelaksanaan"] = $tanggalPelaksanaan;
		$_SESSION["lokasi_kegiatan"] = $lokasiKegiatan;
		$_SESSION["deskripsi_kegiatan"] = $deskripsiKegiatan;
	} else {
		$_SESSION["error_rencana"] = $errors;
	}

	// PRG: mengarahkan kembali ke section Rencana Kegiatan.
	header("Location: index.php#rencana-kegiatan");
	exit;
}

$namaKegiatan = $_SESSION["nama_kegiatan"] ?? "";
$kategoriKegiatan = $_SESSION["kategori_kegiatan"] ?? "";
$tanggalPelaksanaan = $_SESSION["tanggal_pelaksanaan"] ?? "";
$lokasiKegiatan = $_SESSION["lokasi_kegiatan"] ?? "";
$deskripsiKegiatan = $_SESSION["deskripsi_kegiatan"] ?? "";
$errorRencana = $_SESSION["error_rencana"] ?? [];

unset($_SESSION["error_rencana"]);

// P7: Memproses data formulir dan menyimpannya ke dalam session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$nama = trim((string) ($_POST["nama"] ?? ""));
	$email = trim((string) ($_POST["email"] ?? ""));
	$semesterForm = trim((string) ($_POST["semester"] ?? ""));
	$tanggal = trim((string) ($_POST["tanggal"] ?? ""));
	$jenisPesan = trim((string) ($_POST["jenis_pesan"] ?? ""));
	$minat = $_POST["minat"] ?? [];
	$prodi = trim((string) ($_POST["prodi"] ?? ""));
	$pesan = trim((string) ($_POST["pesan"] ?? ""));

	// Checkbox dapat mengirimkan lebih dari satu nilai.
	if (!is_array($minat)) {
		$minat = [];
	}

	$_SESSION["form_data"] = [
		"nama"			=> $nama,
		"email"			=> $email,
		"semester"		=> $semesterForm,
		"tanggal"		=> $tanggal,
		"jenis_pesan"	=> $jenisPesan,
		"minat"			=> $minat,
		"prodi"			=> $prodi,
		"pesan"			=> $pesan,
	];

	// PRG: mencegah pengiriman POST berulang ketika halaman dimuat ulang.
	header("Location: index.php#contact");
	exit;
}

// Mengamankan data sebelum ditampilkan kembali ke halaman HTML.
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2622500060";
$namaMahasiswa = "bagus arizki ramadan";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "bagus arizki ramadhan";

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
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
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
				<li><a href="#rencana-kegiatan">Rencana Kegiatan</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.png" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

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
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>
			</article>
		</section>

		<section id="rencana-kegiatan" class="rencana-section">
			<div class="rencana-container">

				<h2>Rencana Kegiatan Mahasiswa</h2>
				<p>Silakan isi formulir rencana kegiatan mahasiswa di bawah ini.</p>

				<?php if (!empty($errorRencana)): ?>
					<div class="rencana-alert error">
						<?php foreach ($errorRencana as $error): ?>
							<p><?= htmlspecialchars($error) ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<form id="formRencana" method="POST"
					action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>#rencana-kegiatan">

					<div class="rencana-group">
						<label for="nama_kegiatan">Nama Kegiatan</label>
						<input type="text" id="nama_kegiatan"
							name="nama_kegiatan"
							value="<?= htmlspecialchars($inputRencana['nama'] ?? '') ?>"
							placeholder="Masukkan nama kegiatan" required>
					</div>

					<div class="rencana-group">
						<label for="kategori_kegiatan">Kategori Kegiatan</label>
						<select id="kategori_kegiatan" name="kategori_kegiatan" required>
							<option value="">-- Pilih Kategori --</option>
							<?php
							$kategoriPilihan = [
								'Akademik',
								'Olahraga',
								'Seni dan Budaya',
								'Sosial',
								'Lainnya'
							];
							foreach ($kategoriPilihan as $pilihan):
							?>
								<option value="<?= htmlspecialchars($pilihan) ?>"
									<?= ($inputRencana['kategori'] ?? '') === $pilihan ? 'selected' : '' ?>>
									<?= htmlspecialchars($pilihan) ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="rencana-group">
						<label for="tanggal_pelaksanaan">Tanggal Pelaksanaan</label>
						<input type="date" id="tanggal_pelaksanaan"
							name="tanggal_pelaksanaan"
							value="<?= htmlspecialchars($inputRencana['tanggal'] ?? '') ?>"
							required>
					</div>

					<div class="rencana-group">
						<label for="lokasi_kegiatan">Lokasi Kegiatan</label>
						<input type="text" id="lokasi_kegiatan"
							name="lokasi_kegiatan"
							value="<?= htmlspecialchars($inputRencana['lokasi'] ?? '') ?>"
							placeholder="Masukkan lokasi kegiatan" required>
					</div>

					<div class="rencana-group">
						<label for="deskripsi_kegiatan">Deskripsi Kegiatan</label>
						<textarea id="deskripsi_kegiatan"
							name="deskripsi_kegiatan"
							rows="5"
							placeholder="Jelaskan rencana kegiatan..."
							required><?= htmlspecialchars($inputRencana['deskripsi'] ?? '') ?></textarea>
					</div>

					<div class="rencana-buttons">
						<button type="submit" name="kirim_rencana" value="1">
							Kirim
						</button>

						<button type="reset" class="btn-batal">
							Batal
						</button>
					</div>

					<?php if ($namaKegiatan !== ""): ?>
						<div class="hasil-rencana">
							<h3>Data Rencana Kegiatan yang Dikirim</h3>

							<p><strong>Nama Kegiatan:</strong>
								<?= htmlspecialchars($namaKegiatan) ?></p>

							<p><strong>Kategori:</strong>
								<?= htmlspecialchars($kategoriKegiatan) ?></p>

							<p><strong>Tanggal:</strong>
								<?= htmlspecialchars($tanggalPelaksanaan) ?></p>

							<p><strong>Lokasi:</strong>
								<?= htmlspecialchars($lokasiKegiatan) ?></p>

							<p><strong>Deskripsi:</strong>
								<?= nl2br(htmlspecialchars($deskripsiKegiatan)) ?></p>
						</div>
					<?php endif; ?>
				</form>
			</div>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub
					saya</a>.
			</p>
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

			<form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
				<?= !$modeEdit ? 'data-validation="contact"' : '' ?>
				action="index.php" method="post" novalidate
				<?= $modeEdit ? 'onsubmit="return false;"' : '' ?>>
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />

					<input
						class="input-form"
						type="text"
						id="nama"
						name="nama"
						placeholder="Masukkan nama lengkap"
						minlength="3"
						maxlength="50"
						value="<?= bersihkan($nilaiForm["nama"] ?? "") ?>"
						</div>

					<div class="form-group">
						<label for="email">Email</label><br />

						<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" value="<?= bersihkan($nilaiForm["email"] ?? "") ?>"
							</div>

						<div class="form-group">
							<label for="semester">Semester</label><br />

							<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" value="<?= bersihkan($nilaiForm["semester"] ?? "") ?>"
								</div>

							<div class="form-group">
								<label for="tanggal">Tanggal Kunjungan</label><br />

								<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($nilaiForm["tanggal"] ?? "") ?>"
									</div>

								<div class="form-group">
									<p>Jenis Pesan</p>

									<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan"
										<?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : "" ?>
										required />
									<label for="pertanyaan">Pertanyaan</label>

									<input type="radio" id="saran" name="jenis_pesan" value="saran"
										<?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : "" ?> />
									<label for="saran">Saran</label>
								</div>

								<div class="form-group">
									<p>Topik yang Diminati</p>

									<input type="checkbox" id="minat-html" name="minat[]" value="HTML"
										<?= in_array("HTML", $minatForm, true) ? "checked" : "" ?> />
									<label for="minat-html">HTML</label>

									<input type="checkbox" id="minat-css" name="minat[]" value="CSS"
										<?= in_array("CSS", $minatForm, true) ? "checked" : "" ?> />
									<label for="minat-css">CSS</label>
								</div>

								<div class="form-group">
									<label for="prodi">Program Studi</label><br />

									<select class="input-form" id="prodi" name="prodi" required>
										<option value="">-- Pilih Program Studi --</option>
										<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : "" ?>>
											Sistem Informasi</option>
										<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : "" ?>>
											Teknik Informatika</option>
									</select>
								</div>

								<div class="form-group">
									<label for="pesan">Pesan</label><br />

									<textarea
										class="input-form"
										id="pesan"
										name="pesan"
										maxlength="300"
										placeholder="Tulis pesan Anda"
										required><?= bersihkan($nilaiForm["pesan"] ?? "") ?>
					</textarea>
								</div>

								<?php if ($modeEdit): ?>
									<p>
										Formulir edit sedang dalam tahap penyajian data.
										Penyimpanan perubahan akan diterapkan pada P14.
									</p>
								<?php else: ?>
									<button type="submit">Kirim</button>
									<button type="reset">Batal</button>
								<?php endif; ?>

								<?php if (isset($_GET["id"])): ?>
									<p><?= bersihkan($pesanEdit); ?></p>
								<?php endif; ?>

								<article id="hasilkontak" class="submission-result" aria-live="polite">
									<h3>Data Kontak dari Basis Data</h3>
									<?php if (count($dataKontak) > 0): ?>
										<!-- Perulangan foreach untuk menampilkan data kontak. -->
										<?php foreach ($dataKontak as $data): ?>
											<section>
												<!-- Data kontak ditampilkan di sini. -->
												<p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
												<!-- P13 -->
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
	<script src="script.js"></script>
</body>

</html>