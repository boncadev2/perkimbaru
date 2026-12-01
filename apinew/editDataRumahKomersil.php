<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$id = $_POST['id'] ?? '';
if (empty($id)) {
    sendJsonResponse('ID data tidak valid', []);
}

try {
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

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal edit: ' . $e->getMessage(), []);
}
