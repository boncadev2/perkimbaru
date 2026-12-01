<?php
/**
 * Helper Unggah File Foto ke folder /apinew/images/ atau subfolder (misal /apinew/images/psu/)
 */

function handleUploadPhotos($fieldName, $prefix = 'img', $subDir = '') {
    $uploaded = [];
    if (!isset($_FILES[$fieldName])) {
        return $uploaded;
    }

    $baseDir = __DIR__ . '/../images/';
    $uploadDir = $baseDir . (!empty($subDir) ? trim($subDir, '/') . '/' : '');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (is_array($_FILES[$fieldName]['name'])) {
        $total = count($_FILES[$fieldName]['name']);
        for ($i = 0; $i < $total; $i++) {
            if ($_FILES[$fieldName]['error'][$i] === UPLOAD_ERR_OK && $_FILES[$fieldName]['size'][$i] > 0) {
                $ext = strtolower(pathinfo($_FILES[$fieldName]['name'][$i], PATHINFO_EXTENSION));
                if (empty($ext) || !in_array($ext, $allowedExt)) $ext = 'jpg';
                $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '_' . $i . '.' . $ext;
                if (move_uploaded_file($_FILES[$fieldName]['tmp_name'][$i], $uploadDir . $fileName)) {
                    $uploaded[] = (!empty($subDir) ? trim($subDir, '/') . '/' : '') . $fileName;
                }
            }
        }
    } else if ($_FILES[$fieldName]['error'] === UPLOAD_ERR_OK && $_FILES[$fieldName]['size'] > 0) {
        $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
        if (empty($ext) || !in_array($ext, $allowedExt)) $ext = 'jpg';
        $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadDir . $fileName)) {
            $uploaded[] = (!empty($subDir) ? trim($subDir, '/') . '/' : '') . $fileName;
        }
    }

    return $uploaded;
}

function handleUploadPhoto($fieldName, $prefix = 'img', $subDir = '') {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $baseDir = __DIR__ . '/../images/';
    $uploadDir = $baseDir . (!empty($subDir) ? trim($subDir, '/') . '/' : '');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $tmpName = $_FILES[$fieldName]['tmp_name'];
    $originalName = $_FILES[$fieldName]['name'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (empty($ext)) {
        $ext = 'jpg';
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowedExt)) {
        return '';
    }

    $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $targetPath = $uploadDir . $fileName;

    if (move_uploaded_file($tmpName, $targetPath)) {
        return $fileName;
    }

    return '';
}

function handleUploadPhotoBase64($base64Data, $prefix = 'img', $subDir = '') {
    if (empty($base64Data)) {
        return '';
    }

    $baseDir = __DIR__ . '/../images/';
    $uploadDir = $baseDir . (!empty($subDir) ? trim($subDir, '/') . '/' : '');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Strip prefix data URL jika ada
    if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
        $ext = strtolower($matches[1]);
        $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
    } else {
        $ext = 'jpg';
    }

    $decoded = base64_decode($base64Data);
    if (!$decoded) {
        return '';
    }

    $fileName = $prefix . '_' . date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $targetPath = $uploadDir . $fileName;

    if (file_put_contents($targetPath, $decoded) !== false) {
        return $fileName;
    }

    return '';
}
