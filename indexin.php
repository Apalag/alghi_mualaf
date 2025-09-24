<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mualaf Center - Yayasan Islam Taman Cahaya</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link href="asset/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>
    <!-- Header -->
<header>
    <div class="container header-container">
        <div class="logo">
            <img src="asset/img/dkm.png" alt="Logo Mualaf Center" class="logo-image">
            <span class="logo-text">Mualaf<span>Center</span></span>
        </div>
        <nav>
            <ul>
                <li><a href="indexin.php" class="nav-link active">Beranda</a></li>
                <li><a href="aboutin.php" class="nav-link">Tentang</a></li>
                <li><a href="servicesin.php" class="nav-link">Layanan</a></li>
                <li><a href="contactin.php" class="nav-link">Kontak</a></li>
                <?php if(isset($_SESSION['loggedin'])): ?>
                    <li><a href="Dashboard.php" class="btn btn-primary nav-link">Dashboard</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="btn btn-primary nav-link">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Selamat Datang di Jannah Center</h1>
            <p>Portal pembimbingan bagi saudara-saudara yang baru memeluk agama Islam. Bersama kami, temukan cahaya hidayah dan rahmat Allah SWT menuju pintu surga.</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">Daftar Sekarang</a>
                <a href="about.php" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Features Preview Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p>Beberapa layanan utama yang kami sediakan untuk para mualaf</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-book-quran"></i>
                    </div>
                    <h3>Pembelajaran Islam</h3>
                    <p>Modul lengkap untuk memahami dasar-dasar agama Islam secara bertahap dan sistematis.</p>
                    <a href="services.php" class="btn btn-outline">Selengkapnya</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Pendampingan</h3>
                    <p>Didampingi oleh mentor berpengalaman yang siap membimbing perjalanan spiritual Anda.</p>
                    <a href="services.php" class="btn btn-outline">Selengkapnya</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Komunitas</h3>
                    <p>Bergabung dengan jaringan mualaf di seluruh Indonesia untuk saling mendukung.</p>
                    <a href="services.php" class="btn btn-outline">Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="section about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Tentang Mualaf Center</h2>
                    <p>Sebagai gerbang menuju surga, kami berkomitmen untuk mendampingi setiap mualaf dalam memahami dan mengamalkan ajaran Islam dengan benar dan penuh kedamaian.</p>
                    <a href="about.php" class="btn btn-primary">Baca Selengkapnya</a>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1564121211835-e88c852648ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Tentang Jannah Center">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-about">
                    <a href="index.html" class="footer-logo">Mualaf<span>Center</span></a>
                    <p>Portal pembimbingan mualaf menuju pintu surga dengan pemahaman Islam yang rahmatan lil alamin.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="about.php">Tentang Kami</a></li>
                        <li><a href="services.php">Layanan</a></li>
                        <li><a href="contact.php">Kontak</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h4>Kontak Kami</h4>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <p>Jl. Surya Barat No.11 11, RT.11/RW.5, Kedoya Utara, Kec. Kb. Jeruk, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11520</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <p>0813 1762 8701</p>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <p>masjidtamancahaya.official@gmail.com</p>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Mualaf Center. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>