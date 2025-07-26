<?php
session_start();
include 'config/koneksi.php';
require_once 'vendor/autoload.php';

// Cek apakah sudah login dan memiliki peran kades
if (!isset($_SESSION['user_id']) || $_SESSION['peran'] != 'kades') {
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

// Cek apakah status sudah diverifikasi
if ($pengajuan['status'] != 'Diverifikasi') {
    die("Pengajuan belum diverifikasi oleh perangkat desa.");
}

// Ambil nama kepala desa
$kades_nama = $_SESSION['nama'];

// Include template sesuai jenis surat
switch ($pengajuan['jenis_surat']) {
    case 'domisili':
        include 'templates/surat_domisili.php';
        $pdf = generateSuratDomisili($pengajuan, $kades_nama);
        $filename = 'Surat_Domisili_' . $pengajuan['kode_pengajuan'] . '.pdf';
        break;
    case 'usaha':
        include 'templates/surat_usaha.php';
        $pdf = generateSuratUsaha($pengajuan, $kades_nama);
        $filename = 'Surat_Usaha_' . $pengajuan['kode_pengajuan'] . '.pdf';
        break;
    case 'tidak_mampu':
        include 'templates/surat_tidak_mampu.php';
        $pdf = generateSuratTidakMampu($pengajuan, $kades_nama);
        $filename = 'Surat_Tidak_Mampu_' . $pengajuan['kode_pengajuan'] . '.pdf';
        break;
    default:
        die("Jenis surat tidak valid.");
}

// Tambahkan tanda tangan digital
$signature_text = $kades_nama;
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(0, 0, 0);

// Posisi tanda tangan (sesuaikan dengan template)
$pdf->SetXY(140, $pdf->GetY() - 30);
$pdf->Cell(60, 10, $signature_text, 0, 1, 'C');

// Buat folder uploads/surat jika belum ada
$upload_dir = __DIR__ . '/uploads/surat/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Set permission folder
chmod($upload_dir, 0777);

// Path lengkap untuk file PDF
$pdf_path = $upload_dir . $filename;

// Simpan file PDF dengan path absolut
$pdf->Output($pdf_path, 'F');

// Path relatif untuk database
$db_path = 'uploads/surat/' . $filename;

// Update status pengajuan menjadi selesai
$sql = "UPDATE pengajuan SET status = 'Selesai', surat_path = :surat_path, tanggal_perubahan = NOW() WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':surat_path' => $db_path,
    ':id' => $id
]);

// Redirect ke dashboard dengan pesan sukses
header("Location: dashboard.php?success=surat_generated&filename=" . urlencode($filename));
exit();
