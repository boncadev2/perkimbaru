<?php
$this->load->view('admin/swadayaList', [
    'title' => 'Swadaya Peningkatan Kualitas',
    'description' => 'Data peningkatan kualitas rumah berdasarkan wilayah.',
    'tableUrl' => 'swadaya/getDataPeningkatanKualitas',
    'detailUrl' => 'swadaya/getPeningkatanKualitasId/',
    'addUrl' => cekAkses(21, 'is_create') ? 'swadaya/addPeningkatanKualitas' : null,
    'printUrl' => 'swadaya/cetakPeningkatanPDF',
    'exportUrl' => 'swadaya/exportExcelPeningkatan',
    'showsFunding' => true,
]);
