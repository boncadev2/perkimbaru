<?php
$canView = cekAkses(23, 'is_view');
$canCreate = cekAkses(23, 'is_create');
$isLoggedIn = $this->session->userdata('isLogin');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">

<style>
    .rumah-susun-toolbar { justify-content: flex-end; gap: 8px; }
    .rumah-susun-toolbar .housing-list-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 0 1 auto;
        min-width: 0;
        max-width: 100%;
        margin-right: 0;
    }
    .rumah-susun-toolbar .dataTables_filter { min-width: 0; }
    .rumah-susun-toolbar .button-tambah { flex: none; }

    .housing-list .rumah-susun-table {
        --housing-table-min-width: 1570px;
        table-layout: fixed;
    }

    .housing-list .rumah-susun-table th,
    .housing-list .rumah-susun-table td { box-sizing: border-box; }

    .rumah-susun-table .photo-column { width: 380px; }
    .rumah-susun-table .recipient-column { width: 160px; }
    .rumah-susun-table .occupant-column { width: 120px; }
    .rumah-susun-table .type-column { width: 110px; }
    .rumah-susun-table .quantity-column { width: 84px; }
    .rumah-susun-table .cost-column { width: 133px; }
    .rumah-susun-table .year-column { width: 106px; }
    .rumah-susun-table .handover-column { width: 110px; }

    .housing-list .rumah-susun-table .photo-column { text-align: center; }
    .housing-list .rumah-susun-table th.sorting_disabled { padding-right: 10px; }
    .housing-list .rumah-susun-table .quantity-column,
    .housing-list .rumah-susun-table .cost-column { text-align: right; font-variant-numeric: tabular-nums; }
    .housing-list .rumah-susun-table .year-column,
    .housing-list .rumah-susun-table .handover-column { text-align: center; }

    .rumah-susun-table .rumah-susun-photo {
        display: block;
        width: 360px;
        max-width: none;
        height: 240px;
        margin: 0 auto;
        border-radius: 8px;
        background: #f1f5f9;
        object-fit: cover;
    }
</style>

<div class="main-panel">
    <div class="content housing-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="rumah-susun-title">
                <span class="housing-list-title-icon"><i class="la la-building" aria-hidden="true"></i></span>
                <div>
                    <h1 id="rumah-susun-title">Rumah Susun</h1>
                    <p>Data rumah susun terverifikasi di Kabupaten Kampar.</p>
                </div>
            </section>

            <section class="housing-list-panel" aria-labelledby="rumah-susun-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="rumah-susun-list-title">Daftar Rumah Susun</h2>
                    <p>
                        <?php if ($canView): ?>Klik baris untuk membuka detail.<?php endif; ?>
                        <span class="housing-list-scroll-hint">Geser tabel untuk melihat kolom lainnya.</span>
                    </p>
                </header>
                <table id="tabelrumahsusun" class="table housing-list-table rumah-susun-table<?= $canView ? ' housing-list-clickable' : '' ?>" aria-labelledby="rumah-susun-list-title">
                    <thead>
                        <tr>
                            <th scope="col" class="photo-column">Foto</th>
                            <th scope="col" class="recipient-column">Lembaga Penerima</th>
                            <th scope="col" class="occupant-column">Pengguna</th>
                            <th scope="col">Alamat</th>
                            <th scope="col" class="type-column">Jenis Rusun</th>
                            <th scope="col" class="quantity-column">Jumlah Lantai</th>
                            <th scope="col" class="quantity-column">Jumlah Kamar</th>
                            <th scope="col" class="quantity-column">Kapasitas</th>
                            <th scope="col" class="cost-column">Biaya Pembangunan (Rp)</th>
                            <th scope="col" class="year-column">Tahun Pembangunan</th>
                            <th scope="col" class="handover-column">Serah Terima Aset</th>
                            <th scope="col">ID</th>
                        </tr>
                    </thead>
                </table>
                <div class="rumahsusun-table-footer table-pagination"></div>
            </section>
        </div>
    </div>

<script>
$(function () {
    const table = $('#tabelrumahsusun');
    const text = $.fn.dataTable.render.text();
    const fallbackPhoto = <?= json_encode(base_url('assets/img/rumah/noimage.jpeg'), JSON_HEX_TAG) ?>;
    <?php if ($canView): ?>
    const detailUrl = <?= json_encode(base_url('rumahSusun/getRumahSusunId/'), JSON_HEX_TAG) ?>;
    <?php endif; ?>

    table[0].addEventListener('error', function (event) {
        const photo = event.target;
        if (photo.matches('.rumah-susun-photo') && photo.src !== fallbackPhoto) {
            photo.src = fallbackPhoto;
        }
    }, true);

    const listData = table.DataTable({
        dom: "<'housing-list-table-toolbar rumah-susun-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt>lp",
        buttons: [
            <?php if ($canCreate): ?>
            {
                text: '<i class="la la-plus-circle" aria-hidden="true"></i> Tambah',
                className: 'button-tambah btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url('rumahSusun/addrumahsusun'), JSON_HEX_TAG) ?>; }
            },
            <?php endif; ?>
            <?php if ($isLoggedIn): ?>
            {
                text: '<i class="la la-print" aria-hidden="true"></i> Cetak',
                className: 'button-cetak btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url('rumahSusun/cetakSusunPDF'), JSON_HEX_TAG) ?>; }
            },
            {
                text: '<i class="la la-file-excel" aria-hidden="true"></i> Export Excel',
                className: 'button-export btn btn-sm',
                action: function () { window.location.href = <?= json_encode(base_url('rumahSusun/exportExcel'), JSON_HEX_TAG) ?>; }
            }
            <?php endif; ?>
        ],
        processing: true,
        serverSide: true,
        info: false,
        responsive: false,
        autoWidth: false,
        pageLength: 10,
        order: [[1, 'asc']],
        ajax: {url: <?= json_encode(base_url('rumahSusun/getDataRumahSusun'), JSON_HEX_TAG) ?>, type: 'POST'},
        language: {
            search: 'Cari',
            searchPlaceholder: 'Lembaga atau alamat',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat data...',
            zeroRecords: 'Data rumah susun tidak ditemukan',
            emptyTable: 'Belum ada data rumah susun',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        columns: [
            {data: 'foto1', orderable: false, searchable: false},
            {data: 'nama_lembaga', render: text, defaultContent: '—'},
            {data: 'pengguna', render: text, defaultContent: '—'},
            {data: 'alamat', render: text, defaultContent: '—'},
            {data: 'jenis_rusun', render: text, defaultContent: '—'},
            {data: 'jumlah_lantai', render: text, defaultContent: '—', className: 'quantity-column'},
            {data: 'jumlah_kamar', render: text, defaultContent: '—', className: 'quantity-column'},
            {data: 'kapasitas', render: text, defaultContent: '—', className: 'quantity-column'},
            {data: 'biaya_pembangunan', render: text, defaultContent: '—', className: 'cost-column housing-list-nowrap'},
            {data: 'tahun_bangun', render: text, defaultContent: '—', className: 'year-column'},
            {data: 'serah_terima', render: text, defaultContent: '—', className: 'handover-column'},
            {data: 'id', visible: false, searchable: false}
        ],
        <?php if ($canView): ?>
        createdRow: function (row) { row.tabIndex = 0; },
        <?php endif; ?>
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.housing-list-actions .button-tambah').appendTo(wrapper.find('.housing-list-search'));
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.rumahsusun-table-footer');
            wrapper.find('.housing-list-table-scroll').attr({
                tabindex: 0,
                role: 'region',
                'aria-labelledby': 'rumah-susun-list-title'
            });
        }
    });

    <?php if ($canView): ?>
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
    <?php endif; ?>
});
</script>
