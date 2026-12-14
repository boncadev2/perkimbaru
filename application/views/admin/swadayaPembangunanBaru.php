<?php
$this->load->view('admin/swadayaList', [
    'title' => 'Swadaya Pembangunan Baru',
    'description' => 'Data pembangunan rumah layak huni berdasarkan wilayah.',
    'tableUrl' => 'swadaya/getDataPembangunanBaru',
    'detailUrl' => 'swadaya/getPembangunanBaruId/',
    'addUrl' => cekAkses(20, 'is_create') ? 'swadaya/addRumahPembangunanBaru' : null,
    'printUrl' => 'swadaya/cetakPembangunanBaruPDF',
    'exportUrl' => 'swadaya/exportExcelPembangunanBaru',
    'showsFunding' => true,
]);
