<?php
require_once 'config/database.php';
require_once 'config/functions.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    if ($_SESSION['role'] === 'pelanggan') {
        header('Location: pelanggan/dashboard_pelanggan.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$error = '';
$install_ok = isset($_GET['install']) && $_GET['install'] == 'sukses';
$mode = $_GET['mode'] ?? 'login'; // 'login' or 'aktivasi'

// Proses aktivasi akun untuk pelanggan yang sudah terdaftar
if ($mode === 'aktivasi' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = escape($_POST['email']);
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Cari di tabel pelanggan
    $pelanggan = fetchOne(query("SELECT * FROM pelanggan WHERE email = '$email' OR no_hp = '$email'"));
    if (!$pelanggan) {
        $error = 'Email/No. HP tidak ditemukan! Pastikan Anda sudah terdaftar sebagai pelanggan.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Cek apakah sudah punya akun
        $cek_user = query("SELECT id FROM users WHERE email = '$email' OR username = '$username'");
        if ($cek_user && $cek_user->num_rows > 0) {
            $error = 'Akun sudah terdaftar! Silakan login.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password, role, id_pelanggan) 
                    VALUES ('$username', '{$pelanggan['email']}', '$hashed', 'pelanggan', {$pelanggan['id']})";
            if (query($sql)) {
                setFlash('success', 'Akun berhasil diaktifkan! Silakan login.');
                header('Location: login.php');
                exit;
            } else {
                $error = 'Gagal: ' . $conn->error;
            }
        }
    }
}

// Proses login biasa
if ($mode === 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = query($sql);

    if ($result && $result->num_rows > 0) {
        $user = fetchOne($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            setFlash('success', 'Selamat datang, ' . $user['username'] . '!');

            if ($user['role'] === 'pelanggan') {
                header('Location: pelanggan/dashboard_pelanggan.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        } else {
            $error = 'Password salah!';
        }
    } else {
        // Cek apakah email ini terdaftar di pelanggan tapi belum punya akun
        $cek_pelanggan = fetchOne(query("SELECT id, nama, email FROM pelanggan WHERE email = '$username' OR no_hp = '$username'"));
        if ($cek_pelanggan) {
            $error = 'Email terdaftar sebagai pelanggan, tetapi belum memiliki akun login. Silakan aktifkan akun Anda.';
            // Redirect ke aktivasi with email pre-filled
            echo "<script>window.location.href='login.php?mode=aktivasi&email=" . urlencode($cek_pelanggan['email']) . "';</script>";
            exit;
        } else {
            $error = 'Username/Email tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KerupukKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #ff6b00 0%, #cc5500 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-header i { font-size: 3rem; }
        .login-body { padding: 30px; }
        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #ff6b00;
            border-bottom: 3px solid #ff6b00;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-login shadow-lg">
                    <div class="login-header">
                        <i class="bi bi-shop"></i>
                        <h3 class="mt-2">KerupukKu</h3>
                        <p class="mb-0"><?= $mode === 'aktivasi' ? 'Aktivasi Akun Pelanggan' : 'Login untuk melanjutkan' ?></p>
                    </div>
                    <div class="login-body">
                        <?php if ($install_ok): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle"></i> ✅ Database berhasil diinstall! Silakan login.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($mode === 'aktivasi'): ?>
                        <!-- Form Aktivasi Akun -->
                        <div class="text-center mb-3">
                            <p class="text-muted">Pelanggan yang sudah terdaftar, aktifkan akun login Anda</p>
                        </div>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-envelope"></i> Email / No. HP (terdaftar)</label>
                                <input type="text" name="email" class="form-control form-control-lg" placeholder="Masukkan email/no HP saat daftar" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-person-badge"></i> Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Buat username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock-fill"></i> Konfirmasi Password</label>
                                <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Ulangi password" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-check-circle"></i> Aktifkan Akun
                            </button>
                        </form>
                        <p class="text-center mt-3 mb-0">
                            <a href="login.php" class="text-primary"><i class="bi bi-arrow-left"></i> Kembali ke Login</a>
                        </p>
                        <?php else: ?>
                        <!-- Form Login Biasa -->
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-person"></i> Username / Email</label>
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username atau email" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-lock"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </form>
                        <div class="mt-2 text-center">
                            <hr>
                            <div class="d-flex flex-column gap-2">
                                <a href="registrasi_pelanggan.php" class="btn btn-outline-success btn-sm"><i class="bi bi-person-plus"></i> Daftar Jadi Pelanggan Baru</a>
                                <a href="login.php?mode=aktivasi" class="btn btn-outline-warning btn-sm"><i class="bi bi-unlock"></i> Pelanggan sudah terdaftar? Aktifkan akun</a>
                            </div>
                        </div>
                        <?php endif; ?>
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
