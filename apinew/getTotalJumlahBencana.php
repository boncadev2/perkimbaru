<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $count = $pdo->query("SELECT COUNT(*) FROM mobile_rumah_bencana")->fetchColumn();
    sendJsonResponse('sukses', [['nama' => 'Rumah Korban Bencana', 'jumlah' => (string)$count]]);
} catch (Exception $e) {
    mobileServerError($e);
}
