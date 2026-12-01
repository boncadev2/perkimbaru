<?php

include "koneksi.php";

header("Content-Type: application/json");

$minLat = isset($_GET['minLat']) ? (double)$_GET['minLat'] : -90;
$maxLat = isset($_GET['maxLat']) ? (double)$_GET['maxLat'] : 90;
$minLng = isset($_GET['minLng']) ? (double)$_GET['minLng'] : -180;
$maxLng = isset($_GET['maxLng']) ? (double)$_GET['maxLng'] : 180;

$sql = "

SELECT id_rumah AS id,kategori,lat,longi
FROM rumah
WHERE lat BETWEEN $minLat AND $maxLat
AND longi BETWEEN $minLng AND $maxLng

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM tradisional
WHERE lat BETWEEN $minLat AND $maxLat
AND longi BETWEEN $minLng AND $maxLng

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM susun
WHERE lat BETWEEN $minLat AND $maxLat
AND longi BETWEEN $minLng AND $maxLng

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM khusus
WHERE lat BETWEEN $minLat AND $maxLat
AND longi BETWEEN $minLng AND $maxLng

UNION ALL

SELECT id_rumah,kategori,lat,longi
FROM komersil
WHERE lat BETWEEN $minLat AND $maxLat
AND longi BETWEEN $minLng AND $maxLng
LIMIT 1000
";

$result = mysqli_query($conn,$sql);

$data=[];

while($row=mysqli_fetch_assoc($result)){
    $data[]=$row;
}

echo json_encode([
    "message"=>"sukses",
    "data"=>$data
]);

