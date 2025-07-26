<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Statistik surat yang sudah di-generate
$sql_stats = "SELECT 
                COUNT(*) as total_surat,
                SUM(CASE WHEN jenis_surat = 'domisili' THEN 1 ELSE 0 END) as total_domisili,
                SUM(CASE WHEN jenis_surat = 'usaha' THEN 1 ELSE 0 END) as total_usaha,
                SUM(CASE WHEN jenis_surat = 'tidak_mampu' THEN 1 ELSE 0 END) as total_tidak_mampu
              FROM pengajuan 
              WHERE status = 'Selesai' AND surat_path IS NOT NULL";
$stmt_stats = $conn->prepare($sql_stats);
$stmt_stats->execute();
$stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

// Statistik per bulan (6 bulan terakhir)
$sql_monthly = "SELECT 
                  DATE_FORMAT(tanggal_pengajuan, '%Y-%m') as bulan,
                  COUNT(*) as jumlah
                FROM pengajuan 
                WHERE status = 'Selesai' AND surat_path IS NOT NULL
                AND tanggal_pengajuan >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(tanggal_pengajuan, '%Y-%m')
                ORDER BY bulan DESC";
$stmt_monthly = $conn->prepare($sql_monthly);
$stmt_monthly->execute();
$monthly_stats = $stmt_monthly->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Surat - Sistem Surat Desa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                            <a href="daftar_surat.php" class="nav-link">
                                <i class="nav-icon fas fa-file-pdf"></i>
                                <p>Daftar Surat</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="statistik_surat.php" class="nav-link active">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>Statistik</p>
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
                    <h1>Statistik Surat yang Di-generate</h1>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <!-- Card Statistik -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Total Surat</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_surat'] ?: 0; ?> Surat</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Domisili</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_domisili'] ?: 0; ?> Surat</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-warning">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Usaha</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_usaha'] ?: 0; ?> Surat</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card card-info">
                                <div class="card-header">
                                    <h3 class="card-title">Surat Tidak Mampu</h3>
                                </div>
                                <div class="card-body">
                                    <h4><?php echo $stats['total_tidak_mampu'] ?: 0; ?> Surat</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grafik -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Grafik Jenis Surat</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="jenisSuratChart" style="height: 300px;"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Grafik Bulanan (6 Bulan Terakhir)</h3>
                                </div>
                                <div class="card-body">
                                    <canvas id="bulananChart" style="height: 300px;"></canvas>
                                </div>
                            </div>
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
    <script>
        // Grafik jenis surat
        const jenisSuratCtx = document.getElementById('jenisSuratChart').getContext('2d');
        new Chart(jenisSuratCtx, {
            type: 'pie',
            data: {
                labels: ['Domisili', 'Usaha', 'Tidak Mampu'],
                datasets: [{
                    data: [
                        <?php echo $stats['total_domisili'] ?: 0; ?>,
                        <?php echo $stats['total_usaha'] ?: 0; ?>,
                        <?php echo $stats['total_tidak_mampu'] ?: 0; ?>
                    ],
                    backgroundColor: ['#007bff', '#ffc107', '#17a2b8']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Grafik bulanan
        const bulananCtx = document.getElementById('bulananChart').getContext('2d');
        new Chart(bulananCtx, {
            type: 'line',
            data: {
                labels: [<?php echo implode(',', array_map(function ($item) {
                                return "'" . $item['bulan'] . "'";
                            }, array_reverse($monthly_stats))); ?>],
                datasets: [{
                    label: 'Jumlah Surat',
                    data: [<?php echo implode(',', array_map(function ($item) {
                                return $item['jumlah'];
                            }, array_reverse($monthly_stats))); ?>],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>