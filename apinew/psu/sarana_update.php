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

$id = isset($input['id']) ? (int)$input['id'] : 0;
if ($id <= 0) {
    sendPsuResponse('ID sarana tidak valid', null, 1);
}

$requestUserId = trim($input['user_id'] ?? '');

try {
    // 1. Cek keberadaan sarana
    $checkStmt = $pdo->prepare("SELECT * FROM psu_sarana WHERE id = :id LIMIT 1");
    $checkStmt->execute([':id' => $id]);
    $existing = $checkStmt->fetch();

    if (!$existing) {
        sendPsuResponse('Data sarana tidak ditemukan', null, 1);
    }

    // Cek apakah requestUserId adalah admin
    $isAdmin = false;
    if (!empty($requestUserId)) {
        $roleStmt = $pdo->prepare("SELECT role_id FROM user_roles WHERE user_id = :uid AND role_id = 1 LIMIT 1");
        $roleStmt->execute([':uid' => $requestUserId]);
        if ($roleStmt->fetch()) {
            $isAdmin = true;
        }
    }

    // 2. Cek validasi: jika validasi = 1, hanya admin yang bisa edit
    if ((int)($existing['validasi'] ?? 0) === 1) {
        if (!$isAdmin) {
            sendPsuResponse('Data sarana telah divalidasi. Hanya Administrator yang dapat mengedit/mengubah data ini', null, 1);
        }
    } else {
        // 3. Cek user_id: jika validasi = 0, admin dan user yang menginput yang bisa edit
        $existingUserId = trim($existing['user_id'] ?? '');
        if (!$isAdmin && !empty($existingUserId) && !empty($requestUserId) && $existingUserId !== $requestUserId) {
            sendPsuResponse('Data ini hanya dapat diedit oleh user yang menginput atau Administrator', null, 1);
        }
    }

    // Field-field yang dapat diperbarui
    $namaSarana       = isset($input['nama_sarana']) ? trim($input['nama_sarana']) : $existing['nama_sarana'];
    $rt               = isset($input['rt']) ? trim($input['rt']) : $existing['rt'];
    $rw               = isset($input['rw']) ? trim($input['rw']) : $existing['rw'];
    $panjangMeter     = isset($input['panjang_meter']) ? (float)$input['panjang_meter'] : (float)$existing['panjang_meter'];
    $lebarMeter       = isset($input['lebar_meter']) ? (float)$input['lebar_meter'] : (float)$existing['lebar_meter'];
    $luasM2           = isset($input['luas_m2']) ? (float)$input['luas_m2'] : ($panjangMeter * $lebarMeter);
    $kondisiEksisting = isset($input['kondisi_eksisting']) ? trim($input['kondisi_eksisting']) : $existing['kondisi_eksisting'];
    $tahunBangun      = isset($input['tahun_bangun']) ? trim($input['tahun_bangun']) : $existing['tahun_bangun'];
    $sumberDana       = isset($input['sumber_dana']) ? trim($input['sumber_dana']) : $existing['sumber_dana'];
    $jumlahDana       = isset($input['jumlah_dana']) ? trim($input['jumlah_dana']) : $existing['jumlah_dana'];
    $jenisSaluran     = isset($input['jenis_saluran']) ? trim($input['jenis_saluran']) : $existing['jenis_saluran'];
    $tipeSaluran      = isset($input['tipe_saluran']) ? trim($input['tipe_saluran']) : ($existing['tipe_saluran'] ?? '');
    $jenisJalan       = isset($input['jenis_jalan']) ? trim($input['jenis_jalan']) : $existing['jenis_jalan'];
    $ketebalan        = isset($input['ketebalan']) ? trim($input['ketebalan']) : ($existing['ketebalan'] ?? '');
    $kondisi          = isset($input['kondisi']) ? trim($input['kondisi']) : $existing['kondisi'];
    $keterangan       = isset($input['keterangan']) ? trim($input['keterangan']) : $existing['keterangan'];

    if ($existing['jenis_sarana'] === 'JALAN' && stripos($kondisiEksisting, 'belum') !== false) {
        $tahunBangun = '';
        $sumberDana  = '';
        $jumlahDana  = '';
        $kondisi     = 'Belum Ada';
        $jenisJalan  = 'Tanah';
        $ketebalan   = '';
    } elseif ($existing['jenis_sarana'] === 'DRAINASE') {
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

    // Handle foto
    $foto = $existing['foto'] ?? '';
    $multipleUploaded = handleUploadPhotos('foto', 'sarana_' . strtolower($existing['jenis_sarana']), 'psu');
    if (!empty($multipleUploaded)) {
        $currentPhotos = [];
        if (!empty($foto)) {
            $decoded = json_decode($foto, true);
            if (is_array($decoded)) $currentPhotos = $decoded;
        }
        foreach ($multipleUploaded as $up) {
            $currentPhotos[] = $up;
        }
        $foto = json_encode($currentPhotos);
    } else if (isset($input['foto'])) {
        $foto = $input['foto'];
    }

    $finalUserId = !empty($existingUserId) ? $existingUserId : $requestUserId;

    // Auto-seed baseline history jika ada perubahan fisik (agar histori lama tidak pernah hilang)
    try {
        $isPhysicalChanged = ($existing['kondisi_eksisting'] !== $kondisiEksisting || 
                              $existing['kondisi'] !== $kondisi || 
                              $existing['jenis_jalan'] !== $jenisJalan ||
                              $existing['tahun_bangun'] !== $tahunBangun);
        if ($isPhysicalChanged) {
            $chkCount = $pdo->prepare("SELECT COUNT(*) FROM psu_sarana_riwayat WHERE sarana_id = :sid");
            $chkCount->execute([':sid' => $id]);
            if ((int)$chkCount->fetchColumn() === 0) {
                $isBelum = (stripos($existing['kondisi_eksisting'] ?? '', 'belum') !== false);
                $insRiwayat = $pdo->prepare("INSERT INTO psu_sarana_riwayat (
                    sarana_id, tahun, kegiatan, kondisi_eksisting, jenis_jalan, ketebalan,
                    tipe_saluran, jenis_saluran, kondisi, sumber_dana, status_asset, jumlah_dana,
                    keterangan, foto, user_id, created_at
                ) VALUES (
                    :sid, :thn, :keg, :k_eks, :j_jln, :tbl,
                    :t_slr, :j_slr, :knd, :s_dna, :st_ast, :j_dna,
                    :ket, :foto, :uid, :c_at
                )");
                $insRiwayat->execute([
                    ':sid'   => $id,
                    ':thn'   => !empty($existing['tahun_bangun']) ? $existing['tahun_bangun'] : date('Y'),
                    ':keg'   => $isBelum ? 'Kondisi Awal (Belum Dibangun)' : 'Pembangunan Awal',
                    ':k_eks' => $existing['kondisi_eksisting'] ?? '',
                    ':j_jln' => $existing['jenis_jalan'] ?? '',
                    ':tbl'   => $existing['ketebalan'] ?? '',
                    ':t_slr' => $existing['tipe_saluran'] ?? '',
                    ':j_slr' => $existing['jenis_saluran'] ?? '',
                    ':knd'   => $existing['kondisi'] ?? 'Baik',
                    ':s_dna' => $existing['sumber_dana'] ?? '',
                    ':st_ast'=> $existing['status_asset'] ?? 'Rencana',
                    ':j_dna' => (int)($existing['jumlah_dana'] ?? 0),
                    ':ket'   => $existing['keterangan'] ?: 'Data awal dari inventarisasi sarana',
                    ':foto'  => $existing['foto'] ?? '',
                    ':uid'   => $existing['user_id'] ?? '',
                    ':c_at'  => $existing['created_at'] ?? date('Y-m-d H:i:s')
                ]);
            }
        }
    } catch (Exception $e) {}

    $stmt = $pdo->prepare("UPDATE psu_sarana SET
        nama_sarana = :nama_sarana,
        rt = :rt,
        rw = :rw,
        panjang_meter = :panjang_meter,
        lebar_meter = :lebar_meter,
        luas_m2 = :luas_m2,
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
        foto = :foto,
        user_id = :user_id
        WHERE id = :id");

    $stmt->execute([
        ':nama_sarana'       => $namaSarana,
        ':rt'                => $rt,
        ':rw'                => $rw,
        ':panjang_meter'     => $panjangMeter,
        ':lebar_meter'       => $lebarMeter,
        ':luas_m2'           => $luasM2,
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
        ':user_id'           => $finalUserId,
        ':id'                => $id
    ]);

    $fetchStmt = $pdo->prepare("SELECT * FROM psu_sarana WHERE id = :id LIMIT 1");
    $fetchStmt->execute([':id' => $id]);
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
    sendPsuResponse('Gagal memperbarui sarana: ' . $e->getMessage(), null, 1);
}
