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
    $existing = $pdo->prepare('SELECT id FROM rumah_susun WHERE id = ? FOR UPDATE');
    $existing->execute([(int)$id]);
    if (!$existing->fetchColumn()) {
        sendErrorResponse('Data rumah tidak ditemukan', 404);
    }
    $p1 = handleUploadPhoto('photo1', 'susun1');
    $p2 = handleUploadPhoto('photo2', 'susun2');
    $p3 = handleUploadPhoto('photo3', 'susun3');
    $p4 = handleUploadPhoto('photo4', 'susun4');

    $fields = [
        'kategori'          => $_POST['kategori'] ?? 'susun',
        'lokasi'            => $_POST['lokasi'] ?? '',
        'lat'               => $_POST['lat'] ?? '0',
        'longi'             => $_POST['longi'] ?? '0',
        'namaLembaga'       => $_POST['namaLembaga'] ?? '',
        'alamat'            => $_POST['alamat'] ?? '',
        'rt'                => $_POST['rt'] ?? '',
        'rw'                => $_POST['rw'] ?? '',
        'desa'              => $_POST['desa'] ?? '',
        'kecamatan'         => $_POST['kecamatan'] ?? '',
        'imb'               => $_POST['imb'] ?? '',
        'slf'               => $_POST['slf'] ?? '',
        'tahunBangun'       => $_POST['tahunBangun'] ?? '',
        'biayaPembangunan'  => $_POST['biayaPembangunan'] ?? '',
        'serahTerima'       => $_POST['serahTerima'] ?? '',
        'sumberDana'        => $_POST['sumberDana'] ?? '',
        'program'           => $_POST['program'] ?? '',
        'jumlahLantai'      => $_POST['jumlahLantai'] ?? '1',
        'luas'              => $_POST['luas'] ?? '0',
        'jumlahKamar'       => $_POST['jumlahKamar'] ?? '0',
        'kapasitas'         => $_POST['kapasitas'] ?? '0',
        'jenis'             => $_POST['jenis'] ?? '',
        'pengguna'          => $_POST['pengguna'] ?? ''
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

    $sql = "UPDATE rumah_susun SET " . implode(', ', $setSql) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $pdo->commit();
    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    mobileServerError($e);
}
