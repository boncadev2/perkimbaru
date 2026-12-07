<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

$id = $_POST['id'] ?? '';
if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id <= 0) {
    sendErrorResponse('ID data tidak valid', 422);
}

try {
    $pdo->beginTransaction();
    $existing = $pdo->prepare('SELECT id FROM rumah_khusus WHERE id = ? FOR UPDATE');
    $existing->execute([(int)$id]);
    if (!$existing->fetchColumn()) {
        sendErrorResponse('Data rumah tidak ditemukan', 404);
    }
    $p1 = handleUploadPhoto('photo1', 'khusus1');
    $p2 = handleUploadPhoto('photo2', 'khusus2');
    $p3 = handleUploadPhoto('photo3', 'khusus3');
    $p4 = handleUploadPhoto('photo4', 'khusus4');

    $fields = [
        'kategori'      => $_POST['kategori'] ?? 'khusus',
        'lokasi'        => $_POST['lokasi'] ?? '',
        'lat'           => $_POST['lat'] ?? '0',
        'longi'         => $_POST['longi'] ?? '0',
        'nama'          => $_POST['nama'] ?? '',
        'nik'           => $_POST['nik'] ?? '',
        'alamat'        => $_POST['alamat'] ?? '',
        'rt'            => $_POST['rt'] ?? '',
        'rw'            => $_POST['rw'] ?? '',
        'desa'          => $_POST['desa'] ?? '',
        'kecamatan'     => $_POST['kecamatan'] ?? '',
        'tahunBangun'   => $_POST['tahunBangun'] ?? '',
        'sumberDana'    => $_POST['sumberDana'] ?? '',
        'program'       => $_POST['program'] ?? ''
    ];

    $setSql = [];
    $params = [':id' => $id];

    foreach ($fields as $col => $val) {
        $setSql[] = "`$col` = :$col";
        $params[":$col"] = $val;
    }

    if (!empty($p1)) { $setSql[] = "`photo1` = :p1"; $params[':p1'] = $p1; }
    if (!empty($p2)) { $setSql[] = "`photo2` = :p2"; $params[':p2'] = $p2; }
    if (!empty($p3)) { $setSql[] = "`photo3` = :p3"; $params[':p3'] = $p3; }
    if (!empty($p4)) { $setSql[] = "`photo4` = :p4"; $params[':p4'] = $p4; }

    $sql = "UPDATE rumah_khusus SET " . implode(', ', $setSql) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $pdo->commit();
    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    mobileServerError($e);
}
