<?php
$this->load->view('admin/swadayaList', [
    'title' => 'Rumah Tidak Layak Huni',
    'description' => 'Daftar rumah tidak layak huni terverifikasi berdasarkan wilayah.',
    'tableUrl' => 'swadaya/getDataRTLH',
    'detailUrl' => 'swadaya/getrtlhid/',
    'addUrl' => null,
    'printUrl' => 'swadaya/cetakRtlhPDF',
    'exportUrl' => 'swadaya/exportExcelRTLH',
    'showsFunding' => false,
]);
