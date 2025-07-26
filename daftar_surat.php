<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil daftar surat yang sudah selesai
$sql = "SELECT id, kode_pengajuan, jenis_surat, nama_lengkap, status, tanggal_pengajuan, surat_path 
        FROM pengajuan 
        WHERE status = 'Selesai' AND surat_path IS NOT NULL 
        ORDER BY tanggal_pengajuan DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$surat_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Surat - Sistem Surat Desa</title>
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
                            <a href="dashboard.php" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="daftar_surat.php" class="nav-link active">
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
                    <h1>Daftar Surat yang Sudah Di-generate</h1>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Surat dengan Tanda Tangan Digital</h3>
                        </div>
                        <div class="card-body">
                            <table id="suratTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode Pengajuan</th>
                                        <th>Jenis Surat</th>
                                        <th>Nama Pemohon</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>File Surat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($surat_list as $surat): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($surat['kode_pengajuan']); ?></td>
                                            <td><?php echo htmlspecialchars($surat['jenis_surat']); ?></td>
                                            <td><?php echo htmlspecialchars($surat['nama_lengkap']); ?></td>
                                            <td><?php echo htmlspecialchars($surat['tanggal_pengajuan']); ?></td>
                                            <td><?php echo htmlspecialchars(basename($surat['surat_path'])); ?></td>
                                            <td>
                                                <a href="preview_surat.php?id=<?php echo $surat['id']; ?>" class="btn btn-info btn-sm" target="_blank">
                                                    <i class="fas fa-eye"></i> Preview
                                                </a>
                                                <a href="download_surat.php?kode=<?php echo $surat['kode_pengajuan']; ?>" class="btn btn-success btn-sm">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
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
            $('#suratTable').DataTable({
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