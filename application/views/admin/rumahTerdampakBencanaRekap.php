<?php
$this->load->view('_partials/bencana_data_list', [
    'page' => 'rekap',
    'icon' => 'la-chart-bar',
    'description' => 'Rekap kerusakan rumah dan rencana penanganan di Kabupaten Kampar.',
    'tableTitle' => 'Rekap Data Rutena',
    'endpoint' => 'getDataRumaBencanaRekap',
    'export' => 'Rekap',
    'searchPlaceholder' => 'Kecamatan, desa, atau bencana',
    'headers' => [
        ['field' => 'nama_kecamatan', 'label' => 'Kecamatan'],
        ['field' => 'nama_desa', 'label' => 'Desa'],
        ['field' => 'jenis_bencana', 'label' => 'Jenis Bencana'],
        ['field' => 'tahun_kejadian', 'label' => 'Tanggal Kejadian'],
        ['label' => 'Kerusakan Rumah (Unit)', 'columns' => ['rusak_berat' => 'Berat', 'rusak_sedang' => 'Sedang', 'rusak_ringan' => 'Ringan']],
        ['field' => 'rencana_penanganan', 'label' => 'Rencana Penanganan'],
    ],
]);
