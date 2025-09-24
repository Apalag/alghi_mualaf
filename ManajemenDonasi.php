<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Include config file
require_once "config.php";

// Proses konfirmasi donasi
if (isset($_POST['confirm_donation'])) {
    $id_donasi = $_POST['id_donasi'];
    $action = $_POST['action']; // 'confirm' atau 'reject'
    $admin_notes = $_POST['admin_notes'] ?? '';
    
    if ($action === 'confirm') {
        $stmt = $conn->prepare("UPDATE data_donasi SET is_confirmed = 1, notes_admin = ? WHERE id_donasi = ?");
        $stmt->bind_param("si", $admin_notes, $id_donasi);
    } else {
        $stmt = $conn->prepare("UPDATE data_donasi SET is_confirmed = 0, notes_admin = ? WHERE id_donasi = ?");
        $stmt->bind_param("si", $admin_notes, $id_donasi);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Donasi telah " . ($action === 'confirm' ? 'dikonfirmasi' : 'ditolak');
    } else {
        $_SESSION['error_message'] = "Error: " . $stmt->error;
    }
    
    $stmt->close();
    header("location: ManajemenDonasi.php");
    exit;
}

// Proses edit donasi
if (isset($_POST['edit_donation'])) {
    $id_donasi = $_POST['id_donasi'];
    $nominal = $_POST['nominal'];
    $metode = $_POST['metode'];
    
$stmt = $conn->prepare("UPDATE data_donasi SET nominal = ?, metode = ? WHERE id_donasi = ?");
    $stmt->bind_param("isi", $nominal, $metode, $id_donasi);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Donasi berhasil diperbarui.";
    } else {
        $_SESSION['error_message'] = "Error: " . $stmt->error;
    }
    
    $stmt->close();
    header("location: ManajemenDonasi.php");
    exit;
}

// Filter parameter
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';
$filter_bulan = isset($_GET['filter_bulan']) ? $_GET['filter_bulan'] : '';
$filter_tahun = isset($_GET['filter_tahun']) ? $_GET['filter_tahun'] : date('Y');
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

// Build query dengan filter
$query = "SELECT d.*, u.nama AS nama_user 
          FROM data_donasi d 
          LEFT JOIN user u ON d.id_user = u.id";

// Tambahkan kondisi WHERE berdasarkan filter
$where_conditions = [];
if (!empty($filter_tanggal)) {
    $where_conditions[] = "DATE(d.created_at) = '$filter_tanggal'";
}
if (!empty($filter_bulan)) {
    $where_conditions[] = "MONTH(d.created_at) = '$filter_bulan'";
}
if (!empty($filter_tahun)) {
    $where_conditions[] = "YEAR(d.created_at) = '$filter_tahun'";
}
if ($filter_status !== '') {
    if ($filter_status == 'confirmed') {
        $where_conditions[] = "d.is_confirmed = 1";
    } elseif ($filter_status == 'pending') {
        $where_conditions[] = "d.is_confirmed IS NULL";
    } elseif ($filter_status == 'rejected') {
        $where_conditions[] = "d.is_confirmed = 0";
    }
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

$query .= " ORDER BY d.created_at DESC";

$result = $conn->query($query);
$donations = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
}

// Hitung statistik
$total_donasi = count($donations);
$total_nominal = 0;
$donasi_terkonfirmasi = 0;
$donasi_pending = 0;
$donasi_ditolak = 0;
$nominal_terkonfirmasi = 0;

foreach ($donations as $donasi) {
    $total_nominal += $donasi['nominal'];
    
    if ($donasi['is_confirmed'] == 1) {
        $donasi_terkonfirmasi++;
        $nominal_terkonfirmasi += $donasi['nominal'];
    } elseif ($donasi['is_confirmed'] === '0') {
        $donasi_ditolak++;
    } else {
        $donasi_pending++;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Donasi - Mualaf Center</title>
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
                <div class="menu-item" onclick="window.location.href='ManajemenGaleri.php'">
                    <i class="fas fa-images"></i>
                    <span>Manajemen Galeri</span>
                </div>
                <div class="menu-item active">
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
            <!-- Donation Section -->
            <section id="donation-section" class="content-section">
                <div class="section-header">
                    <h3>Manajemen Donasi</h3>
                    <div class="report-actions">
                        <button class="btn btn-primary" onclick="cetakLaporan()">
                            <i class="fas fa-print"></i> Cetak Laporan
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
                    
                    <div class="filter-group">
                        <label for="filter_status">Filter Status:</label>
                        <select id="filter_status" name="filter_status">
                            <option value="">Semua Status</option>
                            <option value="confirmed" <?php echo $filter_status == 'confirmed' ? 'selected' : ''; ?>>Terkonfirmasi</option>
                            <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                            <option value="rejected" <?php echo $filter_status == 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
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
                        <h4>Total Donasi</h4>
                        <p><?php echo $total_donasi; ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Total Nominal</h4>
                        <p>Rp <?php echo number_format($total_nominal, 0, ',', '.'); ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Terkonfirmasi</h4>
                        <p><?php echo $donasi_terkonfirmasi; ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Menunggu</h4>
                        <p><?php echo $donasi_pending; ?></p>
                    </div>
                    <div class="stat-item">
                        <h4>Ditolak</h4>
                        <p><?php echo $donasi_ditolak; ?></p>
                    </div>
                </div>
                
                <!-- Table Data -->
                <table>
                    <thead>
                        <tr>
                            <th>ID Donasi</th>
                            <th>Nama Donatur</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($donations)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center;">Belum ada data donasi</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($donations as $donasi): ?>
                                <tr>
                                    <td>D<?php echo str_pad($donasi['id_donasi'], 3, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <?php 

                                        if (!empty($donasi['nama_user'])) {
                                            echo htmlspecialchars($donasi['nama_user']);
                                        } elseif (!empty($donasi['nama_donatur'])) {
                                            echo htmlspecialchars($donasi['nama_donatur']);
                                        } else {
                                            echo 'Anonim';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($donasi['created_at'])); ?></td>
                                    <td>Rp <?php echo number_format($donasi['nominal'], 0, ',', '.'); ?></td>
                                    <td><?php echo htmlspecialchars($donasi['metode']); ?></td>
                                    <td>
                                        <?php if ($donasi['is_confirmed'] == 1): ?>
                                            <span class="status active">Terkonfirmasi</span>
                                        <?php elseif ($donasi['is_confirmed'] === '0' && !empty($donasi['notes_admin'])): ?>
                                            <span class="status inactive">Ditolak</span>
                                        <?php else: ?>
                                            <span class="status pending">Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="action-buttons">
                                        <?php if ($donasi['is_confirmed'] != 1): ?>
                                            <button class="btn btn-success btn-sm" onclick="openConfirmModal(<?php echo $donasi['id_donasi']; ?>)">
                                                <i class="fas fa-check"></i> Konfirmasi
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="openEditModal(<?php echo $donasi['id_donasi']; ?>)">
                                                <i class="fas fa-edit"></i> Perbaiki
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>


    <!-- Modal Konfirmasi Donasi -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Konfirmasi Donasi</h3>
                <span class="close-modal" onclick="closeModal('confirmModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="id_donasi" id="confirm_donation_id">
                    <div class="form-group">
                        <label>Status Konfirmasi</label>
                        <div style="display: flex; gap: 15px; margin-top: 10px;">
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="radio" name="action" value="confirm" checked> Setujui Donasi
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="radio" name="action" value="reject"> Tolak Donasi
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="admin_notes">Catatan Admin</label>
                        <textarea id="admin_notes" name="admin_notes" class="form-control" rows="3" placeholder="Berikan catatan jika diperlukan"></textarea>
                    </div>
                    <div class="form-group text-right">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('confirmModal')">Batal</button>
                        <button type="submit" name="confirm_donation" class="btn btn-primary">Simpan Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit Donasi -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Data Donasi</h3>
                <span class="close-modal" onclick="closeModal('editModal')">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="id_donasi" id="edit_donation_id">
                    <div class="form-group">
                        <label for="edit_nominal">Jumlah Donasi (Rp)</label>
                        <input type="number" id="edit_nominal" name="nominal" class="form-control" min="1000" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_metode">Metode Pembayaran</label>
                        <select id="edit_metode" name="metode" class="form-control" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="form-group text-right">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button>
                        <button type="submit" name="edit_donation" class="btn btn-primary">Simpan Perubahan</button>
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
        function openAddDonationModal() {
            document.getElementById('addDonationModal').style.display = 'flex';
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
                // Fungsi untuk membuka modal konfirmasi
        function openConfirmModal(id) {
            document.getElementById('confirm_donation_id').value = id;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function openEditModal(id) {
            // Ambil data donasi via AJAX
            fetch('get_donation.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_donation_id').value = data.id_donasi;
                    document.getElementById('edit_nominal').value = data.nominal;
                    document.getElementById('edit_metode').value = data.metode;
                    document.getElementById('editModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal memuat data donasi');
                });
        }
        // Fungsi untuk menghapus donasi
        function deleteDonation(id) {
            if (confirm('Apakah Anda yakin ingin menghapus donasi ini?')) {
                window.location.href = 'delete_donation.php?id=' + id;
            }
        }

        // Fungsi untuk menutup modal
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Tutup modal ketika klik di luar
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
        
        // Filter functions
        function applyFilter() {
            const tanggal = document.getElementById('filter_tanggal').value;
            const bulan = document.getElementById('filter_bulan').value;
            const tahun = document.getElementById('filter_tahun').value;
            const status = document.getElementById('filter_status').value;
            
            let url = 'ManajemenDonasi.php?';
            if (tanggal) url += `filter_tanggal=${tanggal}&`;
            if (bulan) url += `filter_bulan=${bulan}&`;
            if (tahun) url += `filter_tahun=${tahun}&`;
            if (status) url += `filter_status=${status}`;
            
            window.location.href = url;
        }
        
        function resetFilter() {
            window.location.href = 'ManajemenDonasi.php';
        }
        
        function cetakLaporan() {
            const tanggal = document.getElementById('filter_tanggal').value;
            const bulan = document.getElementById('filter_bulan').value;
            const tahun = document.getElementById('filter_tahun').value;
            const status = document.getElementById('filter_status').value;
            
            let url = 'cetak_donasi.php?';
            if (tanggal) url += `filter_tanggal=${tanggal}&`;
            if (bulan) url += `filter_bulan=${bulan}&`;
            if (tahun) url += `filter_tahun=${tahun}&`;
            if (status) url += `filter_status=${status}`;
            
            window.open(url, '_blank');
        }
    </script>
</body>
</html>