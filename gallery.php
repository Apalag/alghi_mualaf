<?php
// Include config file
require_once "config.php";

// Set page title
$page_title = "Galeri Foto - Mualaf Center";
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
                /* Gallery Styles */
        .gallery-section {
            padding: 60px 0;
            background-color: #f9f9f9;
        }

        .gallery-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .gallery-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .gallery-title h2 {
            font-size: 2.2rem;
            color: #0c7b46;
            margin-bottom: 15px;
            font-family: 'Amiri', serif;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .gallery-caption {
            padding: 15px;
            background: white;
        }

        .gallery-caption h3 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: #333;
        }

        .gallery-caption p {
            font-size: 0.9rem;
            color: #666;
        }

        .view-more {
            text-align: center;
            margin-top: 30px;
        }

        .view-more .btn {
            padding: 10px 25px;
            background: #0c7b46;
            color: white;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .view-more .btn:hover {
            background: #0a693c;
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="asset/img/dkm.png" alt="Logo Mualaf Center" class="logo-image">
                <span class="logo-text">Mualaf<span>Center</span></span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="nav-link">Beranda</a></li>
                    <li><a href="about.php" class="nav-link active">Tentang</a></li>
                    <li><a href="services.php" class="nav-link">Layanan</a></li>
                    <li><a href="contact.php" class="nav-link">Kontak</a></li>
                    <li><a href="login.php" class="btn btn-primary nav-link">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Full Gallery Section -->
        <section class="gallery-section">
            <div class="gallery-container">
                <div class="gallery-title">
                    <h2>Galeri Foto Lengkap</h2>
                    <p>Semua momen berharga bersama keluarga besar Mualaf Center</p>
                </div>
                
                <div class="gallery-grid">
                    <?php
                    // Fetch all gallery items
                    $sql = "SELECT judul, foto, keterangan, created_at FROM dokumentasi ORDER BY created_at DESC";
                    if ($result = $conn->query($sql)) {
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="gallery-item">';
                                echo '<img src="asset/img/gallery/'.$row['foto'].'" alt="'.$row['judul'].'">';
                                echo '<div class="gallery-caption">';
                                echo '<h3>'.$row['judul'].'</h3>';
                                echo '<p>'.date('d F Y', strtotime($row['created_at'])).'</p>';
                                if (!empty($row['keterangan'])) {
                                    echo '<p class="gallery-description">'.$row['keterangan'].'</p>';
                                }
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p>Tidak ada foto di galeri.</p>';
                        }
                        $result->free();
                    } else {
                        echo '<p>Terjadi kesalahan saat memuat galeri.</p>';
                    }
                    ?>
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