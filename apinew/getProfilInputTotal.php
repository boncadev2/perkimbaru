<?php
require_once __DIR__ . '/config/database.php';

$total = 0;
foreach (mobileHousingTables($mobileUser) as $table) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE userid = ?");
    $stmt->execute([$mobileUser['id']]);
    $total += (int)$stmt->fetchColumn();
}
sendJsonResponse('sukses', [['nama' => 'Total Input', 'jumlah' => (string)$total]]);
