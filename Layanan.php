<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Include config file
require_once "config.php";

// Proses form donasi jika dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['donasi'])) {
    $id_user = $_SESSION['id']; // Pastikan session menyimpan id_user
    $nominal = $_POST['jumlah-donasi'];
    $metode = $_POST['metode-donasi'];
    
    // Insert data ke database
    $stmt = $conn->prepare("INSERT INTO data_donasi (id_user, nominal, metode) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_user, $nominal, $metode);
    
    if ($stmt->execute()) {
        $success_message = "Donasi berhasil direkam. Silakan transfer ke rekening BCA Syariah.";
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
// Fetch mualaf data with user information
$query = "SELECT dm.id_data, dm.id_user, dm.tanggal_pelaksanaan, dm.nama_ustad, dm.created_at, 
                 u.nama, u.alamat, u.email, u.no_telp
          FROM data_mualaf dm
          JOIN user u ON dm.id_user = u.id
          ORDER BY dm.created_at DESC";
$result = mysqli_query($conn, $query);

$mualaf_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $mualaf_data[] = $row;
}


$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Mualaf Center</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link href="asset/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/style.css">
    <style>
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
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }

        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }

        .bank-info {
            background: var(--primary-light);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--gold);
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
                <div class="menu-item" onclick="window.location.href='PendaftaranMualaf.php'">
                    <i class="fas fa-user-plus"></i>
                    <span>Pendaftaran Syahadah</span>
                </div>
                <div class="menu-item active">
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
            <!-- Layanan Section -->
            <section id="layanan-section" class="content-section">
                <div class="section-header">
                    <h3>Layanan untuk Mualaf</h3>
                </div>
                
                <div class="card-container">
                    <div class="card" onclick="showRiwayatMualaf()">
                        <div class="card-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3>Riwayat Syahadah</h3>
                        <p>Lihat riwayat perkembangan keislaman Anda</p>
                    </div>
                    <div class="card" onclick="showDonasi()">
                        <div class="card-icon">
                            <i class="fas fa-donate"></i>
                        </div>
                        <h3>Donasi</h3>
                        <p>Berikan donasi untuk mendukung kegiatan mualaf</p>
                    </div>
                </div>
                
                <!-- Riwayat Mualaf Content -->
                <div id="riwayat-content" class="content-section" style="display: none; margin-top: 20px;">
                    <div class="section-header">
                        <h3>Riwayat Syahadah</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Kontak</th>
                                <th>Tanggal Masuk Islam</th>
                                <th>Nama Ustad</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mualaf_data as $mualaf): ?>
                                <tr>
                                    <td>M<?php echo str_pad($mualaf['id_data'], 3, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($mualaf['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($mualaf['alamat']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($mualaf['no_telp']); ?><br>
                                        <?php echo htmlspecialchars($mualaf['email']); ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($mualaf['tanggal_pelaksanaan']) {
                                            echo date('d F Y', strtotime($mualaf['tanggal_pelaksanaan']));
                                        } else {
                                            echo "Belum terlaksana";
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($mualaf['nama_ustad']); ?></td>
                                    <td>
                                        <?php if ($mualaf['tanggal_pelaksanaan']): ?>
                                            <span class="status inactive">Lulus</span>
                                        <?php else: ?>
                                            <span class="status active">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                

                <!-- Donasi Content -->
                <div id="donasi-content" class="content-section" style="display: none; margin-top: 20px;">
                    <div class="section-header">
                        <h3>Donasi</h3>
                    </div>
                    
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <?php echo $success_message; ?>
                            <div style="margin-top: 15px; background: #f8f9fa; padding: 15px; border-radius: 5px;">
                                <h4>Informasi Transfer:</h4>
                                <p><strong>Bank:</strong> BCA Syariah</p>
                                <p><strong>Atas Nama:</strong> Muhammad Ihsanul Qolbi</p>
                                <p><strong>No. Rekening:</strong> 0280032905</p>
                            </div>
                        </div>
                    <?php elseif (isset($error_message)): ?>
                        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="jumlah-donasi">Jumlah Donasi (Rp)</label>
                            <input type="number" id="jumlah-donasi" name="jumlah-donasi" class="form-control" placeholder="Masukkan nominal" required min="1000">
                        </div>
                        <div class="form-group">
                            <label for="metode-donasi">Metode Pembayaran</label>
                            <select id="metode-donasi" name="metode-donasi" class="form-control" required>
                                <option value="">Pilih Metode</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit" name="donasi" class="btn btn-primary">Donasi Sekarang</button>
                        </div>
                    </form>
                    
                    <div class="bank-info" style="margin-top: 30px; background: var(--primary-light); padding: 20px; border-radius: 10px; border-left: 4px solid var(--gold);">
                        <h4 style="color: var(--primary-dark); margin-bottom: 15px;">Informasi Rekening Donasi</h4>
                        <div style="display: flex; align-items: center; gap: 20px;">
                            <div style="flex: 1;">
                                <p><strong>Bank:</strong> BCA Syariah</p>
                                <p><strong>Atas Nama:</strong> Muhammad Ihsanul Qolbi</p>
                                <p><strong>No. Rekening:</strong> 0280032905</p>
                            </div>
                            <div style="flex: 1;">
                                <p><i class="fas fa-info-circle" style="color: var(--gold);"></i> Donasi akan digunakan untuk kegiatan pembinaan mualaf.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
        // Function to show riwayat mualaf
        function showRiwayatMualaf() {
            document.getElementById('riwayat-content').style.display = 'block';
            document.getElementById('donasi-content').style.display = 'none';
        }
        
        // Function to show donasi
        function showDonasi() {
            document.getElementById('donasi-content').style.display = 'block';
            document.getElementById('riwayat-content').style.display = 'none';
        }
        
        // Function to download sertifikat
        function downloadSertifikat() {
            alert('Sertifikat mualaf akan segera diunduh');
            // In a real application, this would trigger a file download
        }
        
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