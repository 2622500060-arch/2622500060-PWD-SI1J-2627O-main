
const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");

// P8: Navigasi
if (navToggle && navMenu) {
    navToggle.addEventListener("click", () => {
        const isOpen = navMenu.classList.toggle("nav-open");

        navToggle.setAttribute("aria-expanded", isOpen);

        if (isOpen) {
            navToggle.setAttribute("aria-label", "Tutup navigasi");
        } else {
            navToggle.setAttribute("aria-label", "Buka navigasi");
        }
    });
}

// P8: Validasi Form
const contactForm = document.getElementById("contactForm");
const formFeedback = document.getElementById("formFeedback");

const namaInput = document.getElementById("nama");
const emailInput = document.getElementById("email");
const semesterInput = document.getElementById("semester");
const tanggalInput = document.getElementById("tanggal");
const prodiInput = document.getElementById("prodi");
const pesanInput = document.getElementById("pesan");

if (contactForm && formFeedback) {

    contactForm.addEventListener("submit", (event) => {
        event.preventDefault();

        const nama = namaInput.value.trim();
        const email = emailInput.value.trim();
        const semester = Number(semesterInput.value);
        const tanggal = tanggalInput.value;

        const jenisPesan = document.querySelector(
            'input[name="jenis_pesan"]:checked'
        );

        const topikDipilih = document.querySelectorAll(
            'input[name="minat[]"]:checked'
        );

        const prodi = prodiInput.value;
        const pesan = pesanInput.value.trim();

        formFeedback.className = "form-feedback-error";

        // Validasi nama
        if (nama.length < 3 || nama.length > 50) {
            formFeedback.textContent = "Nama lengkap harus diisi 3 sampai 50 karakter.";
            return;
        }

        // Validasi email
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            formFeedback.textContent = "Masukkan alamat email yang valid.";
            return;
        }

        // Validasi semester
        if (
            semesterInput.value === "" ||
            !Number.isInteger(semester) ||
            semester < 1 ||
            semester > 8
        ) {
            formFeedback.textContent = "Semester harus diisi dengan angka 1 sampai 8.";
            return;
        }

        // Validasi tanggal
        if (tanggal === "") {
            formFeedback.textContent = "Tanggal kunjungan harus diisi.";
            return;
        }

        // Validasi jenis pesan
        if (!jenisPesan) {
            formFeedback.textContent = "Pilih jenis pesan.";
            return;
        }

        // Validasi topik
        if (topikDipilih.length === 0) {
            formFeedback.textContent = "Pilih minimal satu topik yang diminati.";
            return;
        }

        // Validasi program studi
        if (prodi === "") {
            formFeedback.textContent = "Pilih program studi.";
            return;
        }

        // Validasi pesan
        if (pesan.length === 0) {
            formFeedback.textContent = "Pesan harus diisi.";
            return;
        }

        if (pesan.length > 300) {
            formFeedback.textContent = "Pesan maksimal 300 karakter.";
            return;
        }

        // Jika semua validasi berhasil
        formFeedback.textContent = "Form berhasil divalidasi.";
        formFeedback.className = "form-feedback-success";

        contactForm.submit();
    });

    // Menghapus pesan feedback ketika form direset
    contactForm.addEventListener("reset", () => {
        formFeedback.textContent = "";
        formFeedback.className = "";
    });

    // Menghapus pesan feedback ketika pengguna mengubah input
    contactForm.addEventListener("input", () => {
        formFeedback.textContent = "";
        formFeedback.className = "";
    });
}
