<?php
require_once __DIR__ . '/config/database.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($username) || !is_string($password) || trim($username) === '' || $password === '') {
    sendErrorResponse('Username dan password wajib diisi', 422);
}

try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $attempts = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_address = ?
        AND attempt_time >= NOW() - INTERVAL 10 MINUTE');
    $attempts->execute([$ip]);
    if ((int)$attempts->fetchColumn() >= 5) {
        sendErrorResponse('Terlalu banyak percobaan login. Coba lagi dalam 10 menit.', 429, []);
    }
    $stmt = $pdo->prepare('SELECT user_id, username, nama, password FROM user WHERE username = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([trim($username)]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        $attempt = $pdo->prepare('INSERT INTO login_attempts (ip_address, user_agent) VALUES (?, ?)');
        $attempt->execute([$ip, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)]);
        sendErrorResponse('Username atau password salah', 401, []);
    }
    $clear = $pdo->prepare('DELETE FROM login_attempts WHERE ip_address = ?');
    $clear->execute([$ip]);
    $roles = $pdo->prepare('SELECT DISTINCT r.id FROM user_roles ur JOIN roles r ON r.id = ur.role_id
        WHERE ur.user_id = ? ORDER BY r.id');
    $roles->execute([$user['user_id']]);
    $roleIds = array_map('intval', $roles->fetchAll(PDO::FETCH_COLUMN));
    sendJsonResponse('sukses', [[
        'username' => $user['username'],
        'nama' => $user['nama'],
        'user_id' => (string)$user['user_id'],
        'role' => (string)($roleIds[0] ?? ''),
        'role_ids' => $roleIds,
        'access_token' => issueMobileToken($user),
        'token_type' => 'Bearer',
        'expires_in' => 3600,
    ]]);
} catch (Throwable $e) {
    mobileServerError($e);
}
