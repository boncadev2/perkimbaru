<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">

<style>
    .komersil-rekap-page {
        --rekap-ink: #172033;
        --rekap-muted: #64748b;
        --rekap-line: #e2e8f0;
        --rekap-accent: #c2410c;
        --rekap-accent-dark: #9a3412;
        min-height: 0;
        flex: 1 1 auto;
        box-sizing: border-box;
        padding: 28px;
        background: #f8fafc;
    }

    .komersil-rekap-page > .container-fluid { padding: 0; }

    .komersil-rekap-shell {
        max-width: 1500px;
        margin: 0 auto;
    }

    /* Hero: kartu judul, bahasa yang sama dengan halaman Daftar */
    .komersil-rekap-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 20px 24px;
        border: 1px solid #e5e7eb;
        border-top: 4px solid #ea580c;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
    }
    .komersil-rekap-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .komersil-rekap-hero-title { display: flex; align-items: center; gap: 14px; }
    .komersil-rekap-hero-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 10px; color: #c2410c; background: #ffedd5; font-size: 24px; }
    .komersil-rekap-title { margin: 0; color: #111827; font-size: 20px; font-weight: 800; }
    .komersil-rekap-subtitle { margin: 4px 0 0; color: #64748b; font-size: 13px; }
    .komersil-rekap-hero-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .komersil-rekap-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #fff; font-size: 12px; font-weight: 700; }
    .komersil-rekap-chip .la { color: #c2410c; font-size: 14px; }

    /* Panel */
    .komersil-rekap-panel {
        margin-top: 16px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
    }
    .komersil-rekap-panel-header { padding: 16px 20px; border-bottom: 1px solid #ffedd5; background: #fff7ed; }
    .komersil-rekap-panel-header h2 { margin: 0; color: #111827; font-size: 15px; font-weight: 800; }
    .komersil-rekap-panel-header p { margin: 4px 0 0; color: #64748b; font-size: 12px; }

    /* Toolbar: pencarian dulu, tombol di kanan */
    .komersil-rekap-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
        padding: 14px 20px;
        flex-wrap: wrap;
    }
    .komersil-rekap-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .komersil-rekap-panel .dt-buttons { display: flex; flex-wrap: wrap; gap: 8px; }
    .komersil-rekap-panel .dt-button { display: inline-flex; align-items: center; gap: 7px; height: 38px; margin: 0 !important; padding: 0 14px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; color: #334155 !important; background: #f8fafc !important; box-shadow: none !important; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .komersil-rekap-panel .dt-button:hover { border-color: #cbd5e1 !important; color: #334155 !important; background: #f1f5f9 !important; }
    .komersil-rekap-panel .button-tambah { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    .komersil-rekap-panel .button-tambah:hover { border-color: #9a3412 !important; background: #9a3412 !important; }
    .komersil-rekap-panel .button-export { border-color: #12816f !important; color: #fff !important; background: #12816f !important; }
    .komersil-rekap-panel .button-export:hover { border-color: #0f766e !important; background: #0f766e !important; }
    .komersil-rekap-filter .dataTables_filter label { display: inline-flex; align-items: center; margin: 0; }
    .komersil-rekap-filter input { width: 260px; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; color: #172033; font-size: 13px; }
    .komersil-rekap-filter input:focus { border-color: #ea580c; outline: 0; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); }

    /* Tabel: baris datar, angka rata kanan, kolom pertama menempel saat scroll */
    .komersil-rekap-table-wrap { overflow-x: auto; padding: 0 20px 8px; }
    #tabelrumahkomersil { min-width: 1180px; margin: 0 !important; border: 0; border-collapse: separate; border-spacing: 0; color: #334155; font-size: 12.5px; font-variant-numeric: tabular-nums; }
    #tabelrumahkomersil thead th { min-width: 92px; padding: 10px; border: 0 !important; color: #fff; background: #9a3412; font-size: 11px; font-weight: 700; text-align: center; vertical-align: middle; white-space: nowrap; }
    #tabelrumahkomersil thead tr:first-child th { padding: 9px 10px; background: #c2410c; font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
    #tabelrumahkomersil thead tr:first-child th + th { border-left: 1px solid rgba(255, 255, 255, .18); }
    #tabelrumahkomersil thead tr:last-child th { text-align: right; }
    #tabelrumahkomersil thead tr:last-child th:nth-child(3) { border-left: 1px solid rgba(255, 255, 255, .16); }
    #tabelrumahkomersil thead th:first-child,
    #tabelrumahkomersil tbody td:first-child { position: sticky; left: 0; z-index: 2; }
    #tabelrumahkomersil thead th:first-child { z-index: 3; border-right: 1px solid rgba(255, 255, 255, .18); }
    #tabelrumahkomersil tbody td { padding: 11px 10px; border: 0 !important; border-bottom: 1px solid #eef2f7 !important; vertical-align: middle; white-space: nowrap; }
    #tabelrumahkomersil tbody tr { cursor: pointer; background: #fff; transition: background-color .15s ease; }
    #tabelrumahkomersil tbody tr:nth-child(even) { background: #f8fafc; }
    #tabelrumahkomersil tbody tr:hover { background: #fff7ed; }
    #tabelrumahkomersil tbody td:nth-child(n+4) { color: #172033; text-align: right; }
    #tabelrumahkomersil tbody td:nth-child(12),
    #tabelrumahkomersil tbody td:nth-child(14) { border-left: 1px solid #f1f5f9; }
    #tabelrumahkomersil tbody td:first-child { color: #162033; font-weight: 800; background: #fff; border-right: 1px solid #e7edf3; }
    #tabelrumahkomersil tbody tr:nth-child(even) td:first-child { background: #f8fafc; }
    #tabelrumahkomersil tbody tr:hover td:first-child { background: #fff7ed; }
    .komersil-dusun { display: block; width: 230px; max-width: 230px; overflow: hidden; color: #64748b; line-height: 1.5; text-overflow: ellipsis; white-space: nowrap; }
    .komersil-desa-link { color: #9a3412; font-weight: 700; cursor: pointer; }
    .komersil-desa-link:hover { color: #c2410c; text-decoration: underline; }
    .komersil-rekap-table-wrap .dataTables_processing { color: #9a3412; background: rgba(255, 255, 255, .92); }

    @media (max-width: 768px) {
        .komersil-rekap-page { padding: 16px 10px; }
        .komersil-rekap-hero { align-items: flex-start; flex-direction: column; padding: 20px; }
        .komersil-rekap-hero-meta { justify-content: flex-start; }
        .komersil-rekap-toolbar { padding: 14px 16px; }
        .komersil-rekap-filter { flex: 1 1 240px; }
        .komersil-rekap-filter .dataTables_filter label { display: flex; width: 100%; }
        .komersil-rekap-filter input { flex: 1; width: auto; min-width: 0; }
        .komersil-rekap-table-wrap { padding: 0 10px 8px; }
    }
    .dataTables_scrollHead thead th,
    #tabelrumahkomersil thead th {
        white-space: normal !important;
        word-break: break-word;
        vertical-align: middle !important;
        text-align: center;
        line-height: 1.25;
        padding: 8px 6px !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
    }
    #tabelrumahkomersil thead tr:nth-child(2) th,
    #tabelrumahkomersil tbody td {
        min-width: 85px;
    }
    #tabelrumahkomersil thead tr:first-child th:nth-child(1),
    #tabelrumahkomersil tbody td:nth-child(1) {
        min-width: 150px;
    }
    #tabelrumahkomersil thead tr:first-child th:nth-child(2),
    #tabelrumahkomersil tbody td:nth-child(2) {
        min-width: 150px;
    }
    #tabelrumahkomersil thead tr:first-child th:nth-child(3),
    #tabelrumahkomersil tbody td:nth-child(3) {
        min-width: 140px;
    }
    .dataTables_scrollBody #tabelrumahkomersil thead th {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border-top: 0 !important;
        border-bottom: 0 !important;
        height: 0 !important;
        line-height: 0 !important;
        overflow: hidden !important;
    }
</style>

<div class="main-panel">
    <div class="content komersil-rekap-page">
        <div class="container-fluid">
            <div class="komersil-rekap-shell">
                <header class="komersil-rekap-hero">
                    <div class="komersil-rekap-hero-title">
                        <span class="komersil-rekap-hero-icon"><i class="la la-chart-bar"></i></span>
                        <div>
                            <span class="komersil-rekap-eyebrow">Rekapitulasi Perumahan</span>
                            <h1 class="komersil-rekap-title">Data Perumahan Komersil</h1>
                            <p class="komersil-rekap-subtitle">Ringkasan fasilitas, utilitas, dan jumlah rumah komersil berdasarkan kecamatan dan desa.</p>
                        </div>
                    </div>
                    <div class="komersil-rekap-hero-meta">
                        <span class="komersil-rekap-chip"><i class="la la-check-circle"></i> Data terverifikasi</span>
                    </div>
                </header>

                <section class="komersil-rekap-panel" aria-labelledby="rekap-table-title">
                    <div class="komersil-rekap-panel-header">
                        <h2 id="rekap-table-title">Rekap per wilayah</h2>
                        <p>Pencarian dan paginasi diproses langsung dari server.</p>
                    </div>
                    <div class="komersil-rekap-toolbar">
                        <div class="komersil-rekap-filter"></div>
                        <div class="komersil-rekap-actions"></div>
                    </div>
                    <div class="komersil-rekap-table-wrap">
                        <table id="tabelrumahkomersil" class="table" width="100%">
                            <thead>
                                <tr>
                                    <th rowspan="2">Kecamatan</th>
                                    <th rowspan="2">Desa</th>
                                    <th rowspan="2">Dusun</th>
                                    <th rowspan="2">Jumlah<br>Komplek</th>
                                    <th rowspan="2">Jumlah<br>Rumah</th>
                                    <th rowspan="2">Air<br>Minum</th>
                                    <th rowspan="2">Air<br>Limbah</th>
                                    <th rowspan="2">Jalan<br>Lingkungan</th>
                                    <th rowspan="2">Drainase</th>
                                    <th rowspan="2">Bak<br>Sampah</th>
                                    <th rowspan="2">Proteksi<br>KBKRN</th>
                                    <th colspan="2">Fasilitas Umum</th>
                                    <th colspan="3">Fasilitas Sosial</th>
                                </tr>
                                <tr>
                                    <th>Olahraga</th><th>Komersial</th><th>Ibadah</th><th>Posyandu</th><th>Sekolah</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="komersil-rekap-footer table-pagination table-pagination--rekap"></div>
                </section>
            </div>
        </div>
    </div>

<script>
$(function () {
    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : value).html();
    }

    const table = $('#tabelrumahkomersil').DataTable({
        dom: '<"komersil-rekap-dt-top"Bf>rt<"komersil-rekap-dt-bottom"ilp>',
        buttons: [
            <?php if (cekAkses(15, 'is_create')) : ?>
            { text: '<i class="la la-plus mr-1"></i> Tambah Data', className: 'button-tambah', action: function () { window.location.href = '<?=base_url('rumahKomersil/addrumahkomersil/')?>'; } },
            <?php endif; ?>
            <?php if ($this->session->userdata('isLogin') == TRUE): ?>
            { text: '<i class="la la-print mr-1"></i> Cetak', className: 'button-cetak', action: function () { window.location.href = '<?=base_url('rumahKomersil/cetakKomersilRekapPDF/')?>'; } },
            { text: '<i class="la la-file-export mr-1"></i> Export', className: 'button-export', action: function () { window.location.href = '<?=base_url('rumahKomersil/exportExcelKomersilRekap/')?>'; } }
            <?php endif; ?>
        ],
        processing: true,
        serverSide: true,
        serverMethod: 'post',
        scrollX: true,
        autoWidth: false,
        info: false,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[0, 'asc']],
        language: {
            search: '', searchPlaceholder: 'Cari wilayah...',
            lengthMenu: '_MENU_', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ wilayah',
            infoEmpty: 'Belum ada data wilayah', zeroRecords: 'Data tidak ditemukan', processing: 'Memuat data...',
            paginate: { previous: '<i class="la la-angle-left"></i>', next: '<i class="la la-angle-right"></i>' }
        },
        ajax: { url: '<?=base_url('RumahKomersil/getDataRumahKomersilRekap')?>', type: 'POST' },
        columns: [
            { data: 'nama_kecamatan' },
            { data: 'nama_desa', render: function (data) {
                const safeDesa = escapeHtml(data || '-');
                return '<span class="komersil-desa-link" title="Buka rincian desa">' + safeDesa + '</span>';
            } },
            { data: 'dusun', render: function (data) {
                const fullDusun = data || '-';
                const safeDusun = escapeHtml(fullDusun);
                return '<div class="komersil-dusun" title="' + safeDusun + '">' + safeDusun + '</div>';
            } },
            { data: 'jml_komplek' }, { data: 'jml_rumah' }, { data: 'air' }, { data: 'limbah' }, { data: 'jalin' },
            { data: 'dralin' }, { data: 'sampah' }, { data: 'hidrant_apar' }, { data: 'olga' }, { data: 'kmrsl' },
            { data: 'ibadah' }, { data: 'yandu' }, { data: 'sekolah' }
        ],
        initComplete: function () {
            const wrapper = $('#tabelrumahkomersil_wrapper');
            wrapper.find('.dt-buttons').appendTo('.komersil-rekap-actions');
            wrapper.find('.dataTables_filter').appendTo('.komersil-rekap-filter');
            wrapper.find('.dataTables_length select').attr('aria-label', 'Jumlah baris per halaman');
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.komersil-rekap-footer');
            $('.komersil-rekap-dt-bottom').remove();
        }
    });

    $('#tabelrumahkomersil tbody').on('click', 'td:nth-child(2)', function () {
        const row = table.row($(this).closest('tr')).data();
        if (row && row.id_kec && row.id_desa) {
            window.location.href = '<?=base_url('rumahKomersil/rekapDesa/')?>' + encodeURIComponent(row.id_kec) + '/' + encodeURIComponent(row.id_desa);
        }
    });
});
</script>
