<?php
require_once '../config/database.php';
require_once '../config/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = escape_porto($_POST['title']);
    $description = escape_porto($_POST['description']);
    $icon = escape_porto($_POST['icon']);
    $icon_bg = escape_porto($_POST['icon_bg']);
    $icon_color = escape_porto($_POST['icon_color']);
    $tech_stack = parseTechStack($_POST['tech_stack']);
    $project_url = escape_porto($_POST['project_url']);
    $category = escape_porto($_POST['category']);
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($title)) {
        $error = 'Judul project harus diisi!';
    } else {
        $sql = "INSERT INTO portfolio_items (title, description, icon, icon_bg, icon_color, tech_stack, project_url, category, sort_order, is_active) 
                VALUES ('$title', '$description', '$icon', '$icon_bg', '$icon_color', '$tech_stack', '$project_url', '$category', $sort_order, $is_active)";
        
        if (query_porto($sql)) {
            setFlash_porto('success', 'Project berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal menambahkan: ' . $conn_portofolio->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portfolio - Tambah Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-top {
            background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
            padding: 15px 0;
        }
        .navbar-top h4 { color: #fff; margin: 0; }
        .content-wrapper { padding: 30px 0; }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }
        .card-header {
            background: #fff;
            border-bottom: 2px solid #6c5ce7;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        .btn-primary {
            background: #6c5ce7;
            border-color: #6c5ce7;
        }
        .btn-primary:hover {
            background: #5a4bd1;
            border-color: #5a4bd1;
        }
        .page-title {
            border-left: 4px solid #6c5ce7;
            padding-left: 15px;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108,92,231,.15);
        }
        .color-preview {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 2px solid #dee2e6;
            cursor: pointer;
        }
        .icon-preview-box {
            font-size: 2rem;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }
    </style>
</head>
<body>

<nav class="navbar-top">
    <div class="container">
        <h4><i class="bi bi-code-slash"></i> Admin Portfolio - Tambah Project</h4>
    </div>
</nav>

<div class="content-wrapper">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="page-title"><i class="bi bi-plus-circle"></i> Tambah Project Baru</h4>
            <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><i class="bi bi-info-circle"></i> Form Project</div>
                    <div class="card-body">
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label class="form-label">Judul Project <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="Contoh: Aplikasi Kasir" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kategori</label>
                                    <select name="category" class="form-select">
                                        <option value="web">Web</option>
                                        <option value="mobile">Mobile</option>
                                        <option value="desktop">Desktop</option>
                                        <option value="design">Design</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi project..."></textarea>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Icon Bootstrap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi- bi-asterisk" id="iconPreview"></i></span>
                                        <input type="text" name="icon" class="form-control" value="bi-laptop" placeholder="bi-laptop" id="iconInput" oninput="updateIconPreview()">
                                    </div>
                                    <small class="text-muted">Gunakan kelas Bootstrap Icons, contoh: bi-shop, bi-laptop</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Warna Background <span style="display:inline-block;width:16px;height:16px;border-radius:4px;background:#fff3e0;vertical-align:middle;"></span></label>
                                    <div class="input-group">
                                        <input type="color" id="icon_bg_color" class="form-control form-control-color" value="#fff3e0" style="padding:4px;max-width:50px;" oninput="document.getElementById('icon_bg_text').value=this.value">
                                        <input type="text" name="icon_bg" id="icon_bg_text" class="form-control" value="#fff3e0" oninput="document.getElementById('icon_bg_color').value=this.value" style="max-width:120px;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Warna Icon <span style="display:inline-block;width:16px;height:16px;border-radius:4px;background:#ff6b00;vertical-align:middle;"></span></label>
                                    <div class="input-group">
                                        <input type="color" id="icon_color_color" class="form-control form-control-color" value="#ff6b00" style="padding:4px;max-width:50px;" oninput="document.getElementById('icon_color_text').value=this.value">
                                        <input type="text" name="icon_color" id="icon_color_text" class="form-control" value="#ff6b00" oninput="document.getElementById('icon_color_color').value=this.value" style="max-width:120px;">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tech Stack</label>
                                    <input type="text" name="tech_stack" class="form-control" placeholder="PHP, MySQL, Bootstrap 5">
                                    <small class="text-muted">Pisahkan dengan koma, contoh: PHP, MySQL, Bootstrap 5</small>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">URL Project</label>
                                    <input type="text" name="project_url" class="form-control" placeholder="http://localhost/project">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Urutan</label>
                                    <input type="number" name="sort_order" class="form-control" value="0" min="0">
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                                    <label class="form-check-label" for="isActive">Aktif (ditampilkan di portfolio)</label>
                                </div>
                            </div>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Project</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateIconPreview() {
    const val = document.getElementById('iconInput').value;
    const preview = document.getElementById('iconPreview');
    preview.className = 'bi ' + val;
}
</script>
</body>
</html>

