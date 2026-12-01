<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$id = $_POST['id'] ?? $_GET['id'] ?? 0;
$validasi = isset($_POST['validasi']) ? (int)$_POST['validasi'] : (isset($_GET['validasi']) ? (int)$_GET['validasi'] : 1);

if (empty($id) || !is_numeric($id)) {
    sendPsuResponse('ID sarana tidak valid', null, 1);
}

try {
    $stmt = $pdo->prepare("UPDATE psu_sarana SET validasi = :val WHERE id = :id");
    $stmt->execute([
        ':val' => ($validasi === 1 ? 1 : 0),
        ':id'  => (int)$id
    ]);

    $fetchStmt = $pdo->prepare("SELECT * FROM psu_sarana WHERE id = :id LIMIT 1");
    $fetchStmt->execute([':id' => (int)$id]);
    $updated = $fetchStmt->fetch();

    sendPsuResponse('sukses', [
        'id'       => (int)$id,
        'validasi' => ($validasi === 1 ? 1 : 0)
    ], 0);
} catch (Exception $e) {
    sendPsuResponse('Gagal memperbarui validasi: ' . $e->getMessage(), null, 1);
}
