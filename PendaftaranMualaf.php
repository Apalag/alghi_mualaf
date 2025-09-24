<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Include config file
require_once "config.php";

// Ambil data pengguna dari session
$id_user = $_SESSION['id'] ?? '';
$nama = $_SESSION['nama'] ?? '';
$email = $_SESSION['email'] ?? '';
$alamat = $_SESSION['alamat'] ?? '';
$telepon = $_SESSION['no_telp'] ?? '';

// Inisialisasi variabel pesan sukses
$success_msg = "";
// Ambil data jadwal mualaf dari database
$sql = "SELECT d.*, u.nama AS nama_mualaf 
        FROM data_mualaf d 
        JOIN user u ON d.id_user = u.id 
        WHERE d.id_user = '$id_user' 
        ORDER BY d.tanggal_pengajuan DESC";
$result = mysqli_query($conn, $sql);
$schedules = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Proses form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Inisialisasi variabel error
    $tanggal_pengajuan_err = "";
    
    // Validasi input
    if(empty(trim($_POST["tanggal_pengajuan"]))) {
        $tanggal_pengajuan_err = "Silakan masukkan tanggal pengajuan";
    } else {
        $tanggal_pengajuan = trim($_POST["tanggal_pengajuan"]);
    }
    
    // Jika tidak ada error, simpan ke database
    if(empty($tanggal_pengajuan_err)) {
        // Prepare insert statement
        $sql = "INSERT INTO data_mualaf (id_user, tanggal_pengajuan) VALUES (?, ?)";
        
        if($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables
            mysqli_stmt_bind_param($stmt, "is", $param_id_user, $param_tanggal_pengajuan);
            
            // Set parameters
            $param_id_user = $id_user;
            $param_tanggal_pengajuan = $tanggal_pengajuan;
            
            // Execute statement
            if(mysqli_stmt_execute($stmt)) {
                // Set pesan sukses
                $success_msg = "Pendaftaran berhasil! Data Anda telah tersimpan.";
            } else {
                echo "Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            
            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Terjadi kesalahan dalam persiapan statement.";
        }
    }
}
function generateCertificate($nama, $id_data) {
    $filename = "sertifikat_" . preg_replace('/[^a-zA-Z0-9]/', '_', $nama) . ".pdf";
    return '<a href="generate_certificate.php?nama=' . urlencode($nama) . '&id=' . $id_data . '" class="btn btn-secondary btn-sm" download="' . $filename . '"><i class="fas fa-certificate"></i> Sertifikat</a>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mualaf - Mualaf Center</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link href="asset/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/style.css">
    <style>
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status.active {
            background: rgba(76, 175, 80, 0.2);
            color: #2e7d32;
        }

        .status.inactive {
            background: rgba(239, 83, 80, 0.2);
            color: #c62828;
        }

        .status.pending {
            background: rgba(255, 213, 79, 0.3);
            color: #ff8f00;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-info {
            background-color: #e7f5fe;
            color: #0c5460;
        }
        /* All CSS styles from your original code */
        :root {
            --primary: #0c7b46;
            --primary-dark: #0a693c;
            --primary-light: #e8f5e9;
            --gold: #ffd700;
            --white: #ffffff;
            --dark: #333333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 6px 10px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
            --green-gradient: linear-gradient(135deg, #0c7b46 0%, #4caf50 100%);
            --gold-gradient: linear-gradient(135deg, #ffd700 0%, #ffeb3b 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        /* ===== GLOBAL STYLES ===== */
        :root {
            --primary: #0c7b46;
            --primary-dark: #0a693c;
            --primary-light: #e8f5e9;
            --gold: #ffd700;
            --white: #ffffff;
            --dark: #333333;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 6px 10px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s ease;
            --green-gradient: linear-gradient(135deg, #0c7b46 0%, #4caf50 100%);
            --gold-gradient: linear-gradient(135deg, #ffd700 0%, #ffeb3b 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        /* ===== HEADER STYLES ===== */
        header {
            background-color: var(--white);
            color: white;
            box-shadow: var(--shadow);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            height: 70px;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-image {
            height: 40px;
        }

        .logo-text {
            font-family: 'Amiri', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .logo-text span {
            color: var(--gold);
        }

        /* ===== DASHBOARD LAYOUT ===== */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
            padding-top: 70px; /* Untuk memberi ruang header */
        }

        /* ===== SIDEBAR STYLES ===== */
        .sidebar {
            width: 280px;
            background: rgba(12, 123, 70, 0.95);
            color: white;
            transition: var(--transition);
            position: fixed;
            top: 70px; /* Sesuaikan dengan tinggi header */
            bottom: 0;
            left: 0;
            overflow-y: auto;
            z-index: 90;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            color: var(--white);
            font-family: 'Amiri', serif;
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .sidebar.collapsed .sidebar-header h3 {
            display: none;
        }

        .sidebar-menu {
            padding: 20px 0;
            position: relative;
            padding-bottom: 120px; /* Untuk memberi ruang tombol toggle */
        }

        .menu-item {
            padding: 12px 25px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            margin: 5px 0;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--gold);
        }

        .menu-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
            color: var(--gold);
            transition: var(--transition);
        }

        .menu-item span {
            font-weight: 500;
            transition: var(--transition);
        }

        .sidebar.collapsed .menu-item span {
            display: none;
        }

        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 12px 0;
        }

        .sidebar.collapsed .menu-item i {
            margin-right: 0;
            font-size: 1.3rem;
        }

        /* ===== TOGGLE BUTTON STYLES ===== */
        .toggle-container {
            position: absolute;
            bottom: 70px;
            left: 0;
            width: 100%;
            padding: 10px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .toggle-btn {
            width: 100%;
            padding: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .toggle-btn i {
            transition: transform 0.3s;
        }

        .sidebar.collapsed .toggle-btn i {
            transform: rotate(180deg);
        }

        .sidebar.collapsed .toggle-btn .expand-text {
            display: none;
        }

        /* ===== MAIN CONTENT STYLES ===== */
        .main-content {
            flex: 1;
            padding: 30px;
            margin-left: 280px;
            transition: var(--transition);
        }

        .main-content.expanded {
            margin-left: 80px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(12, 123, 70, 0.1);
        }

        .dashboard-header h2 {
            color: var(--primary);
            font-family: 'Amiri', serif;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-profile img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--gold);
        }

        .user-info h4 {
            margin-bottom: 5px;
            color: var(--primary-dark);
        }

        .user-info p {
            font-size: 0.9rem;
            color: var(--primary);
        }

        /* ===== CARD STYLES ===== */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid rgba(12, 123, 70, 0.1);
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            background: var(--green-gradient);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(12, 123, 70, 0.2);
        }

        .card h3 {
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 10px;
            text-align: center;
        }

        .card p {
            font-size: 0.9rem;
            color: var(--dark);
            text-align: center;
        }

        /* ===== CONTENT SECTION STYLES ===== */
        .content-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border: 1px solid rgba(12, 123, 70, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(12, 123, 70, 0.1);
        }

        .section-header h3 {
            color: var(--primary);
            font-family: 'Amiri', serif;
            font-size: 1.5rem;
        }

        /* ===== BUTTON STYLES ===== */
        .btn {
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--green-gradient);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: var(--gold-gradient);
            color: var(--primary-dark);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        /* ===== FORM STYLES ===== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--primary-dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(12, 123, 70, 0.2);
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* ===== TABLE STYLES ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(12, 123, 70, 0.1);
        }

        th {
            background: var(--primary);
            color: var(--white);
            font-weight: 500;
        }

        tr:hover {
            background: rgba(12, 123, 70, 0.05);
        }

        /* ===== RESPONSIVE STYLES ===== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                top: 70px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .mobile-menu-btn {
                display: block;
                background: none;
                border: none;
                font-size: 1.5rem;
                color: var(--primary-dark);
                cursor: pointer;
            }
        }
            
        @media (max-width: 768px) {
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
        
        @media (max-width: 576px) {
            .card-container {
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
        
        <nav class="navigation-menu" id="navMenu">
            <ul>
                <li><a href="indexin.php">Beranda</a></li>
                <li><a href="aboutin.php">Tentang</a></li>
                <li><a href="servicesin.php">Layanan</a></li>
                <li><a href="contactin.php">Kontak</a></li>
            </ul>
        </nav>
        
        <button class="mobile-menu-btn" id="mobileMenuBtn" style="display: none;">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3>Menu Mualaf</h3>
            </div>
            <div class="sidebar-menu">
                <div class="menu-item" onclick="window.location.href='Dashboard.php'">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </div>
                <div class="menu-item active">
                    <i class="fas fa-user-plus"></i>
                    <span>Pendaftaran Syahadah</span>
                </div>
                <div class="menu-item" onclick="window.location.href='Layanan.php'">
                    <i class="fas fa-hands-helping"></i>
                    <span>Layanan</span>
                </div>
                <div class="menu-item" onclick="window.location.href='Jadwal_Tausiah.php'">
                    <i class="fas fa-book"></i>
                    <span>Jadwal Tausiah</span>
                </div>
                
                <!-- TOGGLE BUTTON -->
                <div class="toggle-container">
                    <button class="toggle-btn" id="toggleSidebar">
                        <i class="fas fa-chevron-left"></i>
                        <span class="expand-text">Collapse Menu</span>
                    </button>
                </div>
                
                <!-- LOGOUT BUTTON -->
                <div class="menu-item" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Pendaftaran Mualaf Section -->
            <section id="pendaftaran-section" class="content-section">
                <div class="section-header">
                    <h3>Pendaftaran Mualaf</h3>
                </div>
                
                <!-- Tambahkan ini untuk menampilkan pesan sukses -->
                <?php if(!empty($success_msg)): ?>
                <div class="alert alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <?php echo $success_msg; ?>
                </div>
                <?php endif; ?>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" class="form-control" value="<?php echo htmlspecialchars($nama); ?>" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required readonly>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" class="form-control" rows="3" required readonly><?php echo htmlspecialchars($alamat); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="telepon">No. Telepon</label>
                            <input type="tel" id="telepon" class="form-control" value="<?php echo htmlspecialchars($telepon); ?>" required readonly>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_pengajuan">Tanggal Pengajuan</label>
                            <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control" required>
                            <span class="help-block"><?php echo $tanggal_pengajuan_err ?? ''; ?></span>
                        </div>
                    </div>
                    <div class="form-group text-right">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Daftar</button>
                    </div>
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Mualaf</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Nama Ustad</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($schedules as $schedule): 
                            $today = date('Y-m-d');
                            $isCompleted = !empty($schedule['tanggal_pelaksanaan']);
                            $isPastEvent = $isCompleted && (strtotime($schedule['tanggal_pelaksanaan']) <= strtotime($today));
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($schedule['nama_mualaf']); ?></td>
                            <td><?php echo date('d M Y', strtotime($schedule['tanggal_pengajuan'])); ?></td>
                            <td>
                                <?php if($isCompleted): ?>
                                    <?php echo date('d M Y H:i', strtotime($schedule['tanggal_pelaksanaan'])); ?>
                                <?php else: ?>
                                    Menunggu jadwal
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($schedule['nama_ustad']); ?></td>
                            <td>
                                <?php if($isCompleted): ?>
                                    <?php if($isPastEvent): ?>
                                        <span class="status active">Selesai</span>
                                    <?php else: ?>
                                        <span class="status pending">Terjadwal</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="status pending">Menunggu</span>
                                <?php endif; ?>
                            </td>
                            <td class="action-buttons">
                                <?php if ($isCompleted && $isPastEvent): ?>
                                    <?php echo generateCertificate($schedule['nama_mualaf'], $schedule['id_data']); ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <script>
        // Function to logout
        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                window.location.href = 'login.php';
            }
        }
        
        // Toggle sidebar function
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.querySelector('.main-content');

        toggleSidebar.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Update button text
            const expandText = document.querySelector('.expand-text');
            if (sidebar.classList.contains('collapsed')) {
                expandText.textContent = 'Expand Menu';
            } else {
                expandText.textContent = 'Collapse Menu';
            }
        });
        
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        
        function checkScreenSize() {
            if (window.innerWidth <= 992) {
                mobileMenuBtn.style.display = 'block';
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            } else {
                mobileMenuBtn.style.display = 'none';
                sidebar.classList.remove('collapsed');
                mainContent.classList.remove('expanded');
            }
        }
        
        // Check on load and resize
        window.addEventListener('load', checkScreenSize);
        window.addEventListener('resize', checkScreenSize);
        
        mobileMenuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 992 && 
                !sidebar.contains(event.target) && 
                !mobileMenuBtn.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>