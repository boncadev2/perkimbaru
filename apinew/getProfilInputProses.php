<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $_POST['userid'] ?? $_GET['userid'] ?? '';

try {
    if (!empty($userid) && $userid !== 'admin') {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM rumah_umum WHERE userid = :u AND (status = '0' OR status = '' OR status IS NULL)");
        $stmt->execute([':u' => $userid]);
    } else {
        $stmt = $pdo->query("SELECT COUNT(*) FROM rumah_umum WHERE status = '0' OR status = '' OR status IS NULL");
    }
    $total = $stmt->fetchColumn();

    sendJsonResponse('sukses', [['nama' => 'Data Proses', 'jumlah' => (string)($total ?? 0)]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Data Proses', 'jumlah' => '0']]);
}
