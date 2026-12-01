<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

try {
    $p1 = handleUploadPhoto('photo1', 'susun1');
    $p2 = handleUploadPhoto('photo2', 'susun2');
    $p3 = handleUploadPhoto('photo3', 'susun3');
    $p4 = handleUploadPhoto('photo4', 'susun4');

    $sql = "INSERT INTO rumah_susun (
        idRumah, kategori, lokasi, lat, longi, namaLembaga, alamat, rt, rw, desa, kecamatan,
        imb, slf, tahunBangun, biayaPembangunan, serahTerima, sumberDana, program,
        jumlahLantai, luas, jumlahKamar, kapasitas, userid, photo1, photo2, photo3, photo4,
        jenis, pengguna
    ) VALUES (
        :idRumah, :kategori, :lokasi, :lat, :longi, :namaLembaga, :alamat, :rt, :rw, :desa, :kecamatan,
        :imb, :slf, :tahunBangun, :biayaPembangunan, :serahTerima, :sumberDana, :program,
        :jumlahLantai, :luas, :jumlahKamar, :kapasitas, :userid, :photo1, :photo2, :photo3, :photo4,
        :jenis, :pengguna
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':idRumah'          => $_POST['idRumah'] ?? uniqid('SSN_'),
        ':kategori'         => $_POST['kategori'] ?? 'susun',
        ':lokasi'           => $_POST['lokasi'] ?? '',
        ':lat'              => $_POST['lat'] ?? '0',
        ':longi'            => $_POST['longi'] ?? '0',
        ':namaLembaga'      => $_POST['namaLembaga'] ?? '',
        ':alamat'           => $_POST['alamat'] ?? '',
        ':rt'               => $_POST['rt'] ?? '',
        ':rw'               => $_POST['rw'] ?? '',
        ':desa'             => $_POST['desa'] ?? '',
        ':kecamatan'        => $_POST['kecamatan'] ?? '',
        ':imb'              => $_POST['imb'] ?? '',
        ':slf'              => $_POST['slf'] ?? '',
        ':tahunBangun'      => $_POST['tahunBangun'] ?? '',
        ':biayaPembangunan' => $_POST['biayaPembangunan'] ?? '',
        ':serahTerima'      => $_POST['serahTerima'] ?? '',
        ':sumberDana'       => $_POST['sumberDana'] ?? '',
        ':program'          => $_POST['program'] ?? '',
        ':jumlahLantai'     => $_POST['jumlahLantai'] ?? '1',
        ':luas'             => $_POST['luas'] ?? '0',
        ':jumlahKamar'      => $_POST['jumlahKamar'] ?? '0',
        ':kapasitas'        => $_POST['kapasitas'] ?? '0',
        ':userid'           => $_POST['userid'] ?? '1',
        ':photo1'           => $p1,
        ':photo2'           => $p2,
        ':photo3'           => $p3,
        ':photo4'           => $p4,
        ':jenis'            => $_POST['jenis'] ?? '',
        ':pengguna'         => $_POST['pengguna'] ?? ''
    ]);

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
