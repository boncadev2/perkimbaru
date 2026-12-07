<?php
require_once __DIR__ . '/config/database.php';

$nik = $_POST['nik'] ?? $_POST['userid'] ?? $_GET['nik'] ?? '';
if (!is_string($nik) || !preg_match('/^\d{16}$/D', $nik)) {
    sendErrorResponse('NIK harus terdiri dari 16 digit', 422);
}

$allowedForDisaster = mobileHasAccess($mobileUser, [27], 'create');
$tables = mobileHousingTables($mobileUser);
$sources = [];
foreach (['umum' => ['rumah_umum', 'rumah'], 'tradisional' => ['rumah_tradisional', 'tradisional']] as $kind => $pair) {
    if ($allowedForDisaster || isset($tables[$kind])) {
        $sources[] = [$pdo, $pair[0]];
        $sources[] = [$authPdo, $pair[1]];
    }
}
$rows = [];
foreach ($sources as [$database, $table]) {
    $stmt = $database->prepare("SELECT id, nik, nama FROM $table WHERE nik = ? ORDER BY id LIMIT 25");
    $stmt->execute([$nik]);
    foreach ($stmt->fetchAll() as $row) {
        $rows[strtolower(trim($row['nama']))] ??= $row;
    }
}
sendJsonResponse('sukses', array_values($rows));
