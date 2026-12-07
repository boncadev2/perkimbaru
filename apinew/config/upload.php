<?php

function mobilePhotoDirectory(string $scope): string
{
    if ($scope === 'psu') {
        return dirname(__DIR__) . '/images/psu/';
    }
    if ($scope !== '') {
        throw new InvalidArgumentException('Direktori foto tidak valid');
    }
    return dirname(__DIR__, 2) . '/apigis/images/';
}

function saveMobilePhoto(string $bytes, string $prefix, string $scope): string
{
    if ($bytes === '' || strlen($bytes) > 5 * 1024 * 1024) {
        sendErrorResponse('Ukuran foto maksimal 5 MB', 422);
    }
    $image = @getimagesizefromstring($bytes);
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $extension = $extensions[$image[2] ?? 0] ?? null;
    if (!$extension || $image[0] < 1 || $image[1] < 1 || $image[0] * $image[1] > 40000000) {
        sendErrorResponse('Gunakan foto JPEG, PNG, atau WebP yang valid', 422);
    }
    $decodedImage = @imagecreatefromstring($bytes);
    if ($decodedImage === false) {
        sendErrorResponse('Foto tidak dapat dibaca', 422);
    }
    unset($decodedImage);
    $directory = mobilePhotoDirectory($scope);
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', $prefix) . '_' . bin2hex(random_bytes(16)) . '.' . $extension;
    $file = $directory . $name;
    if (@file_put_contents($file, $bytes, LOCK_EX) !== strlen($bytes)) {
        if (is_file($file)) {
            unlink($file);
        }
        throw new RuntimeException('Gagal menulis direktori foto');
    }
    register_shutdown_function(static function () use ($file): void {
        if (http_response_code() >= 400 && is_file($file)) {
            unlink($file);
        }
    });
    return $name;
}

function saveMobileMultipartPhoto(array $file, string $prefix, string $scope): string
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size'] > 5 * 1024 * 1024) {
        sendErrorResponse('Unggah foto gagal atau ukuran melebihi 5 MB', 422);
    }
    return saveMobilePhoto((string)file_get_contents($file['tmp_name']), $prefix, $scope);
}

function handleUploadPhoto($fieldName, $prefix = 'img', $subDir = ''): string
{
    if (!isset($_FILES[$fieldName])) {
        return '';
    }
    return saveMobileMultipartPhoto($_FILES[$fieldName], $prefix, $subDir);
}

function handleUploadPhotos($fieldName, $prefix = 'img', $subDir = ''): array
{
    $file = $_FILES[$fieldName] ?? null;
    if (!$file) {
        return [];
    }
    if (!is_array($file['error'])) {
        return array_values(array_filter([saveMobileMultipartPhoto($file, $prefix, $subDir)]));
    }
    if (count($file['error']) > 4) {
        sendErrorResponse('Maksimal empat foto per unggahan', 422);
    }
    $photos = [];
    foreach ($file['error'] as $index => $error) {
        $photo = saveMobileMultipartPhoto(['error' => $error, 'tmp_name' => $file['tmp_name'][$index],
            'size' => $file['size'][$index]], $prefix, $subDir);
        if ($photo !== '') {
            $photos[] = $photo;
        }
    }
    return $photos;
}

function handleUploadPhotoBase64($base64Data, $prefix = 'img', $subDir = ''): string
{
    if ($base64Data === '') {
        return '';
    }
    if (!is_string($base64Data) || strlen($base64Data) > 6990600) {
        sendErrorResponse('Ukuran atau format foto tidak valid', 422);
    }
    $encoded = preg_replace('~^data:image/(?:jpeg|png|webp);base64,~i', '', $base64Data);
    $bytes = base64_decode($encoded, true);
    if ($bytes === false) {
        sendErrorResponse('Format foto tidak valid', 422);
    }
    return saveMobilePhoto($bytes, $prefix, $subDir);
}

function mobilePsuPhotoName($name): string
{
    if ($name === null || $name === '') {
        return '';
    }
    $path = is_string($name) ? parse_url($name, PHP_URL_PATH) : null;
    if (!is_string($path) || !preg_match('~^(?:(?:/apinew/images/)?psu/)?([a-zA-Z0-9_-]+\.(?:jpe?g|png|webp))$~Di', $path, $match)
        || !is_file(mobilePhotoDirectory('psu') . $match[1])) {
        sendErrorResponse('Foto PSU tidak ditemukan', 422);
    }
    $name = $match[1];
    return $name;
}

function mobilePsuPhotoList($value): string
{
    if (is_string($value) && ($value[0] ?? '') === '[') {
        $value = json_decode($value, true, 8);
        if (!is_array($value)) {
            sendErrorResponse('Daftar foto tidak valid', 422);
        }
    }
    if (!is_array($value)) {
        return mobilePsuPhotoName($value);
    }
    if (count($value) > 20) {
        sendErrorResponse('Jumlah foto tidak valid', 422);
    }
    return json_encode(array_map('mobilePsuPhotoName', $value), JSON_THROW_ON_ERROR);
}
