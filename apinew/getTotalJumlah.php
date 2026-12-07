<?php
require_once __DIR__ . '/config/database.php';

$total = 0;
foreach (mobileHousingTables($mobileUser) as $table) {
    $total += (int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
}
sendJsonResponse('sukses', [['nama' => 'Total Keseluruhan', 'jumlah' => (string)$total]]);
