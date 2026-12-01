<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$nik = $_POST['nik'] ?? $_POST['userid'] ?? $_GET['nik'] ?? '';

try {
    if (!empty($nik)) {
        $stmt = $pdo->prepare("SELECT id, nik, nama FROM rumah_umum WHERE nik LIKE :nik UNION SELECT id, nik, nama FROM rumah_tradisional WHERE nik LIKE :nik LIMIT 50");
        $stmt->execute([':nik' => "%$nik%"]);
    } else {
        $stmt = $pdo->query("SELECT id, nik, nama FROM rumah_umum LIMIT 50");
    }
    $list = $stmt->fetchAll();

    sendJsonResponse('sukses', $list);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
