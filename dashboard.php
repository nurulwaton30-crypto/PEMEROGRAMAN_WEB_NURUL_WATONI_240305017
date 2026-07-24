<?php
require_once 'config/database.php';
require_once 'config/functions.php';
requireStaff();

// Ambil statistik
$total_pelanggan = fetchOne(query("SELECT COUNT(*) as total FROM pelanggan"))['total'];
$total_produk = fetchOne(query("SELECT COUNT(*) as total FROM produk"))['total'];
$total_pesanan = fetchOne(query("SELECT COUNT(*) as total FROM pesanan"))['total'];
$total_pendapatan = fetchOne(query("SELECT COALESCE(SUM(total_harga),0) as total FROM pesanan WHERE status='selesai'"))['total'];

// Tambahan statistik untuk verifikasi
$pending_count = fetchOne(query("SELECT COUNT(*) as total FROM pesanan WHERE status='pending'"))['total'];
$diproses_count = fetchOne(query("SELECT COUNT(*) as total FROM pesanan WHERE status='diproses'"))['total'];

// Pesanan yang perlu verifikasi (pending)
$pesanan_perlu_verifikasi = fetchAll(query("SELECT p.*, pl.nama as nama_pelanggan FROM pesanan p 
    JOIN pelanggan pl ON p.id_pelanggan = pl.id 
    WHERE p.status = 'pending' 
    ORDER BY p.created_at DESC LIMIT 5"));

// Pesanan terbaru
$pesanan_terbaru = fetchAll(query("SELECT p.*, pl.nama as nama_pelanggan FROM pesanan p 
    JOIN pelanggan pl ON p.id_pelanggan = pl.id 
    ORDER BY p.created_at DESC LIMIT 5"));

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard Admin</h4>
    <span class="text-muted"><?= date('d F Y H:i') ?></span>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Pelanggan</h6>
                        <h2 class="mb-0"><?= $total_pelanggan ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Produk</h6>
                        <h2 class="mb-0"><?= $total_produk ?></h2>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Total Pesanan</h6>
                        <h2 class="mb-0"><?= $total_pesanan ?></h2>
                    </div>
                    <i class="bi bi-cart-check fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-1">Pendapatan</h6>
                        <h2 class="mb-0"><?= formatRupiah($total_pendapatan) ?></h2>
                    </div>
                    <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pesanan Perlu Verifikasi -->
<div class="card mb-4 border-warning">
    <div class="card-header d-flex justify-content-between align-items-center bg-warning text-dark">
        <span><i class="bi bi-shield-check"></i> Pesanan Perlu Verifikasi <span class="badge bg-dark"><?= $pending_count ?></span></span>
        <a href="pesanan/index.php?status=pending" class="btn btn-sm btn-dark">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (empty($pesanan_perlu_verifikasi)): ?>
            <p class="text-muted text-center mb-0"><i class="bi bi-check-circle text-success"></i> Semua pesanan sudah diverifikasi</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesanan_perlu_verifikasi as $p): ?>
                    <tr>
                        <td><strong><?= $p['kode_pesanan'] ?></strong></td>
                        <td><?= $p['nama_pelanggan'] ?></td>
                        <td><?= formatRupiah($p['total_harga']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p['tanggal_pesanan'])) ?></td>
                        <td>
                            <a href="pesanan/detail.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-info text-white" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="pesanan/status.php?id=<?= $p['id'] ?>&status=diproses" class="btn btn-sm btn-success" onclick="return confirm('Verifikasi pesanan ini?')" title="Verifikasi"><i class="bi bi-check-circle"></i> Verifikasi</a>
                            <a href="pesanan/status.php?id=<?= $p['id'] ?>&status=dibatalkan" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pesanan ini?')" title="Tolak"><i class="bi bi-x-circle"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pesanan Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history"></i> Pesanan Terbaru</span>
        <a href="pesanan/index.php" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <?php if (empty($pesanan_terbaru)): ?>
            <p class="text-muted text-center mb-0">Belum ada pesanan</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesanan_terbaru as $p): ?>
                    <tr>
                        <td><strong><?= $p['kode_pesanan'] ?></strong></td>
                        <td><?= $p['nama_pelanggan'] ?></td>
                        <td><?= formatRupiah($p['total_harga']) ?></td>
                        <td>
<?php
                            $status = $p['status'];
                            if ($status == 'pending') $badge = 'warning';
                            elseif ($status == 'diproses') $badge = 'info';
                            elseif ($status == 'selesai') $badge = 'success';
                            elseif ($status == 'dibatalkan') $badge = 'danger';
                            else $badge = 'secondary';
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= $p['status'] ?></span>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($p['tanggal_pesanan'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
