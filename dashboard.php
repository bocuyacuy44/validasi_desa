<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil statistik pengajuan per jenis surat
$sql_stats = "SELECT 
                SUM(CASE WHEN jenis_surat = 'domisili' THEN 1 ELSE 0 END) as total_domisili,
                SUM(CASE WHEN jenis_surat = 'usaha' THEN 1 ELSE 0 END) as total_usaha,
                SUM(CASE WHEN jenis_surat = 'tidak_mampu' THEN 1 ELSE 0 END) as total_tidak_mampu
              FROM pengajuan";
$stmt_stats = $conn->prepare($sql_stats);
$stmt_stats->execute();
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

// Ambil jumlah pengajuan berdasarkan status untuk peran
if ($_SESSION['peran'] == 'admin') {
    $sql_status = "SELECT COUNT(*) as total FROM pengajuan WHERE status = 'Masuk'";
} else {
    $sql_status = "SELECT COUNT(*) as total FROM pengajuan WHERE status = 'Diverifikasi'";
}
$stmt_status = $conn->prepare($sql_status);
$stmt_status->execute();
$status_count = $stmt_status->fetch(PDO::FETCH_ASSOC);

// Ambil daftar pengajuan
$sql = "SELECT id, kode_pengajuan, jenis_surat, nama_lengkap, status, tanggal_pengajuan 
        FROM pengajuan ORDER BY tanggal_pengajuan DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$pengajuan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Surat Desa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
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
                            <a href="dashboard.php" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="daftar_surat.php" class="nav-link">
                                <i class="nav-icon fas fa-file-pdf"></i>
                                <p>Daftar Surat</p>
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
                    <h1>Dashboard <?php echo $_SESSION['peran'] == 'kades' ? 'Kepala Desa' : 'Perangkat Desa'; ?></h1>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <!-- Pesan Sukses -->
                    <?php if (isset($_GET['success']) && $_GET['success'] == 'surat_generated'): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
                            Surat PDF dengan tanda tangan digital berhasil di-generate: <strong><?php echo htmlspecialchars($_GET['filename'] ?? ''); ?></strong>
                        </div>
                    <?php endif; ?>

                    <!-- Card Statistik -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Domisili</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_domisili'] ?: 0; ?> Pengajuan</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Usaha</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_usaha'] ?: 0; ?> Pengajuan</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Tidak Mampu</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_tidak_mampu'] ?: 0; ?> Pengajuan</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-info">
                                <div class="card-header">
                                    <h3 class="card-title"><?php echo $_SESSION['peran'] == 'kades' ? 'Menunggu Persetujuan' : 'Belum Diverifikasi'; ?></h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $status_count['total'] ?: 0; ?> Pengajuan</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Pengajuan -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Pengajuan Surat</h3>
                        </div>
                        <div class="card-body">
                            <table id="pengajuanTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode Pengajuan</th>
                                        <th>Jenis Surat</th>
                                        <th>Nama Pemohon</th>
                                        <th>Status</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pengajuan_list as $pengajuan): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($pengajuan['kode_pengajuan']); ?></td>
                                            <td><?php echo htmlspecialchars($pengajuan['jenis_surat']); ?></td>
                                            <td><?php echo htmlspecialchars($pengajuan['nama_lengkap']); ?></td>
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
                                            <td><?php echo htmlspecialchars($pengajuan['tanggal_pengajuan']); ?></td>
                                            <td>
                                                <a href="view_submission.php?id=<?php echo $pengajuan['id']; ?>" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                <?php if ($pengajuan['status'] == 'Selesai'): ?>
                                                    <a href="preview_surat.php?id=<?php echo $pengajuan['id']; ?>" class="btn btn-success btn-sm" target="_blank">
                                                        <i class="fas fa-file-pdf"></i> Preview
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#pengajuanTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                }
            });
        });
    </script>
</body>

</html>