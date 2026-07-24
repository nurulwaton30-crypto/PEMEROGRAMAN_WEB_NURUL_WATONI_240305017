<?php
require_once 'config/database.php';
require_once 'config/functions.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = escape($_POST['nama']);
    $alamat = escape($_POST['alamat']);
    $no_hp = escape($_POST['no_hp']);
    $email = escape($_POST['email']);
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($nama)) {
        $error = 'Nama lengkap harus diisi!';
    } elseif (empty($no_hp)) {
        $error = 'Nomor HP harus diisi!';
    } elseif (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek username sudah ada di users
        $check_user = query("SELECT id FROM users WHERE username = '$username' OR email = '$username'");
        if ($check_user && $check_user->num_rows > 0) {
            $error = 'Username sudah terdaftar!';
        }
        // Cek email sudah terdaftar di pelanggan
        elseif (!empty($email)) {
            $check = query("SELECT id FROM pelanggan WHERE email = '$email'");
            if ($check && $check->num_rows > 0) {
                $error = 'Email sudah terdaftar!';
            }
        }

        if (empty($error)) {
            // Simpan data pelanggan
            $sql = "INSERT INTO pelanggan (nama, alamat, no_hp, email) VALUES ('$nama', '$alamat', '$no_hp', '$email')";
            if (query($sql)) {
                $id_pelanggan = $conn->insert_id;
                // Buat akun login
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql_user = "INSERT INTO users (username, email, password, role, id_pelanggan) VALUES ('$username', '$email', '$hashed_password', 'pelanggan', $id_pelanggan)";
                if (query($sql_user)) {
                    $success = 'Registrasi berhasil! Silakan login untuk melihat pesanan Anda.';
                } else {
                    // Rollback: hapus data pelanggan jika gagal buat user
                    query("DELETE FROM pelanggan WHERE id = $id_pelanggan");
                    $error = 'Registrasi gagal: ' . $conn->error;
                }
            } else {
                $error = 'Registrasi gagal: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pelanggan - KerupukKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #ff6b00 0%, #cc5500 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-registrasi {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .registrasi-header {
            background: linear-gradient(135deg, #343a40 0%, #212529 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .registrasi-header i { font-size: 3rem; color: #ff6b00; }
        .registrasi-body { padding: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-registrasi shadow-lg">
                    <div class="registrasi-header">
                        <i class="bi bi-shop"></i>
                        <h3 class="mt-2">Daftar Jadi Pelanggan</h3>
                        <p class="mb-0">Isi data diri Anda untuk memulai</p>
                    </div>
                    <div class="registrasi-body">
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                        <div class="alert alert-success text-center">
                            <i class="bi bi-check-circle fs-3"></i>
                            <p class="mt-2 mb-0"><?= $success ?></p>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <a href="login.php" class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Login Sekarang</a>
                            <a href="index.php" class="btn btn-secondary"><i class="bi bi-house"></i> Kembali ke Beranda</a>
                        </div>
                        <?php else: ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-person"></i> Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control form-control-lg" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-geo-alt"></i> Alamat</label>
                                <textarea name="alamat" class="form-control form-control-lg" rows="2" placeholder="Masukkan alamat lengkap"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-phone"></i> No. HP <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" class="form-control form-control-lg" placeholder="08xxxxxxxxxx" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="contoh@email.com">
                            </div>
                            <hr>
                            <h5><i class="bi bi-shield-lock"></i> Akun Login</h5>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-person-badge"></i> Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Buat username untuk login" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock"></i> Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock-fill"></i> Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Ulangi password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-person-plus"></i> Daftar Sekarang
                            </button>
                        </form>
                        <p class="text-center mt-3 mb-0">
                            Sudah punya akun? <a href="login.php" class="text-primary">Login di sini</a>
                        </p>
                        <p class="text-center mt-2">
                            <a href="index.php" class="text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

