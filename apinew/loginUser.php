<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($username) || empty($password)) {
    sendJsonResponse('Username dan password wajib diisi', []);
}

try {
    // Cari tabel user atau users
    $table = 'user';
    try {
        $check = $pdo->query("SHOW TABLES LIKE 'user'")->fetch();
        if (!$check) {
            $table = 'users';
        }
    } catch (Exception $e) {
        $table = 'user';
    }

    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user) {
        $passwordValid = false;

        // Mendukung verifikasi modern password_hash / bcrypt
        if (password_verify($password, $user['password'])) {
            $passwordValid = true;
        } 
        // Fallback backward-compatibility untuk MD5 legacy
        else if (md5($password) === $user['password']) {
            $passwordValid = true;
        } 
        // Fallback plaintext jika database diisi manual tanpa hash
        else if ($password === $user['password']) {
            $passwordValid = true;
        }

        if ($passwordValid) {
            $userId = (string)($user['user_id'] ?? $user['id'] ?? '');
            $userData = [
                'username' => (string)($user['username'] ?? ''),
                'role'     => (string)($user['role'] ?? '1'),
                'user_id'  => $userId,
                'nama'     => (string)($user['nama'] ?? $user['username'] ?? '')
            ];

            sendJsonResponse('sukses', [$userData]);
        }
    }

    sendJsonResponse('Username atau password salah', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal login: ' . $e->getMessage(), []);
}
