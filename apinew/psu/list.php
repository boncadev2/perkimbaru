<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$userId  = $_GET['user_id'] ?? $_POST['user_id'] ?? null;
$idKec   = $_GET['id_kec'] ?? $_POST['id_kec'] ?? null;
$idDesa  = $_GET['id_desa'] ?? $_POST['id_desa'] ?? null;
$search  = trim($_GET['search'] ?? $_POST['search'] ?? '');

try {
    $where = ["1=1"];
    $params = [];

    if ($idKec !== null && $idKec !== '' && is_numeric($idKec)) {
        $where[] = "id_kec = :id_kec";
        $params[':id_kec'] = (int)$idKec;
    }

    if ($idDesa !== null && $idDesa !== '' && is_numeric($idDesa)) {
        $where[] = "id_desa = :id_desa";
        $params[':id_desa'] = (int)$idDesa;
    }

    if (!empty($search)) {
        $where[] = "(nama_kawasan LIKE :kw OR pengembang LIKE :kw2 OR nama_kecamatan LIKE :kw3 OR nama_desa LIKE :kw4)";
        $params[':kw']  = "%$search%";
        $params[':kw2'] = "%$search%";
        $params[':kw3'] = "%$search%";
        $params[':kw4'] = "%$search%";
    }

    $sql = "SELECT id, user_id, nama_kawasan, id_kec, nama_kecamatan, id_desa, nama_desa,
                   latitude, longitude, polygon_coordinates, luas_kawasan, jumlah_unit,
                   pengembang, deskripsi, foto, status, created_at
            FROM psu_kawasan
            WHERE " . implode(' AND ', $where) . "
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $list = $stmt->fetchAll();

    // Type casting agar cocok dengan model Java Retrofit (Gson)
    foreach ($list as &$item) {
        $item['id']          = (int)$item['id'];
        $item['id_kec']      = (int)$item['id_kec'];
        $item['id_desa']     = (int)$item['id_desa'];
        $item['latitude']    = (float)$item['latitude'];
        $item['longitude']   = (float)$item['longitude'];
        $item['luas_kawasan']= (float)$item['luas_kawasan'];
        $item['jumlah_unit'] = (int)$item['jumlah_unit'];
        if ($item['foto'] === null) $item['foto'] = '';
        if ($item['polygon_coordinates'] === null) $item['polygon_coordinates'] = '';
        if ($item['deskripsi'] === null) $item['deskripsi'] = '';
    }

    sendPsuResponse('sukses', $list, 0, count($list));
} catch (Exception $e) {
    sendPsuResponse('Gagal mengambil data PSU: ' . $e->getMessage(), [], 1, 0);
}
