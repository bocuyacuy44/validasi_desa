<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login dan memiliki peran kades
if (!isset($_SESSION['user_id']) || $_SESSION['peran'] != 'kades') {
    header("Location: login.php");
    exit();
}

// Proses tambah/edit akun
$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'] ?? '';
    $nama_pengguna = $_POST['nama_pengguna'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $kata_sandi = $_POST['kata_sandi'] ?? '';
    $peran = $_POST['peran'] ?? 'admin';

    // Validasi input
    if (empty($nama_pengguna) || empty($nama) || (empty($user_id) && empty($kata_sandi))) {
        $message = '<div class="alert alert-danger">Harap isi semua kolom wajib.</div>';
    } else {
        try {
            // Proses upload gambar profil
            $profile_picture = null;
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
                if ($user_id) {
                    // Edit akun
                    if (empty($kata_sandi) && !$profile_picture) {
                        $sql = "UPDATE pengguna SET nama_pengguna = :nama_pengguna, nama = :nama, peran = :peran WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':nama_pengguna' => $nama_pengguna,
                            ':nama' => $nama,
                            ':peran' => $peran,
                            ':id' => $user_id
                        ]);
                    } else if (empty($kata_sandi)) {
                        $sql = "UPDATE pengguna SET nama_pengguna = :nama_pengguna, nama = :nama, peran = :peran, profile_picture = :profile_picture WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':nama_pengguna' => $nama_pengguna,
                            ':nama' => $nama,
                            ':peran' => $peran,
                            ':profile_picture' => $profile_picture,
                            ':id' => $user_id
                        ]);
                    } else if (!$profile_picture) {
                        $sql = "UPDATE pengguna SET nama_pengguna = :nama_pengguna, nama = :nama, kata_sandi = :kata_sandi, peran = :peran WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':nama_pengguna' => $nama_pengguna,
                            ':nama' => $nama,
                            ':kata_sandi' => password_hash($kata_sandi, PASSWORD_DEFAULT),
                            ':peran' => $peran,
                            ':id' => $user_id
                        ]);
                    } else {
                        $sql = "UPDATE pengguna SET nama_pengguna = :nama_pengguna, nama = :nama, kata_sandi = :kata_sandi, peran = :peran, profile_picture = :profile_picture WHERE id = :id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute([
                            ':nama_pengguna' => $nama_pengguna,
                            ':nama' => $nama,
                            ':kata_sandi' => password_hash($kata_sandi, PASSWORD_DEFAULT),
                            ':peran' => $peran,
                            ':profile_picture' => $profile_picture,
                            ':id' => $user_id
                        ]);
                    }
                    $message = '<div class="alert alert-success">Akun berhasil diperbarui.</div>';
                } else {
                    // Tambah akun
                    $sql = "INSERT INTO pengguna (nama_pengguna, nama, kata_sandi, peran, profile_picture, tanggal_dibuat) 
                            VALUES (:nama_pengguna, :nama, :kata_sandi, :peran, :profile_picture, NOW())";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':nama_pengguna' => $nama_pengguna,
                        ':nama' => $nama,
                        ':kata_sandi' => password_hash($kata_sandi, PASSWORD_DEFAULT),
                        ':peran' => $peran,
                        ':profile_picture' => $profile_picture
                    ]);
                    $message = '<div class="alert alert-success">Akun berhasil ditambahkan.</div>';
                }
            }
        } catch(PDOException $e) {
            $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
        }
    }
}

// Proses hapus akun
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $sql = "DELETE FROM pengguna WHERE id = :id AND peran = 'admin'";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $_GET['delete']]);
        $message = '<div class="alert alert-success">Akun berhasil dihapus.</div>';
    } catch(PDOException $e) {
        $message = '<div class="alert alert-danger">Error: ' . $e->getMessage() . '</div>';
    }
}

// Ambil daftar pengguna
$sql = "SELECT id, nama_pengguna, nama, peran, profile_picture, tanggal_dibuat FROM pengguna WHERE peran = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun - Surat Desa</title>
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
                        <a href="daftar_surat.php" class="nav-link">
                            <i class="nav-icon fas fa-file-pdf"></i>
                            <p>Daftar Surat</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="manage_users.php" class="nav-link active">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Akun</p>
                        </a>
                    </li>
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
                <h1>Kelola Akun Perangkat Desa</h1>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                <!-- Pesan -->
                <?php if ($message): ?>
                    <?php echo $message; ?>
                <?php endif; ?>

                <!-- Form Tambah/Edit Akun -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tambah/Edit Akun</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        $edit_user = null;
                        if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
                            $sql = "SELECT id, nama_pengguna, nama, peran, profile_picture FROM pengguna WHERE id = :id AND peran = 'admin'";
                            $stmt = $conn->prepare($sql);
                            $stmt->execute([':id' => $_GET['edit']]);
                            $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
                        }
                        ?>
                        <form action="manage_users.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" value="<?php echo $edit_user ? $edit_user['id'] : ''; ?>">
                            <div class="form-group">
                                <label for="nama_pengguna">Nama Pengguna</label>
                                <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" 
                                       value="<?php echo $edit_user ? htmlspecialchars($edit_user['nama_pengguna']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?php echo $edit_user ? htmlspecialchars($edit_user['nama']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="kata_sandi">Kata Sandi <?php echo $edit_user ? '(Kosongkan jika tidak ingin mengubah)' : ''; ?></label>
                                <input type="password" class="form-control" id="kata_sandi" name="kata_sandi" 
                                       <?php echo $edit_user ? '' : 'required'; ?>>
                            </div>
                            <div class="form-group">
                                <label for="profile_picture">Gambar Profil <?php echo $edit_user ? '(Kosongkan jika tidak ingin mengubah)' : ''; ?></label>
                                <input type="file" class="form-control-file" id="profile_picture" name="profile_picture">
                                <?php if ($edit_user && $edit_user['profile_picture']): ?>
                                    <img src="<?php echo $edit_user['profile_picture']; ?>" alt="Profile Picture" class="img-thumbnail mt-2" style="max-width: 100px;">
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label for="peran">Peran</label>
                                <select class="form-control" id="peran" name="peran">
                                    <option value="admin" <?php echo $edit_user && $edit_user['peran'] == 'admin' ? 'selected' : ''; ?>>Perangkat Desa</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?php echo $edit_user ? 'Simpan Perubahan' : 'Tambah Akun'; ?>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Tabel Akun -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Akun Perangkat Desa</h3>
                    </div>
                    <div class="card-body">
                        <table id="usersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Gambar Profil</th>
                                    <th>Nama Pengguna</th>
                                    <th>Nama Lengkap</th>
                                    <th>Peran</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo $user['profile_picture'] ? $user['profile_picture'] : 'https://via.placeholder.com/40'; ?>" 
                                                 class="img-circle" style="width: 40px; height: 40px;" alt="Profile Picture">
                                        </td>
                                        <td><?php echo htmlspecialchars($user['nama_pengguna']); ?></td>
                                        <td><?php echo htmlspecialchars($user['nama']); ?></td>
                                        <td><?php echo $user['peran'] == 'admin' ? 'Perangkat Desa' : 'Kepala Desa'; ?></td>
                                        <td><?php echo htmlspecialchars($user['tanggal_dibuat']); ?></td>
                                        <td>
                                            <a href="manage_users.php?edit=<?php echo $user['id']; ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="manage_users.php?delete=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Yakin ingin menghapus akun ini?');">
                                                <i class="fas fa-trash"></i> Hapus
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
        $('#usersTable').DataTable({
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