<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
set_exception_handler('mobileServerError');

$conn = new mysqli(
    getenv('PERKIM_DB_HOST') ?: 'localhost',
    getenv('PERKIM_DB_USER') ?: '',
    getenv('PERKIM_DB_PASSWORD') ?: '',
    getenv('PERKIM_DB_NAME') ?: '',
    (int)(getenv('PERKIM_DB_PORT') ?: 3306)
);
$conn->set_charset('utf8mb4');

function requireMobileDelineasiOwner(PDO $pdo, array $user, int $id): void
{
    $stmt = $pdo->prepare('SELECT user_id FROM delineasi WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        sendErrorResponse('Kegiatan delineasi tidak ditemukan', 404);
    }
    if (!$user['admin'] && (string)$row['user_id'] !== $user['id']) {
        sendErrorResponse('Kegiatan delineasi milik akun lain', 403);
    }
}
