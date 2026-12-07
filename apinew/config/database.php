<?php
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/access.php';

ini_set('display_errors', '0');
set_exception_handler('mobileServerError');
header('Cache-Control: no-store');

function mobileDatabase(?string $database = null): PDO
{
    $host = getenv('PERKIM_DB_HOST') ?: 'localhost';
    $port = (int)(getenv('PERKIM_DB_PORT') ?: 3306);
    $database = $database ?: getenv('PERKIM_DB_NAME');
    return new PDO("mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
        getenv('PERKIM_DB_USER') ?: '', getenv('PERKIM_DB_PASSWORD') ?: '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

try {
    $pdo = mobileDatabase();
    $authPdo = $pdo;
    $mobileUser = authorizeMobileRoute($pdo);
    $housingDatabase = getenv('PERKIM_MOBILE_DB_NAME');
    if ($housingDatabase && isMobileHousingRoute(mobileRoute())) {
        $pdo = mobileDatabase($housingDatabase);
    }
} catch (Throwable $e) {
    mobileServerError($e);
}
