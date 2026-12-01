<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $stmt = $pdo->query("SELECT id_kec, nama_kecamatan, kode_kecamatan FROM kecamatan ORDER BY id_kec ASC");
    $list = $stmt->fetchAll();

    // Pastikan id_kec bertipe int sesuai ModelKec Android
    foreach ($list as &$item) {
        $item['id_kec'] = (int)$item['id_kec'];
    }

    sendJsonResponse('sukses', $list);
} catch (Exception $e) {
    sendJsonResponse('Gagal mengambil data kecamatan: ' . $e->getMessage(), []);
}
