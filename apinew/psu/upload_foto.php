<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';
require_once __DIR__ . '/../config/upload.php';

$prefix = 'sarana';
if (!empty($_POST['jenis'])) {
    $cleanJenis = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $_POST['jenis']));
    $prefix = 'sarana_' . $cleanJenis;
}

$uploaded = handleUploadPhoto('foto', $prefix, 'psu');
if (empty($uploaded)) {
    $uploaded = handleUploadPhoto('photo', $prefix, 'psu');
}
if (empty($uploaded)) {
    $uploaded = handleUploadPhoto('file', $prefix, 'psu');
}
if (empty($uploaded)) {
    $uploaded = handleUploadPhoto('image', $prefix, 'psu');
}

// Support upload Base64
if (empty($uploaded) && !empty($_POST['foto_base64'])) {
    $uploaded = handleUploadPhotoBase64($_POST['foto_base64'], $prefix, 'psu');
}
if (empty($uploaded) && !empty($_POST['image_base64'])) {
    $uploaded = handleUploadPhotoBase64($_POST['image_base64'], $prefix, 'psu');
}

if (!empty($uploaded)) {
    // Bangun URL absolut berdasarkan host request
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUrlImagePsu = $protocol . "://" . $host . "/apinew/images/psu/";

    sendPsuResponse('sukses', [
        'filename'      => $uploaded,
        'relative_path' => 'psu/' . $uploaded,
        'url'           => $baseUrlImagePsu . $uploaded
    ], 0);
} else {
    sendPsuResponse('Gagal mengunggah foto ke folder images/psu. Pastikan file valid (JPG, PNG, WEBP)', null, 1);
}
