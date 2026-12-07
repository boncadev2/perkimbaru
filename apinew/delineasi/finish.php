<?php
include "koneksi.php";

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

$delineasiId = isset($_POST['delineasi_id']) ? (int)$_POST['delineasi_id'] : (int)($data['delineasi_id'] ?? 0);
$panjangMeter = isset($_POST['panjang_meter']) ? (float)$_POST['panjang_meter'] : (float)($data['panjang_meter'] ?? 0.0);

if ($delineasiId <= 0) {
    http_response_code(400);
    echo json_encode([
        'message' => 'Parameter delineasi_id tidak valid.',
        'error' => 1
    ]);
    exit;
}

requireMobileDelineasiOwner($pdo, $mobileUser, $delineasiId);

// 1. Ambil seluruh titik berurutan untuk menghitung LINESTRING
$pointsStmt = mysqli_prepare($conn, "SELECT latitude, longitude FROM delineasi_points WHERE delineasi_id = ? ORDER BY urutan ASC");
mysqli_stmt_bind_param($pointsStmt, "i", $delineasiId);
mysqli_stmt_execute($pointsStmt);
$pointsResult = mysqli_stmt_get_result($pointsStmt);

$coordPairs = [];
$totalPoints = 0;
while ($row = mysqli_fetch_assoc($pointsResult)) {
    $totalPoints++;
    // MySQL 8.4 SRID 4326 menggunakan axis order (latitude, longitude)
    $coordPairs[] = sprintf("%.7f %.7f", $row['latitude'], $row['longitude']);
}
mysqli_stmt_close($pointsStmt);

mysqli_begin_transaction($conn);

// 2. Bangun LINESTRING jika terdapat minimal 2 titik valid
if (count($coordPairs) >= 2) {
    $wkt = "LINESTRING(" . implode(", ", $coordPairs) . ")";
    $geomSql = "INSERT INTO delineasi_geometry (delineasi_id, geometry) 
                VALUES (?, ST_GeomFromText(?, 4326))
                ON DUPLICATE KEY UPDATE geometry = VALUES(geometry)";
    $geomStmt = mysqli_prepare($conn, $geomSql);
    if ($geomStmt) {
        mysqli_stmt_bind_param($geomStmt, "is", $delineasiId, $wkt);
        mysqli_stmt_execute($geomStmt);
        mysqli_stmt_close($geomStmt);
    }
}

// 3. Update status sesi menjadi FINISHED
$updateSql = "UPDATE delineasi 
              SET status = 'FINISHED', 
                  finished_at = NOW(), 
                  total_titik = ?, 
                  panjang_meter = ? 
              WHERE id = ?";
$updateStmt = mysqli_prepare($conn, $updateSql);
mysqli_stmt_bind_param($updateStmt, "idi", $totalPoints, $panjangMeter, $delineasiId);
mysqli_stmt_execute($updateStmt);
mysqli_stmt_close($updateStmt);

mysqli_commit($conn);

// 4. Ambil data mutakhir
$resStmt = mysqli_prepare($conn, "SELECT id, user_id, nama, lokasi, deskripsi, jenis_geometri, status, total_titik, panjang_meter, created_at, finished_at FROM delineasi WHERE id = ?");
mysqli_stmt_bind_param($resStmt, "i", $delineasiId);
mysqli_stmt_execute($resStmt);
$finalRes = mysqli_stmt_get_result($resStmt);
$finalData = mysqli_fetch_assoc($finalRes);
mysqli_stmt_close($resStmt);

echo json_encode([
    'message' => 'sukses',
    'data' => $finalData
]);
