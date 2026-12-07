<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$id = $_POST['id'] ?? $_GET['id'] ?? 0;

if (empty($id) || !is_numeric($id)) {
    sendPsuResponse('ID tidak valid', null, 1);
}

try {
    $pdo->beginTransaction();
    mobileKawasanRecord($pdo, $mobileUser, (int)$id);
    $stmt = $pdo->prepare("DELETE FROM psu_kawasan WHERE id = :id");
    $stmt->execute([':id' => (int)$id]);

    $pdo->commit();
    sendPsuResponse('sukses', null, 0);
} catch (Exception $e) {
    mobileServerError($e);
}
