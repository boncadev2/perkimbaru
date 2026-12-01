<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    // RLH: Rumah Layak Huni (kondisiRumah LIKE 'Layak' atau status = '1')
    $count = $pdo->query("SELECT COUNT(*) FROM rumah_umum WHERE kondisiRumah LIKE '%Layak%' OR totalNilai >= 30")->fetchColumn();
    sendJsonResponse('sukses', [['nama' => 'Rumah Layak Huni (RLH)', 'jumlah' => (string)$count]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'RLH', 'jumlah' => '0']]);
}
