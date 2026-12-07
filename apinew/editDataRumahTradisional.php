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
    $existing = $pdo->prepare('SELECT id FROM rumah_tradisional WHERE id = ? FOR UPDATE');
    $existing->execute([(int)$id]);
    if (!$existing->fetchColumn()) {
        sendErrorResponse('Data rumah tidak ditemukan', 404);
    }
    $p1 = handleUploadPhoto('photo1', 'trad1');
    $p2 = handleUploadPhoto('photo2', 'trad2');
    $p3 = handleUploadPhoto('photo3', 'trad3');
    $p4 = handleUploadPhoto('photo4', 'trad4');

    $fields = [
        'kategori'          => $_POST['kategori'] ?? 'tradisional',
        'lokasi'            => $_POST['lokasi'] ?? '',
        'lat'               => $_POST['lat'] ?? '0',
        'longi'             => $_POST['longi'] ?? '0',
        'nama'              => $_POST['nama'] ?? '',
        'nik'               => $_POST['nik'] ?? '',
        'alamat'            => $_POST['alamat'] ?? '',
        'rt'                => $_POST['rt'] ?? '',
        'rw'                => $_POST['rw'] ?? '',
        'desa'              => $_POST['desa'] ?? '',
        'kecamatan'         => $_POST['kecamatan'] ?? '',
        'noCagar'           => $_POST['noCagar'] ?? '',
        'tahun'             => $_POST['tahun'] ?? '',
        'jenisRUmah'        => $_POST['jenisRUmah'] ?? '',
        'jenisKontruksi'    => $_POST['jenisKontruksi'] ?? '',
        'keaslian'          => $_POST['keaslian'] ?? '',
        'kondisiRumah'      => $_POST['kondisiRumah'] ?? '',
        'perkiraanLuas'     => $_POST['perkiraanLuas'] ?? '',
        'letakLahan'        => $_POST['letakLahan'] ?? '',
        'jumlahKK'          => $_POST['jumlahKK'] ?? '1',
        'jumlahJiwa'        => $_POST['jumlahJiwa'] ?? '1',
        'kepemilikan'       => $_POST['kepemilikan'] ?? '',
        'atap'              => $_POST['atap'] ?? '',
        'lantai'            => $_POST['lantai'] ?? '',
        'dinding'           => $_POST['dinding'] ?? '',
        'nilaiAladin'       => $_POST['nilaiAladin'] ?? '0',
        'luasBangunan'      => $_POST['luasBangunan'] ?? '0',
        'sinitasi'          => $_POST['sinitasi'] ?? '',
        'airMinum'          => $_POST['airMinum'] ?? '',
        'status'            => $_POST['status'] ?? '1',
        'nilai_atap'        => $_POST['nilai_atap'] ?? '0',
        'nilai_lantai'      => $_POST['nilai_lantai'] ?? '0',
        'nilai_dinding'     => $_POST['nilai_dinding'] ?? '0',
        'kondisi_atap'      => $_POST['kondisi_atap'] ?? '',
        'kondisi_lantai'    => $_POST['kondisi_lantai'] ?? '',
        'kondisi_dinding'   => $_POST['kondisi_dinding'] ?? '',
        'pondasi'           => $_POST['pondasi'] ?? '',
        'tiang'             => $_POST['tiang'] ?? '',
        'balok'             => $_POST['balok'] ?? '',
        'nilai_pondasi'     => $_POST['nilai_pondasi'] ?? '0',
        'nilai_tiang'       => $_POST['nilai_tiang'] ?? '0',
        'nilai_balok'       => $_POST['nilai_balok'] ?? '0',
        'nilai_letak_lahan' => $_POST['nilai_letak_lahan'] ?? '0',
        'no_kk'             => $_POST['no_kk'] ?? '',
        'catatan'           => $_POST['catatan'] ?? '',
        'dtks'              => $_POST['dtks'] ?? ''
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

    $sql = "UPDATE rumah_tradisional SET " . implode(', ', $setSql) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $pdo->commit();
    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    mobileServerError($e);
}
