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
        /* Additional styles for registration page */
        .registration-steps {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 0 15px;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background-color: var(--primary-light);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .step.active .step-number {
            background-color: var(--primary);
        }
        
        .step.completed .step-number {
            background-color: var(--primary-dark);
        }
        
        .step-text {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .step.active .step-text {
            color: var(--primary-dark);
            font-weight: 500;
        }
        
        .registration-form {
            max-width: 700px;
            margin: 0 auto;
        }
        
        .form-section {
            display: none;
        }
        
        .form-section.active {
            display: block;
        }
        
        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background-color: var(--primary-light);
            color: white;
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
                    <li><a href="contact.php" class="nav-link">Kontak</a></li>
                    <li><a href="login.php" class="btn btn-primary nav-link active">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="section-title">
                <h2>Registrasi Calon Mualaf</h2>
                <p>Bergabunglah dengan komunitas mualaf Jannah Center</p>
            </div>
            
            <!-- Registration Form -->
            <div class="registration-form">
                <?php
                // Include config file
                require_once "config.php";
                
                // Process form data when form is submitted
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Validate and sanitize input
                    $nama = trim($_POST["nama"]);
                    $email = trim($_POST["email"]);
                    $password = trim($_POST["password"]);
                    $alamat = trim($_POST["alamat"]);
                    $no_telp = trim($_POST["no_telp"]);
                    $username = trim($_POST["username"]);
                    
                    // Check for empty fields
                    if (empty($nama) || empty($email) || empty($password) || empty($alamat) || empty($no_telp) || empty($username)) {
                        echo "<div class='error-message'>Harap isi semua field yang wajib diisi.</div>";
                    } else {
                        // Prepare SQL statement to check if email exists
                        $sql = "SELECT id FROM user WHERE email = ?";
                        
                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("s", $email);
                            $stmt->execute();
                            $stmt->store_result();
                            
                            if ($stmt->num_rows > 0) {
                                echo "<div class='error-message'>Email ini sudah terdaftar.</div>";
                            } else {
                                $stmt->close();
                                
                                // Check if username exists
                                $sql = "SELECT id FROM user WHERE username = ?";
                                if ($stmt = $conn->prepare($sql)) {
                                    $stmt->bind_param("s", $username);
                                    $stmt->execute();
                                    $stmt->store_result();
                                    
                                    if ($stmt->num_rows > 0) {
                                        echo "<div class='error-message'>Username ini sudah digunakan.</div>";
                                    } else {
                                        $stmt->close();
                                        
                                        // Hash password
                                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                                        
                                        // Insert new user
                                        $sql = "INSERT INTO user (nama, email, password, alamat, no_telp, username) VALUES (?, ?, ?, ?, ?, ?)";
                                        
                                        if ($stmt = $conn->prepare($sql)) {
                                            $stmt->bind_param("ssssss", $nama, $email, $hashed_password, $alamat, $no_telp, $username);
                                            
                                            if ($stmt->execute()) {
                                                echo "<div class='alert alert-success'>Registrasi berhasil! Silakan login.</div>";
                                            } else {
                                                echo "<div class='alert alert-danger'>Terjadi kesalahan. Silakan coba lagi nanti.</div>";
                                            }
                                        }
                                    }
                                }
                            }
                            
                            $stmt->close();
                        }
                    }
                    
                    $conn->close();
                }
                ?>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap*</label>
                        <input type="text" id="nama" name="nama" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email*</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username*</label>
                        <input type="text" id="username" name="username" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password*</label>
                        <input type="password" id="password" name="password" class="form-control" required minlength="8">
                    </div>
                    
                    <div class="form-group">
                        <label for="alamat">Alamat*</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_telp">Nomor Telepon*</label>
                        <input type="tel" id="no_telp" name="no_telp" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn">Daftar Sekarang</button>
                </form>
                
                <div class="login-redirect">
                    <p>Sudah punya akun? <a href="login.php">Masuk disini</a></p>
                </div>
            </div>
        </div>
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

</body>
</html>