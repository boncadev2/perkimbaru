<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';
require_once __DIR__ . '/../config/upload.php';

$input = $_POST;
if (empty($input)) {
    $raw = file_get_contents('php://input');
    if (!empty($raw)) {
        $json = json_decode($raw, true);
        if (is_array($json)) {
            $input = $json;
        }
    }
}

$desaId = isset($input['desa_id']) ? (int)$input['desa_id'] : (isset($input['kawasan_id']) ? (int)$input['kawasan_id'] : 0);
$jenisSarana = strtoupper(trim($input['jenis_sarana'] ?? ''));
$namaSarana = trim($input['nama_sarana'] ?? ''); // Alamat
$polyline = trim($input['koordinat_polyline'] ?? '');

if ($desaId <= 0 || empty($jenisSarana) || empty($polyline)) {
    sendPsuResponse('desa_id, jenis_sarana, dan koordinat_polyline wajib diisi', null, 1);
}

try {
    $rt               = $input['rt'] ?? '';
    $rw               = $input['rw'] ?? '';
    $panjangMeter     = isset($input['panjang_meter']) ? (float)$input['panjang_meter'] : 0.0;
    $lebarMeter       = isset($input['lebar_meter']) ? (float)$input['lebar_meter'] : 0.0;
    $luasM2           = isset($input['luas_m2']) ? (float)$input['luas_m2'] : ($panjangMeter * $lebarMeter);
    $kondisiEksisting = $input['kondisi_eksisting'] ?? '';
    $tahunBangun      = $input['tahun_bangun'] ?? '';
    $sumberDana       = $input['sumber_dana'] ?? '';
    $jumlahDana       = $input['jumlah_dana'] ?? '';
    $jenisSaluran     = $input['jenis_saluran'] ?? '';
    $tipeSaluran      = $input['tipe_saluran'] ?? '';
    $jenisJalan       = $input['jenis_jalan'] ?? '';
    $ketebalan        = $input['ketebalan'] ?? '';
    $kondisi          = $input['kondisi'] ?? 'Baik';
    $keterangan       = $input['keterangan'] ?? '';

    if ($jenisSarana === 'JALAN' && stripos($kondisiEksisting, 'belum') !== false) {
        $tahunBangun = '';
        $sumberDana  = '';
        $jumlahDana  = '';
        $kondisi     = 'Belum Ada';
        $jenisJalan  = 'Tanah';
        $ketebalan   = '';
    } elseif ($jenisSarana === 'DRAINASE') {
        $jenisJalan = '';
        $ketebalan  = '';
        if (stripos($kondisiEksisting, 'belum') !== false) {
            $tahunBangun = '';
            $sumberDana  = '';
            $jumlahDana  = '';
            $kondisi     = 'Belum Ada';
            $tipeSaluran = '';
        } elseif (stripos($kondisiEksisting, 'tanah') !== false) {
            $tahunBangun = '';
            $sumberDana  = '';
            $jumlahDana  = '';
            $tipeSaluran = '';
        }
    }

    // Handle upload foto langsung jika ada file dikirim (simpan ke images/psu/)
    $multipleUploaded = handleUploadPhotos('foto', 'sarana_' . strtolower($jenisSarana), 'psu');
    if (!empty($multipleUploaded)) {
        $foto = json_encode($multipleUploaded);
    } else if (!empty($input['foto'])) {
        $foto = $input['foto'];
    } else {
        $foto = '';
    }

    $statusAsset = 'Rencana';
    $sDana = trim($sumberDana);
    if ($sDana !== '' && $sDana !== '-') {
        $upper = strtoupper($sDana);
        if (
            strpos($upper, 'APBD KABUPATEN') !== false ||
            strpos($upper, 'APBD KABUPAEN') !== false ||
            strpos($upper, 'APBD PROVINSI') !== false ||
            strpos($upper, 'APBN') !== false ||
            strpos($upper, 'DAK') !== false ||
            strpos($upper, 'DANA ALOKASI KHUSUS') !== false
        ) {
            $statusAsset = 'Aset Pemda';
        } else {
            $statusAsset = 'Aset Lainnya';
        }
    }

    $id = isset($input['id']) ? (int)$input['id'] : 0;
    $userId = trim($input['user_id'] ?? '');
    $validasi = isset($input['validasi']) ? (int)$input['validasi'] : 0;

    if ($id > 0) {
        // Cek validasi: jika validasi = 1, tidak bisa diedit
        $checkStmt = $pdo->prepare("SELECT validasi, user_id FROM psu_sarana WHERE id = :id LIMIT 1");
        $checkStmt->execute([':id' => $id]);
        $existing = $checkStmt->fetch();

        if ($existing && (int)($existing['validasi'] ?? 0) === 1) {
            sendPsuResponse('Data sarana telah divalidasi dan tidak dapat diedit/diubah', null, 1);
        }

        $existingUserId = trim($existing['user_id'] ?? '');
        if (!empty($existingUserId) && !empty($userId) && $existingUserId !== $userId) {
            sendPsuResponse('Data ini hanya dapat diedit oleh user yang menginput (User #' . $existingUserId . ')', null, 1);
        }

        $stmt = $pdo->prepare("UPDATE psu_sarana SET
            desa_id = :desa_id,
            jenis_sarana = :jenis_sarana,
            nama_sarana = :nama_sarana,
            rt = :rt,
            rw = :rw,
            panjang_meter = :panjang_meter,
            lebar_meter = :lebar_meter,
            luas_m2 = :luas_m2,
            koordinat_polyline = :koordinat_polyline,
            kondisi_eksisting = :kondisi_eksisting,
            tahun_bangun = :tahun_bangun,
            sumber_dana = :sumber_dana,
            status_asset = :status_asset,
            jumlah_dana = :jumlah_dana,
            jenis_saluran = :jenis_saluran,
            tipe_saluran = :tipe_saluran,
            jenis_jalan = :jenis_jalan,
            ketebalan = :ketebalan,
            kondisi = :kondisi,
            keterangan = :keterangan,
            foto = CASE WHEN :foto != '' THEN :foto2 ELSE foto END
            WHERE id = :id");

        $stmt->execute([
            ':desa_id'           => $desaId,
            ':jenis_sarana'      => $jenisSarana,
            ':nama_sarana'       => $namaSarana,
            ':rt'                => $rt,
            ':rw'                => $rw,
            ':panjang_meter'     => $panjangMeter,
            ':lebar_meter'       => $lebarMeter,
            ':luas_m2'           => $luasM2,
            ':koordinat_polyline'=> $polyline,
            ':kondisi_eksisting' => $kondisiEksisting,
            ':tahun_bangun'      => $tahunBangun,
            ':sumber_dana'       => $sumberDana,
            ':status_asset'      => $statusAsset,
            ':jumlah_dana'       => $jumlahDana,
            ':jenis_saluran'     => $jenisSaluran,
            ':tipe_saluran'      => $tipeSaluran,
            ':jenis_jalan'       => $jenisJalan,
            ':ketebalan'         => $ketebalan,
            ':kondisi'           => $kondisi,
            ':keterangan'        => $keterangan,
            ':foto'              => $foto,
            ':foto2'             => $foto,
            ':id'                => $id
        ]);
        $targetId = $id;
    } else {
        $stmt = $pdo->prepare("INSERT INTO psu_sarana (
            desa_id, jenis_sarana, nama_sarana, rt, rw,
            panjang_meter, lebar_meter, luas_m2, koordinat_polyline,
            kondisi_eksisting, tahun_bangun, sumber_dana, status_asset, jumlah_dana,
            jenis_saluran, tipe_saluran, jenis_jalan, ketebalan, kondisi, keterangan, foto,
            validasi, user_id
        ) VALUES (
            :desa_id, :jenis_sarana, :nama_sarana, :rt, :rw,
            :panjang_meter, :lebar_meter, :luas_m2, :koordinat_polyline,
            :kondisi_eksisting, :tahun_bangun, :sumber_dana, :status_asset, :jumlah_dana,
            :jenis_saluran, :tipe_saluran, :jenis_jalan, :ketebalan, :kondisi, :keterangan, :foto,
            :validasi, :user_id
        )");

        $stmt->execute([
            ':desa_id'           => $desaId,
            ':jenis_sarana'      => $jenisSarana,
            ':nama_sarana'       => $namaSarana,
            ':rt'                => $rt,
            ':rw'                => $rw,
            ':panjang_meter'     => $panjangMeter,
            ':lebar_meter'       => $lebarMeter,
            ':luas_m2'           => $luasM2,
            ':koordinat_polyline'=> $polyline,
            ':kondisi_eksisting' => $kondisiEksisting,
            ':tahun_bangun'      => $tahunBangun,
            ':sumber_dana'       => $sumberDana,
            ':status_asset'      => $statusAsset,
            ':jumlah_dana'       => $jumlahDana,
            ':jenis_saluran'     => $jenisSaluran,
            ':tipe_saluran'      => $tipeSaluran,
            ':jenis_jalan'       => $jenisJalan,
            ':ketebalan'         => $ketebalan,
            ':kondisi'           => $kondisi,
            ':keterangan'        => $keterangan,
            ':foto'              => $foto,
            ':validasi'          => $validasi,
            ':user_id'           => $userId
        ]);
        $targetId = (int)$pdo->lastInsertId();
    }

    $fetchStmt = $pdo->prepare("SELECT * FROM psu_sarana WHERE id = :id LIMIT 1");
    $fetchStmt->execute([':id' => $targetId]);
    $saved = $fetchStmt->fetch();

    if ($saved) {
        $saved['id']            = (int)$saved['id'];
        $saved['desa_id']       = (int)$saved['desa_id'];
        $saved['panjang_meter'] = (float)$saved['panjang_meter'];
        $saved['lebar_meter']   = (float)$saved['lebar_meter'];
        $saved['luas_m2']       = (float)$saved['luas_m2'];
        $saved['validasi']      = (int)($saved['validasi'] ?? 0);
        $saved['user_id']       = (string)($saved['user_id'] ?? '');
    }

    sendPsuResponse('sukses', $saved, 0);
} catch (Exception $e) {
    sendPsuResponse('Gagal menyimpan sarana: ' . $e->getMessage(), null, 1);
}
