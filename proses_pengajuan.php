<?php
include 'config/koneksi.php';

// Proses pengajuan surat
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $jenis_surat = $_POST['letter_type'] ?? '';
    $nama_lengkap = $_POST['full_name'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $nomor_telepon = $_POST['phone'] ?? '';
    
    // Validasi input
    if (empty($jenis_surat) || empty($nama_lengkap) || empty($nik)) {
        die("Error: Harap lengkapi semua kolom wajib.");
    }

    // Validasi file upload
    $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
    $max_file_size = 5 * 1024 * 1024; // 5MB
    $upload_dir = "uploads/";
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Validasi KTP
    if (!isset($_FILES['ktp']) || $_FILES['ktp']['error'] !== UPLOAD_ERR_OK) {
        die("Error: Harap unggah berkas KTP.");
    }
    if (!in_array($_FILES['ktp']['type'], $allowed_types) || $_FILES['ktp']['size'] > $max_file_size) {
        die("Error: Berkas KTP tidak valid atau terlalu besar.");
    }

    // Validasi KK
    if (!isset($_FILES['kk']) || $_FILES['kk']['error'] !== UPLOAD_ERR_OK) {
        die("Error: Harap unggah berkas KK.");
    }
    if (!in_array($_FILES['kk']['type'], $allowed_types) || $_FILES['kk']['size'] > $max_file_size) {
        die("Error: Berkas KK tidak valid atau terlalu besar.");
    }

    // Generate kode pengajuan
    $kode_pengajuan = 'SURAT' . date('Y') . str_pad(rand(1, 9999), 5, '0', STR_PAD_LEFT);
    
    // Proses upload file
    $berkas_ktp = $upload_dir . time() . '_' . basename($_FILES['ktp']['name']);
    $berkas_kk = $upload_dir . time() . '_' . basename($_FILES['kk']['name']);
    
    if (!move_uploaded_file($_FILES['ktp']['tmp_name'], $berkas_ktp) || 
        !move_uploaded_file($_FILES['kk']['tmp_name'], $berkas_kk)) {
        die("Error: Gagal mengunggah berkas.");
    }
    
    // Simpan ke database
    $sql = "INSERT INTO pengajuan (kode_pengajuan, jenis_surat, nama_lengkap, nik, nomor_telepon, berkas_ktp, berkas_kk, status, tanggal_pengajuan)
            VALUES (:kode_pengajuan, :jenis_surat, :nama_lengkap, :nik, :nomor_telepon, :berkas_ktp, :berkas_kk, 'Masuk', NOW())";
            
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':kode_pengajuan' => $kode_pengajuan,
            ':jenis_surat' => $jenis_surat,
            ':nama_lengkap' => $nama_lengkap,
            ':nik' => $nik,
            ':nomor_telepon' => $nomor_telepon,
            ':berkas_ktp' => $berkas_ktp,
            ':berkas_kk' => $berkas_kk
        ]);
        
        // Redirect dengan pesan sukses
        header("Location: ajukan.php?success=1&tracking_code=$kode_pengajuan");
        exit();
    } catch(PDOException $e) {
        die("Error: Gagal menyimpan pengajuan: " . $e->getMessage());
    }
} else {
    die("Error: Metode pengajuan tidak valid.");
}
?>