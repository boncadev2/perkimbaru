<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$userid = $_POST['userid'] ?? $_GET['userid'] ?? '';
$jenis = $_POST['jenis'] ?? $_GET['jenis'] ?? 'umum';

$tableMap = [
    'umum'        => 'rumah_umum',
    'tradisional' => 'rumah_tradisional',
    'susun'       => 'rumah_susun',
    'khusus'      => 'rumah_khusus',
    'komersil'    => 'rumah_komersil',
    'bencana'     => 'rumah_bencana'
];

$table = $tableMap[strtolower($jenis)] ?? 'rumah_umum';

try {
    if (!empty($userid) && $userid !== 'admin') {
        $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE userid = :u ORDER BY id DESC");
        $stmt->execute([':u' => $userid]);
    } else {
        $stmt = $pdo->query("SELECT * FROM {$table} ORDER BY id DESC");
    }
    $rows = $stmt->fetchAll();

    $result = [];
    foreach ($rows as $r) {
        $result[] = [
            'id'             => (string)$r['id'],
            'id_rumah'       => (string)($r['idRumah'] ?? ''),
            'kategori'       => (string)($r['kategori'] ?? $jenis),
            'nama'           => (string)($r['nama'] ?? $r['namaPerumahan'] ?? $r['namaLembaga'] ?? ''),
            'nik'            => (string)($r['nik'] ?? ''),
            'alamat'         => (string)($r['alamat'] ?? ''),
            'nama_desa'      => (string)($r['desa'] ?? ''),
            'nama_kecamatan' => (string)($r['kecamatan'] ?? ''),
            'lat'            => (string)($r['lat'] ?? ''),
            'longi'          => (string)($r['longi'] ?? ''),
            'litlang'        => ($r['lat'] ?? '') . ', ' . ($r['longi'] ?? ''),
            'status'         => (string)($r['status'] ?? '1')
        ];
    }

    sendJsonResponse('sukses', $result);
} catch (Exception $e) {
    sendJsonResponse('Gagal: ' . $e->getMessage(), []);
}
