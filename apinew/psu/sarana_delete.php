<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$id = $_POST['id'] ?? $_GET['id'] ?? 0;
$requestUserId = trim($_POST['user_id'] ?? $_GET['user_id'] ?? '');

if (empty($id) || !is_numeric($id)) {
    sendPsuResponse('ID sarana tidak valid', null, 1);
}

try {
    // Cek apakah data sudah divalidasi (jika validasi = 1, tidak bisa dihapus)
    $checkStmt = $pdo->prepare("SELECT validasi, user_id FROM psu_sarana WHERE id = :id LIMIT 1");
    $checkStmt->execute([':id' => (int)$id]);
    $existing = $checkStmt->fetch();

    if (!$existing) {
        sendPsuResponse('Data sarana tidak ditemukan', null, 1);
    }

    // Cek apakah requestUserId adalah admin
    $isAdmin = false;
    if (!empty($requestUserId)) {
        $roleStmt = $pdo->prepare("SELECT role_id FROM user_roles WHERE user_id = :uid AND role_id = 1 LIMIT 1");
        $roleStmt->execute([':uid' => $requestUserId]);
        if ($roleStmt->fetch()) {
            $isAdmin = true;
        }
    }

    if ((int)($existing['validasi'] ?? 0) === 1) {
        if (!$isAdmin) {
            sendPsuResponse('Data sarana telah divalidasi. Hanya Administrator yang dapat menghapus data ini', null, 1);
        }
    } else {
        $existingUserId = trim($existing['user_id'] ?? '');
        if (!$isAdmin && !empty($existingUserId) && !empty($requestUserId) && $existingUserId !== $requestUserId) {
            sendPsuResponse('Data ini hanya dapat dihapus oleh user yang menginput atau Administrator', null, 1);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM psu_sarana WHERE id = :id");
    $stmt->execute([':id' => (int)$id]);

    sendPsuResponse('sukses', null, 0);
} catch (Exception $e) {
    sendPsuResponse('Gagal menghapus sarana: ' . $e->getMessage(), null, 1);
}
