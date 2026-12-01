<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $count = $pdo->query("SELECT COUNT(*) FROM rumah_umum")->fetchColumn();
    sendJsonResponse('sukses', [['nama' => 'Rumah Umum', 'jumlah' => (string)$count]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Rumah Umum', 'jumlah' => '0']]);
}
