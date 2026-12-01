<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    // RTLH: Rumah Tidak Layak Huni
    $count = $pdo->query("SELECT COUNT(*) FROM rumah_umum WHERE kondisiRumah LIKE '%Tidak Layak%' OR (totalNilai < 30 AND totalNilai > 0)")->fetchColumn();
    sendJsonResponse('sukses', [['nama' => 'Rumah Tidak Layak Huni (RTLH)', 'jumlah' => (string)$count]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'RTLH', 'jumlah' => '0']]);
}
