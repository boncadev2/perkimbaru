<?php
$this->load->view('_partials/bencana_data_list', [
    'page' => 'ditangani',
    'icon' => 'la-check-circle',
    'description' => 'Rumah terdampak bencana yang sudah mendapat penanganan di Kabupaten Kampar.',
    'tableTitle' => 'Daftar Rumah yang Sudah Ditangani',
    'endpoint' => 'getDataRumaBencanaTangani',
    'export' => 'Ditangani',
    'searchPlaceholder' => 'Nama pemilik',
    'detailId' => 'id_bencana',
    'headers' => [
        ['field' => 'nama_kecamatan', 'label' => 'Kecamatan'],
        ['field' => 'nama_desa', 'label' => 'Desa'],
        ['field' => 'id_rumah', 'label' => 'Kode Rumah'],
        ['field' => 'nama', 'label' => 'Nama Pemilik'],
        ['field' => 'nik', 'label' => 'NIK'],
        ['field' => 'alamat', 'label' => 'Alamat'],
        ['field' => 'tahun_terlayani', 'label' => 'Tahun Penanganan'],
        ['field' => 'jumlah_dana', 'label' => 'Dana'],
        ['field' => 'sumber_dana', 'label' => 'Sumber Dana'],
    ],
]);
