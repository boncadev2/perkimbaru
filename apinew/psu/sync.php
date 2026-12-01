<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';

$raw = file_get_contents('php://input');
if (empty($raw)) {
    sendPsuResponse('Payload sync kosong', null, 1);
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    sendPsuResponse('Format JSON sync tidak valid', null, 1);
}

$syncedKawasan = 0;
$syncedSarana = 0;

try {
    $pdo->beginTransaction();

    // 1. Sync Sarana (Jalan & Drainase) langsung ke Desa
    if (!empty($data['sarana']) && is_array($data['sarana'])) {
        $stmtSarana = $pdo->prepare("INSERT INTO psu_sarana (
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
        ) ON DUPLICATE KEY UPDATE
            desa_id = VALUES(desa_id),
            nama_sarana = VALUES(nama_sarana),
            rt = VALUES(rt),
            rw = VALUES(rw),
            panjang_meter = VALUES(panjang_meter),
            lebar_meter = VALUES(lebar_meter),
            luas_m2 = VALUES(luas_m2),
            koordinat_polyline = VALUES(koordinat_polyline),
            kondisi_eksisting = VALUES(kondisi_eksisting),
            tahun_bangun = VALUES(tahun_bangun),
            sumber_dana = VALUES(sumber_dana),
            jumlah_dana = VALUES(jumlah_dana),
            jenis_saluran = VALUES(jenis_saluran),
            tipe_saluran = VALUES(tipe_saluran),
            jenis_jalan = VALUES(jenis_jalan),
            ketebalan = VALUES(ketebalan),
            kondisi = VALUES(kondisi),
            keterangan = VALUES(keterangan),
            foto = VALUES(foto),
            validasi = VALUES(validasi),
            user_id = CASE WHEN user_id = '' OR user_id IS NULL THEN VALUES(user_id) ELSE user_id END");

        foreach ($data['sarana'] as $s) {
            $desaId = !empty($s['desa_id']) ? (int)$s['desa_id'] : (!empty($s['kawasan_id']) ? (int)$s['kawasan_id'] : 1);
            $stmtSarana->execute([
                ':id'                => !empty($s['id']) ? (int)$s['id'] : null,
                ':desa_id'           => $desaId,
                ':jenis_sarana'      => $s['jenis_sarana'] ?? 'JALAN',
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
                ':jumlah_dana'       => $s['jumlah_dana'] ?? '',
                ':jenis_saluran'     => $s['jenis_saluran'] ?? '',
                ':tipe_saluran'      => $s['tipe_saluran'] ?? '',
                ':jenis_jalan'       => $s['jenis_jalan'] ?? '',
                ':ketebalan'         => $s['ketebalan'] ?? '',
                ':kondisi'           => $s['kondisi'] ?? 'Baik',
                ':keterangan'        => $s['keterangan'] ?? '',
                ':foto'              => $s['foto'] ?? '',
                ':validasi'          => isset($s['validasi']) ? (int)$s['validasi'] : 0,
                ':user_id'           => $s['user_id'] ?? ''
            ]);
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
    sendPsuResponse('Gagal sinkronisasi data: ' . $e->getMessage(), null, 1);
}
