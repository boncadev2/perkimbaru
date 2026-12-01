<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $count = $pdo->query("SELECT COUNT(*) FROM rumah_khusus")->fetchColumn();
    sendJsonResponse('sukses', [['nama' => 'Rumah Khusus', 'jumlah' => (string)$count]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Rumah Khusus', 'jumlah' => '0']]);
}
