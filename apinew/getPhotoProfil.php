<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/upload.php';

$stmt = $pdo->prepare('SELECT foto FROM user WHERE user_id = ?');
$stmt->execute([$mobileUser['id']]);
$photo = $stmt->fetchColumn() ?: '';

// Older Android releases expect a data URL for their profile bitmap.
if (preg_match('~^/apigis/images/(profil_[a-f0-9]{32}\.(?:jpg|png|webp))$~D', $photo, $match)) {
    $path = mobilePhotoDirectory('') . $match[1];
    $bytes = is_file($path) ? file_get_contents($path) : false;
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $photo = $bytes === false ? '' : 'data:image/' . ($type === 'jpg' ? 'jpeg' : $type) . ';base64,' . base64_encode($bytes);
}
sendJsonResponse('sukses', [['nama' => 'Foto Profil', 'jumlah' => $photo]]);
