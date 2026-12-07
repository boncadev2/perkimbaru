<?php
require_once __DIR__ . '/config/database.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if (!is_string($username) || !is_string($password) || trim($username) === '' || strlen($password) < 8 || strlen($password) > 72) {
    sendErrorResponse('Username dan password minimal delapan karakter wajib diisi', 422);
}

try {
    $pdo->beginTransaction();
    $check = $pdo->prepare('SELECT user_id FROM user WHERE username = ? FOR UPDATE');
    $check->execute([trim($username)]);
    if ($check->fetch()) {
        sendErrorResponse('Username sudah terdaftar', 409);
    }
    $stmt = $pdo->prepare('INSERT INTO user (username, password, is_active, reset_token) VALUES (?, ?, 1, ?)');
    $stmt->execute([trim($username), password_hash($password, PASSWORD_DEFAULT), '']);
    $pdo->commit();
    sendJsonResponse('success', [], ['status' => 200]);
} catch (Throwable $e) {
    mobileServerError($e);
}
