<?php
$actions = [];
if (cekAkses(24, 'is_create')) {
    $actions[] = ['label' => 'Tambah Rumah', 'icon' => 'la-plus', 'className' => 'button-tambah', 'url' => base_url('rumahKhusus/addrumahkhusus/')];
}
if ($this->session->userdata('isLogin') == TRUE) {
    $actions[] = ['label' => 'Cetak PDF', 'icon' => 'la-print', 'className' => 'button-cetak', 'url' => base_url('rumahKhusus/cetakKhususPDF/')];
    $actions[] = ['label' => 'Unduh Excel', 'icon' => 'la-file-excel', 'className' => 'button-export', 'url' => base_url('rumahKhusus/exportExcel/')];
}

$this->load->view('_partials/housing_data_list', [
    'icon' => 'la-key',
    'title' => 'Rumah Khusus',
    'description' => 'Data rumah khusus di Kabupaten Kampar.',
    'tableTitle' => 'Daftar Rumah Khusus',
    'tableId' => 'tabelrumahkhusus',
    'ajax' => 'rumahKhusus/getDataRumahkhusus',
    'searchPlaceholder' => 'Nama pemilik',
    'headers' => [
        ['field' => 'nama_kecamatan', 'label' => 'Kecamatan'],
        ['field' => 'nama_desa', 'label' => 'Desa'],
        ['field' => 'id_rumah', 'label' => 'ID Rumah'],
        ['field' => 'nama', 'label' => 'Nama Pemilik'],
        ['field' => 'nik', 'label' => 'NIK'],
        ['field' => 'alamat', 'label' => 'Alamat'],
        ['field' => 'tahun', 'label' => 'Tahun'],
        ['field' => 'sumber_dana', 'label' => 'Sumber Dana'],
    ],
    'actions' => $actions,
    'detail' => ['id' => 'id', 'url' => base_url('rumahKhusus/getrumahkhususid/')],
]);
