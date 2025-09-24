<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Include config file
require_once "config.php";

// Initialize variables
$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $judul = trim($_POST["judul"]);
    $keterangan = trim($_POST["keterangan"]);
    
    // Handle file upload
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $target_dir = "asset/img/gallery/";
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check === false) {
            $error = "File is not an image.";
        }
        
        // Check file size (max 2MB)
        if ($_FILES["foto"]["size"] > 2000000) {
            $error = "Sorry, your file is too large (max 2MB).";
        }
        
        // Allow certain file formats
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            $error = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        }
        
        // Generate unique filename
        $new_filename = uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        if (empty($error)) {
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                // Insert into database
                $sql = "INSERT INTO dokumentasi (judul, foto, keterangan, created_at) VALUES (?, ?, ?, NOW())";
                
                if ($stmt = $conn->prepare($sql)) {
                    $stmt->bind_param("sss", $judul, $new_filename, $keterangan);
                    
                    if ($stmt->execute()) {
                        $success = "Foto berhasil ditambahkan ke galeri.";
                        // Refresh the page to show new image
                        header("location: ".$_SERVER['PHP_SELF']);
                        exit();
                    } else {
                        $error = "Terjadi kesalahan. Silakan coba lagi.";
                    }
                    $stmt->close();
                }
            } else {
                $error = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $error = "Please select an image file to upload.";
    }
}

// Handle delete request
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // First get the filename to delete from server
    $sql = "SELECT foto FROM dokumentasi WHERE id_dokumentasi = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($foto);
        $stmt->fetch();
        $stmt->close();
        
        // Delete from database
        $sql = "DELETE FROM dokumentasi WHERE id_dokumentasi = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                // Delete file from server
                $file_path = "asset/img/gallery/" . $foto;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                $success = "Foto berhasil dihapus.";
                // Refresh the page
                header("location: ".$_SERVER['PHP_SELF']);
                exit();
            } else {
                $error = "Terjadi kesalahan saat menghapus foto.";
            }
            $stmt->close();
        }
    }
}

// Fetch all gallery items
$gallery_items = [];
$sql = "SELECT id_dokumentasi, judul, foto, keterangan, created_at FROM dokumentasi ORDER BY created_at DESC";
if ($result = $conn->query($sql)) {
    $gallery_items = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri - Mualaf Center</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link href="asset/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="asset/css/style.css">
    <style>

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

        /* ===== STATS CARD STYLES ===== */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            border: 1px solid rgba(12, 123, 70, 0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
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

        .stat-card h3 {
            font-size: 14px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .stat-card p {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-dark);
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

        .btn-danger {
            background: #e53935;
            color: white;
        }

        .btn-danger:hover {
            background: #c62828;
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 0.9rem;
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

        .status {
            display: inline-block;
            padding: 5px 15px;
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

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* ===== GALLERY STYLES ===== */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .gallery-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .gallery-actions {
            position: absolute;
            top: 10px;
            right: 10px;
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

        /* ===== MODAL STYLES ===== */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            backdrop-filter: blur(5px);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--white);
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            animation: modalFadeIn 0.3s ease;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid rgba(12, 123, 70, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: var(--primary);
            font-family: 'Amiri', serif;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark);
            transition: var(--transition);
        }

        .close-modal:hover {
            color: var(--primary);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 20px;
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
            
            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }
        }
        
        @media (max-width: 576px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .modal-content {
                width: 95%;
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
                <h3>Menu Admin</h3>
            </div>
            <div class="sidebar-menu">
                <div class="menu-item" onclick="window.location.href='dashboardadmin.php'">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </div>
                <div class="menu-item" onclick="window.location.href='RiwayatMualaf.php'">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Syahadah</span>
                </div>
                <div class="menu-item" onclick="window.location.href='JadwalMualaf.php'">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Syahadah</span>
                </div>
                <div class="menu-item active">
                    <i class="fas fa-images"></i>
                    <span>Manajemen Galeri</span>
                </div>
                <div class="menu-item" onclick="window.location.href='ManajemenDonasi.php'">
                    <i class="fas fa-donate"></i>
                    <span>Manajemen Donasi</span>
                </div>
                <div class="menu-item" onclick="window.location.href='JadwalTausiah.php'">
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
                <div class="menu-item">
                    <a href="login.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
<!-- Gallery Section -->
<section id="gallery-section" class="content-section">
    <div class="section-header">
        <h3>Manajemen Galeri</h3>
        <button class="btn btn-primary" onclick="openAddGalleryModal()">
            <i class="fas fa-plus"></i> Tambah Foto
        </button>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="gallery-grid">
        <?php foreach ($gallery_items as $item): ?>
            <div class="gallery-item">
                <img src="asset/img/gallery/<?php echo htmlspecialchars($item['foto']); ?>" alt="<?php echo htmlspecialchars($item['judul']); ?>">
                <div class="gallery-actions">
                    <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $item['id_dokumentasi']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="gallery-info" style="padding: 10px; background: white;">
                    <h4><?php echo htmlspecialchars($item['judul']); ?></h4>
                    <p><?php echo htmlspecialchars($item['keterangan']); ?></p>
                    <small><?php echo date('d M Y', strtotime($item['created_at'])); ?></small>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($gallery_items)): ?>
            <p>Tidak ada foto di galeri.</p>
        <?php endif; ?>
    </div>
</section>
        </div>
    </div>

<!-- Modal Add Gallery -->
<div id="addGalleryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Foto ke Galeri</h3>
            <span class="close-modal" onclick="closeModal('addGalleryModal')">&times;</span>
        </div>
        <div class="modal-body">
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="gallery-title">Judul Foto</label>
                    <input type="text" id="gallery-title" name="judul" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="gallery-description">Deskripsi</label>
                    <textarea id="gallery-description" name="keterangan" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="gallery-image">Upload Foto</label>
                    <input type="file" id="gallery-image" name="foto" class="form-control" accept="image/*" required>
                    <small class="text-muted">Format: JPG, JPEG, PNG, GIF (Max 2MB)</small>
                </div>
                <div class="form-group text-right">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addGalleryModal')">Batal</button>
                    <button type="submit" name="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script>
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
        
        // Modal functions
        function openAddGalleryModal() {
            document.getElementById('addGalleryModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
                window.location.href = '<?php echo $_SERVER['PHP_SELF']; ?>?delete=' + id;
            }
        }
    </script>
</body>
</html>