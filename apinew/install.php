<?php
/**
 * Web Installer & Auto-Setup Database PSU / SIPKP
 * Dinas Perumahan dan Kawasan Permukiman Kabupaten Kampar
 */

header('Content-Type: text/html; charset=utf-8');

$db_host = 'localhost';
$db_port = '3306';
// Default target database sesuai permintaan: sipz1328_gis
$targetDb = $_GET['db'] ?? 'sipz1328_gis'; 
$db_user = $_POST['user'] ?? 'root';
$db_pass = $_POST['pass'] ?? '';

$statusLog = [];
$isSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    try {
        // 1. Tes koneksi server MySQL
        $rootPdo = new PDO("mysql:host={$db_host};port={$db_port};charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        $statusLog[] = ["status" => "success", "msg" => "Berhasil terhubung ke MySQL Server ({$db_host}:{$db_port})"];

        // 2. Buat database jika belum ada
        $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `{$targetDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $statusLog[] = ["status" => "success", "msg" => "Database `{$targetDb}` siap digunakan!"];

        // 3. Hubungkan ke database target
        $pdo = new PDO("mysql:host={$db_host};port={$db_port};dbname={$targetDb};charset=utf8mb4", $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        // 4. Baca file SQL yang sesuai
        if ($targetDb === 'sipz1328_gis') {
            $sqlFile = __DIR__ . '/database/sipz1328_gis_psu_tables.sql';
        } else if ($targetDb === 'db_psu') {
            $sqlFile = __DIR__ . '/database/db_psu.sql';
        } else {
            $sqlFile = __DIR__ . '/database/db_sipkp_psu.sql';
        }

        if (file_exists($sqlFile)) {
            $sqlContent = file_get_contents($sqlFile);
            $pdo->exec($sqlContent);
            $statusLog[] = ["status" => "success", "msg" => "Tabel-tabel PSU berhasil ditambahkan ke database `{$targetDb}`!"];
        }

        // Jalankan helper autoInit untuk memastikan kolom baru ada
        require_once __DIR__ . '/config/database.php';
        autoInitPsuTables($pdo);

        // 5. Cek verifikasi tabel
        $countKawasan = $pdo->query("SELECT COUNT(*) FROM psu_kawasan")->fetchColumn();
        $countSarana  = $pdo->query("SELECT COUNT(*) FROM psu_sarana")->fetchColumn();
        $countKec     = $pdo->query("SELECT COUNT(*) FROM psu_kecamatan")->fetchColumn();
        $countDesa    = $pdo->query("SELECT COUNT(*) FROM psu_desa")->fetchColumn();

        $statusLog[] = ["status" => "info", "msg" => "Verifikasi Tabel PSU di `{$targetDb}`: {$countKec} Wilayah Kecamatan, {$countDesa} Wilayah Desa, {$countKawasan} Kawasan Permukiman, {$countSarana} Sarana Jalan & Drainase."];
        $isSuccess = true;

    } catch (Exception $e) {
        $statusLog[] = ["status" => "danger", "msg" => "Gagal: " . $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer Tabel PSU ke Database <?= htmlspecialchars($targetDb) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-header-custom { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; }
        .badge-status { font-size: 0.9rem; padding: 6px 12px; }
    </style>
</head>
<body class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
                <div class="card-header card-header-custom p-4">
                    <h3 class="mb-1 fw-bold">🛠️ Pemasangan Tabel PSU ke Database: <?= htmlspecialchars($targetDb) ?></h3>
                    <p class="mb-0 text-white-50">Dinas Perumahan dan Kawasan Permukiman (PERKIM) Kabupaten Kampar</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (!empty($statusLog)): ?>
                        <h5 class="fw-bold mb-3">Hasil Proses Pemasangan:</h5>
                        <div class="list-group mb-4">
                            <?php foreach ($statusLog as $log): ?>
                                <div class="list-group-item list-group-item-<?= $log['status'] ?> d-flex align-items-center">
                                    <span class="me-2"><?= $log['status'] === 'success' ? '✅' : ($log['status'] === 'danger' ? '❌' : 'ℹ️') ?></span>
                                    <span><?= htmlspecialchars($log['msg']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($isSuccess): ?>
                            <div class="alert alert-success d-flex align-items-center justify-content-between p-3">
                                <div>
                                    <h5 class="fw-bold mb-1">🎉 Tabel PSU Berhasil Ditambahkan ke <?= htmlspecialchars($targetDb) ?>!</h5>
                                    <p class="mb-0">Aplikasi Android sekarang dapat langsung menyimpan dan mengambil data PSU di server.</p>
                                </div>
                                <a href="psu/list.php" target="_blank" class="btn btn-success fw-bold">Uji API psu/list.php</a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="POST" action="install.php?db=<?= htmlspecialchars($targetDb) ?>" class="mt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Target Database</label>
                                <select name="target_db_sel" class="form-select" onchange="location.href='install.php?db='+this.value">
                                    <option value="sipz1328_gis" <?= $targetDb === 'sipz1328_gis' ? 'selected' : '' ?>>sipz1328_gis (Database Server Anda)</option>
                                    <option value="db_psu" <?= $targetDb === 'db_psu' ? 'selected' : '' ?>>db_psu (Database Mandiri)</option>
                                    <option value="db_sipkp" <?= $targetDb === 'db_sipkp' ? 'selected' : '' ?>>db_sipkp (Default Lokal)</option>
                                </select>
                                <div class="form-text">Tabel-tabel PSU akan otomatis ditambahkan ke database ini dengan aman.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">User MySQL</label>
                                <input type="text" name="user" class="form-control" value="<?= htmlspecialchars($db_user) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password MySQL</label>
                                <input type="password" name="pass" class="form-control" placeholder="Kosongkan jika default / sesuaikan password cPanel">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                                    ⚡ Tambahkan Tabel ke <?= htmlspecialchars($targetDb) ?>
                                </button>
                            </div>
                        </div>
                    </form>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3">Tabel-Tabel PSU yang Ditambahkan:</h5>
                    <div class="row row-cols-1 row-cols-md-2 g-2">
                        <div class="col"><div class="p-2 border rounded bg-white"><strong>psu_kawasan</strong>: Kawasan Permukiman (Kecamatan, Desa, Luas, Poligon)</div></div>
                        <div class="col"><div class="p-2 border rounded bg-white"><strong>psu_sarana</strong>: Jalan Kawasan & Drainase (Alamat, RT, RW, Eksisting, Pembangunan)</div></div>
                        <div class="col"><div class="p-2 border rounded bg-white"><strong>psu_kecamatan</strong>: Delineasi Batas Wilayah Kecamatan</div></div>
                        <div class="col"><div class="p-2 border rounded bg-white"><strong>psu_desa</strong>: Delineasi Batas Wilayah Desa</div></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
