<?php
// generate_certificate.php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

require_once 'config.php'; // Sambungkan ke database

// Get parameters
$nama = isset($_GET['nama']) ? urldecode($_GET['nama']) : 'Mualaf';
$id_data = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil tanggal pelaksanaan dari database
$tanggal_pelaksanaan = '';
if ($id_data > 0) {
    $query = "SELECT tanggal_pelaksanaan FROM data_mualaf WHERE id_data = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_data);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $tanggal_pelaksanaan = $row['tanggal_pelaksanaan'];
    }
    mysqli_stmt_close($stmt);
}

// Set the filename for download
$filename = "sertifikat_" . preg_replace('/[^a-zA-Z0-9]/', '_', $nama) . ".pdf";

// Generate certificate content
$certificateContent = generateCertificateContent($nama, $tanggal_pelaksanaan);

// Output the PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
echo $certificateContent;

function generateCertificateContent($nama, $tanggal_pelaksanaan) {
    // Format tanggal dalam bahasa Indonesia
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    // Jika ada tanggal pelaksanaan, gunakan tanggal tersebut
    if (!empty($tanggal_pelaksanaan)) {
        $date = date_create($tanggal_pelaksanaan);
        $tanggal = date_format($date, 'j') . ' ' . $bulan[(int)date_format($date, 'n')] . ' ' . date_format($date, 'Y');
    } else {
        // Jika tidak ada tanggal pelaksanaan, gunakan tanggal hari ini
        $tanggal = date('j') . ' ' . $bulan[(int)date('n')] . ' ' . date('Y');
    }
    
    // Certificate template
    $pdfContent = "%PDF-1.4\n";
    
    // PDF Header
    $pdfContent .= "1 0 obj\n";
    $pdfContent .= "<< /Type /Catalog /Pages 2 0 R >>\n";
    $pdfContent .= "endobj\n";
    
    // PDF Pages
    $pdfContent .= "2 0 obj\n";
    $pdfContent .= "<< /Type /Pages /Kids [3 0 R] /Count 1 >>\n";
    $pdfContent .= "endobj\n";
    
    // PDF Page
    $pdfContent .= "3 0 obj\n";
    $pdfContent .= "<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 595 842] /Contents 5 0 R >>\n";
    $pdfContent .= "endobj\n";
    
    // PDF Font
    $pdfContent .= "4 0 obj\n";
    $pdfContent .= "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\n";
    $pdfContent .= "endobj\n";
    
    // PDF Content Stream
    $contentStream = "";
    
    // Background (optional)
    $contentStream .= "0.95 0.95 0.95 rg\n";
    $contentStream .= "0 0 595 842 re f\n";
    
    // Border
    $contentStream .= "0.8 0.8 0.8 RG\n";
    $contentStream .= "2 w\n";
    $contentStream .= "20 20 555 802 re S\n";
    
    // Title
    $contentStream .= "0 0 0 rg\n";
    $contentStream .= "BT /F1 36 Tf 100 700 Td (SERTIFIKAT MUALLAAF) Tj ET\n";
    
    // Subtitle
    $contentStream .= "BT /F1 14 Tf 150 650 Td (DKM Mualaf Center) Tj ET\n";
    
    // Decorative elements
    $contentStream .= "0.9 0.8 0.6 rg\n";
    $contentStream .= "100 500 395 2 re f\n";
    $contentStream .= "100 400 395 2 re f\n";
    
    // Main text
    $contentStream .= "0 0 0 rg\n";
    $contentStream .= "BT /F1 16 Tf 150 550 Td (Dengan ini menerangkan bahwa:) Tj ET\n";
    $contentStream .= "BT /F1 24 Tf 150 500 Td (" . $nama . ") Tj ET\n";
    $contentStream .= "BT /F1 16 Tf 150 450 Td (Telah menyelesaikan program pembinaan muallaf) Tj ET\n";
    $contentStream .= "BT /F1 16 Tf 150 420 Td (di Mualaf Center dengan baik dan sah.) Tj ET\n";
    
    // Date
    $contentStream .= "BT /F1 14 Tf 350 300 Td (Jakarta, " . $tanggal . ") Tj ET\n";
    
    // Signature line
    $contentStream .= "BT /F1 14 Tf 350 200 Td (Ketua DKM Mualaf Center) Tj ET\n";
    $contentStream .= "100 220 150 2 re S\n";
    
    // Footer
    $contentStream .= "0.5 0.5 0.5 rg\n";
    $contentStream .= "BT /F1 10 Tf 200 50 Td (Sertifikat ini diterbitkan secara digital dan tidak memerlukan tanda tangan basah) Tj ET\n";
    
    // Complete the content stream
    $pdfContent .= "5 0 obj\n";
    $pdfContent .= "<< /Length " . strlen($contentStream) . " >>\n";
    $pdfContent .= "stream\n";
    $pdfContent .= $contentStream . "\n";
    $pdfContent .= "endstream\n";
    $pdfContent .= "endobj\n";
    
    // Cross-reference table
    $xrefOffset = strlen($pdfContent);
    $pdfContent .= "xref\n";
    $pdfContent .= "0 6\n";
    $pdfContent .= "0000000000 65535 f \n";
    $pdfContent .= sprintf("%010d 00000 n \n", strlen("%PDF-1.4\n"));
    $pdfContent .= sprintf("%010d 00000 n \n", strlen("%PDF-1.4\n") + strlen("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n"));
    $pdfContent .= sprintf("%010d 00000 n \n", strlen("%PDF-1.4\n") + strlen("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n") + strlen("2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n"));
    $pdfContent .= sprintf("%010d 00000 n \n", strlen("%PDF-1.4\n") + strlen("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n") + strlen("2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n") + strlen("3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 595 842] /Contents 5 0 R >>\nendobj\n"));
    $pdfContent .= sprintf("%010d 00000 n \n", strlen("%PDF-1.4\n") + strlen("1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n") + strlen("2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n") + strlen("3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 595 842] /Contents 5 0 R >>\nendobj\n") + strlen("4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n"));
    
    // Trailer
    $pdfContent .= "trailer\n";
    $pdfContent .= "<< /Size 6 /Root 1 0 R >>\n";
    $pdfContent .= "startxref\n";
    $pdfContent .= $xrefOffset . "\n";
    $pdfContent .= "%%EOF\n";
    
    return $pdfContent;
}
?>