<?php
$totalDesa = 0;
$totalBantuan = 0;
$totalTahun = is_array($tahun) ? count($tahun) : 0;

if (!empty($tahun)) {
    foreach ($tahun as $th) {
        $rows = isset($th['data']) ? $th['data'] : [];
        $totalDesa += count($rows);

        foreach ($rows as $row) {
            $totalBantuan +=
                (int) $row->APBDKABPB + (int) $row->APBDKABPK +
                (int) $row->APBDPROVRPB + (int) $row->APBDPROVRPK +
                (int) $row->APBDPROVBPB + (int) $row->APBDPROVBPK +
                (int) $row->APBNRPB + (int) $row->APBNRPK +
                (int) $row->APBNDPB + (int) $row->APBNDPK +
                (int) $row->APBNPPB + (int) $row->APBNPPK +
                (int) $row->APBNSPB + (int) $row->APBNSPK;
        }
    }
}
?>

<style>
    .swadaya-page {
        background:
            radial-gradient(circle at top right, rgba(255, 237, 213, 0.7), transparent 34%),
            #f8fafc;
    }

    .swadaya-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 24px;
        align-items: center;
        margin-bottom: 22px;
        padding: 26px;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        background:
            linear-gradient(135deg, rgba(154, 52, 18, 0.96), rgba(234, 88, 12, 0.88)),
            url("<?=base_url('assets/img/bgrahman2.jpeg')?>") center/cover;
        color: #ffffff;
        box-shadow: 0 22px 54px rgba(124, 45, 18, 0.18);
    }

    .swadaya-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding: 7px 11px;
        border-radius: 999px;
        color: #9a3412;
        background: rgba(255, 255, 255, 0.92);
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .swadaya-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 900;
        letter-spacing: 0;
        line-height: 1.1;
    }

    .swadaya-hero p {
        max-width: 720px;
        margin: 0;
        color: rgba(255, 255, 255, 0.86);
        line-height: 1.7;
    }

    .swadaya-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(130px, 1fr));
        gap: 12px;
        min-width: 420px;
    }

    .swadaya-summary-card {
        padding: 16px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(12px);
    }

    .swadaya-summary-card span {
        display: block;
        color: rgba(255, 255, 255, 0.72);
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .swadaya-summary-card strong {
        display: block;
        margin-top: 6px;
        font-size: 24px;
        font-weight: 900;
    }

    .year-card {
        overflow: hidden;
        margin-bottom: 22px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 16px 42px rgba(15, 23, 42, 0.07);
    }

    .year-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 18px 20px;
        border-bottom: 1px solid #ffedd5;
        background: linear-gradient(135deg, #fff7ed, #ffffff);
    }

    .year-card-header h2 {
        margin: 0;
        color: #111827;
        font-size: 18px;
        font-weight: 900;
    }

    .year-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        color: #9a3412;
        background: #ffedd5;
        font-size: 12px;
        font-weight: 900;
    }

    .rekap-table-wrap {
        overflow-x: auto;
        padding: 18px;
    }

    .rekap-table {
        width: 100%;
        min-width: 1180px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
        color: #334155;
        font-size: 13px;
    }

    .rekap-table th,
    .rekap-table td {
        padding: 12px 11px;
        border-right: 1px solid #e5e7eb;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: middle;
    }

    .rekap-table th:first-child,
    .rekap-table td:first-child {
        border-left: 1px solid #e5e7eb;
    }

    .rekap-table thead th {
        color: #ffffff;
        background: #c2410c;
        font-weight: 900;
        text-align: center;
        white-space: nowrap;
    }

    .rekap-table thead tr:first-child th:first-child {
        border-top-left-radius: 8px;
    }

    .rekap-table thead tr:first-child th:last-child {
        border-top-right-radius: 8px;
    }

    .rekap-table .head-soft th {
        background: #ea580c;
    }

    .rekap-table .head-sub th {
        background: #fb923c;
    }

    .rekap-table tbody tr:nth-child(even) {
        background: #fff7ed;
    }

    .rekap-table tbody tr:hover {
        background: #ffedd5;
    }

    .rekap-table .area-cell {
        color: #111827;
        font-weight: 900;
        white-space: nowrap;
    }

    .rekap-table .num-cell {
        text-align: center;
        font-weight: 900;
    }

    .rekap-table .zero-cell {
        color: #cbd5e1;
        font-weight: 700;
    }

    .empty-inline {
        padding: 34px 18px;
        color: #64748b;
        text-align: center;
    }

    @media (max-width: 991px) {
        .swadaya-hero {
            grid-template-columns: 1fr;
        }

        .swadaya-summary {
            min-width: 0;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 575px) {
        .swadaya-hero {
            padding: 22px 18px;
        }

        .swadaya-summary {
            grid-template-columns: 1fr;
        }

        .year-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="main-panel swadaya-page">
    <div class="content">
        <div class="container-fluid">
            <section class="swadaya-hero">
                <div>
                    <div class="swadaya-eyebrow"><i class="la la-home"></i> Rumah Swadaya</div>
                    <h1>Capaian Penuntasan RTLH</h1>
                    <p>Rekap bantuan rumah swadaya berdasarkan tahun, wilayah, sumber dana, program, dan jenis kegiatan pembangunan baru maupun peningkatan kualitas.</p>
                </div>
                <div class="swadaya-summary">
                    <div class="swadaya-summary-card">
                        <span>Tahun Data</span>
                        <strong><?=number_format($totalTahun, 0, ',', '.')?></strong>
                    </div>
                    <div class="swadaya-summary-card">
                        <span>Baris Wilayah</span>
                        <strong><?=number_format($totalDesa, 0, ',', '.')?></strong>
                    </div>
                    <div class="swadaya-summary-card">
                        <span>Total Bantuan</span>
                        <strong><?=number_format($totalBantuan, 0, ',', '.')?></strong>
                    </div>
                </div>
            </section>

            <?php foreach($tahun as $th) { ?>
                <?php
                    $rows = isset($th['data']) ? $th['data'] : [];
                    $yearTotal = 0;
                    foreach ($rows as $row) {
                        $yearTotal +=
                            (int) $row->APBDKABPB + (int) $row->APBDKABPK +
                            (int) $row->APBDPROVRPB + (int) $row->APBDPROVRPK +
                            (int) $row->APBDPROVBPB + (int) $row->APBDPROVBPK +
                            (int) $row->APBNRPB + (int) $row->APBNRPK +
                            (int) $row->APBNDPB + (int) $row->APBNDPK +
                            (int) $row->APBNPPB + (int) $row->APBNPPK +
                            (int) $row->APBNSPB + (int) $row->APBNSPK;
                    }
                ?>
                <section class="year-card">
                    <div class="year-card-header">
                        <div>
                            <h2>Rekap Tahun <?=$th["tahun"]?></h2>
                            <small class="text-muted"><?=number_format(count($rows), 0, ',', '.')?> wilayah, <?=number_format($yearTotal, 0, ',', '.')?> total bantuan</small>
                        </div>
                        <div class="year-badge"><i class="la la-calendar"></i> <?=$th["tahun"]?></div>
                    </div>

                    <div class="rekap-table-wrap">
                        <?php if (!empty($rows)) { ?>
                            <table class="rekap-table">
                                <thead>
                                    <tr>
                                        <th rowspan="3">Kecamatan</th>
                                        <th rowspan="3">Desa</th>
                                        <th rowspan="3">Backlog</th>
                                        <th colspan="2">APBD KAB</th>
                                        <th colspan="4">APBD PROV</th>
                                        <th colspan="8">APBN</th>
                                    </tr>
                                    <tr class="head-soft">
                                        <th colspan="2">-</th>
                                        <th colspan="2">Reguler</th>
                                        <th colspan="2">Bankeu</th>
                                        <th colspan="2">Reguler</th>
                                        <th colspan="2">DAK</th>
                                        <th colspan="2">LOAN BSPS</th>
                                        <th colspan="2">LOAN BPPS</th>
                                    </tr>
                                    <tr class="head-sub">
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                        <th>PB</th>
                                        <th>PK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($rows as $row) { ?>
                                        <tr>
                                            <td class="area-cell"><?=$row->nama_kecamatan?></td>
                                            <td class="area-cell"><?=$row->nama_desa?></td>
                                            <td class="num-cell zero-cell">-</td>
                                            <td class="num-cell <?=$row->APBDKABPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBDKABPB?></td>
                                            <td class="num-cell <?=$row->APBDKABPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBDKABPK?></td>
                                            <td class="num-cell <?=$row->APBDPROVRPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBDPROVRPB?></td>
                                            <td class="num-cell <?=$row->APBDPROVRPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBDPROVRPK?></td>
                                            <td class="num-cell <?=$row->APBDPROVBPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBDPROVBPB?></td>
                                            <td class="num-cell <?=$row->APBDPROVBPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBDPROVBPK?></td>
                                            <td class="num-cell <?=$row->APBNRPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBNRPB?></td>
                                            <td class="num-cell <?=$row->APBNRPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBNRPK?></td>
                                            <td class="num-cell <?=$row->APBNDPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBNDPB?></td>
                                            <td class="num-cell <?=$row->APBNDPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBNDPK?></td>
                                            <td class="num-cell <?=$row->APBNPPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBNPPB?></td>
                                            <td class="num-cell <?=$row->APBNPPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBNPPK?></td>
                                            <td class="num-cell <?=$row->APBNSPB == 0 ? 'zero-cell' : ''?>"><?=$row->APBNSPB?></td>
                                            <td class="num-cell <?=$row->APBNSPK == 0 ? 'zero-cell' : ''?>"><?=$row->APBNSPK?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        <?php } else { ?>
                            <div class="empty-inline">
                                <i class="la la-info-circle d-block mb-2" style="font-size: 32px;"></i>
                                Belum ada data rekap untuk tahun ini.
                            </div>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        </div>
    </div>
</div>
