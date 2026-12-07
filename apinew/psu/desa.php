<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $idKec = $_GET['id_kec'] ?? $_POST['id_kec'] ?? null;

    try {
        if ($idKec !== null && $idKec !== '' && is_numeric($idKec)) {
            $stmt = $pdo->prepare("SELECT d.id, d.id_kec, d.nama_kecamatan, d.id_desa, d.nama_desa, d.polygon_coordinates, d.luas_m2, d.deskripsi, d.created_at,
                                          (SELECT COUNT(*) FROM psu_sarana s WHERE s.desa_id = d.id_desa) AS total_sarana
                                   FROM psu_desa d
                                   WHERE d.id_kec = :id_kec
                                   ORDER BY d.id_desa ASC");
            $stmt->execute([':id_kec' => (int)$idKec]);
        } else {
            $stmt = $pdo->query("SELECT d.id, d.id_kec, d.nama_kecamatan, d.id_desa, d.nama_desa, d.polygon_coordinates, d.luas_m2, d.deskripsi, d.created_at,
                                        (SELECT COUNT(*) FROM psu_sarana s WHERE s.desa_id = d.id_desa) AS total_sarana
                                 FROM psu_desa d
                                 ORDER BY d.id_kec ASC, d.id_desa ASC");
        }
        $list = $stmt->fetchAll();

        foreach ($list as &$item) {
            $item['id']           = (int)$item['id'];
            $item['id_kec']       = (int)$item['id_kec'];
            $item['id_desa']      = (int)$item['id_desa'];
            $item['luas_m2']      = (float)$item['luas_m2'];
            $item['total_sarana'] = (int)($item['total_sarana'] ?? 0);
            if ($item['polygon_coordinates'] === null) $item['polygon_coordinates'] = '';
            if ($item['deskripsi'] === null) $item['deskripsi'] = '';
        }

        sendPsuResponse('sukses', $list, 0, count($list));
    } catch (Exception $e) {
        mobileServerError($e);
    }
} else if ($method === 'POST') {
    $input = $_POST;
    if (empty($input)) {
        $raw = file_get_contents('php://input');
        if (!empty($raw)) {
            $json = json_decode($raw, true);
            if (is_array($json)) $input = $json;
        }
    }

    $action = $input['action'] ?? $_GET['action'] ?? '';
    if ($action === 'delete') {
        requireMobileAccess($mobileUser, [44], 'update');
        $idDesa = isset($input['id_desa']) ? (int)$input['id_desa'] : 0;
        if ($idDesa <= 0) {
            sendPsuResponse('id_desa tidak valid untuk dihapus', null, 1);
        }
        try {
            // Cek apakah desa masih memiliki data sarana PSU terkait
            $checkSarana = $pdo->prepare("SELECT COUNT(*) FROM psu_sarana 
                WHERE desa_id = :id_desa 
                   OR desa_id = (SELECT id FROM psu_desa WHERE id_desa = :id_desa2 LIMIT 1)");
            $checkSarana->execute([':id_desa' => $idDesa, ':id_desa2' => $idDesa]);
            $countSarana = (int)$checkSarana->fetchColumn();
            if ($countSarana > 0) {
                sendPsuResponse("Desa tidak dapat dihapus karena masih memiliki {$countSarana} data sarana PSU terkait. Hapus seluruh data sarana PSU terlebih dahulu.", null, 1);
            }

            $stmt = $pdo->prepare("DELETE FROM psu_desa WHERE id_desa = :id_desa");
            $stmt->execute([':id_desa' => $idDesa]);
            sendPsuResponse('sukses', null, 0);
        } catch (Exception $e) {
            mobileServerError($e);
        }
    }

    $idKec         = isset($input['id_kec']) ? (int)$input['id_kec'] : 0;
    $namaKecamatan = trim($input['nama_kecamatan'] ?? '');
    $idDesa        = isset($input['id_desa']) ? (int)$input['id_desa'] : 0;
    $namaDesa      = trim($input['nama_desa'] ?? '');
    $polygon       = $input['polygon_coordinates'] ?? '';
    $luasM2        = isset($input['luas_m2']) ? (float)$input['luas_m2'] : 0.0;
    $deskripsi     = $input['deskripsi'] ?? '';

    if ($idDesa <= 0 || empty($namaDesa)) {
        sendPsuResponse('id_desa dan nama_desa wajib diisi', null, 1);
    }

    try {
        $pdo->beginTransaction();
        $existing = $pdo->prepare('SELECT id FROM psu_desa WHERE id_desa = ? FOR UPDATE');
        $existing->execute([$idDesa]);
        requireMobileAccess($mobileUser, [44], $existing->fetchColumn() ? 'update' : 'create');
        $stmt = $pdo->prepare("INSERT INTO psu_desa (id_kec, nama_kecamatan, id_desa, nama_desa, polygon_coordinates, luas_m2, deskripsi)
            VALUES (:id_kec, :nama_kec, :id_desa, :nama_desa, :polygon, :luas, :deskripsi)
            ON DUPLICATE KEY UPDATE
            id_kec = VALUES(id_kec),
            nama_kecamatan = VALUES(nama_kecamatan),
            nama_desa = VALUES(nama_desa),
            polygon_coordinates = VALUES(polygon_coordinates),
            luas_m2 = VALUES(luas_m2),
            deskripsi = VALUES(deskripsi)");

        $stmt->execute([
            ':id_kec'    => $idKec,
            ':nama_kec'  => $namaKecamatan,
            ':id_desa'   => $idDesa,
            ':nama_desa' => $namaDesa,
            ':polygon'   => $polygon,
            ':luas'      => $luasM2,
            ':deskripsi' => $deskripsi
        ]);

        $fetchStmt = $pdo->prepare("SELECT * FROM psu_desa WHERE id_desa = :id_desa LIMIT 1");
        $fetchStmt->execute([':id_desa' => $idDesa]);
        $row = $fetchStmt->fetch();

        if ($row) {
            $row['id']      = (int)$row['id'];
            $row['id_kec']  = (int)$row['id_kec'];
            $row['id_desa'] = (int)$row['id_desa'];
            $row['luas_m2'] = (float)$row['luas_m2'];
        }

        $pdo->commit();
        sendPsuResponse('sukses', $row, 0);
    } catch (Exception $e) {
        mobileServerError($e);
    }
}
