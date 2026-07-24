<?php
require_once 'config/database.php';
require_once 'config/functions.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $email = escape($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek username sudah ada
        $check = query("SELECT id FROM users WHERE username = '$username' OR email = '$email'");
        if ($check && $check->num_rows > 0) {
            $error = 'Username atau Email sudah terdaftar!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', 'kasir')";
            if (query($sql)) {
                $success = "Akun kasir berhasil dibuat! Silakan login.";
            } else {
                $error = 'Gagal: ' . $conn->error;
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
    <title>Register - KerupukKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-register {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #ff6b00 0%, #cc5500 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .register-header i { font-size: 3rem; }
        .register-body { padding: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-register shadow-lg">
                    <div class="register-header">
                        <i class="bi bi-shop"></i>
                        <h3 class="mt-2">Daftar Akun Baru</h3>
                        <p class="mb-0">Bergabung bersama KerupukKu</p>
                    </div>
                    <div class="register-body">
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> <?= $success ?>
                        </div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-person"></i> Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock-fill"></i> Konfirmasi Password</label>
                                <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Ulangi password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-person-plus"></i> Daftar Kasir
                            </button>
                        </form>
                        <p class="text-center mt-3 mb-0">
                            Sudah punya akun? <a href="login.php" class="text-primary">Login</a>
                        </p>
                        <p class="text-center mt-2">
                            <a href="index.php" class="text-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

