<?php
$loggedIn = $this->session->userdata('isLogin') == TRUE;
$navigation = [];
foreach ([
    'rekap' => ['Rekap Data Rutena', 'RumahTerdampakBencana/rekap'],
    'inventarisasi' => ['Inventarisasi Rutena', 'RumahTerdampakBencana'],
    'ditangani' => ['Sudah Ditangani', 'RumahTerdampakBencana/tangani'],
] as $key => [$label, $url]) {
    if (!$loggedIn && $key !== 'rekap') {
        continue;
    }
    $navigation[] = ['label' => $label, 'url' => $url, 'current' => $key === $page];
}
$actions = $loggedIn ? [
    ['label' => 'Cetak PDF', 'icon' => 'la-print', 'className' => 'button-cetak', 'url' => base_url('RumahTerdampakBencana/cetak' . $export . 'PDF/')],
    ['label' => 'Unduh Excel', 'icon' => 'la-file-excel', 'className' => 'button-export', 'url' => base_url('RumahTerdampakBencana/exportExcel' . $export . '/')],
] : [];

$this->load->view('_partials/housing_data_list', [
    'navigation' => count($navigation) > 1 ? $navigation : [],
    'icon' => $icon,
    'title' => 'Rumah Terdampak Bencana',
    'description' => $description,
    'tableTitle' => $tableTitle,
    'tableId' => 'tabelrumahterdampakbencana',
    'ajax' => 'RumahTerdampakBencana/' . $endpoint,
    'searchPlaceholder' => $searchPlaceholder,
    'headers' => $headers,
    'actions' => $actions,
    'detail' => $loggedIn && isset($detailId) ? [
        'id' => $detailId,
        'url' => base_url('RumahTerdampakBencana/getrumahterdampakbencanaid/'),
    ] : null,
]);
