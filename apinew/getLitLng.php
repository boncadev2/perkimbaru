<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $markers = [];
    $tables = mobileHousingTables($mobileUser);
    unset($tables['bencana']);
    foreach ($tables as $kind => $table) {
        $stmt = $pdo->query("SELECT id, lat, longi FROM $table WHERE lat <> '' AND longi <> '' AND lat <> '0' AND longi <> '0'");
        while ($row = $stmt->fetch()) {
            $markers[] = [
                'id'       => (string)$row['id'],
                'lat'      => (float)$row['lat'],
                'longi'    => (float)$row['longi'],
                'kategori' => $kind
            ];
        }
    }

    sendJsonResponse('sukses', $markers);
} catch (Exception $e) {
    mobileServerError($e);
}
