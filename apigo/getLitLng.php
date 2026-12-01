<?php

include "koneksi.php";

header('Content-Type: application/json');

if (extension_loaded('zlib')) {
    ob_start('ob_gzhandler');
}

$sql = "
SELECT id_rumah AS id,kategori,lat,longi
FROM rumah
WHERE lat IS NOT NULL AND longi IS NOT NULL

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM tradisional
WHERE lat IS NOT NULL AND longi IS NOT NULL

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM susun
WHERE lat IS NOT NULL AND longi IS NOT NULL

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM khusus
WHERE lat IS NOT NULL AND longi IS NOT NULL

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM komersil
WHERE lat IS NOT NULL AND longi IS NOT NULL
LIMIT 100";

$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

echo json_encode([
    "message" => count($data) ? "sukses" : "tidak ada data",
    "data" => $data
]);
