<?php
require_once __DIR__ . '/config/database.php';

$kind = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$parent = (int)($_POST['lokasi'] ?? $_GET['lokasi'] ?? 0);
try {
    if ($kind === 2) {
        $stmt = $pdo->query('SELECT id_kec AS id, nama_kecamatan AS nama FROM kecamatan ORDER BY nama_kecamatan');
    } elseif ($kind === 3 && $parent > 0) {
        $stmt = $pdo->prepare('SELECT id_desa AS id, nama_desa AS nama FROM desa WHERE id_kec = ? ORDER BY nama_desa');
        $stmt->execute([$parent]);
    } else {
        sendErrorResponse('Jenis wilayah tidak tersedia', 422);
    }
    sendJsonResponse('sukses', $stmt->fetchAll());
} catch (Throwable $e) {
    mobileServerError($e);
}
