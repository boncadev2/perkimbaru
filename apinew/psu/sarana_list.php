<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$desaId = $_GET['desa_id'] ?? $_POST['desa_id'] ?? $_GET['kawasan_id'] ?? $_POST['kawasan_id'] ?? 0;

try {
    $kinds = [];
    foreach ([45 => 'JALAN', 46 => 'DRAINASE'] as $menu => $kind) {
        if (mobileHasAccess($mobileUser, [$menu], 'view')) {
            $kinds[] = $kind;
        }
    }
    $placeholders = implode(', ', array_fill(0, count($kinds), '?'));
    $where = " WHERE jenis_sarana IN ($placeholders)";
    if ((int)$desaId > 0) {
        $where .= ' AND desa_id = ?';
        $kinds[] = (int)$desaId;
    }
    $stmt = $pdo->prepare('SELECT * FROM psu_sarana' . $where . ' ORDER BY desa_id, id');
    $stmt->execute($kinds);
    $list = $stmt->fetchAll();

    foreach ($list as &$item) {
        $item['id']            = (int)$item['id'];
        $item['desa_id']       = (int)$item['desa_id'];
        $item['panjang_meter'] = (float)$item['panjang_meter'];
        $item['lebar_meter']   = (float)$item['lebar_meter'];
        $item['luas_m2']       = (float)$item['luas_m2'];
        $item['validasi']      = isset($item['validasi']) ? (int)$item['validasi'] : 0;
        $item['user_id']       = isset($item['user_id']) ? (string)$item['user_id'] : '';
        if ($item['foto'] === null) $item['foto'] = '';
        if ($item['keterangan'] === null) $item['keterangan'] = '';
        if ($item['rt'] === null) $item['rt'] = '';
        if ($item['rw'] === null) $item['rw'] = '';
    }

    sendPsuResponse('sukses', $list, 0, count($list));
} catch (Exception $e) {
    mobileServerError($e);
}
