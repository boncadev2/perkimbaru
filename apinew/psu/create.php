<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';
require_once __DIR__ . '/../config/upload.php';

// Mendukung x-www-form-urlencoded dan application/json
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

$namaKawasan   = trim($input['nama_kawasan'] ?? '');
$idKec         = isset($input['id_kec']) ? (int)$input['id_kec'] : 0;
$namaKecamatan = trim($input['nama_kecamatan'] ?? '');
$idDesa        = isset($input['id_desa']) ? (int)$input['id_desa'] : 0;
$namaDesa      = trim($input['nama_desa'] ?? '');
$userId        = $mobileUser['id'];

if (empty($namaKawasan)) {
    sendPsuResponse('Nama kawasan wajib diisi', null, 1);
}

try {
    $pdo->beginTransaction();
    requireMobilePsuVillage($pdo, $idDesa);
    $latitude           = isset($input['latitude']) ? (float)$input['latitude'] : 0.0;
    $longitude          = isset($input['longitude']) ? (float)$input['longitude'] : 0.0;
    $polygonCoordinates = $input['polygon_coordinates'] ?? '';
    $luasKawasan        = isset($input['luas_kawasan']) ? (float)$input['luas_kawasan'] : 0.0;
    $jumlahUnit         = isset($input['jumlah_unit']) ? (int)$input['jumlah_unit'] : 0;
    $pengembang         = $input['pengembang'] ?? '';
    $deskripsi          = $input['deskripsi'] ?? '';
    $status             = $input['status'] ?? 'AKTIF';
    
    // Upload foto jika ada
    $foto = handleUploadPhoto('foto', 'psu_kawasan', 'psu');
    if (empty($foto) && !empty($input['foto'])) {
        $foto = mobilePsuPhotoName($input['foto']);
    }

    $id = isset($input['id']) ? (int)$input['id'] : 0;

    if ($id > 0) {
        $record = mobileKawasanRecord($pdo, $mobileUser, $id);
        $userId = $record['user_id'];
        // Mode Update
        $stmt = $pdo->prepare("UPDATE psu_kawasan SET
            user_id = :user_id,
            nama_kawasan = :nama_kawasan,
            id_kec = :id_kec,
            nama_kecamatan = :nama_kecamatan,
            id_desa = :id_desa,
            nama_desa = :nama_desa,
            latitude = :latitude,
            longitude = :longitude,
            polygon_coordinates = :polygon_coordinates,
            luas_kawasan = :luas_kawasan,
            jumlah_unit = :jumlah_unit,
            pengembang = :pengembang,
            deskripsi = :deskripsi,
            status = :status,
            foto = CASE WHEN :foto != '' THEN :foto2 ELSE foto END
            WHERE id = :id");

        $stmt->execute([
            ':user_id'            => $userId,
            ':nama_kawasan'       => $namaKawasan,
            ':id_kec'             => $idKec,
            ':nama_kecamatan'     => $namaKecamatan,
            ':id_desa'            => $idDesa,
            ':nama_desa'          => $namaDesa,
            ':latitude'           => $latitude,
            ':longitude'          => $longitude,
            ':polygon_coordinates'=> $polygonCoordinates,
            ':luas_kawasan'       => $luasKawasan,
            ':jumlah_unit'        => $jumlahUnit,
            ':pengembang'         => $pengembang,
            ':deskripsi'          => $deskripsi,
            ':status'             => $status,
            ':foto'               => $foto,
            ':foto2'              => $foto,
            ':id'                 => $id
        ]);
        $targetId = $id;
    } else {
        // Mode Insert
        $stmt = $pdo->prepare("INSERT INTO psu_kawasan (
            user_id, nama_kawasan, id_kec, nama_kecamatan, id_desa, nama_desa,
            latitude, longitude, polygon_coordinates, luas_kawasan, jumlah_unit,
            pengembang, deskripsi, foto, status
        ) VALUES (
            :user_id, :nama_kawasan, :id_kec, :nama_kecamatan, :id_desa, :nama_desa,
            :latitude, :longitude, :polygon_coordinates, :luas_kawasan, :jumlah_unit,
            :pengembang, :deskripsi, :foto, :status
        )");

        $stmt->execute([
            ':user_id'            => $userId,
            ':nama_kawasan'       => $namaKawasan,
            ':id_kec'             => $idKec,
            ':nama_kecamatan'     => $namaKecamatan,
            ':id_desa'            => $idDesa,
            ':nama_desa'          => $namaDesa,
            ':latitude'           => $latitude,
            ':longitude'          => $longitude,
            ':polygon_coordinates'=> $polygonCoordinates,
            ':luas_kawasan'       => $luasKawasan,
            ':jumlah_unit'        => $jumlahUnit,
            ':pengembang'         => $pengembang,
            ':deskripsi'          => $deskripsi,
            ':foto'               => $foto,
            ':status'             => $status
        ]);
        $targetId = (int)$pdo->lastInsertId();
    }

    // Ambil data yang berhasil disimpan untuk dikembalikan ke Android
    $fetchStmt = $pdo->prepare("SELECT * FROM psu_kawasan WHERE id = :id LIMIT 1");
    $fetchStmt->execute([':id' => $targetId]);
    $savedData = $fetchStmt->fetch();

    if ($savedData) {
        $savedData['id']          = (int)$savedData['id'];
        $savedData['id_kec']      = (int)$savedData['id_kec'];
        $savedData['id_desa']     = (int)$savedData['id_desa'];
        $savedData['latitude']    = (float)$savedData['latitude'];
        $savedData['longitude']   = (float)$savedData['longitude'];
        $savedData['luas_kawasan']= (float)$savedData['luas_kawasan'];
        $savedData['jumlah_unit'] = (int)$savedData['jumlah_unit'];
    }

    $pdo->commit();
    sendPsuResponse('sukses', $savedData, 0);
} catch (Exception $e) {
    mobileServerError($e);
}
