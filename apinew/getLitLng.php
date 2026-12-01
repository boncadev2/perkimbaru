<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $markers = [];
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
            $markers[] = [
                'id'       => (string)$row['id'],
                'lat'      => (float)$row['lat'],
                'longi'    => (float)$row['longi'],
                'kategori' => $row['kategori']
            ];
        }
    }

    sendJsonResponse('sukses', $markers);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
