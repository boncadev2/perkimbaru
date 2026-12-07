<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$id = $_POST['id'] ?? $_GET['id'] ?? 0;
$validasi = isset($_POST['validasi']) ? (int)$_POST['validasi'] : (isset($_GET['validasi']) ? (int)$_GET['validasi'] : 1);

if (empty($id) || !is_numeric($id)) {
    sendPsuResponse('ID sarana tidak valid', null, 1);
}

if (!$mobileUser['admin'] && !$mobileUser['verifier']) {
    sendErrorResponse('Validasi memerlukan akses Administrator atau Verifikator', 403);
}

try {
    $pdo->beginTransaction();
    $record = mobileSaranaRecord($pdo, (int)$id);
    requireMobileAccess($mobileUser, [mobileSaranaMenu($record['jenis_sarana'])], 'update');
    $stmt = $pdo->prepare("UPDATE psu_sarana SET validasi = :val WHERE id = :id");
    $stmt->execute([
        ':val' => ($validasi === 1 ? 1 : 0),
        ':id'  => (int)$id
    ]);

    $pdo->commit();
    sendPsuResponse('sukses', [
        'id'       => (int)$id,
        'validasi' => ($validasi === 1 ? 1 : 0)
    ], 0);
} catch (Exception $e) {
    mobileServerError($e);
}
