<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

try {
    $p1 = handleUploadPhoto('photo1', 'umum_off1');
    $p2 = handleUploadPhoto('photo2', 'umum_off2');
    $p3 = handleUploadPhoto('photo3', 'umum_off3');
    $p4 = handleUploadPhoto('photo4', 'umum_off4');

    // Jika base64 / string nama file diteruskan
    if (empty($p1) && !empty($_POST['photo1'])) $p1 = $_POST['photo1'];
    if (empty($p2) && !empty($_POST['photo2'])) $p2 = $_POST['photo2'];
    if (empty($p3) && !empty($_POST['photo3'])) $p3 = $_POST['photo3'];
    if (empty($p4) && !empty($_POST['photo4'])) $p4 = $_POST['photo4'];

    $idRumah = $_POST['idRumah'] ?? uniqid('RMH_');

    // Cek apakah sudah pernah masuk
    $cek = $pdo->prepare("SELECT id FROM rumah_umum WHERE idRumah = :id LIMIT 1");
    $cek->execute([':id' => $idRumah]);
    if ($cek->fetch()) {
        sendJsonResponse('sukses', []);
    }

    $sql = "INSERT INTO rumah_umum (
        idRumah, kategori, lokasi, lat, longi, nama, nik, alamat, rt, rw, desa, kecamatan,
        imb, slf, jenisRUmah, jenisKontruksi, jenisHunian, kondisiRumah, perkiraanLuas, letakLahan,
        jumlahKK, jumlahJiwa, kepemilikan, atap, lantai, dinding, totalNilai, luasBangunan,
        sinitasi, airMinum, status, userid, photo1, photo2, photo3, photo4,
        nilai_atap, nilai_lantai, nilai_dinding, kondisi_atap, kondisi_lantai, kondisi_dinding,
        pondasi, tiang, balok, nilai_pondasi, nilai_tiang, nilai_balok, nilai_letak_lahan,
        no_kk, catatan, dtks, jenis
    ) VALUES (
        :idRumah, :kategori, :lokasi, :lat, :longi, :nama, :nik, :alamat, :rt, :rw, :desa, :kecamatan,
        :imb, :slf, :jenisRUmah, :jenisKontruksi, :jenisHunian, :kondisiRumah, :perkiraanLuas, :letakLahan,
        :jumlahKK, :jumlahJiwa, :kepemilikan, :atap, :lantai, :dinding, :totalNilai, :luasBangunan,
        :sinitasi, :airMinum, :status, :userid, :photo1, :photo2, :photo3, :photo4,
        :nilai_atap, :nilai_lantai, :nilai_dinding, :kondisi_atap, :kondisi_lantai, :kondisi_dinding,
        :pondasi, :tiang, :balok, :nilai_pondasi, :nilai_tiang, :nilai_balok, :nilai_letak_lahan,
        :no_kk, :catatan, :dtks, :jenis
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':idRumah'          => $idRumah,
        ':kategori'         => $_POST['kategori'] ?? 'umum',
        ':lokasi'           => $_POST['lokasi'] ?? '',
        ':lat'              => $_POST['lat'] ?? '0',
        ':longi'            => $_POST['longi'] ?? '0',
        ':nama'             => $_POST['nama'] ?? '',
        ':nik'              => $_POST['nik'] ?? '',
        ':alamat'           => $_POST['alamat'] ?? '',
        ':rt'               => $_POST['rt'] ?? '',
        ':rw'               => $_POST['rw'] ?? '',
        ':desa'             => $_POST['desa'] ?? '',
        ':kecamatan'        => $_POST['kecamatan'] ?? '',
        ':imb'              => $_POST['imb'] ?? '',
        ':slf'              => $_POST['slf'] ?? '',
        ':jenisRUmah'       => $_POST['jenisRUmah'] ?? '',
        ':jenisKontruksi'   => $_POST['jenisKontruksi'] ?? '',
        ':jenisHunian'      => $_POST['jenisHunian'] ?? '',
        ':kondisiRumah'     => $_POST['kondisiRumah'] ?? '',
        ':perkiraanLuas'    => $_POST['perkiraanLuas'] ?? '',
        ':letakLahan'       => $_POST['letakLahan'] ?? '',
        ':jumlahKK'         => $_POST['jumlahKK'] ?? '1',
        ':jumlahJiwa'       => $_POST['jumlahJiwa'] ?? '1',
        ':kepemilikan'      => $_POST['kepemilikan'] ?? '',
        ':atap'             => $_POST['atap'] ?? '',
        ':lantai'           => $_POST['lantai'] ?? '',
        ':dinding'          => $_POST['dinding'] ?? '',
        ':totalNilai'       => $_POST['totalNilai'] ?? '0',
        ':luasBangunan'     => $_POST['luasBangunan'] ?? '0',
        ':sinitasi'         => $_POST['sinitasi'] ?? '',
        ':airMinum'         => $_POST['airMinum'] ?? '',
        ':status'           => $_POST['status'] ?? '1',
        ':userid'           => $_POST['userid'] ?? '1',
        ':photo1'           => $p1,
        ':photo2'           => $p2,
        ':photo3'           => $p3,
        ':photo4'           => $p4,
        ':nilai_atap'       => $_POST['nilai_atap'] ?? '0',
        ':nilai_lantai'     => $_POST['nilai_lantai'] ?? '0',
        ':nilai_dinding'    => $_POST['nilai_dinding'] ?? '0',
        ':kondisi_atap'     => $_POST['kondisi_atap'] ?? '',
        ':kondisi_lantai'   => $_POST['kondisi_lantai'] ?? '',
        ':kondisi_dinding'  => $_POST['kondisi_dinding'] ?? '',
        ':pondasi'          => $_POST['pondasi'] ?? '',
        ':tiang'            => $_POST['tiang'] ?? '',
        ':balok'            => $_POST['balok'] ?? '',
        ':nilai_pondasi'    => $_POST['nilai_pondasi'] ?? '0',
        ':nilai_tiang'      => $_POST['nilai_tiang'] ?? '0',
        ':nilai_balok'      => $_POST['nilai_balok'] ?? '0',
        ':nilai_letak_lahan'=> $_POST['nilai_letak_lahan'] ?? '0',
        ':no_kk'            => $_POST['no_kk'] ?? '',
        ':catatan'          => $_POST['catatan'] ?? '',
        ':dtks'             => $_POST['dtks'] ?? '',
        ':jenis'            => $_POST['jenis'] ?? 'umum'
    ]);

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    sendJsonResponse('Gagal simpan offline: ' . $e->getMessage(), []);
}
