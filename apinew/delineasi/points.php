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

$sql = "SELECT id, delineasi_id, urutan, latitude, longitude, accuracy, altitude, timestamp_gps, created_at 
        FROM delineasi_points 
        WHERE delineasi_id = ? 
        ORDER BY urutan ASC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$points = [];
while ($row = mysqli_fetch_assoc($result)) {
    $points[] = [
        'id' => (int)$row['id'],
        'delineasi_id' => (int)$row['delineasi_id'],
        'urutan' => (int)$row['urutan'],
        'latitude' => (float)$row['latitude'],
        'longitude' => (float)$row['longitude'],
        'accuracy' => $row['accuracy'] !== null ? (float)$row['accuracy'] : null,
        'altitude' => $row['altitude'] !== null ? (float)$row['altitude'] : null,
        'timestamp_gps' => $row['timestamp_gps']
    ];
}
mysqli_stmt_close($stmt);

echo json_encode([
    'message' => 'sukses',
    'total' => count($points),
    'data' => $points
]);
