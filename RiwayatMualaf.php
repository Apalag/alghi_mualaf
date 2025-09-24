<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Database connection
require_once 'config.php';

// Filter parameter
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';
$filter_bulan = isset($_GET['filter_bulan']) ? $_GET['filter_bulan'] : '';
$filter_tahun = isset($_GET['filter_tahun']) ? $_GET['filter_tahun'] : date('Y');

// Build query dengan filter
$query = "SELECT dm.id_data, dm.id_user, dm.tanggal_pelaksanaan, dm.nama_ustad, dm.created_at, 
                 u.nama, u.alamat, u.email, u.no_telp
          FROM data_mualaf dm
          JOIN user u ON dm.id_user = u.id";

// Tambahkan kondisi WHERE berdasarkan filter
$where_conditions = [];
if (!empty($filter_tanggal)) {
    $where_conditions[] = "DATE(dm.tanggal_pelaksanaan) = '$filter_tanggal'";
}
if (!empty($filter_bulan)) {
    $where_conditions[] = "MONTH(dm.tanggal_pelaksanaan) = '$filter_bulan'";
}
if (!empty($filter_tahun)) {
    $where_conditions[] = "YEAR(dm.tanggal_pelaksanaan) = '$filter_tahun'";
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

$query .= " ORDER BY dm.tanggal_pelaksanaan DESC, dm.created_at DESC";

$result = mysqli_query($conn, $query);

$mualaf_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $mualaf_data[] = $row;
}

// Hitung statistik
$total_mualaf = count($mualaf_data);
$mualaf_bulan_ini = 0;
$mualaf_tahun_ini = 0;

$bulan_ini = date('m');
$tahun_ini = date('Y');

foreach ($mualaf_data as $mualaf) {
    if (date('m', strtotime($mualaf['tanggal_pelaksanaan'])) == $bulan_ini) {
        $mualaf_bulan_ini++;
    }
    if (date('Y', strtotime($mualaf['tanggal_pelaksanaan'])) == $tahun_ini) {
        $mualaf_tahun_ini++;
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
    <title>Riwayat Syahadah - Mualaf Center</title>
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

        .report-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-container {
            background: var(--primary-light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 150px;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--primary-dark);
        }
        
        .filter-group select, .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .filter-button {
            padding: 8px 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .filter-button:hover {
            background: var(--primary-dark);
        }
        
        .stats-report {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid rgba(12, 123, 70, 0.1);
        }
        
        .stat-item h4 {
            color: var(--primary-dark);
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .stat-item p {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .print-only {
            display: none;
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            .print-section, .print-section * {
                visibility: visible;
            }
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
            }
            th {
                background-color: #f2f2f2;
            }
        }
        .report-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-container {
            background: var(--primary-light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 150px;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--primary-dark);
        }
        
        .filter-group select, .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .filter-button {
            padding: 8px 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .filter-button:hover {
            background: var(--primary-dark);
        }
        
        .stats-report {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid rgba(12, 123, 70, 0.1);
        }
        
        .stat-item h4 {
            color: var(--primary-dark);
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .stat-item p {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        /* Perbaikan style untuk cetak */
        @media print {
            body * {
                visibility: hidden;
            }
            
            .print-section, .print-section * {
                visibility: visible;
            }
            
            .print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white;
                padding: 20px;
            }
            
            .no-print {
                display: none !important;
            }
            
            .print-only {
                display: block;
            }
            
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
            }
            
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            
            th {
                background-color: #f2f2f2;
                font-weight: bold;
            }
            
            .print-header {
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #0c7b46;
                padding-bottom: 10px;
            }
            
            .print-footer {
                margin-top: 30px;
                text-align: center;
                font-size: 12px;
                color: #666;
            }
            
            .print-stats {
                display: flex;
                justify-content: space-around;
                margin: 20px 0;
                padding: 10px;
                background-color: #f9f9f9;
                border-radius: 5px;
            }
            
            .print-stat-item {
                text-align: center;
            }
            
            .print-stat-item h4 {
                margin: 0;
                font-size: 14px;
                color: #333;
            }
            
            .print-stat-item p {
                margin: 5px 0 0;
                font-size: 18px;
                font-weight: bold;
                color: #0c7b46;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="no-print">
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
    <div class="dashboard-container no-print">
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
                <div class="menu-item active">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Syahadah</span>
                </div>
                <div class="menu-item" onclick="window.location.href='JadwalMualaf.php'">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Jadwal Syahadah</span>
                </div>
                <div class="menu-item" onclick="window.location.href='ManajemenGaleri.php'">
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
            <!-- Mualaf History Section -->
            <section id="mualaf-history-section" class="content-section">
                <div class="section-header">
                    <h3>Riwayat Syahadah</h3>
                    <div class="report-actions">
                        <button class="btn btn-primary" onclick="printReport()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                        <button class="btn btn-secondary" onclick="exportToExcel()">
                            <i class="fas fa-file-excel"></i> Ekspor Excel
                        </button>
                    </div>
                </div>
                
                <!-- Filter Section -->
                <div class="filter-container">
                    <div class="filter-group">
                        <label for="filter_tanggal">Filter Tanggal:</label>
                        <input type="date" id="filter_tanggal" name="filter_tanggal" value="<?php echo $filter_tanggal; ?>">
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter_bulan">Filter Bulan:</label>
                        <select id="filter_bulan" name="filter_bulan">
                            <option value="">Semua Bulan</option>
                            <?php
                            $bulan = array(
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            );
                            foreach ($bulan as $key => $value) {
                                $selected = ($key == $filter_bulan) ? 'selected' : '';
                                echo "<option value='$key' $selected>$value</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter_tahun">Filter Tahun:</label>
                        <select id="filter_tahun" name="filter_tahun">
                            <?php
                            $tahun_sekarang = date('Y');
                            for ($tahun = $tahun_sekarang; $tahun >= $tahun_sekarang - 5; $tahun--) {
                                $selected = ($tahun == $filter_tahun) ? 'selected' : '';
                                echo "<option value='$tahun' $selected>$tahun</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <button class="filter-button" onclick="applyFilter()">
                        <i class="fas fa-filter"></i> Terapkan Filter
                    </button>
                    <button class="filter-button" onclick="resetFilter()" style="background: #6c757d;">
                        <i class="fas fa-times"></i> Reset
                    </button>
                </div>
                
                <!-- Statistics -->
                <div class="stats-report">
                    <div class="stat-item">
                        <h4>Total Mualaf</h4>
                        <p><?php echo $total_mualaf; ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Mualaf Bulan Ini</h4>
                        <p><?php echo $mualaf_bulan_ini; ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Mualaf Tahun Ini</h4>
                        <p><?php echo $mualaf_tahun_ini; ?></p>
                    </div>
                </div>
                
                <!-- Table Data -->
                <div class="table-responsive">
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
                                <th class="no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($mualaf_data) > 0): ?>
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
                                        <td class="action-buttons no-print">
                                            <?php if ($mualaf['tanggal_pelaksanaan']): ?>
                                                <?php echo generateCertificate($mualaf['nama'], $mualaf['id_data']); ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">Tidak ada data yang ditemukan</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Print Report Section (Hidden until printed) -->
    <div id="printSection" class="print-section" style="display: none;">
        <div class="print-header">
            <h2>Laporan Riwayat Syahadah</h2>
            <h3>Mualaf Center</h3>
            <p>
                Periode: 
                <?php
                if (!empty($filter_tanggal)) {
                    echo date('d F Y', strtotime($filter_tanggal));
                } elseif (!empty($filter_bulan)) {
                    echo $bulan[$filter_bulan] . ' ' . $filter_tahun;
                } elseif (!empty($filter_tahun)) {
                    echo 'Tahun ' . $filter_tahun;
                } else {
                    echo 'Semua Waktu';
                }
                ?>
            </p>
            <p>Dicetak pada: <?php echo date('d F Y H:i:s'); ?></p>
        </div>
        
        <div class="print-stats">
            <div class="print-stat-item">
                <h4>Total Mualaf</h4>
                <p><?php echo $total_mualaf; ?></p>
            </div>
            <div class="print-stat-item">
                <h4>Mualaf Bulan Ini</h4>
                <p><?php echo $mualaf_bulan_ini; ?></p>
            </div>
            <div class="print-stat-item">
                <h4>Mualaf Tahun Ini</h4>
                <p><?php echo $mualaf_tahun_ini; ?></p>
            </div>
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
                            Telp: <?php echo htmlspecialchars($mualaf['no_telp']); ?><br>
                            Email: <?php echo htmlspecialchars($mualaf['email']); ?>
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
                                Lulus
                            <?php else: ?>
                                Aktif
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="print-footer">
            <p>&copy; <?php echo date('Y'); ?> Mualaf Center - Laporan dihasilkan secara otomatis</p>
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
        
        // Filter functions
        function applyFilter() {
            const tanggal = document.getElementById('filter_tanggal').value;
            const bulan = document.getElementById('filter_bulan').value;
            const tahun = document.getElementById('filter_tahun').value;
            
            let url = 'RiwayatMualaf.php?';
            if (tanggal) url += `filter_tanggal=${tanggal}&`;
            if (bulan) url += `filter_bulan=${bulan}&`;
            if (tahun) url += `filter_tahun=${tahun}`;
            
            window.location.href = url;
        }
        
        function resetFilter() {
            window.location.href = 'RiwayatMualaf.php';
        }
        
        // Print report function - PERBAIKAN
        function printReport() {
            const printContent = document.getElementById('printSection').innerHTML;
            const originalContent = document.body.innerHTML;
            
            // Simpan scroll position
            const scrollPosition = window.pageYOffset;
            
            // Buat window cetak
            const printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Cetak Laporan Riwayat Syahadah</title>
                    <style>
                        body {
                            font-family: 'Poppins', sans-serif;
                            color: #333;
                            line-height: 1.6;
                            margin: 0;
                            padding: 20px;
                        }
                        .print-header {
                            text-align: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #0c7b46;
                            padding-bottom: 10px;
                        }
                        .print-header h2 {
                            color: #0c7b46;
                            margin: 0 0 10px;
                        }
                        .print-header h3 {
                            margin: 0 0 10px;
                            color: #333;
                        }
                        .print-stats {
                            display: flex;
                            justify-content: space-around;
                            margin: 20px 0;
                            padding: 10px;
                            background-color: #f9f9f9;
                            border-radius: 5px;
                        }
                        .print-stat-item {
                            text-align: center;
                        }
                        .print-stat-item h4 {
                            margin: 0;
                            font-size: 14px;
                            color: #333;
                        }
                        .print-stat-item p {
                            margin: 5px 0 0;
                            font-size: 18px;
                            font-weight: bold;
                            color: #0c7b46;
                        }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                            margin: 20px 0;
                            font-size: 12px;
                        }
                        th, td {
                            border: 1px solid #ddd;
                            padding: 8px;
                            text-align: left;
                        }
                        th {
                            background-color: #f2f2f2;
                            font-weight: bold;
                        }
                        .print-footer {
                            margin-top: 30px;
                            text-align: center;
                            font-size: 12px;
                            color: #666;
                        }
                        @media print {
                            body {
                                padding: 15px;
                            }
                            .print-stats {
                                page-break-inside: avoid;
                            }
                            table {
                                page-break-inside: auto;
                            }
                            tr {
                                page-break-inside: avoid;
                                page-break-after: auto;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
                </html>
            `);
            printWindow.document.close();
            
            // Tunggu hingga konten dimuat sebelum mencetak
            printWindow.onload = function() {
                printWindow.print();
                printWindow.onafterprint = function() {
                    printWindow.close();
                    // Kembalikan scroll position
                    window.scrollTo(0, scrollPosition);
                };
            };
        }
        
        // Export to Excel function
        function exportToExcel() {
            // Create a simple HTML table export (in real implementation, use a library like SheetJS)
            let table = '<table border="1">';
            table += '<tr><th colspan="7" style="text-align: center; background-color: #0c7b46; color: white;">Laporan Riwayat Syahadah - Mualaf Center</th></tr>';
            
            // Add headers
            const headers = ['ID', 'Nama', 'Alamat', 'Kontak', 'Tanggal Masuk Islam', 'Nama Ustad', 'Status'];
            table += '<tr>';
            headers.forEach(header => {
                table += `<th style="background-color: #e8f5e9;">${header}</th>`;
            });
            table += '</tr>';
            
            // Add data rows
            <?php foreach ($mualaf_data as $mualaf): ?>
                table += '<tr>';
                table += `<td>M<?php echo str_pad($mualaf['id_data'], 3, '0', STR_PAD_LEFT); ?></td>`;
                table += `<td><?php echo htmlspecialchars($mualaf['nama']); ?></td>`;
                table += `<td><?php echo htmlspecialchars($mualaf['alamat']); ?></td>`;
                table += `<td>Telp: <?php echo htmlspecialchars($mualaf['no_telp']); ?>, Email: <?php echo htmlspecialchars($mualaf['email']); ?></td>`;
                table += `<td><?php echo $mualaf['tanggal_pelaksanaan'] ? date('d F Y', strtotime($mualaf['tanggal_pelaksanaan'])) : 'Belum terlaksana'; ?></td>`;
                table += `<td><?php echo htmlspecialchars($mualaf['nama_ustad']); ?></td>`;
                table += `<td><?php echo $mualaf['tanggal_pelaksanaan'] ? 'Lulus' : 'Aktif'; ?></td>`;
                table += '</tr>';
            <?php endforeach; ?>
            
            table += '</table>';
            
            // Create download link
            const uri = 'data:application/vnd.ms-excel;base64,' + btoa(table);
            const link = document.createElement('a');
            link.href = uri;
            link.download = 'Laporan_Syahadah_<?php echo date('Y-m-d'); ?>.xls';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
</body>
</html>