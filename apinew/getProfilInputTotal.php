<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $_POST['userid'] ?? $_GET['userid'] ?? '';

try {
    if (!empty($userid) && $userid !== 'admin') {
        $stmt = $pdo->prepare("SELECT 
            (SELECT COUNT(*) FROM rumah_umum WHERE userid = :u1) +
            (SELECT COUNT(*) FROM rumah_tradisional WHERE userid = :u2) +
            (SELECT COUNT(*) FROM rumah_susun WHERE userid = :u3) +
            (SELECT COUNT(*) FROM rumah_khusus WHERE userid = :u4) +
            (SELECT COUNT(*) FROM rumah_komersil WHERE userid = :u5) +
            (SELECT COUNT(*) FROM rumah_bencana WHERE userid = :u6) as total");
        $stmt->execute([
            ':u1' => $userid, ':u2' => $userid, ':u3' => $userid,
            ':u4' => $userid, ':u5' => $userid, ':u6' => $userid
        ]);
        $total = $stmt->fetchColumn();
    } else {
        $stmt = $pdo->query("SELECT 
            (SELECT COUNT(*) FROM rumah_umum) +
            (SELECT COUNT(*) FROM rumah_tradisional) +
            (SELECT COUNT(*) FROM rumah_susun) +
            (SELECT COUNT(*) FROM rumah_khusus) +
            (SELECT COUNT(*) FROM rumah_komersil) +
            (SELECT COUNT(*) FROM rumah_bencana) as total");
        $total = $stmt->fetchColumn();
    }

    sendJsonResponse('sukses', [['nama' => 'Total Input', 'jumlah' => (string)($total ?? 0)]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Total Input', 'jumlah' => '0']]);
}
