<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">

<style>
    .housing-list .swadaya-table { --housing-table-min-width: 760px; table-layout: fixed; }
    .housing-list .swadaya-funding-table { --housing-table-min-width: 900px; }
    .housing-list .swadaya-rtlh-table { --housing-table-min-width: 840px; }
    .housing-list .swadaya-table th, .housing-list .swadaya-table td { box-sizing: border-box; }
    .swadaya-list .housing-list-table-toolbar { justify-content: flex-end; }
    .swadaya-list .housing-list-search { margin-right: 0; }

    .swadaya-table .swadaya-location { width: 98px; }
    .swadaya-table .swadaya-owner { width: 126px; }
    .swadaya-table .swadaya-nik { width: 146px; }
    .swadaya-table .swadaya-year { width: 64px; }
    .swadaya-table .swadaya-amount { width: 99px; }
    .swadaya-table .swadaya-source { width: 94px; }
    .swadaya-table .swadaya-status { width: 76px; }

    .swadaya-rtlh-table .swadaya-location { width: 14%; }
    .swadaya-rtlh-table .swadaya-code, .swadaya-rtlh-table .swadaya-address { width: 16%; }
    .swadaya-rtlh-table .swadaya-owner { width: 21%; }
    .swadaya-rtlh-table .swadaya-nik { width: 19%; }
    .housing-list .swadaya-rtlh-table th { vertical-align: middle; }
    .housing-list .swadaya-rtlh-table tbody td + td { border-left: 1px solid #eef2f7; }
    .housing-list .swadaya-rtlh-table td.swadaya-address { white-space: normal; }
    .swadaya-rtlh-table .swadaya-identifier { font-variant-numeric: tabular-nums; }

    .housing-list .swadaya-table .swadaya-year,
    .housing-list .swadaya-table .swadaya-status { text-align: center; }
    .housing-list .swadaya-table .swadaya-amount { text-align: right; font-variant-numeric: tabular-nums; }
    .housing-list .swadaya-table th.sorting_disabled { padding-right: 10px; }
    .swadaya-table .housing-list-status.is-in-progress { background: #fff3e5; color: #9a3412; }
    .swadaya-table .housing-list-status.is-complete { background: #e8f7ef; color: #166534; }
</style>

<div class="main-panel">
    <div class="content housing-list swadaya-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="swadaya-title">
                <span class="housing-list-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                <div>
                    <h1 id="swadaya-title"><?= html_escape($title) ?></h1>
                    <p><?= html_escape($description) ?></p>
                </div>
            </section>

            <section class="housing-list-panel" aria-labelledby="swadaya-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="swadaya-list-title">Daftar Rumah</h2>
                    <p>
                        Klik baris untuk membuka detail.
                        <span class="housing-list-scroll-hint">Geser tabel untuk melihat kolom lainnya.</span>
                    </p>
                </header>

                <table id="tabelrtlh" class="table housing-list-table housing-list-clickable swadaya-table <?= $showsFunding ? 'swadaya-funding-table' : 'swadaya-rtlh-table' ?>" aria-labelledby="swadaya-list-title">
                    <thead>
                        <tr>
                            <th scope="col" class="swadaya-location">Kecamatan</th>
                            <th scope="col" class="swadaya-location">Desa</th>
                            <?php if (!$showsFunding): ?>
                                <th scope="col" class="swadaya-code">ID Rumah</th>
                            <?php endif; ?>
                            <th scope="col" class="swadaya-owner">Nama Pemilik</th>
                            <th scope="col" class="swadaya-nik">NIK</th>
                            <th scope="col" class="swadaya-address">Alamat</th>
                            <?php if ($showsFunding): ?>
                                <th scope="col" class="swadaya-year">Tahun</th>
                                <th scope="col" class="swadaya-amount">Dana (Rp)</th>
                                <th scope="col" class="swadaya-source">Sumber Dana</th>
                                <th scope="col" class="swadaya-status">Status</th>
                            <?php endif; ?>
                            <th scope="col">ID</th>
                        </tr>
                    </thead>
                </table>
                <div class="swadaya-table-footer table-pagination"></div>
            </section>
        </div>
    </div>

<script>
$(function () {
    const table = $('#tabelrtlh');
    const text = $.fn.dataTable.render.text();
    const detailUrl = <?= json_encode(base_url($detailUrl), JSON_HEX_TAG) ?>;

    const listData = table.DataTable({
        dom: "<'housing-list-table-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt>lp",
        buttons: [
            <?php if ($addUrl): ?>
            {
                text: '<i class="la la-plus-circle" aria-hidden="true"></i> Tambah',
                className: 'button-tambah btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($addUrl), JSON_HEX_TAG) ?>; }
            },
            <?php endif; ?>
            {
                text: '<i class="la la-print" aria-hidden="true"></i> Cetak',
                className: 'button-cetak btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($printUrl), JSON_HEX_TAG) ?>; }
            },
            {
                text: '<i class="la la-file-excel" aria-hidden="true"></i> Export Excel',
                className: 'button-export btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($exportUrl), JSON_HEX_TAG) ?>; }
            }
        ],
        processing: true,
        serverSide: true,
        info: false,
        responsive: false,
        autoWidth: false,
        pageLength: 10,
        order: [[0, 'asc']],
        ajax: {url: <?= json_encode(base_url($tableUrl), JSON_HEX_TAG) ?>, type: 'POST'},
        language: {
            search: 'Cari',
            searchPlaceholder: 'Nama pemilik',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat data...',
            zeroRecords: 'Data rumah tidak ditemukan',
            emptyTable: 'Belum ada data rumah',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        columns: [
            {data: 'nama_kecamatan', render: text, defaultContent: '—'},
            {data: 'nama_desa', render: text, defaultContent: '—'},
            <?php if (!$showsFunding): ?>
            {data: 'id_rumah', render: text, defaultContent: '—', className: 'swadaya-identifier'},
            <?php endif; ?>
            {data: 'nama', render: text, defaultContent: '—'},
            {data: 'nik', render: text, defaultContent: '—', className: 'housing-list-nowrap'},
            {data: 'alamat', render: text, defaultContent: '—', className: 'swadaya-address'},
            <?php if ($showsFunding): ?>
            {data: 'tahun', render: text, defaultContent: '—', className: 'swadaya-year'},
            {data: 'jumlah_dana', render: text, defaultContent: '—', className: 'swadaya-amount housing-list-nowrap', orderable: false, searchable: false},
            {data: 'sumber_dana', render: text, defaultContent: '—'},
            {
                data: 'status_swadaya',
                orderable: false,
                searchable: false,
                className: 'swadaya-status',
                render: function (data, type) {
                    if (type !== 'display') return data;

                    return data === 'Selesai'
                        ? '<span class="housing-list-status is-complete">Selesai</span>'
                        : '<span class="housing-list-status is-in-progress">Proses</span>';
                }
            },
            <?php endif; ?>
            {data: 'id', visible: false, searchable: false}
        ],
        createdRow: function (row, data) {
            if (data.id) row.tabIndex = 0;
        },
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.swadaya-table-footer');
            wrapper.find('.housing-list-table-scroll').attr({
                tabindex: 0,
                role: 'region',
                'aria-labelledby': 'swadaya-list-title'
            });
        }
    });

    table.on('click', 'tbody tr', function (event) {
        if ($(event.target).closest('a').length) return;

        const row = listData.row(this).data();
        if (row && row.id) {
            window.location.href = detailUrl + encodeURIComponent(row.id);
        }
    });

    table.on('keydown', 'tbody tr', function (event) {
        if (event.target === this && event.key === 'Enter') this.click();
    });
});
</script>
