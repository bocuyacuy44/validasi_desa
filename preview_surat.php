<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID pengajuan dari parameter
$id = $_GET['id'] ?? 0;

if (!$id) {
    die("ID pengajuan tidak valid.");
}

// Ambil data pengajuan
$sql = "SELECT * FROM pengajuan WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$pengajuan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pengajuan) {
    die("Pengajuan tidak ditemukan.");
}

// Cek apakah file surat ada dengan path absolut
$file_path = __DIR__ . '/' . $pengajuan['surat_path'];
if (empty($pengajuan['surat_path']) || !file_exists($file_path)) {
    die("File surat tidak ditemukan.");
}

// Set header untuk menampilkan PDF di browser
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($pengajuan['surat_path']) . '"');
header('Content-Length: ' . filesize($file_path));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Output file
readfile($file_path);
exit();
