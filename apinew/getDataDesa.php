<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$idKec = $_POST['id_kec'] ?? $_GET['id_kec'] ?? null;

try {
    if ($idKec !== null && $idKec !== '' && is_numeric($idKec)) {
        $stmt = $pdo->prepare("SELECT id_desa, nama_desa, kode_desa, id_kec FROM desa WHERE id_kec = :id_kec ORDER BY nama_desa ASC");
        $stmt->execute([':id_kec' => (int)$idKec]);
    } else {
        $stmt = $pdo->query("SELECT id_desa, nama_desa, kode_desa, id_kec FROM desa ORDER BY id_kec ASC, nama_desa ASC");
    }

    $list = $stmt->fetchAll();

    foreach ($list as &$item) {
        $item['id_desa'] = (int)$item['id_desa'];
        $item['id_kec'] = (int)$item['id_kec'];
    }

    sendJsonResponse('sukses', $list);
} catch (Exception $e) {
    sendJsonResponse('Gagal mengambil data desa: ' . $e->getMessage(), []);
}
