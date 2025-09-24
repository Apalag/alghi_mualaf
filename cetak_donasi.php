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

$result = mysqli_query($conn, $query);

$donasi_data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $donasi_data[] = $row;
}

// Hitung statistik
$total_donasi = count($donasi_data);
$total_nominal = 0;
$donasi_terkonfirmasi = 0;
$donasi_pending = 0;
$donasi_ditolak = 0;
$nominal_terkonfirmasi = 0;

foreach ($donasi_data as $donasi) {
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

// Generate HTML report instead of PDF
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Donasi - Mualaf Center</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { color: #0c7b46; margin-bottom: 5px; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .stats { margin-bottom: 20px; }
        .stat-item { display: inline-block; margin-right: 20px; padding: 10px; background: #f9f9f9; border-radius: 5px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DONASI - MUALAF CENTER</h1>
        <?php
        $periode = "Periode: ";
        if (!empty($filter_tanggal)) {
            $periode .= date('d F Y', strtotime($filter_tanggal));
        } elseif (!empty($filter_bulan)) {
            $bulan = array(
                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
            );
            $periode .= $bulan[$filter_bulan] . ' ' . $filter_tahun;
        } elseif (!empty($filter_tahun)) {
            $periode .= 'Tahun ' . $filter_tahun;
        } else {
            $periode .= 'Semua Waktu';
        }

        if (!empty($filter_status)) {
            $status_text = '';
            if ($filter_status == 'confirmed') {
                $status_text = 'Terkonfirmasi';
            } elseif ($filter_status == 'pending') {
                $status_text = 'Menunggu';
            } elseif ($filter_status == 'rejected') {
                $status_text = 'Ditolak';
            }
            $periode .= ' | Status: ' . $status_text;
        }
        ?>
        <p><?php echo $periode; ?></p>
        <p>Dicetak pada: <?php echo date('d F Y H:i:s'); ?></p>
    </div>

    <div class="stats">
        <h2>STATISTIK DONASI</h2>
        <div class="stat-item">
            <strong>Total Donasi:</strong> <?php echo $total_donasi; ?>
        </div>
        <div class="stat-item">
            <strong>Total Nominal:</strong> Rp <?php echo number_format($total_nominal, 0, ',', '.'); ?>
        </div>
        <div class="stat-item">
            <strong>Terkonfirmasi:</strong> <?php echo $donasi_terkonfirmasi; ?>
        </div>
        <div class="stat-item">
            <strong>Menunggu:</strong> <?php echo $donasi_pending; ?>
        </div>
        <div class="stat-item">
            <strong>Ditolak:</strong> <?php echo $donasi_ditolak; ?>
        </div>
    </div>

    <h2>DATA DONASI</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Donatur</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($donasi_data as $donasi): ?>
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
                        <?php
                        if ($donasi['is_confirmed'] == 1) {
                            echo 'Terkonfirmasi';
                        } elseif ($donasi['is_confirmed'] === '0') {
                            echo 'Ditolak';
                        } else {
                            echo 'Menunggu';
                        }
                        ?>
                    </td>
                    <td><?php echo !empty($donasi['notes_admin']) ? htmlspecialchars($donasi['notes_admin']) : '-'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> Mualaf Center - Laporan dihasilkan secara otomatis</p>
    </div>

    <div class="no-print" style="margin-top: 20px;">
        <button onclick="window.print()">Cetak Laporan</button>
        <button onclick="window.close()">Tutup</button>
    </div>
</body>
</html>
<?php
// Close database connection
mysqli_close($conn);
exit;
?>