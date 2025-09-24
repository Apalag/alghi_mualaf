<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}


// Include config file
require_once "config.php";


$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM data_donasi WHERE id_donasi = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $donation = $result->fetch_assoc();
    header('Content-Type: application/json');
    echo json_encode($donation);
} else {
    header("HTTP/1.1 404 Not Found");
    echo json_encode(['error' => 'Donasi tidak ditemukan']);
}

$stmt->close();
$conn->close();
?>