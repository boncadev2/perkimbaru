<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/response.php';

$jenis = $_POST['jenis'] ?? $_GET['jenis'] ?? 'umum';
$page = isset($_POST['page']) ? max(1, (int)$_POST['page']) : 1;
$limit = isset($_POST['limit']) ? max(1, min(100, (int)$_POST['limit'])) : 50;
$keyword = trim($_POST['keyword'] ?? $_GET['keyword'] ?? '');
$offset = ($page - 1) * $limit;

// Mapping jenis ke nama tabel
$tableMap = [
    'umum'        => 'rumah_umum',
    'tradisional' => 'rumah_tradisional',
    'susun'       => 'rumah_susun',
    'khusus'      => 'rumah_khusus',
    'komersil'    => 'rumah_komersil',
    'bencana'     => 'mobile_rumah_bencana'
];

$table = $tableMap[strtolower($jenis)] ?? 'rumah_umum';

try {
    $whereClause = "";
    $params = [];

    if (!empty($keyword)) {
        if ($table === 'rumah_susun') {
            $whereClause = " WHERE namaLembaga LIKE :kw OR alamat LIKE :kw2 ";
            $params[':kw'] = "%$keyword%";
            $params[':kw2'] = "%$keyword%";
        } else if ($table === 'rumah_komersil') {
            $whereClause = " WHERE namaPerumahan LIKE :kw OR namaDevelover LIKE :kw2 ";
            $params[':kw'] = "%$keyword%";
            $params[':kw2'] = "%$keyword%";
        } elseif ($table === 'mobile_rumah_bencana') {
            $whereClause = ' WHERE nik LIKE :kw';
            $params[':kw'] = "%$keyword%";
        } else {
            $whereClause = " WHERE nama LIKE :kw OR nik LIKE :kw2 OR alamat LIKE :kw3 ";
            $params[':kw'] = "%$keyword%";
            $params[':kw2'] = "%$keyword%";
            $params[':kw3'] = "%$keyword%";
        }
    }

    $sql = "SELECT * FROM {$table} {$whereClause} ORDER BY id DESC LIMIT {$limit} OFFSET {$offset}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $result = [];
    foreach ($rows as $r) {
        $item = [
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
        $result[] = $item;
    }

    sendJsonResponse('sukses', $result);
} catch (Exception $e) {
    mobileServerError($e);
}
