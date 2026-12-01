<?php 
$isDocker = file_exists('/.dockerenv') || (isset($_SERVER['DOCKER_CONTAINER']));

$dbhost = $isDocker ? 'mysql' : 'localhost';
$dbuser = $isDocker ? 'root' : 'root';
$dbpass = $isDocker ? 'root_password' : 'Ghaisan2019';
$dbname = 'sipz1328_gis';

$conn = @mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn && $isDocker) {
    $conn = @mysqli_connect('mysql', 'perkim', 'perkim_password', 'sipz1328_gis');
}
if (!$conn && !$isDocker) {
    $conn = @mysqli_connect('127.0.0.1', 'root', 'root_password', 'sipz1328_gis', 3307);
}
if (!$conn && !$isDocker) {
    $conn = @mysqli_connect('localhost', 'root', '', 'sipz1328_gis');
}

if (!$conn && mysqli_connect_errno()) {
    error_log("Koneksi database gagal : " . mysqli_connect_error());
}
?>
