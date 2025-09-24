<?php
session_start();
// Include koneksi database
require_once 'config.php';

// Query untuk mengambil data ulasan dari tabel kontak
$sql = "SELECT nama, subjek, pesan, created_at FROM kontak ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
$testimonials = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $testimonials[] = $row;
    }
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
    <style>

        
        /* Testimonials Section */
        .testimonials-section {
            background: linear-gradient(135deg, #2eae5dff 0%, #2E8B57 100%);
            color: white;
            padding: 5rem 0;
        }
        
        .testimonials-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .testimonial-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .testimonial-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            background: #2E8B57;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin-right: 1rem;
        }
        
        .testimonial-name {
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .testimonial-date {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 0.2rem;
        }
        
        .testimonial-subject {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #ffd700;
        }
        
        .testimonial-text {
            line-height: 1.6;
            font-style: italic;
        }
        .no-testimonials {
            text-align: center;
            grid-column: 1 / -1;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Footer styles */
        footer {
            background-color: #1a4d2d;
            color: white;
            padding: 3rem 0 1rem;
        }
        
        .footer-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            margin-bottom: 1rem;
            display: block;
        }
        
        .footer-logo span {
            color: #2E8B57;
        }
        
        .footer-about p {
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
        }
        
        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .social-link:hover {
            background-color: #2E8B57;
        }
        
        .footer-links h4, .footer-contact h4 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .footer-links h4:after, .footer-contact h4:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background-color: #2E8B57;
        }
        
        .footer-links ul {
            list-style: none;
        }
        
        .footer-links ul li {
            margin-bottom: 0.8rem;
        }
        
        .footer-links ul li a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links ul li a:hover {
            color: #2E8B57;
        }
        
        .footer-contact .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .footer-contact .contact-icon {
            background-color: transparent;
            border: 1px solid #2E8B57;
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
            margin-right: 0.8rem;
        }
        
        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            .footer-container {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
            }
            
            nav ul {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 0.5rem;
            }
            
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .testimonials-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    <li><a href="index.php" class="nav-link">Beranda</a></li>
                    <li><a href="about.php" class="nav-link">Tentang</a></li>
                    <li><a href="services.php" class="nav-link active">Layanan</a></li>
                    <li><a href="contact.php" class="nav-link">Kontak</a></li>
                    <li><a href="login.php" class="btn btn-primary nav-link">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Services Section -->
        <section class="section">
            <div class="container">
                <div class="section-title">
                    <h2>Layanan Kami</h2>
                    <p>Berbagai program dan layanan yang kami sediakan untuk membantu perjalanan spiritual Anda</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book-quran"></i>
                        </div>
                        <h3>Pembelajaran Islam</h3>
                        <p>Modul lengkap untuk memahami dasar-dasar agama Islam secara bertahap dan sistematis :</p>
                        <div class="service-features">
                            <div>✓ Pemahaman tauhid</div>
                            <div>✓ Belajar shalat</div>
                            <div>✓ Panduan puasa</div>
                            <div>✓ Dasar-dasar Al-Quran</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3>Pendampingan</h3>
                        <p>Didampingi oleh mentor berpengalaman yang siap membimbing perjalanan spiritual Anda :</p>
                        <div class="service-features">
                            <div>✓ Pendampingan personal</div>
                            <div>✓ Konsultasi privat</div>
                            <div>✓ Bimbingan ibadah</div>
                            <div>✓ Pemecahan masalah</div>
                        </div>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Komunitas</h3>
                        <p>Bergabung dengan jaringan mualaf di seluruh Indonesia untuk saling mendukung :</p>
                        <div class="service-features">
                            <div>✓ Pertemuan rutin</div>
                            <div>✓ Shalat berjamaah</div>
                            <div>✓ Diskusi kelompok</div>
                            <div>✓ Sharing pengalaman</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Program Section -->
        <section class="section" style="background-color: #f1f5f9;">
            <div class="container">
                <div class="section-title">
                    <h2>Program Unggulan</h2>
                    <p>Program khusus yang kami sediakan untuk para mualaf</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-star-and-crescent"></i>
                        </div>
                        <h3>Kelas Syahadat</h3>
                        <p>Bimbingan khusus untuk memahami makna syahadat dan proses mengucapkannya dengan penuh kesadaran.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-pray"></i>
                        </div>
                        <h3>Belajar Shalat</h3>
                        <p>Panduan lengkap tata cara shalat dari dasar hingga penyempurnaan gerakan dan bacaan.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hands-praying"></i>
                        </div>
                        <h3>Bimbingan Doa</h3>
                        <p>Memahami doa-doa harian dan doa khusus dalam berbagai situasi kehidupan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="testimonials-section">
            <div class="container">
                <div class="section-title">
                    <h2>Ulasan Mualaf</h2>
                </div>
                <div class="testimonials-container">
                    <?php if (!empty($testimonials)): ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                            <div class="testimonial-card">
                                <div class="testimonial-header">
                                    <div class="testimonial-avatar">
                                        <?php echo strtoupper(substr($testimonial['nama'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="testimonial-name"><?php echo htmlspecialchars($testimonial['nama']); ?></div>
                                        <div class="testimonial-date">
                                            <?php echo date('d M Y', strtotime($testimonial['created_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="testimonial-subject"><?php echo htmlspecialchars($testimonial['subjek']); ?></div>
                                <div class="testimonial-text">"<?php echo htmlspecialchars($testimonial['pesan']); ?>"</div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-testimonials">
                            <h3>Belum ada ulasan</h3>
                            <p>Jadilah yang pertama memberikan ulasan tentang layanan kami</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-about">
                    <a href="index.php" class="footer-logo">Mualaf<span>Center</span></a>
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

    <script>
        // Script untuk animasi testimonial
        document.addEventListener('DOMContentLoaded', function() {
            const testimonialCards = document.querySelectorAll('.testimonial-card');
            
            testimonialCards.forEach((card, index) => {
                // Tambahkan delay untuk animasi berurutan
                card.style.animationDelay = `${index * 0.2}s`;
            });
        });
    </script>
</body>
</html>