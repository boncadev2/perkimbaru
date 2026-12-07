<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$id = $_GET['id'] ?? $_POST['id'] ?? 0;

if (empty($id) || !is_numeric($id)) {
    sendPsuResponse('ID tidak valid', null, 1);
}

try {
    $stmt = $pdo->prepare("SELECT * FROM psu_kawasan WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => (int)$id]);
    $kawasan = $stmt->fetch();

    if (!$kawasan) {
        sendPsuResponse('Data kawasan tidak ditemukan', null, 1);
    }

    $kawasan['id']          = (int)$kawasan['id'];
    $kawasan['id_kec']      = (int)$kawasan['id_kec'];
    $kawasan['id_desa']     = (int)$kawasan['id_desa'];
    $kawasan['latitude']    = (float)$kawasan['latitude'];
    $kawasan['longitude']   = (float)$kawasan['longitude'];
    $kawasan['luas_kawasan']= (float)$kawasan['luas_kawasan'];
    $kawasan['jumlah_unit'] = (int)$kawasan['jumlah_unit'];

    $saranaList = [];
    foreach ([45 => 'JALAN', 46 => 'DRAINASE'] as $menu => $kind) {
        if (mobileHasAccess($mobileUser, [$menu], 'view')) {
            $stmtSarana = $pdo->prepare('SELECT * FROM psu_sarana WHERE desa_id = ? AND jenis_sarana = ? ORDER BY id');
            $stmtSarana->execute([$kawasan['id_desa'], $kind]);
            $saranaList = array_merge($saranaList, $stmtSarana->fetchAll());
        }
    }

    foreach ($saranaList as &$s) {
        $s['id']            = (int)$s['id'];
        $s['kawasan_id']    = (int)$id;
        $s['panjang_meter'] = (float)$s['panjang_meter'];
        $s['lebar_meter']   = (float)$s['lebar_meter'];
        $s['luas_m2']       = (float)$s['luas_m2'];
    }

    $kawasan['sarana'] = $saranaList;

    sendPsuResponse('sukses', $kawasan, 0);
} catch (Exception $e) {
    mobileServerError($e);
}
