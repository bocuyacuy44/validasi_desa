<?php
include 'config/koneksi.php';

// Ambil kode pengajuan dari parameter
$kode_pengajuan = $_GET['kode'] ?? '';

if (empty($kode_pengajuan)) {
    die("Kode pengajuan tidak valid.");
}

// Ambil data pengajuan
$sql = "SELECT * FROM pengajuan WHERE kode_pengajuan = :kode_pengajuan";
$stmt = $conn->prepare($sql);
$stmt->execute([':kode_pengajuan' => $kode_pengajuan]);
$pengajuan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pengajuan) {
    die("Pengajuan tidak ditemukan.");
}

// Cek apakah status sudah selesai
if ($pengajuan['status'] != 'Selesai') {
    die("Surat belum selesai diproses.");
}

// Cek apakah file surat ada dengan path absolut
$file_path = __DIR__ . '/' . $pengajuan['surat_path'];
if (empty($pengajuan['surat_path']) || !file_exists($file_path)) {
    die("File surat tidak ditemukan.");
}

// Set header untuk download
$filename = basename($pengajuan['surat_path']);
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($file_path));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

// Output file
readfile($file_path);
exit();
