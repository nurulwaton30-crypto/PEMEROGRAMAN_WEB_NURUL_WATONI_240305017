<?php
require_once 'config/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KerupukKu - Pusat Oleh-Oleh Kerupuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #ff6b00 0%, #cc5500 100%);
            color: white;
            padding: 100px 0;
            margin-top: -1px;
        }
        .hero h1 { font-size: 3.5rem; font-weight: 800; }
        .hero p { font-size: 1.2rem; opacity: 0.9; }
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #ff6b00;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 15px;
        }
        .footer-bottom {
            background: #212529;
            color: #adb5bd;
            padding: 20px 0;
        }
        .btn-warning-custom {
            background-color: #ff6b00;
            border-color: #ff6b00;
            color: white;
        }
        .btn-warning-custom:hover {
            background-color: #e65c00;
            border-color: #e65c00;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-shop"></i> KerupukKu
            </a>
            <div>
                <a href="http://localhost/portofolio" target="_blank" class="btn btn-outline-light me-2"><i class="bi bi-person-badge"></i> Portfolio</a>
                <?php if (isLoggedIn()): ?>
                    <?php if ($_SESSION['role'] === 'pelanggan'): ?>
                        <a href="pelanggan/dashboard_pelanggan.php" class="btn btn-warning-custom"><i class="bi bi-speedometer2"></i> Dashboard Saya</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-warning-custom"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light me-2"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    <a href="register.php" class="btn btn-warning-custom"><i class="bi bi-person-plus"></i> Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center">
        <div class="container">
            <h1><i class="bi bi-shop"></i> KerupukKu</h1>
            <p class="lead mb-4">Pusat Oleh-Oleh Kerupuk Terlengkap dan Terpercaya<br>Rasakan Kelezatan Kerupuk Khas Indonesia</p>
            <?php if (!isLoggedIn()): ?>
            <a href="registrasi_pelanggan.php" class="btn btn-light btn-lg me-2"><i class="bi bi-person-plus"></i> Daftar Jadi Pelanggan</a>
            <a href="login.php" class="btn btn-outline-light btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login Kasir</a>
            <?php elseif ($_SESSION['role'] === 'pelanggan'): ?>
            <a href="pelanggan/dashboard_pelanggan.php" class="btn btn-light btn-lg"><i class="bi bi-speedometer2"></i> Dashboard Saya</a>
            <?php else: ?>
            <a href="dashboard.php" class="btn btn-light btn-lg"><i class="bi bi-speedometer2"></i> Masuk ke Dashboard</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Fitur -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Mengapa Memilih KerupukKu?</h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card text-center p-4 h-100">
                        <div class="feature-icon"><i class="bi bi-people"></i></div>
                        <h5>Data Pelanggan</h5>
                        <p class="text-muted small">Kelola data pelanggan dengan mudah dan cepat.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-4 h-100">
                        <div class="feature-icon"><i class="bi bi-box-seam"></i></div>
                        <h5>Produk Lengkap</h5>
                        <p class="text-muted small">CRUD produk dengan harga dan stok terupdate.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-4 h-100">
                        <div class="feature-icon"><i class="bi bi-cart-check"></i></div>
                        <h5>Pesanan Mudah</h5>
                        <p class="text-muted small">Proses checkout dan kelola pesanan praktis.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-4 h-100">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h5>Aman & Terpercaya</h5>
                        <p class="text-muted small">Sistem login aman dengan session terenkripsi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-bottom text-center">
        <div class="container">
            <div class="mb-2">
                <a href="http://localhost/portofolio" target="_blank" class="text-decoration-none text-light">
                    <i class="bi bi-person-badge"></i> Portfolio - Nurul Watoni
                </a>
            </div>
            <p class="mb-0">&copy; <?= date('Y') ?> KerupukKu. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

