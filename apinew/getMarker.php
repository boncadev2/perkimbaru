<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$minLat = isset($_POST['minLat']) ? (float)$_POST['minLat'] : null;
$maxLat = isset($_POST['maxLat']) ? (float)$_POST['maxLat'] : null;
$minLng = isset($_POST['minLng']) ? (float)$_POST['minLng'] : null;
$maxLng = isset($_POST['maxLng']) ? (float)$_POST['maxLng'] : null;

try {
    $markers = [];

    // Query dari berbagai tabel kategori perumahan
    $tables = mobileHousingTables($mobileUser);
    unset($tables['bencana']);
    foreach ($tables as $kind => $table) {
        $stmt = $pdo->query("SELECT id, lat, longi FROM $table WHERE lat <> '' AND longi <> '' AND lat <> '0' AND longi <> '0'");
        while ($row = $stmt->fetch()) {
            $lat = (float)$row['lat'];
            $lng = (float)$row['longi'];

            // Jika ada filter bounding box map
            if ($minLat !== null && $maxLat !== null && $minLng !== null && $maxLng !== null) {
                if ($lat >= $minLat && $lat <= $maxLat && $lng >= $minLng && $lng <= $maxLng) {
                    $markers[] = [
                        'id'       => (string)$row['id'],
                        'lat'      => $lat,
                        'longi'    => $lng,
                        'kategori' => $kind
                    ];
                }
            } else {
                $markers[] = [
                    'id'       => (string)$row['id'],
                    'lat'      => $lat,
                    'longi'    => $lng,
                    'kategori' => $kind
                ];
            }
        }
    }

    sendJsonResponse('sukses', $markers);
} catch (Exception $e) {
    mobileServerError($e);
}
