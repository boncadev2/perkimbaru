<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/upload.php';

$photo = handleUploadPhoto('foto', 'profil') ?: handleUploadPhotoBase64($_POST['foto'] ?? '', 'profil');
if ($photo === '') {
    sendErrorResponse('Foto profil wajib diisi', 422);
}
$stmt = $pdo->prepare('UPDATE user SET foto = ? WHERE user_id = ?');
$stmt->execute(['/apigis/images/' . $photo, $mobileUser['id']]);
sendJsonResponse('sukses', []);
