<?php
include "koneksi.php";

$userId = isset($_GET['user_id']) ? $_GET['user_id'] : ($_POST['user_id'] ?? null);

if (!empty($userId) && is_numeric($userId)) {
    $sql = "SELECT id, user_id, nama, lokasi, deskripsi, jenis_geometri, status, total_titik, panjang_meter, created_at, finished_at 
            FROM delineasi 
            WHERE user_id = ? OR user_id IS NULL
            ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    $uid = (int)$userId;
    mysqli_stmt_bind_param($stmt, "i", $uid);
} else {
    $sql = "SELECT id, user_id, nama, lokasi, deskripsi, jenis_geometri, status, total_titik, panjang_meter, created_at, finished_at 
            FROM delineasi 
            ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['total_titik'] = (int)$row['total_titik'];
    $row['panjang_meter'] = (float)$row['panjang_meter'];
    $list[] = $row;
}
mysqli_stmt_close($stmt);

echo json_encode([
    'message' => 'sukses',
    'total' => count($list),
    'data' => $list
]);
