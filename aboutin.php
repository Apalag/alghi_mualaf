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
    <!-- Main Content -->
    <main>
        <!-- About Section -->
        <section class="section about">
            <div class="container">
                <div class="section-title">
                    <h2>Tentang Kami</h2>
                    <p>Mengenal lebih dekat dengan Mualaf Center</p>
                </div>
                <div class="about-content">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1564121211835-e88c852648ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Tentang Jannah Center">
                    </div>
                    <div class="about-text">
                        <h2>Mualaf Center</h2>
                        <p>Sebagai gerbang menuju surga, kami berkomitmen untuk mendampingi setiap mualaf dalam memahami dan mengamalkan ajaran Islam dengan benar dan penuh kedamaian.</p>
                        <p>Dengan metode pembelajaran yang sistematis dan pendekatan yang penuh kasih sayang, kami membantu mualaf melalui setiap tahapan perjalanan spiritual mereka.</p>
                        
                        <div class="vision-mission">
                            <h3>Visi & Misi</h3>
                            <ul>
                                <li>Menjadi pusat pembimbingan mualaf terbaik di Indonesia</li>
                                <li>Menyebarkan Islam dengan cara yang rahmatan lil alamin</li>
                                <li>Membangun komunitas yang solid dan saling mendukung</li>
                                <li>Memberikan pemahaman Islam yang moderat dan toleran</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="section">
            <div class="container">
                <div class="section-title">
                    <h2>Tim Kami</h2>
                    <p>Para pembimbing yang siap membantu perjalanan spiritual Anda</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Ustadz & Ustadzah</h3>
                        <p>Yanga memiliki pengalaman 10 tahun membimbing mualaf</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <h3>Dewan Kemakmuran Masjid</h3>
                        <p>Yang memberi program pembelajaran Islam terhadap pemula</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3>Tim Pendamping</h3>
                        <p>Para asisten yang siap membantu</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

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