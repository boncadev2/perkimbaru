<?php
$summaryData = isset($summary) ? $summary : null;
$formatNumber = function($value) {
    return number_format((int) $value, 0, ',', '.');
};

$columnTotals = [
    'total_rumah' => $summaryData ? $summaryData->total_rumah : 0,
    'total_imb' => $summaryData ? $summaryData->total_imb : 0,
    'jumlah_rumah_umum' => $summaryData ? $summaryData->jumlah_rumah_umum : 0,
    'rumah_rlh' => $summaryData ? $summaryData->rumah_rlh : 0,
    'rumah_rtlh' => $summaryData ? $summaryData->rumah_rtlh : 0,
    'rumah_lontiok' => $summaryData ? $summaryData->rumah_lontiok : 0,
    'rumah_pabung' => $summaryData ? $summaryData->rumah_pabung : 0,
    'jumlah_komplek_komersil' => $summaryData ? $summaryData->jumlah_komplek_komersil : 0,
    'rumah_komersil' => $summaryData ? $summaryData->rumah_komersil : 0,
    'swadaya_rlh' => $summaryData ? $summaryData->swadaya_rlh : 0,
    'swadaya_bedah' => $summaryData ? $summaryData->swadaya_bedah : 0,
    'rumah_susun' => $summaryData ? $summaryData->rumah_susun : 0,
    'rumah_khusus' => $summaryData ? $summaryData->rumah_khusus : 0,
    'rumah_bencana' => $summaryData ? $summaryData->rumah_bencana : 0,
];

$summaryCards = [
    [
        'label' => 'Wilayah Desa',
        'value' => $summaryData ? $summaryData->total_wilayah : 0,
        'icon' => 'la-map-marker',
        'tone' => 'blue'
    ],
    [
        'label' => 'Total Rumah',
        'value' => $summaryData ? $summaryData->total_rumah : 0,
        'icon' => 'la-home',
        'tone' => 'green'
    ],
    [
        'label' => 'Rumah RLH',
        'value' => $summaryData ? $summaryData->rumah_rlh : 0,
        'icon' => 'la-check-circle',
        'tone' => 'teal'
    ],
    [
        'label' => 'Rumah RTLH',
        'value' => $summaryData ? $summaryData->rumah_rtlh : 0,
        'icon' => 'la-exclamation-circle',
        'tone' => 'amber'
    ],
    [
        'label' => 'Ber-IMB/PBG',
        'value' => $summaryData ? $summaryData->total_imb : 0,
        'icon' => 'la-file-signature',
        'tone' => 'slate'
    ],
    [
        'label' => 'Subsidi & Komersil',
        'value' => $summaryData ? $summaryData->rumah_komersil : 0,
        'icon' => 'la-building',
        'tone' => 'indigo'
    ],
    [
        'label' => 'Swadaya Ditangani',
        'value' => $summaryData ? $summaryData->rumah_swadaya : 0,
        'icon' => 'la-hands-helping',
        'tone' => 'cyan'
    ],
    [
        'label' => 'Terdampak Bencana',
        'value' => $summaryData ? $summaryData->rumah_bencana : 0,
        'icon' => 'la-house-damage',
        'tone' => 'red'
    ],
];
?>

<style>
    .masterdata-page {
        color: #18212f;
    }

    .masterdata-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }

    .masterdata-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .masterdata-title-icon {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef5ff;
        color: #1769aa;
        font-size: 24px;
    }

    .masterdata-title h5 {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #111827;
    }

    .masterdata-title p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .masterdata-hero-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .masterdata-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .masterdata-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .masterdata-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 92px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .05);
    }

    .masterdata-card-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .masterdata-card strong {
        display: block;
        color: #111827;
        font-size: 21px;
        line-height: 1.15;
    }

    .masterdata-card span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        margin-top: 4px;
    }

    .masterdata-card.is-blue .masterdata-card-icon { background: #eef5ff; color: #1769aa; }
    .masterdata-card.is-green .masterdata-card-icon { background: #e8f7ef; color: #167044; }
    .masterdata-card.is-teal .masterdata-card-icon { background: #e6f7f5; color: #12816f; }
    .masterdata-card.is-amber .masterdata-card-icon { background: #fff3e5; color: #a55305; }
    .masterdata-card.is-slate .masterdata-card-icon { background: #f1f5f9; color: #475569; }
    .masterdata-card.is-indigo .masterdata-card-icon { background: #eef2ff; color: #4f46e5; }
    .masterdata-card.is-cyan .masterdata-card-icon { background: #ecfeff; color: #0e7490; }
    .masterdata-card.is-red .masterdata-card-icon { background: #fef2f2; color: #b42318; }

    .masterdata-panel {
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .masterdata-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #edf2f7;
        background: #fbfcfe;
    }

    .masterdata-panel-header strong {
        display: block;
        color: #111827;
        font-size: 15px;
    }

    .masterdata-panel-header span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-top: 2px;
    }

    .masterdata-page .masterdata-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 20px 8px;
        flex-wrap: wrap;
    }

    .masterdata-page div.dt-buttons {
        float: none;
        margin: 0;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .masterdata-page .dt-button {
        margin: 0 !important;
        border-radius: 8px !important;
        padding: 9px 13px !important;
        box-shadow: none !important;
        font-weight: 800;
        border: 1px solid transparent !important;
    }

    .masterdata-page .button-cetak {
        background: #f8fafc !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    .masterdata-page .button-export {
        background: #12816f !important;
        color: #ffffff !important;
    }

    .masterdata-page .dataTables_filter {
        float: none !important;
        margin: 0 !important;
    }

    .masterdata-page .dataTables_filter label {
        margin: 0;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .masterdata-page .dataTables_filter input {
        width: 280px;
        height: 38px;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff;
        margin-left: 8px !important;
    }

    .masterdata-table-wrap {
        padding: 0 20px 8px;
        overflow-x: hidden;
        overflow-y: visible;
    }

    .masterdata-page #tabelmasterrumah {
        width: 2200px !important;
        border: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
    }

    .masterdata-page #tabelmasterrumah thead tr {
        background: #243447;
    }

    .masterdata-page #tabelmasterrumah thead th {
        color: #ffffff;
        font-size: 11px;
        letter-spacing: 0;
        text-transform: uppercase;
        border-color: rgba(255, 255, 255, .18) !important;
        padding: 11px 10px;
        text-align: center;
        vertical-align: middle;
        white-space: normal;
        line-height: 1.25;
        height: 48px;
    }

    .masterdata-page #tabelmasterrumah thead th.masterdata-head-main,
    .masterdata-page #tabelmasterrumah thead th[rowspan="2"] {
        height: 96px;
        min-height: 96px;
        padding-top: 0;
        padding-bottom: 0;
    }

    .masterdata-page .dataTables_scrollHead table thead th {
        vertical-align: middle !important;
        line-height: 1.25;
        height: 48px;
        padding: 11px 10px !important;
        box-sizing: border-box;
    }

    .masterdata-page .dataTables_scrollHead table thead th.masterdata-head-main,
    .masterdata-page .dataTables_scrollHead table thead th[rowspan="2"] {
        height: 96px !important;
        min-height: 96px;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .masterdata-page #tabelmasterrumah tfoot th,
    .masterdata-page #tabelmasterrumah tfoot td {
        background: #f1f5f9;
        border-color: #dbe5ef !important;
        color: #162033;
        font-size: 12px;
        font-weight: 900;
        padding: 13px 10px;
        text-align: center;
        vertical-align: middle;
    }

    .masterdata-page #tabelmasterrumah tfoot th:first-child {
        text-align: left;
    }

    .masterdata-page #tabelmasterrumah tfoot th:nth-child(2) {
        background: #f1f5f9;
    }

    .masterdata-page .dataTables_scrollFoot {
        display: block !important;
        max-width: 100%;
        overflow: hidden !important;
        border-top: 0 !important;
        background: #f1f5f9;
    }

    .masterdata-page .dataTables_scrollFootInner {
        width: 2200px !important;
        max-width: none !important;
        padding-right: 0 !important;
    }

    .masterdata-page .dataTables_scrollFoot table {
        width: 2200px !important;
        margin-top: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
    }

    .masterdata-page .dataTables_scrollFoot tfoot th,
    .masterdata-page .dataTables_scrollFoot tfoot td {
        background: #f1f5f9 !important;
        border-color: #dbe5ef !important;
        color: #162033 !important;
        font-size: 12px;
        font-weight: 900;
        padding: 13px 10px;
        text-align: center;
        vertical-align: middle;
    }

    .masterdata-page .dataTables_scroll {
        max-width: 100%;
        overflow: hidden;
    }

    .masterdata-page .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: hidden !important;
        border-bottom: 0 !important;
    }

    .masterdata-total-pill {
        display: inline-flex;
        min-width: 72px;
        justify-content: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #111827;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .masterdata-page #tabelmasterrumah tbody td {
        border-color: #edf2f7;
        padding: 12px 10px;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
        background: #ffffff;
    }

    .masterdata-page #tabelmasterrumah tbody tr:hover td {
        background: #f6fbfb;
    }

    .masterdata-page #tabelmasterrumah tbody td:nth-child(1),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(2) {
        font-weight: 800;
        color: #162033;
    }

    .masterdata-metric {
        display: inline-flex;
        min-width: 66px;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-weight: 800;
    }

    .masterdata-link-metric {
        cursor: pointer;
        background: #eef5ff;
        border-color: #cfe3ff;
        color: #1769aa;
    }

    .masterdata-link-metric:hover {
        background: #1769aa;
        border-color: #1769aa;
        color: #ffffff;
    }

    .masterdata-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 20px 18px;
        flex-wrap: wrap;
    }

    .masterdata-page .dataTables_length label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .masterdata-page .dataTables_length select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
    }

    .masterdata-page .dataTables_paginate {
        float: none !important;
    }

    .masterdata-page .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        margin: 0 2px !important;
        color: #334155 !important;
    }

    .masterdata-page .dataTables_paginate .paginate_button.current {
        background: #1769aa !important;
        color: #ffffff !important;
        border-color: #1769aa !important;
    }

    @media(max-width: 1200px) {
        .masterdata-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 768px) {
        .masterdata-hero,
        .masterdata-panel-header,
        .masterdata-page .masterdata-table-toolbar,
        .masterdata-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .masterdata-summary {
            grid-template-columns: 1fr;
        }

        .masterdata-hero-actions {
            justify-content: flex-start;
        }

        .masterdata-page .dataTables_filter input {
            width: 100%;
            margin: 8px 0 0 !important;
        }

        .masterdata-table-wrap {
            padding-left: 12px;
            padding-right: 12px;
        }
    }
</style>

<div class="main-panel">
    <div class="content masterdata-page">
        <div class="container-fluid">
            <section class="masterdata-hero">
                <div class="masterdata-title">
                    <span class="masterdata-title-icon"><i class="la la-database"></i></span>
                    <div>
                        <h5>Master Rumah</h5>
                        <p>Ringkasan lintas kecamatan dan desa untuk seluruh data perumahan.</p>
                    </div>
                </div>
                <div class="masterdata-hero-actions">
                    <span class="masterdata-chip"><i class="la la-server"></i> Server-side data</span>
                    <span class="masterdata-chip"><i class="la la-sync"></i> Agregasi terverifikasi</span>
                </div>
            </section>

            <section class="masterdata-summary">
                <?php foreach ($summaryCards as $card) : ?>
                    <article class="masterdata-card is-<?= $card['tone'] ?>">
                        <span class="masterdata-card-icon"><i class="la <?= $card['icon'] ?>"></i></span>
                        <div>
                            <strong><?= $formatNumber($card['value']) ?></strong>
                            <span><?= $card['label'] ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="masterdata-panel">
                <div class="masterdata-panel-header">
                    <div>
                        <strong>Rekapitulasi Per Wilayah</strong>
                        <span>Klik angka berwarna untuk membuka rincian data pada wilayah terkait.</span>
                    </div>
                </div>

                <div class="table-responsive masterdata-table-wrap">
                    <table id="tabelmasterrumah" class="table table-bordered dt-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th rowspan="2" class="masterdata-head-main">Kecamatan</th>
                                <th rowspan="2" class="masterdata-head-main">Desa</th>
                                <th rowspan="2" class="masterdata-head-main">Total Rumah Seluruhnya</th>
                                <th rowspan="2" class="masterdata-head-main">Jumlah Rumah Ber IMB/PBG</th>
                                <th colspan="3">Rumah Umum</th>
                                <th colspan="2">Rumah Tradisional</th>
                                <th colspan="2">Jumlah Rumah Subsidi & Komersil</th>
                                <th colspan="2">Jumlah Rumah Swadaya yang Ditangani</th>
                                <th rowspan="2" class="masterdata-head-main">Rumah Susun</th>
                                <th rowspan="2" class="masterdata-head-main">Rumah Khusus</th>
                                <th rowspan="2" class="masterdata-head-main">Rumah Terdampak Bencana</th>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <th>RLH</th>
                                <th>RTLH</th>
                                <th>Uma Lontiok</th>
                                <th>Uma Pabung 5</th>
                                <th>Jumlah Komplek Perumahan</th>
                                <th>Jumlah Rumah Subsidi & Komersil</th>
                                <th>RLH</th>
                                <th>Bedah Rumah</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Total Keseluruhan</th>
                                <th></th>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['total_rumah']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['total_imb']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['jumlah_rumah_umum']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_rlh']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_rtlh']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_lontiok']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_pabung']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['jumlah_komplek_komersil']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_komersil']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['swadaya_rlh']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['swadaya_bedah']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_susun']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_khusus']) ?></span></td>
                                <td><span class="masterdata-total-pill"><?= $formatNumber($columnTotals['rumah_bencana']) ?></span></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        </div>
    </div>

<script>
$(document).ready(() => {
    const canViewDetails = <?= cekAkses(2, 'is_view') ? 'true' : 'false' ?>;
    const numberFormatter = new Intl.NumberFormat('id-ID');

    function formatMetric(value) {
        const numberValue = Number(value || 0);
        return '<span class="masterdata-metric">' + numberFormatter.format(numberValue) + '</span>';
    }

    function formatLinkMetric(value, row, className) {
        const numberValue = Number(value || 0);
        const metricClass = numberValue > 0 ? ' masterdata-link-metric ' + className : '';

        return '<span class="masterdata-metric' + metricClass + '" desa="' + row.id_desa + '" kec="' + row.id_kec + '">' +
            numberFormatter.format(numberValue) +
            '</span>';
    }

    function syncMasterFooterScroll() {
        const $body = $('.masterdata-page .dataTables_scrollBody');
        const $foot = $('.masterdata-page .dataTables_scrollFoot');

        $body.off('scroll.masterdataFooter').on('scroll.masterdataFooter', function() {
            $foot.scrollLeft($(this).scrollLeft());
        });
    }

    const masterTable = $('#tabelmasterrumah').DataTable({
        dom: "<'masterdata-table-toolbar'<'masterdata-actions'B><'masterdata-search'f>>rt<'masterdata-footer'<'masterdata-length'l><'masterdata-pagination'p>>",
        scrollX: true,
        scrollCollapse: true,
        responsive: false,
        autoWidth: false,
        processing: true,
        serverSide: true,
        pageLength: 20,
        order: [[0, 'asc']],
        buttons: [
            {
                text: '<i class="la la-print"></i> Cetak',
                className: 'button-cetak btn btn-sm',
                action: function () {}
            },
            {
                text: '<i class="la la-file-excel"></i> Export',
                className: 'button-export btn btn-sm',
                action: function () {}
            },
        ],
        columnDefs: [
            { width: '160px', targets: [0, 1] },
            { className: 'text-center', targets: '_all' }
        ],
        info: false,
        lengthChange: true,
        language: {
            search: 'Cari',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat rekapitulasi...',
            zeroRecords: 'Data wilayah tidak ditemukan',
            emptyTable: 'Belum ada data master rumah',
            paginate: {
                previous: "<i class='la la-angle-left'></i>",
                next: "<i class='la la-angle-right'></i>"
            }
        },
        serverMethod: 'post',
        ajax: {
            url: '<?=base_url('masterData/getDataMaster')?>'
        },
        initComplete: function() {
            this.api().columns.adjust();
            $('.masterdata-page .dataTables_scrollFoot').show();
            syncMasterFooterScroll();
        },
        drawCallback: function() {
            this.api().columns.adjust();
            $('.masterdata-page .dataTables_scrollFoot').show();
            syncMasterFooterScroll();
        },
        columns: [
            { data: 'nama_kecamatan' },
            { data: 'nama_desa' },
            { data: 'total_rumah', render: formatMetric },
            { data: 'total_imb', render: formatMetric },
            { data: 'jumlah_rumah_umum', render: function(data, type, row) { return formatLinkMetric(data, row, 'rumahumum'); } },
            { data: 'rumah_rlh', render: function(data, type, row) { return formatLinkMetric(data, row, 'rlh'); } },
            { data: 'rumah_rtlh', render: function(data, type, row) { return formatLinkMetric(data, row, 'rtlh'); } },
            { data: 'rumah_lontiok', render: function(data, type, row) { return formatLinkMetric(data, row, 'lontiok'); } },
            { data: 'rumah_pabung', render: function(data, type, row) { return formatLinkMetric(data, row, 'pabung'); } },
            { data: 'jumlah_komplek_komersil', render: formatMetric },
            { data: 'rumah_rumah_komersil', render: formatMetric },
            { data: 'swadaya_rlh', render: formatMetric },
            { data: 'swadaya_bedah', render: formatMetric },
            { data: 'rumah_susun', render: formatMetric },
            { data: 'rumah_khusus', render: formatMetric },
            { data: 'rumah_bencana', render: formatMetric }
        ],
    });

    masterTable.columns.adjust();

    $(document).on('click', '.rlh', function() {
        if (canViewDetails) {
            window.location.href = '<?=base_url('masterData/showrlh/')?>1/' + $(this).attr('desa') + '/' + $(this).attr('kec');
        }
    });

    $(document).on('click', '.rtlh', function() {
        if (canViewDetails) {
            window.location.href = '<?=base_url('masterData/showrlh/')?>0/' + $(this).attr('desa') + '/' + $(this).attr('kec');
        }
    });

    $(document).on('click', '.rumahumum', function() {
        if (canViewDetails) {
            window.location.href = '<?=base_url('masterData/showRUmahUmum/')?>' + $(this).attr('desa') + '/' + $(this).attr('kec');
        }
    });

    $(document).on('click', '.pabung', function() {
        if (canViewDetails) {
            window.location.href = '<?=base_url('masterData/showRUmahTradisional/')?>pabung/' + $(this).attr('desa') + '/' + $(this).attr('kec');
        }
    });

    $(document).on('click', '.lontiok', function() {
        if (canViewDetails) {
            window.location.href = '<?=base_url('masterData/showRUmahTradisional/')?>lontiok/' + $(this).attr('desa') + '/' + $(this).attr('kec');
        }
    });

    $(document).on('click', '.button-export', function() {
        window.location.href = '<?=base_url('masterData/exportExcel/')?>';
    });

    $(document).on('click', '.button-cetak', function() {
        <?php if($this->session->userdata('isLogin') == TRUE){ ?>
        window.location.href = '<?=base_url('masterData/cetakMasterPDF')?>';
        <?php } ?>
    });
});
</script>
