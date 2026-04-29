<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_manajemen_surat';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

define('BASE_URL', 'http://localhost/manajemen_surat/');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
?>