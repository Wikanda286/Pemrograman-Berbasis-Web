<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Daily Journal - Muhamad Wikanda Mulyono</title>
    <link rel="icon" href="assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body data-bs-spy="scroll" data-bs-target="#mainNavbar" data-bs-smooth-scroll="true">

    <nav id="mainNavbar" class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#home">
                <img src="assets/images/logo.png" alt="Logo" width="30" height="30" class="rounded-circle me-2">
                My Daily Journal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#schedule">Schedule</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0 d-flex gap-1">
                        <button type="button" id="darkBtn" class="btn btn-dark" title="Dark Mode" aria-label="Dark Mode">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                        <button type="button" id="lightBtn" class="btn btn-danger" title="Light Mode" aria-label="Light Mode">
                            <i class="bi bi-brightness-high"></i>
                        </button>
                        <a href="login.php" class="btn btn-outline-danger" title="Login" aria-label="Login">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="p-5 bg-danger-subtle text-center text-sm-start">
        <div class="container">
            <div class="d-flex flex-sm-row-reverse align-items-center justify-content-between gap-4">
                <img src="assets/images/banner.jpg" class="img-fluid rounded-4 shadow-sm" width="340" alt="Hero Banner">
                <div>
                    <h1 class="fw-bold display-4">Create Memories, Save Memories, Everyday</h1>
                    <h4 class="lead display-6">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</h4>
                    <h6 class="mt-3">
                        <span id="tanggal"></span>
                        <span id="jam"></span>
                    </h6>
                </div>
            </div>
        </div>
    </section>

    <section id="article" class="p-5 text-center">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
                <?php
                $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                $hasil = $conn->query($sql);

                while ($row = $hasil->fetch_assoc()) {
                    $imgPath = file_exists('assets/images/' . $row['gambar']) ? 'assets/images/' . $row['gambar'] : 'img/' . $row['gambar'];
                ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm border text-start">
                            <img src="<?= $imgPath ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?= htmlspecialchars($row['judul']) ?>">
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?= $row['judul'] ?></h5>
                                <p class="card-text text-body-secondary"><?= $row['isi'] ?></p>
                            </div>
                            <div class="card-footer bg-transparent border-top-0">
                                <small class="text-body-secondary"><?= $row['tanggal'] ?></small>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>

    <section id="schedule" class="p-5 text-center bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">schedule</h1>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            SENIN
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="fw-bold">Logika Informatika</div>
                                <div class="text-body-secondary small">07.00-09.30 | Ruang H.3.8</div>
                            </div>
                            <hr class="my-2">
                            <div class="mb-3">
                                <div class="fw-bold">Probabilitas dan Statistik</div>
                                <div class="text-body-secondary small">09.30-12.00 | Ruang H.4.1</div>
                            </div>
                            <hr class="my-2">
                            <div>
                                <div class="fw-bold">Basis Data</div>
                                <div class="text-body-secondary small">16.20-18.00 | Ruang H.4.9</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            SELASA
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="fw-bold">Pemrograman Berbasis Web</div>
                                <div class="text-body-secondary small">14.10-15.50 | Ruang H.7.1</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            RABU
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="fw-bold">Rekayasa Perangkat Lunak</div>
                                <div class="text-body-secondary small">09.30-12.00 | Ruang H.5.10</div>
                            </div>
                            <hr class="my-2">
                            <div>
                                <div class="fw-bold">Kriptografi</div>
                                <div class="text-body-secondary small">12.30-15.00 | Kulino</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            KAMIS
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="fw-bold">Basis Data</div>
                                <div class="text-body-secondary small">08.40-10.20 | Ruang H.7.1</div>
                            </div>
                            <hr class="my-2">
                            <div>
                                <div class="fw-bold">Sistem Operasi</div>
                                <div class="text-body-secondary small">12.30-15.00 | Ruang H.3.1</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            JUMAT
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="fw-bold">Penambangan Data</div>
                                <div class="text-body-secondary small">09.30-12.00 | Kulino</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            SABTU
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="fw-bold text-body-secondary">Tidak Ada Jadwal</div>
                                <div class="text-body-secondary small">- Refreshing & mabar</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card h-100 shadow-sm border text-center">
                        <div class="card-header bg-primary text-white text-center fw-bold">
                            MINGGU
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="fw-bold text-body-secondary">Tidak Ada Jadwal</div>
                                <div class="text-body-secondary small">- Tidur & beristirahat</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="gallery" class="p-5 text-center">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide mx-auto shadow-sm rounded-4 overflow-hidden bg-dark" data-bs-ride="carousel" style="max-width: 800px;">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="3"></button>
                    <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="4"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/images/sertif1.jpeg" class="d-block w-100" style="height: 450px; object-fit: contain; background-color: #212529;" alt="Gallery 1">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/sertif2.jpeg" class="d-block w-100" style="height: 450px; object-fit: contain; background-color: #212529;" alt="Gallery 2">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/sertif3.jpeg" class="d-block w-100" style="height: 450px; object-fit: contain; background-color: #212529;" alt="Gallery 3">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/sertif4.jpeg" class="d-block w-100" style="height: 450px; object-fit: contain; background-color: #212529;" alt="Gallery 4">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/images/sertif5.jpeg" class="d-block w-100" style="height: 450px; object-fit: contain; background-color: #212529;" alt="Gallery 5">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

    <section id="profile" class="p-5 text-center bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">profile</h1>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-lg-4 text-center">
                    <div class="card p-4 shadow-sm border h-100 d-flex flex-column justify-content-center align-items-center">
                        <img src="assets/images/my_photo.jpg" class="rounded-circle shadow-sm" style="width: 200px; height: 200px; object-fit: cover;" alt="Muhamad Wikanda Mulyono">
                        <h4 class="fw-bold mt-3 mb-1">Muhamad Wikanda Mulyono</h4>
                        <p class="text-body-secondary mb-0">Mahasiswa S1 Teknik Informatika</p>
                    </div>
                </div>
                <div class="col-12 col-lg-8 text-start">
                    <div class="card p-4 shadow-sm border h-100 d-flex flex-column justify-content-center">
                        <h5 class="fw-bold mb-3 border-bottom pb-2">Biodata Mahasiswa</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th style="width: 28%;">Nama Lengkap</th>
                                        <td>: Muhamad Wikanda Mulyono</td>
                                    </tr>
                                    <tr>
                                        <th>NIM</th>
                                        <td>: A11.2025.16262</td>
                                    </tr>
                                    <tr>
                                        <th>Program Studi</th>
                                        <td>: S1 Teknik Informatika</td>
                                    </tr>
                                    <tr>
                                        <th>Fakultas</th>
                                        <td>: Fakultas Ilmu Komputer</td>
                                    </tr>
                                    <tr>
                                        <th>Universitas</th>
                                        <td>: Universitas Dian Nuswantoro (UDINUS)</td>
                                    </tr>
                                    <tr>
                                        <th>Kota Domisili</th>
                                        <td>: Semarang</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>: 111202516262@mhs.dinus.ac.id</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="footer" class="text-center p-5">
        <div class="container">
            <div class="d-flex justify-content-center gap-3 mb-2">
                <a href="https://www.instagram.com/wikandakk" target="_blank" class="text-dark"><i class="bi bi-instagram h2"></i></a>
                <a href="https://wa.me/6281324126834" target="_blank" class="text-dark"><i class="bi bi-whatsapp h2"></i></a>
                <a href="https://github.com/Wikanda286" target="_blank" class="text-dark"><i class="bi bi-github h2"></i></a>
            </div>
            <div>Muhamad Wikanda Mulyono &copy; 2026</div>
        </div>
    </footer>

    <button id="backToTop" type="button" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none align-items-center justify-content-center shadow" style="width: 45px; height: 45px; z-index: 1030;" aria-label="Scroll to Top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script>
        const links = document.querySelectorAll('.nav-link');
        links.forEach(a => a.onclick = () => {
            links.forEach(l => l.classList.remove('active'));
            a.classList.add('active');
        });

        function tampilWaktu() {
            const waktu = new Date();
            const tanggal = String(waktu.getDate()).padStart(2, '0');
            const bulan = String(waktu.getMonth() + 1).padStart(2, '0');
            const tahun = waktu.getFullYear();
            const jam = String(waktu.getHours()).padStart(2, '0');
            const menit = String(waktu.getMinutes()).padStart(2, '0');
            const detik = String(waktu.getSeconds()).padStart(2, '0');

            document.getElementById('tanggal').innerHTML = tanggal + '/' + bulan + '/' + tahun;
            document.getElementById('jam').innerHTML = jam + ':' + menit + ':' + detik;
        }

        tampilWaktu();
        setInterval(tampilWaktu, 1000);

        const backToTop = document.getElementById('backToTop');

        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                backToTop.classList.remove('d-none');
                backToTop.classList.add('d-flex');
            } else {
                backToTop.classList.add('d-none');
                backToTop.classList.remove('d-flex');
            }
        });

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        const darkBtn = document.getElementById('darkBtn');
        const lightBtn = document.getElementById('lightBtn');
        const subtleSections = [
            document.getElementById('home'),
            document.getElementById('schedule'),
            document.getElementById('profile')
        ];
        const plainSections = [
            document.getElementById('article'),
            document.getElementById('gallery'),
            document.getElementById('footer')
        ];
        const articleCards = document.querySelectorAll('#article .card');
        const otherCards = document.querySelectorAll('#schedule .card, #profile .card');
        const mutedTexts = document.querySelectorAll('.text-body-secondary');
        const profileTable = document.querySelector('#profile table');
        const footerLinks = document.querySelectorAll('#footer a');

        darkBtn.addEventListener('click', function () {
            document.body.classList.add('bg-dark', 'text-white');

            for (let i = 0; i < subtleSections.length; i++) {
                subtleSections[i].classList.remove('bg-danger-subtle');
                subtleSections[i].classList.add('bg-secondary', 'text-white');
            }

            for (let i = 0; i < plainSections.length; i++) {
                plainSections[i].classList.add('bg-dark', 'text-white');
            }

            for (let i = 0; i < articleCards.length; i++) {
                articleCards[i].classList.add('bg-secondary', 'text-white', 'border-secondary');
            }

            for (let i = 0; i < otherCards.length; i++) {
                otherCards[i].classList.add('bg-dark', 'text-white', 'border-secondary');
            }

            for (let i = 0; i < mutedTexts.length; i++) {
                mutedTexts[i].classList.remove('text-body-secondary');
                mutedTexts[i].classList.add('text-light');
            }

            profileTable.classList.add('table-dark');

            for (let i = 0; i < footerLinks.length; i++) {
                footerLinks[i].classList.remove('text-dark');
                footerLinks[i].classList.add('text-white');
            }
        });

        lightBtn.addEventListener('click', function () {
            document.body.classList.remove('bg-dark', 'text-white');

            for (let i = 0; i < subtleSections.length; i++) {
                subtleSections[i].classList.remove('bg-secondary', 'text-white');
                subtleSections[i].classList.add('bg-danger-subtle');
            }

            for (let i = 0; i < plainSections.length; i++) {
                plainSections[i].classList.remove('bg-dark', 'text-white');
            }

            for (let i = 0; i < articleCards.length; i++) {
                articleCards[i].classList.remove('bg-secondary', 'text-white', 'border-secondary');
            }

            for (let i = 0; i < otherCards.length; i++) {
                otherCards[i].classList.remove('bg-dark', 'text-white', 'border-secondary');
            }

            for (let i = 0; i < mutedTexts.length; i++) {
                mutedTexts[i].classList.remove('text-light');
                mutedTexts[i].classList.add('text-body-secondary');
            }

            profileTable.classList.remove('table-dark');

            for (let i = 0; i < footerLinks.length; i++) {
                footerLinks[i].classList.remove('text-white');
                footerLinks[i].classList.add('text-dark');
            }
        });
    </script>
</body>

</html>
