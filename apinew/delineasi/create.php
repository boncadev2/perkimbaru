<?php
include "koneksi.php";

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

$userId = isset($_POST['user_id']) ? $_POST['user_id'] : ($data['user_id'] ?? null);
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : trim($data['nama'] ?? '');
$lokasi = isset($_POST['lokasi']) ? trim($_POST['lokasi']) : trim($data['lokasi'] ?? '');
$deskripsi = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : trim($data['deskripsi'] ?? '');

if (empty($nama)) {
    http_response_code(400);
    echo json_encode([
        'message' => 'Nama kegiatan wajib diisi',
        'error' => 1
    ]);
    exit;
}

if (strlen($nama) > 150) {
    $nama = substr($nama, 0, 150);
}

// Prepared Statement
$sql = "INSERT INTO delineasi (user_id, nama, lokasi, deskripsi, jenis_geometri, status) VALUES (?, ?, ?, ?, 'LINESTRING', 'RECORDING')";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'message' => 'Gagal menyiapkan query: ' . mysqli_error($conn),
        'error' => 1
    ]);
    exit;
}

$userIdParam = (!empty($userId) && is_numeric($userId)) ? (int)$userId : null;
mysqli_stmt_bind_param($stmt, "isss", $userIdParam, $nama, $lokasi, $deskripsi);

if (mysqli_stmt_execute($stmt)) {
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    echo json_encode([
        'message' => 'sukses',
        'data' => [
            'id' => $newId,
            'user_id' => $userIdParam,
            'nama' => $nama,
            'lokasi' => $lokasi,
            'deskripsi' => $deskripsi,
            'status' => 'RECORDING',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'message' => 'Gagal menyimpan kegiatan delineasi: ' . mysqli_stmt_error($stmt),
        'error' => 1
    ]);
    mysqli_stmt_close($stmt);
}
