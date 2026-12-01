<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$desaId = $_GET['desa_id'] ?? $_POST['desa_id'] ?? $_GET['kawasan_id'] ?? $_POST['kawasan_id'] ?? 0;

try {
    if (!empty($desaId) && is_numeric($desaId) && (int)$desaId > 0) {
        $stmt = $pdo->prepare("SELECT id, desa_id, jenis_sarana, nama_sarana, rt, rw,
                                      panjang_meter, lebar_meter, luas_m2, koordinat_polyline,
                                      kondisi_eksisting, tahun_bangun, sumber_dana, jumlah_dana,
                                      jenis_saluran, tipe_saluran, jenis_jalan, ketebalan, kondisi, keterangan, foto,
                                      validasi, user_id, created_at
                               FROM psu_sarana
                               WHERE desa_id = :did
                               ORDER BY id ASC");
        $stmt->execute([':did' => (int)$desaId]);
    } else {
        $stmt = $pdo->query("SELECT id, desa_id, jenis_sarana, nama_sarana, rt, rw,
                                    panjang_meter, lebar_meter, luas_m2, koordinat_polyline,
                                    kondisi_eksisting, tahun_bangun, sumber_dana, jumlah_dana,
                                    jenis_saluran, tipe_saluran, jenis_jalan, ketebalan, kondisi, keterangan, foto,
                                    validasi, user_id, created_at
                             FROM psu_sarana
                             ORDER BY desa_id ASC, id ASC");
    }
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
    sendPsuResponse('Gagal mengambil sarana: ' . $e->getMessage(), [], 1);
}
