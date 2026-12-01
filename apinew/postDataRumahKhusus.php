<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

try {
    $p1 = handleUploadPhoto('photo1', 'khusus1');
    $p2 = handleUploadPhoto('photo2', 'khusus2');
    $p3 = handleUploadPhoto('photo3', 'khusus3');
    $p4 = handleUploadPhoto('photo4', 'khusus4');

    $sql = "INSERT INTO rumah_khusus (
        idRumah, kategori, lokasi, lat, longi, nama, nik, alamat, rt, rw, desa, kecamatan,
        tahunBangun, sumberDana, program, userid, photo1, photo2, photo3, photo4
    ) VALUES (
        :idRumah, :kategori, :lokasi, :lat, :longi, :nama, :nik, :alamat, :rt, :rw, :desa, :kecamatan,
        :tahunBangun, :sumberDana, :program, :userid, :photo1, :photo2, :photo3, :photo4
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':idRumah'      => $_POST['idRumah'] ?? uniqid('KHS_'),
        ':kategori'     => $_POST['kategori'] ?? 'khusus',
        ':lokasi'       => $_POST['lokasi'] ?? '',
        ':lat'          => $_POST['lat'] ?? '0',
        ':longi'        => $_POST['longi'] ?? '0',
        ':nama'         => $_POST['nama'] ?? '',
        ':nik'          => $_POST['nik'] ?? '',
        ':alamat'       => $_POST['alamat'] ?? '',
        ':rt'           => $_POST['rt'] ?? '',
        ':rw'           => $_POST['rw'] ?? '',
        ':desa'         => $_POST['desa'] ?? '',
        ':kecamatan'    => $_POST['kecamatan'] ?? '',
        ':tahunBangun'  => $_POST['tahunBangun'] ?? '',
        ':sumberDana'   => $_POST['sumberDana'] ?? '',
        ':program'      => $_POST['program'] ?? '',
        ':userid'       => $_POST['userid'] ?? '1',
        ':photo1'       => $p1,
        ':photo2'       => $p2,
        ':photo3'       => $p3,
        ':photo4'       => $p4
    ]);

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
