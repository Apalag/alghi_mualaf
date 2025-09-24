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
        <!-- Login Section -->
        <section class="section">  
            <section class="section login-section">
                <div class="container">
                    <div class="login-container">
                        <div class="login-title">
                            <h2>Masuk ke Akun Anda</h2>
                        </div>
                        
                        <!-- Pesan Error -->
                        <div id="errorMessage" class="error-message"></div>
                        
                        <?php
                        
                        // Cek jika user sudah login, redirect ke halaman yang sesuai
                        if (isset($_SESSION['loggedin'])) {
                            if ($_SESSION['role'] == 1) {
                                header("Location: dashboardadmin.php");
                            } else {
                                header("Location: dashboard.php");
                            }
                            exit;
                        }
                        
                        // Include config file
                        require_once "config.php";
                        
                        // Proses login ketika form disubmit
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $email = trim($_POST["email"]);
                            $password = trim($_POST["password"]);
                            
                            // Validasi input
                            if (empty($email) || empty($password)) {
                                echo "<script>document.getElementById('errorMessage').style.display = 'block';";
                                echo "document.getElementById('errorMessage').innerHTML = 'Harap isi email dan password.';</script>";
                            } else {
                                // Prepare SQL statement
                                $sql = "SELECT id, nama, email,alamat, no_telp, password, role FROM user WHERE email = ?";
                                
                                if ($stmt = $conn->prepare($sql)) {
                                    $stmt->bind_param("s", $email);
                                    
                                    if ($stmt->execute()) {
                                        $stmt->store_result();
                                        
                                        // Cek jika email ada
                                        if ($stmt->num_rows == 1) {
                                            $stmt->bind_result($id, $nama, $email, $alamat, $telepon, $hashed_password, $role);
                                            if ($stmt->fetch()) {
                                                // Verifikasi password
                                                if (password_verify($password, $hashed_password)) {
                                                    // Password benar, mulai session baru
                                                    session_start();
                                                    
                                                    // Simpan data di session
                                                    $_SESSION["loggedin"] = true;
                                                    $_SESSION["id"] = $id;
                                                    $_SESSION["nama"] = $nama;
                                                    $_SESSION["email"] = $email;
                                                    $_SESSION["alamat"] = $alamat;
                                                    $_SESSION["no_telp"] = $telepon;
                                                    $_SESSION["role"] = $role;
                                                    
                                                    // Redirect berdasarkan role
                                                    if ($role == 1) {
                                                        header("Location: dashboardadmin.php");
                                                    } else {
                                                        header("Location: Dashboard.php");
                                                    }
                                                } else {
                                                    echo "<script>document.getElementById('errorMessage').style.display = 'block';";
                                                    echo "document.getElementById('errorMessage').innerHTML = 'Password yang Anda masukkan salah.';</script>";
                                                }
                                            }
                                        } else {
                                            echo "<script>document.getElementById('errorMessage').style.display = 'block';";
                                            echo "document.getElementById('errorMessage').innerHTML = 'Email tidak terdaftar.';</script>";
                                        }
                                    } else {
                                        echo "<script>document.getElementById('errorMessage').style.display = 'block';";
                                        echo "document.getElementById('errorMessage').innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';</script>";
                                    }
                                    
                                    $stmt->close();
                                }
                            }
                            
                            $conn->close();
                        }
                        ?>
                        
                        <form id="loginForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <div class="form-group">
                                <label for="login-email">Email</label>
                                <input type="email" id="login-email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="login-password">Password</label>
                                <input type="password" id="login-password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <a href="forgot-password.php" class="forgot-password">Lupa password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                            <div class="register-link">
                                <p>Belum punya akun? <a href="register.php">Daftar disini</a></p>
                                <p>Lupa password?<a href="forgot-password.php">Ganti</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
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