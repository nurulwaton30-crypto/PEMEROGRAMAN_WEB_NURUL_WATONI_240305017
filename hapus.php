<?php
require_once '../config/database.php';
require_once '../config/functions.php';

$id = $_GET['id'] ?? 0;

// Cek apakah data ada
$item = fetchOne_porto(query_porto("SELECT * FROM portfolio_items WHERE id = $id"));
if (!$item) {
    setFlash_porto('danger', 'Project tidak ditemukan!');
    header('Location: index.php');
    exit;
}

if (query_porto("DELETE FROM portfolio_items WHERE id = $id")) {
    setFlash_porto('success', 'Project "' . $item['title'] . '" berhasil dihapus!');
} else {
    setFlash_porto('danger', 'Gagal menghapus project!');
}

header('Location: index.php');
exit;
?>

