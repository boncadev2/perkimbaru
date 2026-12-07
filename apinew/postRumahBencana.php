<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';
require_once __DIR__ . '/config/upload.php';

$nik = $_POST['nik'] ?? '';
if (!is_string($nik) || !preg_match('/^\d{16}$/D', $nik)) {
    sendErrorResponse('NIK harus terdiri dari 16 digit', 422);
}
try {
    $p1 = handleUploadPhoto('photo1', 'bencana1');
    $p2 = handleUploadPhoto('photo2', 'bencana2');
    $p3 = handleUploadPhoto('photo3', 'bencana3');
    $p4 = handleUploadPhoto('photo4', 'bencana4');

    $sql = "INSERT INTO mobile_rumah_bencana (
        idRumah, nik, tahunKejadian, rencanaPemenuhan, jenisBencana, kondisiEkonomi,
        tingkatKerusakan, pelayananDiberikan, statusLayanan, userid,
        photo1, photo2, photo3, photo4
    ) VALUES (
        :idRumah, :nik, :tahunKejadian, :rencanaPemenuhan, :jenisBencana, :kondisiEkonomi,
        :tingkatKerusakan, :pelayananDiberikan, :statusLayanan, :userid,
        :photo1, :photo2, :photo3, :photo4
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':idRumah'              => $_POST['idRumah'] ?? uniqid('BNC_'),
        ':nik'                  => $nik,
        ':tahunKejadian'        => $_POST['tahunKejadian'] ?? '',
        ':rencanaPemenuhan'     => $_POST['rencanaPemenuhan'] ?? '',
        ':jenisBencana'         => $_POST['jenisBencana'] ?? '',
        ':kondisiEkonomi'       => $_POST['kondisiEkonomi'] ?? '',
        ':tingkatKerusakan'     => $_POST['tingkatKerusakan'] ?? '',
        ':pelayananDiberikan'   => $_POST['pelayananDiberikan'] ?? '',
        ':statusLayanan'        => $_POST['statusLayanan'] ?? '',
        ':userid'               => $mobileUser['id'],
        ':photo1'               => $p1,
        ':photo2'               => $p2,
        ':photo3'               => $p3,
        ':photo4'               => $p4
    ]);

    sendJsonResponse('sukses', []);
} catch (Exception $e) {
    mobileServerError($e);
}
