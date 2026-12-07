<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $mobileUser['id'];

try {
    if (!empty($userid)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM rumah_umum WHERE userid = :u AND status = '1'");
        $stmt->execute([':u' => $userid]);
    } else {
        $stmt = $pdo->query("SELECT COUNT(*) FROM rumah_umum WHERE status = '1'");
    }
    $total = $stmt->fetchColumn();

    sendJsonResponse('sukses', [['nama' => 'Data Valid', 'jumlah' => (string)($total ?? 0)]]);
} catch (Exception $e) {
    mobileServerError($e);
}
