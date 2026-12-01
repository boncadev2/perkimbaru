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
    $queries = [
        "SELECT id, lat, longi, 'umum' as kategori FROM rumah_umum WHERE lat != '' AND longi != '' AND lat != '0' AND longi != '0'",
        "SELECT id, lat, longi, 'tradisional' as kategori FROM rumah_tradisional WHERE lat != '' AND longi != '' AND lat != '0' AND longi != '0'",
        "SELECT id, lat, longi, 'susun' as kategori FROM rumah_susun WHERE lat != '' AND longi != '' AND lat != '0' AND longi != '0'",
        "SELECT id, lat, longi, 'khusus' as kategori FROM rumah_khusus WHERE lat != '' AND longi != '' AND lat != '0' AND longi != '0'",
        "SELECT id, lat, longi, 'komersil' as kategori FROM rumah_komersil WHERE lat != '' AND longi != '' AND lat != '0' AND longi != '0'"
    ];

    foreach ($queries as $sql) {
        $stmt = $pdo->query($sql);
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
                        'kategori' => $row['kategori']
                    ];
                }
            } else {
                $markers[] = [
                    'id'       => (string)$row['id'],
                    'lat'      => $lat,
                    'longi'    => $lng,
                    'kategori' => $row['kategori']
                ];
            }
        }
    }

    sendJsonResponse('sukses', $markers);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
