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
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Header styles */
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo-image {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2E8B57;
        }
        
        .logo-text span {
            color: #1a4d2d;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 1.5rem;
        }
        
        .nav-link {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #2E8B57;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #2E8B57;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1a4d2d;
        }
        
        /* Section styles */
        .section {
            padding: 5rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: #2E8B57;
            margin-bottom: 1rem;
            font-family: 'Amiri', serif;
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Contact styles */
        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .contact-info h3, .contact-form h3 {
            font-size: 1.5rem;
            color: #2E8B57;
            margin-bottom: 1.5rem;
            font-family: 'Amiri', serif;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        
        .contact-icon {
            background-color: #2E8B57;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .working-hours {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #f5f5f5;
            border-radius: 10px;
        }
        
        .working-hours h4 {
            font-size: 1.2rem;
            color: #2E8B57;
            margin-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .map-container {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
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
            .contact-container {
                grid-template-columns: 1fr;
            }
            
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
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            display: none;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            display: none;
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
                    <li><a href="services.php" class="nav-link">Layanan</a></li>
                    <li><a href="contact.php" class="nav-link active">Kontak</a></li>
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
        <!-- Contact Section -->
        <section class="section">
            <div class="contact">
                <div class="container">
                    <div class="section-title">
                        <h2>Hubungi Kami</h2>
                        <p>Kami siap membantu menjawab pertanyaan Anda tentang proses menjadi mualaf dan program-program kami.</p>
                    </div>
                    <div id="messageContainer"></div>
                    <div class="contact-container">
                        <div class="contact-info">
                            <h3>Informasi Kontak</h3>
                            <div class="contact-details">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <p>masjidtamancahaya.official@gmail.com</p>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <p>0813 1762 8701</p>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <p>Jl. Surya Barat No.11 11, RT.11/RW.5, Kedoya Utara, Kec. Kb. Jeruk, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11520</p>
                                    </div>
                                </div>
                            </div>
                            <div class="working-hours">
                                <h4>Jam Operasional</h4>
                                <p>Senin - Jumat: 08.00 - 17.00 WIB</p>
                                <p>Sabtu: 08.00 - 14.00 WIB</p>
                            </div>
                        </div>
                        <div class="contact-form">
                            <h3>Kirim Pesan</h3>
                            <form id="contactForm" method="POST" action="">
                                <?php
                                $isLoggedIn = isset($_SESSION['loggedin']);
                                
                                if ($isLoggedIn) {
                                    // Jika sudah login, ambil data dari session
                                    $nama = $_SESSION['nama'] ?? '';
                                    $email = $_SESSION['email'] ?? '';
                                    
                                    echo '<input type="hidden" id="name" name="name" value="' . htmlspecialchars($nama) . '">';
                                    echo '<input type="hidden" id="email" name="email" value="' . htmlspecialchars($email) . '">';
                                } else {
                                    // Jika belum login, tampilkan field input
                                    echo '
                                    <div class="form-group">
                                        <label for="name">Nama Anda</label>
                                        <input type="text" id="name" name="name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email Anda</label>
                                        <input type="email" id="email" name="email" class="form-control" required>
                                    </div>
                                    ';
                                }
                                ?>
                                <div class="form-group">
                                    <label for="subject">Subjek</label>
                                    <input type="text" id="subject" name="subject" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Pesan Anda</label>
                                    <textarea id="message" name="message" class="form-control" required></textarea>
                                </div>
                                <button type="submit" name="submit" class="btn btn-primary">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="section" style="padding-top: 0;">
            <div class="container">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6733280816306!2d106.75678537409554!3d-6.174471060503061!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f7a8a18620bb%3A0x5ae5b1a9e6d89cfc!2sMasjid%20Raya%20Taman%20Cahaya%20Kedoya!5e0!3m2!1sid!2sid!4v1714651357698!5m2!1sid!2sid" 
                            width="100%" height="450" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy"></iframe>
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

    <?php
    // Koneksi ke database
    $host = 'localhost';
    $dbname = 'mualaf';
    $username = 'root';
    $password = '';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo '<script>
            document.getElementById("messageContainer").innerHTML = \'<div class="error-message">Koneksi database gagal: ' . $e->getMessage() . '</div>\';
            document.getElementById("messageContainer").style.display = "block";
        </script>';
    }
    
    // Proses form jika disubmit
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];
        $id_mualaf = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO kontak (id_mualaf, nama, email, subjek, pesan, created_at) 
                                  VALUES (:id_mualaf, :nama, :email, :subjek, :pesan, NOW())");
            
            $stmt->bindParam(':id_mualaf', $id_mualaf);
            $stmt->bindParam(':nama', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':subjek', $subject);
            $stmt->bindParam(':pesan', $message);
            
            if ($stmt->execute()) {
                echo '<script>
                    document.getElementById("messageContainer").innerHTML = \'<div class="success-message">Pesan Anda berhasil dikirim. Terima kasih!</div>\';
                    document.getElementById("messageContainer").style.display = "block";
                    document.getElementById("contactForm").reset();
                </script>';
            } else {
                echo '<script>
                    document.getElementById("messageContainer").innerHTML = \'<div class="error-message">Terjadi kesalahan. Silakan coba lagi.</div>\';
                    document.getElementById("messageContainer").style.display = "block";
                </script>';
            }
        } catch (PDOException $e) {
            echo '<script>
                document.getElementById("messageContainer").innerHTML = \'<div class="error-message">Terjadi kesalahan: ' . $e->getMessage() . '</div>\';
                document.getElementById("messageContainer").style.display = "block";
            </script>';
        }
    }
    ?>
    
    <script>
        // Menampilkan pesan sukses atau error
        document.addEventListener('DOMContentLoaded', function() {
            const messageContainer = document.getElementById('messageContainer');
            if (messageContainer.innerHTML.trim() !== '') {
                messageContainer.style.display = 'block';
                
                // Sembunyikan pesan setelah 5 detik
                setTimeout(function() {
                    messageContainer.style.display = 'none';
                }, 5000);
            }
        });
    </script>
</body>
</html>