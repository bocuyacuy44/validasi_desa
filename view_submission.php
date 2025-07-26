<?php
session_start();
include 'config/koneksi.php';
// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil detail pengajuan
$id = $_GET['id'] ?? 0;
$sql = "SELECT * FROM pengajuan WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$pengajuan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pengajuan) {
    die("Pengajuan tidak ditemukan.");
}

// Proses verifikasi (untuk perangkat desa)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION['peran'] != 'kades' && isset($_POST['verify'])) {
    $sql = "UPDATE pengajuan SET status = 'Diverifikasi', tanggal_perubahan = NOW() WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);
    header("Location: dashboard.php");
    exit();
}

// Proses tanda tangan atau tolak (hanya untuk kades)
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION['peran'] == 'kades') {
    if (isset($_POST['approve'])) {
        $sql = "UPDATE pengajuan SET status = 'Selesai', tanggal_perubahan = NOW() WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    } elseif (isset($_POST['reject'])) {
        $sql = "UPDATE pengajuan SET status = 'Ditolak', tanggal_perubahan = NOW() WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan - Surat Desa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="dashboard.php" class="brand-link">
                <span class="brand-text font-weight-light">Sistem Surat Desa</span>
            </a>
            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="<?php echo $_SESSION['profile_picture'] ? $_SESSION['profile_picture'] : 'https://via.placeholder.com/40'; ?>"
                            class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="settings.php" class="d-block"><?php echo htmlspecialchars($_SESSION['nama']); ?></a>
                    </div>
                </div>
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <?php if ($_SESSION['peran'] == 'kades'): ?>
                            <li class="nav-item">
                                <a href="manage_users.php" class="nav-link">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>Akun</p>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a href="settings.php" class="nav-link">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>Pengaturan</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <h1>Detail Pengajuan</h1>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Pengajuan</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th>Kode Pengajuan</th>
                                        <td><?php echo htmlspecialchars($pengajuan['kode_pengajuan']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Surat</th>
                                        <td><?php echo htmlspecialchars($pengajuan['jenis_surat']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Pemohon</th>
                                        <td><?php echo htmlspecialchars($pengajuan['nama_lengkap']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>NIK</th>
                                        <td><?php echo htmlspecialchars($pengajuan['nik']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Nomor Telepon</th>
                                        <td><?php echo htmlspecialchars($pengajuan['nomor_telepon'] ?: '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php
                                            $status = $pengajuan['status'];
                                            $badge_class = '';
                                            switch ($status) {
                                                case 'Masuk':
                                                    $badge_class = 'bg-primary';
                                                    break;
                                                case 'Diverifikasi':
                                                    $badge_class = 'bg-success';
                                                    break;
                                                case 'Selesai':
                                                    $badge_class = 'bg-warning';
                                                    break;
                                                case 'Ditolak':
                                                    $badge_class = 'bg-danger';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo htmlspecialchars($status); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Pengajuan</th>
                                        <td><?php echo htmlspecialchars($pengajuan['tanggal_pengajuan']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Berkas KTP</th>
                                        <td><a href="<?php echo $pengajuan['berkas_ktp']; ?>" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-file"></i> Lihat KTP</a></td>
                                    </tr>
                                    <tr>
                                        <th>Berkas KK</th>
                                        <td><a href="<?php echo $pengajuan['berkas_kk']; ?>" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-file"></i> Lihat KK</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <?php if ($pengajuan['status'] == 'Masuk' && $_SESSION['peran'] != 'kades'): ?>
                                <form action="view_submission.php?id=<?php echo $id; ?>" method="POST" class="d-inline">
                                    <button type="submit" name="verify" class="btn btn-primary"><i class="fas fa-check"></i> Verifikasi</button>
                                </form>
                            <?php endif; ?>

                            <?php if ($pengajuan['status'] == 'Diverifikasi' && $_SESSION['peran'] == 'kades'): ?>
                                <a href="generate_surat.php?id=<?php echo $id; ?>" class="btn btn-warning" onclick="return confirm('Apakah Anda yakin ingin menghasilkan surat dengan tanda tangan digital?')">
                                    <i class="fas fa-file-pdf"></i> Generate Surat PDF
                                </a>
                                <form action="view_submission.php?id=<?php echo $id; ?>" method="POST" class="d-inline">
                                    <button type="submit" name="approve" class="btn btn-success"><i class="fas fa-check-circle"></i> Setujui</button>
                                    <button type="submit" name="reject" class="btn btn-danger"><i class="fas fa-times-circle"></i> Tolak</button>
                                </form>
                            <?php endif; ?>
                            <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
            <strong>Sistem Surat Desa © 2025</strong>
        </footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>