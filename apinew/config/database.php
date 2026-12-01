<?php
/**
 * Konfigurasi Koneksi Database MySQL (PDO)
 * Target Database: sipz1328_gis
 * SIPKP & PSU Dinas Perumahan dan Kawasan Permukiman (PERKIM) Kabupaten Kampar
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$isDocker = file_exists('/.dockerenv') || isset($_SERVER['DOCKER_CONTAINER']);

$db_host = $isDocker ? 'mysql' : 'localhost';
$db_port = '3306'; 
// Database utama sesuai permintaan user: sipz1328_gis
$db_name = 'sipz1328_gis'; 
$db_user = 'root';
$db_pass = $isDocker ? 'root_password' : ''; // Sesuaikan dengan password MySQL server Anda

// Cek otomatis jika ada file koneksi bawaan di server (seperti koneksi.php)
if (file_exists(__DIR__ . '/../koneksi.php')) {
    @include_once __DIR__ . '/../koneksi.php';
    if (!empty($dbhost)) $db_host = $dbhost;
    if (!empty($dbuser)) $db_user = $dbuser;
    if (isset($dbpass))  $db_pass = $dbpass;
    if (!empty($dbname)) $db_name = $dbname;
    if (!empty($host)) $db_host = $host;
    if (!empty($server)) $db_host = $server;
    if (!empty($user)) $db_user = $user;
    if (!empty($username)) $db_user = $username;
    if (isset($pass) && $pass !== '') $db_pass = $pass;
    if (isset($password) && $password !== '') $db_pass = $password;
    if (!empty($db))   $db_name = $db;
    if (!empty($database)) $db_name = $database;
    if (!empty($db_username)) $db_user = $db_username;
    if (isset($db_password) && $db_password !== '') $db_pass = $db_password;
    if (!empty($db_database)) $db_name = $db_database;
}

/**
 * Helper: Menambahkan kolom baru ke tabel jika belum ada (Safe Migration)
 */
function addColumnIfNotExists($pdo, $table, $column, $definition) {
    try {
        $check = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE '{$column}'")->fetch();
        if (!$check) {
            $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
        }
    } catch (Exception $e) {}
}

/**
 * Inisialisasi dan verifikasi tabel-tabel PSU di dalam database sipz1328_gis
 */
function autoInitPsuTables($pdo) {
    try {
        // 1. Tabel psu_kecamatan
        $pdo->exec("CREATE TABLE IF NOT EXISTS `psu_kecamatan` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_kec` INT NOT NULL UNIQUE,
            `nama_kecamatan` VARCHAR(150) NOT NULL,
            `polygon_coordinates` LONGTEXT DEFAULT NULL,
            `luas_m2` DOUBLE DEFAULT 0,
            `deskripsi` TEXT DEFAULT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // 2. Tabel psu_desa
        $pdo->exec("CREATE TABLE IF NOT EXISTS `psu_desa` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `id_kec` INT NOT NULL,
            `nama_kecamatan` VARCHAR(150) DEFAULT NULL,
            `id_desa` INT NOT NULL UNIQUE,
            `nama_desa` VARCHAR(150) NOT NULL,
            `polygon_coordinates` LONGTEXT DEFAULT NULL,
            `luas_m2` DOUBLE DEFAULT 0,
            `deskripsi` TEXT DEFAULT NULL,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_psu_desa_kec` (`id_kec`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Hapus tabel psu_kawasan (sesuai instruksi: kawasan dihapus dari sistem)
        $pdo->exec("DROP TABLE IF EXISTS `psu_kawasan`");

        // 3. Tabel psu_sarana (Jalan & Saluran Drainase - Berelasi langsung dengan psu_desa.id)
        $pdo->exec("CREATE TABLE IF NOT EXISTS `psu_sarana` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `desa_id` INT NOT NULL,
            `jenis_sarana` ENUM('JALAN','DRAINASE') NOT NULL,
            `nama_sarana` VARCHAR(255) NOT NULL,
            `rt` VARCHAR(20) DEFAULT '',
            `rw` VARCHAR(20) DEFAULT '',
            `panjang_meter` DOUBLE DEFAULT 0,
            `lebar_meter` DOUBLE DEFAULT 0,
            `luas_m2` DOUBLE DEFAULT 0,
            `koordinat_polyline` LONGTEXT NOT NULL,
            `kondisi_eksisting` VARCHAR(150) DEFAULT '',
            `tahun_bangun` VARCHAR(10) DEFAULT '',
            `sumber_dana` VARCHAR(150) DEFAULT '',
            `jumlah_dana` VARCHAR(100) DEFAULT '',
            `jenis_saluran` VARCHAR(150) DEFAULT '',
            `tipe_saluran` VARCHAR(100) DEFAULT '',
            `jenis_jalan` VARCHAR(150) DEFAULT '',
            `ketebalan` VARCHAR(100) DEFAULT '',
            `kondisi` VARCHAR(50) DEFAULT 'Baik',
            `keterangan` TEXT DEFAULT NULL,
            `foto` LONGTEXT DEFAULT NULL,
            `validasi` TINYINT(1) NOT NULL DEFAULT 0,
            `user_id` VARCHAR(50) DEFAULT '',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_sarana_desa` (`desa_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // 4. Tabel psu_sarana_riwayat (Riwayat Penanganan / Intervensi Jalan & Drainase)
        $pdo->exec("CREATE TABLE IF NOT EXISTS `psu_sarana_riwayat` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `sarana_id` INT NOT NULL,
            `tanggal_penanganan` DATE DEFAULT NULL,
            `tahun` VARCHAR(10) NOT NULL,
            `kegiatan` VARCHAR(150) NOT NULL,
            `kondisi_eksisting` VARCHAR(150) DEFAULT '',
            `jenis_jalan` VARCHAR(150) DEFAULT '',
            `ketebalan` VARCHAR(100) DEFAULT '',
            `tipe_saluran` VARCHAR(100) DEFAULT '',
            `jenis_saluran` VARCHAR(150) DEFAULT '',
            `kondisi` VARCHAR(50) DEFAULT 'Baik',
            `sumber_dana` VARCHAR(150) DEFAULT '',
            `status_asset` VARCHAR(50) DEFAULT 'Rencana',
            `jumlah_dana` BIGINT DEFAULT 0,
            `keterangan` TEXT DEFAULT NULL,
            `foto` LONGTEXT DEFAULT NULL,
            `user_id` VARCHAR(50) DEFAULT '',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_riwayat_sarana` (`sarana_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Migrasi kolom desa_id dan hapus kawasan_id jika masih ada
        addColumnIfNotExists($pdo, 'psu_sarana', 'desa_id', 'INT NOT NULL DEFAULT 1');
        try {
            $checkKawasanCol = $pdo->query("SHOW COLUMNS FROM `psu_sarana` LIKE 'kawasan_id'")->fetch();
            if ($checkKawasanCol) {
                $pdo->exec("UPDATE `psu_sarana` SET `desa_id` = `kawasan_id` WHERE `desa_id` <= 0 OR `desa_id` = 1");
                $pdo->exec("ALTER TABLE `psu_sarana` DROP COLUMN `kawasan_id`");
            }
        } catch (Exception $e) {}

        // Pastikan kolom-kolom sarana ada jika tabel sudah ada
        addColumnIfNotExists($pdo, 'psu_sarana', 'rt', 'VARCHAR(20) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'rw', 'VARCHAR(20) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'panjang_meter', 'DOUBLE DEFAULT 0');
        addColumnIfNotExists($pdo, 'psu_sarana', 'lebar_meter', 'DOUBLE DEFAULT 0');
        addColumnIfNotExists($pdo, 'psu_sarana', 'luas_m2', 'DOUBLE DEFAULT 0');
        addColumnIfNotExists($pdo, 'psu_sarana', 'kondisi_eksisting', 'VARCHAR(150) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'tahun_bangun', 'VARCHAR(10) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'sumber_dana', 'VARCHAR(150) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'jumlah_dana', 'VARCHAR(100) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'jenis_saluran', 'VARCHAR(150) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'tipe_saluran', 'VARCHAR(100) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'jenis_jalan', 'VARCHAR(150) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'ketebalan', 'VARCHAR(100) DEFAULT ""');
        addColumnIfNotExists($pdo, 'psu_sarana', 'foto', 'LONGTEXT DEFAULT NULL');
        addColumnIfNotExists($pdo, 'psu_sarana', 'validasi', 'TINYINT(1) NOT NULL DEFAULT 0');
        addColumnIfNotExists($pdo, 'psu_sarana', 'user_id', 'VARCHAR(50) DEFAULT ""');

    } catch (Exception $e) {
        // Abaikan error agar sistem tetap berjalan
    }
}

// ── Inisialisasi Koneksi PDO ke Database sipz1328_gis ───────────────────────────
try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);

    // Otomatis verifikasi dan buat tabel-tabel PSU jika belum ada di sipz1328_gis
    autoInitPsuTables($pdo);

} catch (PDOException $e) {
    // Jika database belum ada di server lokal (error 1049)
    if ($e->getCode() == 1049 || stripos($e->getMessage(), 'Unknown database') !== false) {
        try {
            $rootDsn = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
            $rootPdo = new PDO($rootDsn, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            $pdo = new PDO("mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4", $db_user, $db_pass, $options);
            autoInitPsuTables($pdo);

        } catch (Exception $ex) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'message' => 'Gagal koneksi atau pembuatan database sipz1328_gis: ' . $ex->getMessage(),
                'error'   => 1,
                'data'    => null
            ]);
            exit();
        }
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'message' => 'Koneksi database sipz1328_gis gagal: ' . $e->getMessage(),
            'error'   => 1,
            'data'    => null
        ]);
        exit();
    }
}
