<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        'message' => 'Parameter id tidak valid',
        'error' => 1
    ]);
    exit;
}

requireMobileDelineasiOwner($pdo, $mobileUser, $id);

$sql = "SELECT id, user_id, nama, lokasi, deskripsi, jenis_geometri, status, total_titik, panjang_meter, created_at, finished_at 
        FROM delineasi 
        WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['total_titik'] = (int)$row['total_titik'];
    $row['panjang_meter'] = (float)$row['panjang_meter'];
    mysqli_stmt_close($stmt);

    echo json_encode([
        'message' => 'sukses',
        'data' => $row
    ]);
} else {
    mysqli_stmt_close($stmt);
    http_response_code(404);
    echo json_encode([
        'message' => 'Kegiatan delineasi tidak ditemukan',
        'error' => 1
    ]);
}
