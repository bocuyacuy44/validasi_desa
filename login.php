<?php
session_start();
include 'config/koneksi.php';

// Cek apakah sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_pengguna = $_POST['nama_pengguna'] ?? '';
    $kata_sandi = $_POST['kata_sandi'] ?? '';

    if (empty($nama_pengguna) || empty($kata_sandi)) {
        $message = '<div class="alert alert-danger">Harap isi semua kolom.</div>';
    } else {
        $sql = "SELECT id, nama_pengguna, nama, kata_sandi, peran, profile_picture FROM pengguna WHERE nama_pengguna = :nama_pengguna";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':nama_pengguna' => $nama_pengguna]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($kata_sandi, $user['kata_sandi'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_pengguna'] = $user['nama_pengguna'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['peran'] = $user['peran'];
            $_SESSION['profile_picture'] = $user['profile_picture'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Nama pengguna atau kata sandi salah.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Surat Desa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            background: url('assets/img/profile_desa.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.9); /* semi transparan */
            padding: 20px;
            border-radius: 10px;
        }

        .login-logo {
    background-color: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    font-size: 24px;
}
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="#"><b>Sistem</b> Surat Desa</a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk untuk memulai sesi Anda</p>
            <?php if ($message): ?>
                <?php echo $message; ?>
            <?php endif;?>
            <form action="login.php" method="POST">
                <div class="input-group mb-3">
                    <input type="text" name="nama_pengguna" class="form-control" placeholder="Nama Pengguna" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="kata_sandi" class="form-control" placeholder="Kata Sandi" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>