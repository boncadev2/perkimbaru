<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

try {
    $qUmum = $pdo->query("SELECT COUNT(*) FROM rumah_umum")->fetchColumn();
    $qTrad = $pdo->query("SELECT COUNT(*) FROM rumah_tradisional")->fetchColumn();
    $qSusun = $pdo->query("SELECT COUNT(*) FROM rumah_susun")->fetchColumn();
    $qKhusus = $pdo->query("SELECT COUNT(*) FROM rumah_khusus")->fetchColumn();
    $qKomersil = $pdo->query("SELECT COUNT(*) FROM rumah_komersil")->fetchColumn();
    $qBencana = $pdo->query("SELECT COUNT(*) FROM rumah_bencana")->fetchColumn();

    $total = (int)$qUmum + (int)$qTrad + (int)$qSusun + (int)$qKhusus + (int)$qKomersil + (int)$qBencana;

    sendJsonResponse('sukses', [
        [
            'nama'   => 'Total Keseluruhan',
            'jumlah' => (string)$total
        ]
    ]);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), [['nama' => 'Total', 'jumlah' => '0']]);
}
