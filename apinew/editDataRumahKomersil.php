<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$id = $_POST['id'] ?? '';
if (!is_scalar($id) || !ctype_digit((string)$id) || (int)$id <= 0) {
    sendErrorResponse('ID data tidak valid', 422);
}

try {
    $pdo->beginTransaction();
    $existing = $pdo->prepare('SELECT id FROM rumah_komersil WHERE id = ? FOR UPDATE');
    $existing->execute([(int)$id]);
    if (!$existing->fetchColumn()) {
        sendErrorResponse('Data rumah tidak ditemukan', 404);
    }
    $fields = [
        'idRumah'       => $_POST['idRumah'] ?? '',
        'lokasi'        => $_POST['lokasi'] ?? '',
        'lat'           => $_POST['lat'] ?? '0',
        'longi'         => $_POST['longi'] ?? '0',
        'namaPerumahan' => $_POST['namaPerumahan'] ?? '',
        'namaDevelover' => $_POST['namaDevelover'] ?? '',
        'tahunBangun'   => $_POST['tahunBangun'] ?? '',
        'alamat'        => $_POST['alamat'] ?? '',
        'kecamatan'     => $_POST['kecamatan'] ?? '',
        'desa'          => $_POST['desa'] ?? '',
        'serahTerima'   => $_POST['serahTerima'] ?? '',
        'luasLahan'     => $_POST['luasLahan'] ?? '0',
        'jumlahKavling' => $_POST['jumlahKavling'] ?? '0',
        'jumlahJiwa'    => $_POST['jumlahJiwa'] ?? '0'
    ];

    $setSql = [];
    $params = [':id' => $id];

    foreach ($fields as $col => $val) {
        $setSql[] = "`$col` = :$col";
        $params[":$col"] = $val;
    }

    $sql = "UPDATE rumah_komersil SET " . implode(', ', $setSql) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $pdo->commit();
    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    mobileServerError($e);
}
