<?php
$traditionalTitle = $traditionalTitle ?? 'Rumah Tradisional';
$traditionalDescription = $traditionalDescription ?? 'Data rumah tradisional di Kabupaten Kampar.';
$traditionalDataUrl = $traditionalDataUrl ?? 'rumahTradisional/getDataRumahTradisional';
$traditionalDetailUrl = $traditionalDetailUrl ?? 'rumahTradisional/getRumahLontiokId/';
$traditionalAddUrl = $traditionalAddUrl ?? 'rumahTradisional/addrumahtradisional/';
$traditionalExportUrl = $traditionalExportUrl ?? 'rumahTradisional/exportExcelTradisional/';
$traditionalPrintUrl = $traditionalPrintUrl ?? 'rumahTradisional/cetakTradisionalPDF/all';
?>

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">

<style>
    .traditional-toolbar { justify-content: flex-end; gap: 8px; }
    .traditional-toolbar .housing-list-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 1 auto;
        min-width: 0;
        max-width: 100%;
        margin-right: 0;
    }
    .traditional-toolbar .dataTables_filter { min-width: 0; }
    .traditional-toolbar .button-tambah { flex: none; }

    .housing-list .traditional-table {
        --traditional-photo-width: 360px;
        --housing-table-min-width: calc(750px + var(--traditional-photo-width));
        table-layout: fixed;
    }

    .housing-list .traditional-table th,
    .housing-list .traditional-table td { box-sizing: border-box; }

    .traditional-table .photo-column { width: calc(var(--traditional-photo-width) + 20px); }
    .traditional-table .location-column { width: 112px; }
    .traditional-table .code-column { width: 108px; }
    .traditional-table .owner-column { width: 108px; }
    .traditional-table .type-column { width: 104px; }
    .traditional-table .year-column { width: 90px; }
    .traditional-table .status-column { width: 96px; }
    .housing-list .traditional-table .photo-column,
    .housing-list .traditional-table .year-column,
    .housing-list .traditional-table .status-column { text-align: center; }
    .housing-list .traditional-table th:not(.sorting_disabled).year-column { padding-right: 22px; }
    .housing-list .traditional-table th.sorting_disabled { padding-right: 10px; }
    .traditional-table .rumah-tradisional-photo {
        display: block;
        width: var(--traditional-photo-width);
        max-width: none;
        height: 240px;
        margin: 0 auto;
        border-radius: 6px;
        background: #f1f5f9;
        object-fit: cover;
    }
</style>

<div class="main-panel">
    <div class="content housing-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="traditional-title">
                <span class="housing-list-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                <div>
                    <h1 id="traditional-title"><?= html_escape($traditionalTitle) ?></h1>
                    <p><?= html_escape($traditionalDescription) ?></p>
                </div>
            </section>

            <section class="housing-list-panel" aria-labelledby="traditional-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="traditional-list-title">Daftar <?= html_escape($traditionalTitle) ?></h2>
                    <p>Pilih ID Rumah untuk membuka detail.<span class="housing-list-scroll-hint"> Geser tabel untuk melihat kolom lainnya.</span></p>
                </header>
                <table id="tabelrumahlontiok" class="table housing-list-table housing-list-clickable traditional-table" aria-labelledby="traditional-list-title">
                    <thead>
                        <tr>
                            <th scope="col" class="photo-column">Foto</th>
                            <th scope="col" class="code-column">ID Rumah</th>
                            <th scope="col" class="location-column">Kecamatan</th>
                            <th scope="col" class="location-column">Desa</th>
                            <th scope="col" class="owner-column">Nama Pemilik</th>
                            <th scope="col" class="type-column">Jenis</th>
                            <th scope="col" class="year-column">Tahun Bangun</th>
                            <th scope="col" class="status-column">RLH/RTLH</th>
                            <th scope="col">ID</th>
                        </tr>
                    </thead>
                </table>
                <div class="traditional-table-footer table-pagination"></div>
            </section>
        </div>
    </div>

<script>
$(function () {
    const table = $('#tabelrumahlontiok');
    const text = $.fn.dataTable.render.text();
    const detailUrl = <?= json_encode(base_url($traditionalDetailUrl), JSON_HEX_TAG) ?>;
    const fallbackPhoto = <?= json_encode(base_url('assets/img/rumah/noimage.jpeg'), JSON_HEX_TAG) ?>;

    table[0].addEventListener('error', function (event) {
        const photo = event.target;
        if (photo.matches('.rumah-tradisional-photo') && photo.src !== fallbackPhoto) {
            photo.src = fallbackPhoto;
        }
    }, true);

    const listData = table.DataTable({
        dom: "<'housing-list-table-toolbar traditional-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt>lp",
        buttons: [
            <?php if (cekAkses([10, 11, 12, 16], 'is_create')): ?>
            {
                text: '<i class="la la-plus-circle" aria-hidden="true"></i> Tambah',
                className: 'button-tambah btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($traditionalAddUrl), JSON_HEX_TAG) ?>; }
            },
            <?php endif; ?>
            <?php if ($this->session->userdata('isLogin')): ?>
            {
                text: '<i class="la la-print" aria-hidden="true"></i> Cetak',
                className: 'button-cetak btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($traditionalPrintUrl), JSON_HEX_TAG) ?>; }
            },
            {
                text: '<i class="la la-file-excel" aria-hidden="true"></i> Export Excel',
                className: 'button-export btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url($traditionalExportUrl), JSON_HEX_TAG) ?>; }
            }
            <?php endif; ?>
        ],
        info: false,
        responsive: false,
        autoWidth: false,
        processing: true,
        serverSide: true,
        pageLength: 10,
        order: [[2, 'asc']],
        ajax: {url: <?= json_encode(base_url($traditionalDataUrl), JSON_HEX_TAG) ?>, type: 'POST'},
        language: {
            search: 'Cari',
            searchPlaceholder: 'Nama atau wilayah',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat data...',
            zeroRecords: 'Data rumah tidak ditemukan',
            emptyTable: 'Belum ada data rumah',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.housing-list-actions .button-tambah').appendTo(wrapper.find('.housing-list-search'));
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.traditional-table-footer');
            wrapper.find('.housing-list-table-scroll').attr({
                tabindex: 0,
                role: 'region',
                'aria-labelledby': 'traditional-list-title'
            });
        },
        columns: [
            {data: 'foto1', orderable: false, searchable: false, className: 'photo-column'},
            {
                data: 'id_rumah',
                render: function (data, type, row) {
                    if (type !== 'display') return data;

                    return '<a class="housing-list-detail-link" href="' + detailUrl
                        + encodeURIComponent(row.id) + '">' + text.display(data || 'Lihat detail') + '</a>';
                }
            },
            {data: 'nama_kecamatan', render: text},
            {data: 'nama_desa', render: text},
            {data: 'nama', render: text},
            {data: 'jenis', render: text},
            {data: 'tahun', className: 'year-column', render: text},
            {
                data: 'status',
                orderable: false,
                searchable: false,
                className: 'status-column',
                render: function (data, type) {
                    if (type !== 'display') return data;

                    return data === 'RLH'
                        ? '<span class="housing-list-status is-rlh">RLH</span>'
                        : '<span class="housing-list-status is-rtlh">RTLH</span>';
                }
            },
            {data: 'id', visible: false, searchable: false}
        ]
    });

    table.on('click', 'tbody tr', function (event) {
        if ($(event.target).closest('a').length) return;

        const row = listData.row(this).data();
        if (row && row.id) {
            window.location.href = detailUrl + encodeURIComponent(row.id);
        }
    });
});
</script>
