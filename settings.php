<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pengguna saat ini
$sql = "SELECT nama_pengguna, nama, profile_picture FROM pengguna WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Proses pengubahan nama pengguna, nama, atau kata sandi
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pengguna = $_POST['nama_pengguna'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $kata_sandi = $_POST['kata_sandi'] ?? '';

    // Validasi input
    if (empty($nama_pengguna) && empty($nama) && empty($kata_sandi) && empty($_FILES['profile_picture']['name'])) {
        $message = '<div class="alert alert-danger">Harap isi setidaknya satu kolom untuk diubah.</div>';
    } else {
        try {
            // Proses upload gambar profil
            $profile_picture = $user['profile_picture'];
            if (!empty($_FILES['profile_picture']['name'])) {
                $target_dir = "uploads/profile/";
                $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                // Validasi tipe file
                if (in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
                    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                        $profile_picture = $target_file;
                    } else {
                        $message = '<div class="alert alert-danger">Gagal mengunggah gambar profil.</div>';
                    }
                } else {
                    $message = '<div class="alert alert-danger">File harus berupa JPG, JPEG, atau PNG.</div>';
                }
            }

            if (!$message) {
                // Update database
                $sql = "UPDATE pengguna SET ";
                $params = [':id' => $_SESSION['user_id']];
                $updates = [];

                if (!empty($nama_pengguna)) {
                    $updates[] = "nama_pengguna = :nama_pengguna";
                    $params[':nama_pengguna'] = $nama_pengguna;
                }
                if (!empty($nama)) {
                    $updates[] = "nama = :nama";
                    $params[':nama'] = $nama;
                }
                if (!empty($kata_sandi)) {
                    $updates[] = "kata_sandi = :kata_sandi";
                    $params[':kata_sandi'] = password_hash($kata_sandi, PASSWORD_DEFAULT);
                }
                if ($profile_picture !== $user['profile_picture']) {
                    $updates[] = "profile_picture = :profile_picture";
                    $params[':profile_picture'] = $profile_picture;
                }

                if (!empty($updates)) {
                    $sql .= implode(", ", $updates) . " WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute($params);

                    // Update session
                    if (!empty($nama_pengguna)) {
                        $_SESSION['nama_pengguna'] = $nama_pengguna;
                    }
                    if (!empty($nama)) {
                        $_SESSION['nama'] = $nama;
                    }
                    if ($profile_picture !== $user['profile_picture']) {
                        $_SESSION['profile_picture'] = $profile_picture;
                    }

                    $message = '<div class="alert alert-success">Pengaturan berhasil diperbarui.</div>';
                }
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Surat Desa</title>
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
                            <a href="settings.php" class="nav-link active">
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
                    <h1>Pengaturan Akun</h1>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <!-- Pesan -->
                    <?php if ($message): ?>
                        <?php echo $message; ?>
                    <?php endif; ?>

                    <!-- Form Pengaturan -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Ubah Pengaturan Akun</h3>
                        </div>
                        <div class="card-body">
                            <form action="settings.php" method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="nama_pengguna">Nama Pengguna</label>
                                    <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna"
                                        value="<?php echo htmlspecialchars($user['nama_pengguna']); ?>" placeholder="Masukkan nama pengguna baru">
                                </div>
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="<?php echo htmlspecialchars($user['nama']); ?>" placeholder="Masukkan nama lengkap baru">
                                </div>
                                <div class="form-group">
                                    <label for="kata_sandi">Kata Sandi Baru</label>
                                    <input type="password" class="form-control" id="kata_sandi" name="kata_sandi"
                                        placeholder="Masukkan kata sandi baru (kosongkan jika tidak ingin mengubah)">
                                </div>
                                <div class="form-group">
                                    <label for="profile_picture">Gambar Profil</label>
                                    <input type="file" class="form-control-file" id="profile_picture" name="profile_picture">
                                    <?php if ($user['profile_picture']): ?>
                                        <img src="<?php echo $user['profile_picture']; ?>" alt="Profile Picture" class="img-thumbnail mt-2" style="max-width: 100px;">
                                    <?php endif; ?>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </form>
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