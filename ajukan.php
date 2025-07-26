<?php
include 'config/koneksi.php';

function getStatusIcon($status) {
    $status = strtolower($status);
    switch ($status) {
        case 'masuk':
            return ['📥', 'border-secondary'];
        case 'diverifikasi':
            return ['🔍', 'border-info'];
        case 'menunggu tanda tangan':
            return ['✍️', 'border-warning'];
        case 'selesai':
            return ['✅', 'border-success'];
        case 'ditolak':
            return ['❌', 'border-danger'];
        default:
            return ['ℹ️', 'border-secondary'];
    }
}

// Proses pencarian kode pengajuan
$status_message = '';
$download_link = '';
$kode_pengajuan = $_GET['tracking_code'] ?? '';

if (!empty($kode_pengajuan)) {
    $sql = "SELECT kode_pengajuan, jenis_surat, nama_lengkap, status, tanggal_pengajuan
            FROM pengajuan
            WHERE kode_pengajuan = :kode_pengajuan";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':kode_pengajuan' => $kode_pengajuan]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $icon = getStatusIcon($result['status']);
        $status = $result['status'];
        
        $status_message = "
            <div class='card border-0 shadow-sm {$icon[1]} mb-4'>
                <div class='card-body'>
                    <div class='d-flex align-items-center mb-3'>
                        <span class='fs-3 me-2'>{$icon[0]}</span>
                        <h5 class='card-title mb-0'>Status: <strong>$status</strong></h5>
                    </div>
                    <div class='row g-3'>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Kode Pengajuan</small></p>
                            <p class='fw-bold mb-0'>{$result['kode_pengajuan']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Jenis Surat</small></p>
                            <p class='fw-bold mb-0'>{$result['jenis_surat']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Nama Lengkap</small></p>
                            <p class='fw-bold mb-0'>{$result['nama_lengkap']}</p>
                        </div>
                        <div class='col-md-6'>
                            <p class='mb-1'><small class='text-muted'>Tanggal Pengajuan</small></p>
                            <p class='fw-bold mb-0'>{$result['tanggal_pengajuan']}</p>
                        </div>
                    </div>
                </div>
            </div>
        ";
    
        if ($status == 'Selesai') {
            $download_link = "<a href='download_surat.php?kode=$kode_pengajuan' class='btn btn-success w-100 mb-3'><i class='bi bi-file-earmark-pdf me-2'></i>Unduh Surat (PDF)</a>";
        }
    } else {
        $status_message = "<div class='alert alert-danger shadow-sm border-0'><i class='bi bi-exclamation-circle me-2'></i>Kode pengajuan <strong>$kode_pengajuan</strong> tidak ditemukan.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Surat Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #2c3e50 0%, #2c3e50 100%);
            padding: 4rem 0;
            margin-bottom: 2rem;
            color: white;
        }

        .form-container {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #2c3e50;
            border: none;
        }

        .card {
            border-radius: 1rem;
            transition: all 0.2s;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        @media (min-width: 768px) {
            .form-layout {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Layanan Surat Online</h1>
            <p class="lead mb-0">Ajukan dan pantau status surat Anda secara digital</p>
        </div>
    </div>

    <div class="container py-4">
        <div class="form-layout">
            <!-- Formulir Pengajuan -->
            <div class="form-container p-4">
                <h2 class="h3 text-center mb-4">Formulir Pengajuan Surat</h2>

                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="alert alert-success border-0 shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Pengajuan berhasil! Kode pengajuan Anda: <strong><?php echo htmlspecialchars($_GET['tracking_code']); ?></strong>
                    </div>
                <?php endif;?>

                <form action="proses_pengajuan.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="letter_type" class="form-label">Jenis Surat</label>
                        <select class="form-select" id="letter_type" name="letter_type" required>
                            <option value="">Pilih Jenis Surat</option>
                            <option value="domisili">Surat Keterangan Domisili</option>
                            <option value="usaha">Surat Keterangan Usaha</option>
                            <option value="tidak_mampu">Surat Keterangan Tidak Mampu</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="full_name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>

                    <div class="mb-4">
                        <label for="nik" class="form-label">NIK</label>
                        <input type="text" class="form-control" id="nik" name="nik" required>
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-phone"></i></span>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="ktp" class="form-label">Upload KTP</label>
                        <input type="file" class="form-control" id="ktp" name="ktp" accept=".pdf,.jpg,.png" required>
                    </div>

                    <div class="mb-4">
                        <label for="kk" class="form-label">Upload KK</label>
                        <input type="file" class="form-control" id="kk" name="kk" accept=".pdf,.jpg,.png" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send me-2"></i>Ajukan Surat
                    </button>
                </form>
            </div>

            <!-- Status Pengajuan -->
            <div class="form-container p-4">
                <h3 class="h3 text-center mb-4">Cek Status Pengajuan</h3>
                <form action="" method="GET">
                    <div class="mb-4">
                        <label for="tracking_code" class="form-label">Kode Tracking</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="tracking_code" name="tracking_code"
                                   value="<?php echo htmlspecialchars($kode_pengajuan); ?>" 
                                   placeholder="Contoh: SURAT20250012" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-arrow-right-circle me-2"></i>Cek Status
                    </button>
                </form>

                <?php if (!empty($status_message)): ?>
                    <div class="mt-4">
                        <?php echo $status_message; ?>
                        <?php echo $download_link; ?>
                    </div>
                <?php endif;?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>