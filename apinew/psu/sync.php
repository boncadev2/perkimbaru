<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/upload.php';

$raw = file_get_contents('php://input');
if (empty($raw)) {
    sendPsuResponse('Payload sync kosong', null, 1);
}

$data = json_decode($raw, true);
if (!is_array($data) || !isset($data['sarana']) || !is_array($data['sarana']) || count($data['sarana']) > 100) {
    sendErrorResponse('Kirim array sarana dengan maksimal 100 data', 422);
}

$syncedSarana = 0;

try {
    $pdo->beginTransaction();

    // 1. Sync Sarana (Jalan & Drainase) langsung ke Desa
    if (!empty($data['sarana']) && is_array($data['sarana'])) {
        $insert = $pdo->prepare("INSERT INTO psu_sarana (
            id, desa_id, jenis_sarana, nama_sarana, rt, rw,
            panjang_meter, lebar_meter, luas_m2, koordinat_polyline,
            kondisi_eksisting, tahun_bangun, sumber_dana, jumlah_dana,
            jenis_saluran, tipe_saluran, jenis_jalan, ketebalan, kondisi, keterangan, foto,
            validasi, user_id
        ) VALUES (
            :id, :desa_id, :jenis_sarana, :nama_sarana, :rt, :rw,
            :panjang_meter, :lebar_meter, :luas_m2, :koordinat_polyline,
            :kondisi_eksisting, :tahun_bangun, :sumber_dana, :jumlah_dana,
            :jenis_saluran, :tipe_saluran, :jenis_jalan, :ketebalan, :kondisi, :keterangan, :foto,
            :validasi, :user_id
        )");
        $update = $pdo->prepare("UPDATE psu_sarana SET desa_id = :desa_id, nama_sarana = :nama_sarana, rt = :rt, rw = :rw, panjang_meter = :panjang_meter, lebar_meter = :lebar_meter, luas_m2 = :luas_m2, koordinat_polyline = :koordinat_polyline, kondisi_eksisting = :kondisi_eksisting, tahun_bangun = :tahun_bangun, sumber_dana = :sumber_dana, jumlah_dana = :jumlah_dana, jenis_saluran = :jenis_saluran, tipe_saluran = :tipe_saluran, jenis_jalan = :jenis_jalan, ketebalan = :ketebalan, kondisi = :kondisi, keterangan = :keterangan, foto = :foto WHERE id = :id");
        foreach ($data['sarana'] as $s) {
            if (!is_array($s)) {
                sendErrorResponse('Data sarana tidak valid', 422);
            }
            $desaId = (int)($s['desa_id'] ?? $s['kawasan_id'] ?? 0);
            requireMobilePsuVillage($pdo, $desaId);
            requireMobilePsuPolyline($s['koordinat_polyline'] ?? '');
            $menu = mobileSaranaMenu($s['jenis_sarana'] ?? '');
            $record = null;
            if (!empty($s['id'])) {
                $check = $pdo->prepare('SELECT * FROM psu_sarana WHERE id = ? FOR UPDATE');
                $check->execute([(int)$s['id']]);
                $record = $check->fetch();
            }
            if ($record) {
                requireMobileSaranaAccess($mobileUser, $record);
                if ($menu !== mobileSaranaMenu($record['jenis_sarana'])) {
                    sendErrorResponse('Jenis sarana tidak dapat diubah', 422);
                }
            } else {
                requireMobileAccess($mobileUser, [$menu], 'create');
            }
            $params = [
                ':id'                => !empty($s['id']) ? (int)$s['id'] : null,
                ':desa_id'           => $desaId,
                ':jenis_sarana'      => $menu === 45 ? 'JALAN' : 'DRAINASE',
                ':nama_sarana'       => $s['nama_sarana'] ?? '',
                ':rt'                => $s['rt'] ?? '',
                ':rw'                => $s['rw'] ?? '',
                ':panjang_meter'     => (float)($s['panjang_meter'] ?? 0),
                ':lebar_meter'       => (float)($s['lebar_meter'] ?? 0),
                ':luas_m2'           => (float)($s['luas_m2'] ?? 0),
                ':koordinat_polyline'=> $s['koordinat_polyline'] ?? '',
                ':kondisi_eksisting' => $s['kondisi_eksisting'] ?? '',
                ':tahun_bangun'      => $s['tahun_bangun'] ?? '',
                ':sumber_dana'       => $s['sumber_dana'] ?? '',
                ':jumlah_dana'       => mobilePsuAmount($s['jumlah_dana'] ?? ''),
                ':jenis_saluran'     => $s['jenis_saluran'] ?? '',
                ':tipe_saluran'      => $s['tipe_saluran'] ?? '',
                ':jenis_jalan'       => $s['jenis_jalan'] ?? '',
                ':ketebalan'         => $s['ketebalan'] ?? '',
                ':kondisi'           => $s['kondisi'] ?? 'Baik',
                ':keterangan'        => $s['keterangan'] ?? '',
                ':foto'              => isset($s['foto']) ? mobilePsuPhotoList($s['foto']) : ($record['foto'] ?? ''),
                ':validasi'          => 0,
                ':user_id'           => $mobileUser['id']
            ];
            if ($record) {
                unset($params[':validasi'], $params[':user_id'], $params[':jenis_sarana']);
                $update->execute($params);
            } else {
                $insert->execute($params);
            }
            $syncedSarana++;
        }
    }

    $pdo->commit();

    sendPsuResponse('sukses', [
        'synced_sarana' => $syncedSarana
    ], 0);
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    mobileServerError($e);
}
