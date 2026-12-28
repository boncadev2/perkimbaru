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

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">

<style>
    .masterdata-page {
        color: #18212f;
        background: #f8fafc;
    }

    .masterdata-page .container-fluid { padding: 0; }

    /* Hero: kartu judul, bahasa yang sama dengan halaman Daftar/Rekap */
    .masterdata-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 16px;
        padding: 20px 24px;
        border: 1px solid #e5e7eb;
        border-top: 4px solid #ea580c;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
    }

    .masterdata-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }

    .masterdata-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .masterdata-title-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: #ffedd5;
        color: #c2410c;
        font-size: 24px;
    }

    .masterdata-title h5 {
        margin: 0;
        font-size: 20px;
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
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .masterdata-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .masterdata-chip .la { color: #c2410c; font-size: 14px; }

    /* Kartu ringkasan: satu aksen oranye, bukan delapan warna */
    .masterdata-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .masterdata-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 92px;
        padding: 16px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
    }

    .masterdata-card-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 10px;
        background: #fff7ed;
        color: #c2410c;
        font-size: 22px;
    }

    .masterdata-card strong {
        display: block;
        color: #111827;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }

    .masterdata-card span {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-top: 4px;
    }

    /* Panel */
    .masterdata-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .masterdata-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #ffedd5;
        background: #fff7ed;
    }

    .masterdata-panel-header strong {
        display: block;
        color: #111827;
        font-size: 15px;
        font-weight: 800;
    }

    .masterdata-panel-header span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-top: 2px;
    }

    .masterdata-region-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 12px;
    }

    .masterdata-region-filters label {
        margin: 0;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .masterdata-region-filters select { margin-top: 4px; }

    /* Toolbar: pencarian dulu, tombol di kanan */
    .masterdata-page .masterdata-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 14px;
        padding: 14px 20px;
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
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 38px;
        margin: 0 !important;
        padding: 0 14px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        color: #334155 !important;
        background: #f8fafc !important;
        box-shadow: none !important;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .masterdata-page .dt-button:hover { background: #f1f5f9 !important; }

    .masterdata-page .button-cetak {
        background: #f8fafc !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    .masterdata-page .button-export {
        background: #555151 !important;
        color: #fff !important;
        border-color: #12816f !important;
    }

    .masterdata-page .button-export:hover { background: #0f766e !important; border-color: #0f766e !important; }

    .masterdata-page .dataTables_filter {
        float: none !important;
        margin: 0 !important;
    }

    .masterdata-page .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        margin: 0;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .masterdata-page .dataTables_filter input {
        width: 260px;
        height: 38px;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #fff;
        margin-left: 8px !important;
    }

    .masterdata-page .dataTables_filter input:focus { border-color: #ea580c !important; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }

    .masterdata-table-wrap {
        --masterdata-location-width: 180px;
        --masterdata-metric-width: 88px;
        --masterdata-table-width: calc(2 * var(--masterdata-location-width) + 14 * var(--masterdata-metric-width));
        padding: 0 20px 8px;
        overflow-x: hidden;
        overflow-y: visible;
    }

    .masterdata-table-wrap #tabelmasterrumah,
    .masterdata-table-wrap .masterdata-table,
    .masterdata-table-wrap .dataTables_scrollHeadInner,
    .masterdata-table-wrap .dataTables_scrollFootInner {
        width: var(--masterdata-table-width) !important;
    }

    .masterdata-table-wrap .masterdata-table {
        table-layout: fixed;
        border: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
        color: #334155;
        font-size: 12.5px;
        font-variant-numeric: tabular-nums;
    }

    /* Samakan lebar tabel header, data, dan total yang dipisah oleh DataTables. */
    .masterdata-table thead tr:first-child > th,
    .masterdata-table tfoot tr:first-child > * {
        box-sizing: border-box;
        width: var(--masterdata-metric-width) !important;
    }

    .masterdata-table thead tr:first-child > th:nth-child(-n+2),
    .masterdata-table tfoot tr:first-child > :nth-child(-n+2) {
        width: var(--masterdata-location-width) !important;
    }

    .masterdata-table thead tr:first-child > th[colspan="2"] {
        width: calc(2 * var(--masterdata-metric-width)) !important;
    }

    .masterdata-table thead tr:first-child > th[colspan="3"] {
        width: calc(3 * var(--masterdata-metric-width)) !important;
    }

    .masterdata-table-wrap .masterdata-table thead th {
        height: 48px;
        padding: 4px 11px 4px 4px;
        border: 0 !important;
        border-right: 1px solid rgba(255, 255, 255, .38) !important;
        border-bottom: 1px solid rgba(255, 255, 255, .38) !important;
        color: #fff;
        background-color: #9a3412;
        font-size: 11px;
        font-weight: normal;
        text-align: center;
        vertical-align: middle !important;
        white-space: normal;
        text-wrap: balance;
        line-height: 1.25;
        box-sizing: border-box;
    }

    .masterdata-table-wrap .masterdata-table thead tr:first-child th {
        background-color: #c2410c;
        font-size: 10px;
        text-transform: uppercase;
    }

    .masterdata-table-wrap .masterdata-table thead th[rowspan="2"] {
        height: 96px;
    }

    .masterdata-table-wrap .dataTables_scrollHead .masterdata-table thead th {
        padding-right: 11px;
    }

    .masterdata-table-wrap .masterdata-table thead .masterdata-header-compact {
        font-size: 10px;
        white-space: nowrap;
    }

    .masterdata-table-wrap .dataTables_scrollHead .masterdata-table thead th::before,
    .masterdata-table-wrap .dataTables_scrollHead .masterdata-table thead th::after {
        font-size: 8px;
    }

    .masterdata-table thead tr:first-child th:first-child,
    .masterdata-page #tabelmasterrumah tbody td:first-child,
    .masterdata-table tfoot th:first-child { position: sticky; left: 0; z-index: 2; }

    .masterdata-table thead tr:first-child th:first-child { z-index: 3; }

    .masterdata-page #tabelmasterrumah tbody tr { cursor: pointer; background: #fff; transition: background-color .15s ease; }
    .masterdata-page #tabelmasterrumah tbody tr:nth-child(even) { background: #f8fafc; }
    .masterdata-page #tabelmasterrumah tbody tr:hover { background: #fff7ed; }

    .masterdata-page #tabelmasterrumah tbody td {
        padding: 11px 10px;
        border: 0 !important;
        border-bottom: 1px solid #eef2f7 !important;
        color: #334155;
        font-size: 13px;
        font-weight: normal;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }

    .masterdata-page #tabelmasterrumah tbody td:nth-child(n+3) { text-align: right; }

    .masterdata-page #tabelmasterrumah tbody td:nth-child(5),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(8),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(10),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(12),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(14) { border-left: 1px solid #f1f5f9; }

    .masterdata-page #tabelmasterrumah tbody td:nth-child(1),
    .masterdata-page #tabelmasterrumah tbody td:nth-child(2) {
        color: #162033;
    }

    .masterdata-page #tabelmasterrumah tbody td:first-child { background: #fff; border-right: 1px solid #e7edf3; }
    .masterdata-page #tabelmasterrumah tbody tr:nth-child(even) td:first-child { background: #f8fafc; }
    .masterdata-page #tabelmasterrumah tbody tr:hover td:first-child { background: #fff7ed; }

    .masterdata-page #tabelmasterrumah tfoot th,
    .masterdata-page #tabelmasterrumah tfoot td {
        background: #f1f5f9;
        border-color: #dbe5ef !important;
        color: #162033;
        font-size: 12px;
        font-weight: 900;
        padding: 13px 10px;
        text-align: right;
        vertical-align: middle;
    }

    .masterdata-page #tabelmasterrumah tfoot th:first-child { text-align: left; }

    .masterdata-page #tabelmasterrumah tfoot td:nth-child(5),
    .masterdata-page #tabelmasterrumah tfoot td:nth-child(8),
    .masterdata-page #tabelmasterrumah tfoot td:nth-child(10),
    .masterdata-page #tabelmasterrumah tfoot td:nth-child(12),
    .masterdata-page #tabelmasterrumah tfoot td:nth-child(14) { border-left: 1px solid #dbe5ef; }

    .masterdata-page #tabelmasterrumah tfoot th:first-child,
    .masterdata-page .dataTables_scrollFoot tfoot th:first-child { background: #f1f5f9; border-right: 1px solid #dbe5ef; }

    .masterdata-page #tabelmasterrumah tfoot th:nth-child(2) { background: #f1f5f9; }

    .masterdata-page .dataTables_scrollFoot {
        display: block !important;
        max-width: 100%;
        overflow: hidden !important;
        border-top: 0 !important;
        background: #f1f5f9;
    }

    .masterdata-page .dataTables_scrollFootInner {
        max-width: none !important;
        padding-right: 0 !important;
    }

    .masterdata-page .dataTables_scrollFoot table {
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
        text-align: right;
        vertical-align: middle;
    }

    .masterdata-page .dataTables_scrollFoot tfoot th:first-child { text-align: left; }

    .masterdata-page .dataTables_scrollFoot tfoot td:nth-child(5),
    .masterdata-page .dataTables_scrollFoot tfoot td:nth-child(8),
    .masterdata-page .dataTables_scrollFoot tfoot td:nth-child(10),
    .masterdata-page .dataTables_scrollFoot tfoot td:nth-child(12),
    .masterdata-page .dataTables_scrollFoot tfoot td:nth-child(14) { border-left: 1px solid #dbe5ef !important; }

    .masterdata-page .dataTables_scroll {
        max-width: 100%;
        overflow: hidden;
    }

    .masterdata-page .dataTables_scrollBody {
        overflow-x: auto !important;
        overflow-y: hidden !important;
        border-bottom: 0 !important;
    }

    /* Angka tanpa pill — sama seperti halaman Daftar; yang bisa diklik tetap oranye */
    .masterdata-total-pill {
        display: inline;
        min-width: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #111827;
        font-weight: 900;
        box-shadow: none;
        font-variant-numeric: tabular-nums;
    }

    .masterdata-metric {
        display: inline;
        min-width: 0;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #334155;
        font-variant-numeric: tabular-nums;
    }

    .masterdata-link-metric {
        cursor: pointer;
        color: #c2410c;
    }

    .masterdata-link-metric:hover {
        color: #9a3412;
        text-decoration: underline;
    }

    @media(max-width: 1200px) {
        .masterdata-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 768px) {
        .masterdata-hero,
        .masterdata-panel-header {
            align-items: stretch;
            flex-direction: column;
        }

        .masterdata-summary {
            grid-template-columns: 1fr;
        }

        .masterdata-hero-actions {
            justify-content: flex-start;
        }

        .masterdata-page .masterdata-search { flex: 1 1 240px; }

        .masterdata-page .dataTables_filter label { display: flex; width: 100%; }

        .masterdata-page .dataTables_filter input {
            flex: 1;
            width: auto;
            min-width: 0;
            margin: 0 0 0 8px !important;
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
                        <span class="masterdata-eyebrow">Master Data &middot; Kabupaten Kampar</span>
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
                    <div class="masterdata-region-filters">
                        <label for="masterdata-kecamatan">
                            Kecamatan
                            <select id="masterdata-kecamatan" class="form-control form-control-sm">
                                <option value="">Semua kecamatan</option>
                                <?php foreach (array_column($wilayah, 'nama_kecamatan', 'id_kec') as $idKec => $namaKec) : ?>
                                    <option value="<?= html_escape($idKec) ?>"><?= html_escape($namaKec) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label for="masterdata-desa">
                            Desa
                            <select id="masterdata-desa" class="form-control form-control-sm">
                                <option value="">Semua desa</option>
                                <?php foreach ($wilayah as $desa) : ?>
                                    <option value="<?= html_escape($desa['id_desa']) ?>" data-kec="<?= html_escape($desa['id_kec']) ?>">
                                        <?= html_escape($desa['nama_desa']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="table-responsive masterdata-table-wrap">
                    <table id="tabelmasterrumah" class="table table-bordered dt-responsive masterdata-table" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th rowspan="2">Kecamatan</th>
                                <th rowspan="2">Desa</th>
                                <th rowspan="2">Total Rumah Seluruhnya</th>
                                <th rowspan="2">Jumlah Rumah Ber IMB/PBG</th>
                                <th colspan="3">Rumah Umum</th>
                                <th colspan="2">Rumah Tradisional</th>
                                <th colspan="2">Jumlah Rumah Subsidi & Komersil</th>
                                <th colspan="2">Jumlah Rumah Swadaya yang Ditangani</th>
                                <th rowspan="2">Rumah Susun</th>
                                <th rowspan="2">Rumah Khusus</th>
                                <th rowspan="2">Rumah Terdampak Bencana</th>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <th>RLH</th>
                                <th>RTLH</th>
                                <th>Uma Lontiok</th>
                                <th>Uma Pabung 5</th>
                                <th>Jumlah Komplek Perumahan</th>
                                <th class="masterdata-header-compact">Jumlah <br>Rumah Subsidi <br>&amp; Komersil</th>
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
                <div class="masterdata-footer table-pagination"></div>
            </section>
        </div>
    </div>
</div>

<script>
$(document).ready(() => {
    const canViewDetails = <?= cekAkses(2, 'is_view') ? 'true' : 'false' ?>;
    const numberFormatter = new Intl.NumberFormat('id-ID');
    const $kecamatan = $('#masterdata-kecamatan');
    const $desa = $('#masterdata-desa');
    const $desaOptions = $desa.find('option[data-kec]');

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
        dom: "<'masterdata-table-toolbar'<'masterdata-search'f><'masterdata-actions'B>>rtlp",
        scrollX: true,
        scrollCollapse: true,
        responsive: false,
        autoWidth: false,
        processing: true,
        serverSide: true,
        pageLength: 10,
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
            url: '<?=base_url('masterData/getDataMaster')?>',
            data: function (request) {
                request.filter_kec = $kecamatan.val();
                request.filter_desa = $desa.val();
            }
        },
        initComplete: function() {
            const table = this.api();
            $(table.table().container()).find('.dataTables_length, .dataTables_paginate')
                .appendTo('.masterdata-page .masterdata-footer');
            table.columns.adjust();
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

    $kecamatan.on('change', function () {
        const idKec = $kecamatan.val();
        const idDesa = $desa.val();
        $desaOptions.detach();
        $desa.append($desaOptions.filter(function () {
            return !idKec || this.dataset.kec === idKec;
        }));
        $desa.val(idDesa);
        if ($desa.val() === null) {
            $desa.val('');
        }
        masterTable.ajax.reload();
    });

    $desa.on('change', function () {
        masterTable.ajax.reload();
    });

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
