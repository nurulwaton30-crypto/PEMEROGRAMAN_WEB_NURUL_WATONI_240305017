<?php
// =============================================
// KONFIGURASI DATABASE - db_kerupuk
// =============================================
// File ini terhubung langsung ke db_kerupuk
// dan menyediakan fungsi untuk tabel portfolio_items

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_kerupuk';

// Flag untuk mengecek apakah database tersedia
$db_available = false;

// Koneksi ke MySQL
$conn_portofolio = @new mysqli($host, $user, $pass);

// Cek koneksi - jika gagal, set flag saja (tidak die)
if ($conn_portofolio->connect_error) {
    $db_available = false;
} else {
    // Buat database db_kerupuk jika belum ada
    $conn_portofolio->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

    // Pilih database
    if ($conn_portofolio->select_db($dbname)) {
        // Buat tabel portfolio_items jika belum ada
        $sql_create_table = "CREATE TABLE IF NOT EXISTS portfolio_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            description TEXT,
            icon VARCHAR(50) DEFAULT 'bi-code-slash',
            icon_bg VARCHAR(20) DEFAULT '#f3e8ff',
            icon_color VARCHAR(20) DEFAULT '#6c5ce7',
            tech_stack TEXT,
            project_url VARCHAR(255) DEFAULT '#',
            category VARCHAR(50) DEFAULT 'web',
            sort_order INT DEFAULT 0,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $conn_portofolio->query($sql_create_table);
        $conn_portofolio->set_charset("utf8mb4");
        $db_available = true;

        // Insert data default KerupukKu jika tabel kosong
        $check = $conn_portofolio->query("SELECT COUNT(*) as total FROM portfolio_items");
        if ($check) {
            $row = $check->fetch_assoc();
            if ($row['total'] == 0) {
                $conn_portofolio->query("INSERT INTO portfolio_items (title, description, icon, icon_bg, icon_color, tech_stack, project_url, category, sort_order) VALUES ('KerupukKu', 'Sistem penjualan kerupuk: CRUD pelanggan, produk, pesanan, checkout, cetak invoice.', 'bi-shop', '#fff3e0', '#ff6b00', '[\"PHP\",\"MySQL\",\"Bootstrap 5\"]', 'http://localhost/kerupuk/registrasi_pelanggan.php', 'web', 1)");
            }
        }
    }
}

// Fungsi untuk menjalankan query
function query_porto($sql) {
    global $conn_portofolio, $db_available;
    if (!$db_available) return false;
    return $conn_portofolio->query($sql);
}

// Fungsi untuk mengambil semua data
function fetchAll_porto($result) {
    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// Fungsi untuk mengambil satu baris data
function fetchOne_porto($result) {
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Fungsi untuk escape string
function escape_porto($string) {
    global $conn_portofolio, $db_available;
    if (!$db_available) return $string;
    return $conn_portofolio->real_escape_string($string);
}
?>

