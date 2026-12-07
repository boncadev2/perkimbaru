<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $stmt = $pdo->query("SELECT k.id, k.id_kec, k.nama_kecamatan, k.polygon_coordinates, k.luas_m2, k.deskripsi, k.created_at,
                                    (SELECT COUNT(*) FROM psu_desa d WHERE d.id_kec = k.id_kec) AS total_desa,
                                    (SELECT COUNT(*) FROM psu_sarana s INNER JOIN psu_desa d ON (s.desa_id = d.id_desa) WHERE d.id_kec = k.id_kec) AS total_sarana
                             FROM psu_kecamatan k
                             ORDER BY k.id_kec ASC");
        $list = $stmt->fetchAll();

        foreach ($list as &$item) {
            $item['id']           = (int)$item['id'];
            $item['id_kec']       = (int)$item['id_kec'];
            $item['luas_m2']      = (float)$item['luas_m2'];
            $item['total_desa']   = (int)($item['total_desa'] ?? 0);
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
        $idKec = isset($input['id_kec']) ? (int)$input['id_kec'] : 0;
        if ($idKec <= 0) {
            sendPsuResponse('id_kec tidak valid untuk dihapus', null, 1);
        }
        try {
            // Cek apakah kecamatan masih memiliki data desa terkait
            $checkDesa = $pdo->prepare("SELECT COUNT(*) FROM psu_desa WHERE id_kec = :id_kec");
            $checkDesa->execute([':id_kec' => $idKec]);
            $countDesa = (int)$checkDesa->fetchColumn();
            if ($countDesa > 0) {
                sendPsuResponse("Wilayah kecamatan tidak dapat dihapus karena masih memiliki {$countDesa} data desa terkait. Hapus seluruh data desa terlebih dahulu.", null, 1);
            }

            $stmt = $pdo->prepare("DELETE FROM psu_kecamatan WHERE id_kec = :id_kec");
            $stmt->execute([':id_kec' => $idKec]);
            sendPsuResponse('sukses', null, 0);
        } catch (Exception $e) {
            mobileServerError($e);
        }
    }

    $idKec         = isset($input['id_kec']) ? (int)$input['id_kec'] : 0;
    $namaKecamatan = trim($input['nama_kecamatan'] ?? '');
    $polygon       = $input['polygon_coordinates'] ?? '';
    $luasM2        = isset($input['luas_m2']) ? (float)$input['luas_m2'] : 0.0;
    $deskripsi     = $input['deskripsi'] ?? '';

    if ($idKec <= 0 || empty($namaKecamatan)) {
        sendPsuResponse('id_kec dan nama_kecamatan wajib diisi', null, 1);
    }

    try {
        $pdo->beginTransaction();
        $existing = $pdo->prepare('SELECT id FROM psu_kecamatan WHERE id_kec = ? FOR UPDATE');
        $existing->execute([$idKec]);
        requireMobileAccess($mobileUser, [44], $existing->fetchColumn() ? 'update' : 'create');
        $stmt = $pdo->prepare("INSERT INTO psu_kecamatan (id_kec, nama_kecamatan, polygon_coordinates, luas_m2, deskripsi)
            VALUES (:id_kec, :nama, :polygon, :luas, :deskripsi)
            ON DUPLICATE KEY UPDATE
            nama_kecamatan = VALUES(nama_kecamatan),
            polygon_coordinates = VALUES(polygon_coordinates),
            luas_m2 = VALUES(luas_m2),
            deskripsi = VALUES(deskripsi)");

        $stmt->execute([
            ':id_kec'    => $idKec,
            ':nama'      => $namaKecamatan,
            ':polygon'   => $polygon,
            ':luas'      => $luasM2,
            ':deskripsi' => $deskripsi
        ]);

        $fetchStmt = $pdo->prepare("SELECT * FROM psu_kecamatan WHERE id_kec = :id_kec LIMIT 1");
        $fetchStmt->execute([':id_kec' => $idKec]);
        $row = $fetchStmt->fetch();

        if ($row) {
            $row['id']      = (int)$row['id'];
            $row['id_kec']  = (int)$row['id_kec'];
            $row['luas_m2'] = (float)$row['luas_m2'];
        }

        $pdo->commit();
        sendPsuResponse('sukses', $row, 0);
    } catch (Exception $e) {
        mobileServerError($e);
    }
}
