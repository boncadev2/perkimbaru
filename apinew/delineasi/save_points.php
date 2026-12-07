<?php
include "koneksi.php";

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    // Coba baca dari POST form-data jika di-encode sebagai string JSON
    if (isset($_POST['json'])) {
        $data = json_decode($_POST['json'], true);
    }
}

if (!isset($data['delineasi_id']) || empty($data['points']) || !is_array($data['points'])) {
    http_response_code(400);
    echo json_encode([
        'message' => 'Parameter tidak valid. Diperlukan delineasi_id dan array points.',
        'error' => 1
    ]);
    exit;
}

$delineasiId = (int)$data['delineasi_id'];
$points = $data['points'];

requireMobileDelineasiOwner($pdo, $mobileUser, $delineasiId);

// 1. Verifikasi delineasi_id ada
$checkStmt = mysqli_prepare($conn, "SELECT id FROM delineasi WHERE id = ?");
mysqli_stmt_bind_param($checkStmt, "i", $delineasiId);
mysqli_stmt_execute($checkStmt);
$res = mysqli_stmt_get_result($checkStmt);
if (mysqli_num_rows($res) === 0) {
    http_response_code(404);
    echo json_encode([
        'message' => 'Kegiatan delineasi dengan ID tersebut tidak ditemukan.',
        'error' => 1
    ]);
    mysqli_stmt_close($checkStmt);
    exit;
}
mysqli_stmt_close($checkStmt);

// 2. Mulai Database Transaction untuk integritas batch
mysqli_begin_transaction($conn);

$insertSql = "INSERT INTO delineasi_points 
    (delineasi_id, urutan, latitude, longitude, accuracy, altitude, timestamp_gps) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE 
    latitude = VALUES(latitude),
    longitude = VALUES(longitude),
    accuracy = VALUES(accuracy),
    altitude = VALUES(altitude),
    timestamp_gps = VALUES(timestamp_gps)";

$stmt = mysqli_prepare($conn, $insertSql);
if (!$stmt) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode([
        'message' => 'Gagal menyiapkan query batch',
        'error' => 1
    ]);
    exit;
}

$syncedCount = 0;
foreach ($points as $p) {
    $urutan = (int)($p['urutan'] ?? 0);
    $lat = (float)($p['latitude'] ?? 0);
    $lng = (float)($p['longitude'] ?? 0);
    $accuracy = isset($p['accuracy']) ? (float)$p['accuracy'] : null;
    $altitude = isset($p['altitude']) ? (float)$p['altitude'] : null;
    $timeGps = !empty($p['timestamp_gps']) ? $p['timestamp_gps'] : null;

    // Validasi range koordinat
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180 || $urutan <= 0) {
        continue; // Lewati titik yang cacat
    }

    mysqli_stmt_bind_param($stmt, "iidddds", $delineasiId, $urutan, $lat, $lng, $accuracy, $altitude, $timeGps);
    if (mysqli_stmt_execute($stmt)) {
        $syncedCount++;
    }
}
mysqli_stmt_close($stmt);

// 3. Update total_titik pada tabel utama
$countSql = "UPDATE delineasi SET total_titik = (SELECT COUNT(*) FROM delineasi_points WHERE delineasi_id = ?) WHERE id = ?";
$countStmt = mysqli_prepare($conn, $countSql);
mysqli_stmt_bind_param($countStmt, "ii", $delineasiId, $delineasiId);
mysqli_stmt_execute($countStmt);
mysqli_stmt_close($countStmt);

// Ambil total titik saat ini
$totalStmt = mysqli_prepare($conn, "SELECT total_titik FROM delineasi WHERE id = ?");
mysqli_stmt_bind_param($totalStmt, "i", $delineasiId);
mysqli_stmt_execute($totalStmt);
$totalRes = mysqli_stmt_get_result($totalStmt);
$totalRow = mysqli_fetch_assoc($totalRes);
$totalTitik = $totalRow['total_titik'] ?? $syncedCount;
mysqli_stmt_close($totalStmt);

mysqli_commit($conn);

echo json_encode([
    'message' => 'sukses',
    'delineasi_id' => $delineasiId,
    'synced_count' => $syncedCount,
    'total_titik' => (int)$totalTitik
]);
