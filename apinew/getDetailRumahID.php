<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$idrumah = $_POST['idrumah'] ?? $_GET['idrumah'] ?? '';
$kategori = $_POST['kategori'] ?? $_GET['kategori'] ?? 'umum';

$tableMap = [
    'umum'        => 'rumah_umum',
    'tradisional' => 'rumah_tradisional',
    'susun'       => 'rumah_susun',
    'khusus'      => 'rumah_khusus',
    'komersil'    => 'rumah_komersil',
    'bencana'     => 'rumah_bencana'
];

$table = $tableMap[strtolower($kategori)] ?? 'rumah_umum';

try {
    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE idRumah = :id OR id = :id2 LIMIT 1");
    $stmt->execute([':id' => $idrumah, ':id2' => $idrumah]);
    $row = $stmt->fetch();

    if ($row) {
        // Normalisasi format foto agar mengarah ke images/
        sendJsonResponse('sukses', [$row]);
    } else {
        sendJsonResponse('Data tidak ditemukan', []);
    }
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
