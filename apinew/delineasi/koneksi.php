<?php
header('Content-Type: application/json; charset=UTF-8');

// Matikan exception fatal otomatis agar fallback connection berjalan mulus
mysqli_report(MYSQLI_REPORT_OFF);

$isDocker = file_exists('/.dockerenv');
$conn = null;

// Jika di lingkungan non-docker (misal cPanel/hosting produksi), gunakan apinew/koneksi.php bawaan server
if (!$isDocker && file_exists(__DIR__ . '/../koneksi.php')) {
    try {
        include_once __DIR__ . '/../koneksi.php';
    } catch (\Throwable $t) {
        $conn = null;
    }
}

// Fallback jika belum tersambung
if (!isset($conn) || !$conn) {
    $dbhost = getenv('DB_HOST') ? getenv('DB_HOST') : ($isDocker ? 'mysql' : 'localhost');
    $dbuser = getenv('DB_USER') ? getenv('DB_USER') : ($isDocker ? 'root' : 'root');
    $dbpass = getenv('DB_PASS') ? getenv('DB_PASS') : ($isDocker ? 'root_password' : 'Ghaisan2019');
    $dbname = getenv('DB_NAME') ? getenv('DB_NAME') : 'sipz1328_gis';

    $conn = @mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if (!$conn) {
        $conn = @mysqli_connect('127.0.0.1', $dbuser, $dbpass, $dbname);
    }
    if (!$conn) {
        $conn = @mysqli_connect('localhost', 'root', '', $dbname);
    }
}

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error(),
        'error' => 1
    ]);
    exit;
}

mysqli_set_charset($conn, 'utf8mb4');
