<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $_POST['userid'] ?? '';
$foto = $_POST['foto'] ?? '';

try {
    $table = 'user';
    try {
        $check = $pdo->query("SHOW TABLES LIKE 'user'")->fetch();
        if (!$check) {
            $table = 'users';
        }
    } catch (Exception $e) {
        $table = 'user';
    }

    $col = 'user_id';
    try {
        $checkCol = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE 'user_id'")->fetch();
        if (!$checkCol) {
            $col = 'id';
        }
    } catch (Exception $e) {
        $col = 'user_id';
    }

    $stmt = $pdo->prepare("UPDATE {$table} SET foto = :foto WHERE {$col} = :u");
    $stmt->execute([':foto' => $foto, ':u' => $userid]);

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
