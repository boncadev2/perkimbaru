<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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

    .komersil-rekap-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        min-height: 178px;
        padding: 30px 34px;
        border-radius: 8px;
        color: #fff;
        background: linear-gradient(115deg, rgba(124, 45, 18, .97), rgba(234, 88, 12, .88)), url("<?=base_url('assets/img/bgrahman2.jpeg')?>") center/cover;
        box-shadow: 0 18px 38px rgba(124, 45, 18, .16);
    }

    .komersil-rekap-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(90deg, transparent, rgba(255, 237, 213, .16));
    }

    .komersil-rekap-hero > * { position: relative; z-index: 1; }
    .komersil-rekap-kicker {
        margin: 0 0 8px;
        color: #fed7aa;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .komersil-rekap-title { margin: 0; font-size: clamp(24px, 3vw, 34px); font-weight: 700; }
    .komersil-rekap-subtitle { max-width: 620px; margin: 10px 0 0; color: #ffedd5; font-size: 14px; }
    .komersil-rekap-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex: 0 0 auto;
        padding: 10px 14px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 999px;
        color: #fff7ed;
        background: rgba(67, 20, 7, .24);
        font-size: 12px;
        white-space: nowrap;
    }

    .komersil-rekap-panel {
        margin-top: 20px;
        border: 1px solid var(--rekap-line);
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }

    .komersil-rekap-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px 8px;
        flex-wrap: wrap;
    }

    .komersil-rekap-panel-header { padding: 16px 20px; border-bottom: 1px solid var(--rekap-line); background: #fbfcfe; }
    .komersil-rekap-panel-header h2 { margin: 0; color: var(--rekap-ink); font-size: 15px; font-weight: 700; }
    .komersil-rekap-panel-header p { margin: 4px 0 0; color: var(--rekap-muted); font-size: 12px; }
    .komersil-rekap-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .komersil-rekap-table-wrap { overflow-x: auto; padding: 0 20px; }
    #tabelrumahkomersil { min-width: 1180px; margin: 0 !important; border: 0; color: #334155; font-size: 12px; }
    #tabelrumahkomersil thead th {
        min-width: 92px;
        padding: 12px 10px;
        border-color: #9a3412;
        color: #fff;
        background: var(--rekap-accent-dark);
        font-size: 11px;
        font-weight: 700;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    #tabelrumahkomersil thead tr:first-child th { background: var(--rekap-accent); font-size: 10px; letter-spacing: .04em; text-transform: uppercase; }
    #tabelrumahkomersil tbody td { padding: 12px 10px; border-color: var(--rekap-line); vertical-align: middle; }
    #tabelrumahkomersil tbody tr { cursor: pointer; transition: background-color .15s ease; }
    #tabelrumahkomersil tbody tr:hover { background: #fff7ed; }
    #tabelrumahkomersil tbody td:nth-child(n+4) { color: var(--rekap-ink); font-variant-numeric: tabular-nums; text-align: center; }
    .komersil-dusun {
        display: block;
        width: 230px;
        max-width: 230px;
        overflow: hidden;
        color: var(--rekap-muted);
        line-height: 1.5;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .komersil-desa-link { color: #9a3412; font-weight: 700; cursor: pointer; }
    .komersil-desa-link:hover { color: #c2410c; text-decoration: underline; }
    .komersil-rekap-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 8px 20px 18px; }
    .komersil-rekap-footer .dataTables_info { display: none; }
    .komersil-rekap-footer .dataTables_length { margin-right: auto; }
    .komersil-rekap-footer .dataTables_paginate { margin-top: 0; }
    .komersil-rekap-footer .paginate_button { border-radius: 4px !important; }
    .komersil-rekap-footer .paginate_button.current { border-color: var(--rekap-accent) !important; color: #fff !important; background: var(--rekap-accent) !important; }
    .komersil-rekap-table-wrap .dataTables_processing { color: var(--rekap-accent-dark); background: rgba(255, 255, 255, .92); }
    .komersil-rekap-panel .dt-buttons { display: flex; flex-wrap: wrap; gap: 8px; }
    .komersil-rekap-panel .dt-button { margin: 0 !important; border: 1px solid var(--rekap-line) !important; border-radius: 4px !important; color: #475569 !important; background: #fff !important; box-shadow: none !important; font-size: 12px; }
    .komersil-rekap-panel .dt-button:hover { border-color: #fdba74 !important; color: var(--rekap-accent-dark) !important; background: #fff7ed !important; }
    .komersil-rekap-panel .button-tambah { border-color: var(--rekap-accent) !important; color: #fff !important; background: var(--rekap-accent) !important; }
    .komersil-rekap-filter input { min-width: 210px; padding: 8px 11px; border: 1px solid var(--rekap-line); border-radius: 4px; color: var(--rekap-ink); font-size: 12px; }
    .komersil-rekap-filter input:focus { border-color: #fb923c; outline: 0; box-shadow: 0 0 0 3px rgba(249, 115, 22, .12); }
    @media (max-width: 768px) {
        .komersil-rekap-page { padding: 16px 10px; }
        .komersil-rekap-hero { align-items: flex-start; flex-direction: column; min-height: auto; padding: 24px 20px; }
        .komersil-rekap-toolbar { align-items: flex-start; flex-direction: column; padding: 16px; }
        .komersil-rekap-actions { width: 100%; }
        .komersil-rekap-table-wrap { padding: 0 10px; }
        .komersil-rekap-footer { padding: 14px 10px; }
    }
</style>

<div class="main-panel">
    <div class="content komersil-rekap-page">
        <div class="container-fluid">
            <div class="komersil-rekap-shell">
        <header class="komersil-rekap-hero">
            <div>
                <p class="komersil-rekap-kicker"><i class="la la-chart-bar"></i> Rekapitulasi Perumahan</p>
                <h1 class="komersil-rekap-title">Data Perumahan Komersil</h1>
                <p class="komersil-rekap-subtitle">Ringkasan fasilitas, utilitas, dan jumlah rumah komersil berdasarkan kecamatan dan desa.</p>
            </div>
            <span class="komersil-rekap-badge"><i class="la la-check-circle"></i> Data terverifikasi</span>
        </header>

        <section class="komersil-rekap-panel" aria-labelledby="rekap-table-title">
            <div class="komersil-rekap-panel-header">
                <h2 id="rekap-table-title">Rekap per wilayah</h2>
                <p>Pencarian dan paginasi diproses langsung dari server.</p>
            </div>
            <div class="komersil-rekap-toolbar">
                <div class="komersil-rekap-actions"></div>
                <div class="komersil-rekap-filter"></div>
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
            <div class="komersil-rekap-footer"></div>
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
            wrapper.find('.dataTables_info, .dataTables_length, .dataTables_paginate').appendTo('.komersil-rekap-footer');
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
