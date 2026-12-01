<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $_POST['userid'] ?? $_GET['userid'] ?? '';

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

    $stmt = $pdo->prepare("SELECT foto FROM {$table} WHERE {$col} = :u LIMIT 1");
    $stmt->execute([':u' => $userid]);
    $foto = $stmt->fetchColumn() ?: '';

    sendJsonResponse('sukses', [['nama' => 'Foto Profil', 'jumlah' => $foto]]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Foto Profil', 'jumlah' => '']]);
}
