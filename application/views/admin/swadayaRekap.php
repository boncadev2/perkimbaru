<?php
$totalDesa = 0;
$totalBantuan = 0;
$totalPB = 0;
$totalPK = 0;
$totalTahun = is_array($tahun) ? count($tahun) : 0;

if (!empty($tahun)) {
    foreach ($tahun as $th) {
        $rows = isset($th['data']) ? $th['data'] : [];
        $totalDesa += count($rows);

        foreach ($rows as $row) {
            $totalPB +=
                (int) $row->APBDKABPB + (int) $row->APBDPROVRPB + (int) $row->APBDPROVBPB +
                (int) $row->APBNRPB + (int) $row->APBNDPB + (int) $row->APBNPPB + (int) $row->APBNSPB;
            $totalPK +=
                (int) $row->APBDKABPK + (int) $row->APBDPROVRPK + (int) $row->APBDPROVBPK +
                (int) $row->APBNRPK + (int) $row->APBNDPK + (int) $row->APBNPPK + (int) $row->APBNSPK;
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
    /* ==========================================================================
       SWADAYA — Capaian Penuntasan RTLH. Bahasa sama seperti Daftar/Rekap/
       Master/Verifikasi: hero putih tanpa gradasi & foto, kartu ringkasan
       putih, header tabel oranye, baris datar, angka rata kanan.
       ========================================================================== */
    .swadaya-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
    .swadaya-page > .container-fluid { max-width: 1500px; margin: 0 auto; padding: 0; }

    /* Hero — kartu putih, garis atas oranye */
    .swadaya-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 16px; padding: 20px 24px; border: 1px solid #e5e7eb; border-top: 4px solid #ea580c; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .swadaya-title { display: flex; align-items: center; gap: 14px; }
    .swadaya-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 10px; color: #c2410c; background: #fff7ed; font-size: 24px; flex: none; }
    .swadaya-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .swadaya-hero h1 { margin: 0; color: #111827; font-size: 20px; font-weight: 800; }
    .swadaya-hero p { max-width: 720px; margin: 4px 0 0; color: #64748b; font-size: 13px; line-height: 1.6; }
    .swadaya-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 12px; font-weight: 800; white-space: nowrap; }

    /* Kartu ringkasan — putih seperti Master */
    .swadaya-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
    .swadaya-summary-card { display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .swadaya-summary-icon { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; color: #c2410c; background: #fff7ed; font-size: 20px; flex: none; }
    .swadaya-summary-card div span { display: block; color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
    .swadaya-summary-card div strong { display: block; margin-top: 2px; color: #111827; font-size: 22px; font-weight: 800; font-variant-numeric: tabular-nums; line-height: 1.1; }

    /* Kartu tahun */
    .year-card { overflow: hidden; margin-bottom: 16px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .year-card-header { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 16px 20px; border-bottom: 1px solid #ffedd5; background: #fff7ed; }
    .year-card-header h2 { margin: 0; color: #111827; font-size: 16px; font-weight: 800; }
    .year-card-header small { display: block; margin-top: 2px; color: #64748b; font-size: 12px; }
    .year-badge { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 999px; color: #9a3412; background: #ffedd5; font-size: 12px; font-weight: 800; white-space: nowrap; }

    /* Tabel rekap — header satu warna (#c2410c) untuk semua baris, disamakan
       dengan Rekap Rumah Komersil: pemisah putih antar sel baris 1,
       baris terakhir rata kanan, tanpa garis grid vertikal (hanya pemisah grup). */
    .rekap-table-wrap { overflow-x: auto; padding: 0 20px 16px; }
    .rekap-table { width: 100%; min-width: 1180px; margin: 0; border-collapse: collapse; color: #334155; font-size: 13px; }
    .rekap-table th,
    .rekap-table td { padding: 11px 10px; border: 0; border-bottom: 1px solid #eef2f7; vertical-align: middle; white-space: nowrap; }
    .rekap-table thead th { padding: 10px; border: 0; color: #fff; background: #c2410c; font-size: 11px; font-weight: 700; text-align: center; vertical-align: middle; white-space: nowrap; }
    .rekap-table thead tr:first-child th { padding: 9px 10px; font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
    .rekap-table thead tr:first-child th + th { border-left: 1px solid rgba(255, 255, 255, .18); }
    .rekap-table thead tr:last-child th { text-align: right; }
    .rekap-table tbody tr:nth-child(even) { background: #f8fafc; }
    .rekap-table tbody tr:hover { background: #fff7ed; }
    .rekap-table tbody td:nth-child(4),
    .rekap-table tbody td:nth-child(6),
    .rekap-table tbody td:nth-child(10) { border-left: 1px solid #f1f5f9; }
    .rekap-table .area-cell { color: #111827; font-weight: 700; text-align: left; }
    .rekap-table .num-cell { text-align: right; font-weight: 700; font-variant-numeric: tabular-nums; }
    .rekap-table .zero-cell { color: #cbd5e1; font-weight: 700; }

    .empty-inline { padding: 34px 18px; color: #64748b; text-align: center; }
    .empty-inline i { display: block; margin-bottom: 8px; font-size: 32px; }

    /* Paging per tabel — gaya sama dengan paging DataTables di Daftar/Rekap */
    .rekap-table-wrap.has-paging { padding-bottom: 0; }
    .rekap-paging { display: flex; align-items: center; justify-content: space-between; gap: 12px 16px; flex-wrap: wrap; padding: 12px 20px 16px; border-top: 1px solid #eef2f7; }
    .rekap-paging-info { color: #64748b; font-size: 12px; }
    .rekap-pager { display: flex; align-items: center; gap: 4px; margin-left: auto; }
    .rekap-pager button { min-width: 28px; height: 28px; padding: 0 8px; border: 1px solid #e2e8f0; border-radius: 6px; background: #fff; color: #334155; font-size: 12px; font-weight: 700; cursor: pointer; }
    .rekap-pager button:hover:not(:disabled):not(.active) { background: #f8fafc; }
    .rekap-pager button.active { border-color: #c2410c; background: #c2410c; color: #fff; }
    .rekap-pager button:disabled { color: #94a3b8; cursor: default; }
    .rekap-pager .dots { padding: 0 2px; color: #94a3b8; font-size: 12px; }

    /* Responsif */
    @media (max-width: 768px) {
        .swadaya-page { padding: 16px 10px !important; }
        .swadaya-hero { align-items: flex-start; flex-direction: column; }
        .year-card-header { align-items: flex-start; flex-direction: column; gap: 10px; }
    }

    @media (max-width: 575px) {
        .swadaya-hero { padding: 20px 18px; }
        .swadaya-summary { grid-template-columns: 1fr; }
    }
</style>

<div class="main-panel">
    <div class="content swadaya-page">
        <div class="container-fluid">
            <section class="swadaya-hero">
                <div class="swadaya-title">
                    <span class="swadaya-title-icon"><i class="la la-home"></i></span>
                    <div>
                        <span class="swadaya-eyebrow">Rumah Swadaya &middot; Kabupaten Kampar</span>
                        <h1>Capaian Penuntasan RTLH</h1>
                        <p>Rekap bantuan rumah swadaya berdasarkan tahun, wilayah, sumber dana, program, dan jenis kegiatan pembangunan baru maupun peningkatan kualitas.</p>
                    </div>
                </div>
                <span class="swadaya-chip"><i class="la la-calendar"></i> Rekap Tahunan</span>
            </section>

            <div class="swadaya-summary">
                <div class="swadaya-summary-card">
                    <span class="swadaya-summary-icon"><i class="la la-plus-circle"></i></span>
                    <div>
                        <span>Pembangunan Baru</span>
                        <strong><?=number_format($totalPB, 0, ',', '.')?></strong>
                    </div>
                </div>
                <div class="swadaya-summary-card">
                    <span class="swadaya-summary-icon"><i class="la la-wrench"></i></span>
                    <div>
                        <span>Peningkatan Kualitas</span>
                        <strong><?=number_format($totalPK, 0, ',', '.')?></strong>
                    </div>
                </div>
                <div class="swadaya-summary-card">
                    <span class="swadaya-summary-icon"><i class="la la-home"></i></span>
                    <div>
                        <span>Total Bantuan</span>
                        <strong><?=number_format($totalBantuan, 0, ',', '.')?></strong>
                    </div>
                </div>
            </div>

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
                                <i class="la la-info-circle"></i>
                                Belum ada data rekap untuk tahun ini.
                            </div>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        </div>
    </div>
</div>

<script>
/* Paging per tabel rekap — 10 baris per halaman, di setiap kartu tahun.
   ROWS_PER_PAGE harus genap agar zebra nth-child tetap benar saat
   baris di halaman lain disembunyikan (awal halaman selalu genap). */
document.addEventListener('DOMContentLoaded', function () {
    var ROWS_PER_PAGE = 10;

    function pageList(total, cur) {
        var list = [];
        if (total <= 7) {
            for (var i = 1; i <= total; i++) list.push(i);
        } else {
            list.push(1);
            if (cur > 3) list.push('...');
            for (var i = Math.max(2, cur - 1); i <= Math.min(total - 1, cur + 1); i++) list.push(i);
            if (cur < total - 2) list.push('...');
            list.push(total);
        }
        return list;
    }

    document.querySelectorAll('.rekap-table').forEach(function (table) {
        var tbody = table.querySelector('tbody');
        if (!tbody) return;
        var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
        if (rows.length <= ROWS_PER_PAGE) return;

        var totalPages = Math.ceil(rows.length / ROWS_PER_PAGE);
        var current = 1;
        var wrap = table.closest('.rekap-table-wrap');

        var footer = document.createElement('div');
        footer.className = 'rekap-paging';
        var info = document.createElement('span');
        info.className = 'rekap-paging-info';
        var pager = document.createElement('div');
        pager.className = 'rekap-pager';
        footer.appendChild(info);
        footer.appendChild(pager);
        wrap.after(footer);
        wrap.classList.add('has-paging');

        function render() {
            var start = (current - 1) * ROWS_PER_PAGE;
            var end = Math.min(start + ROWS_PER_PAGE, rows.length);
            rows.forEach(function (tr, i) {
                tr.style.display = (i >= start && i < end) ? '' : 'none';
            });
            info.textContent = 'Menampilkan ' + (start + 1) + '–' + end + ' dari ' + rows.length + ' data';

            pager.innerHTML = '';
            var prev = document.createElement('button');
            prev.type = 'button';
            prev.textContent = '‹';
            prev.disabled = current === 1;
            prev.setAttribute('aria-label', 'Sebelumnya');
            prev.addEventListener('click', function () { if (current > 1) { current--; render(); } });
            pager.appendChild(prev);

            pageList(totalPages, current).forEach(function (p) {
                if (p === '...') {
                    var dots = document.createElement('span');
                    dots.className = 'dots';
                    dots.textContent = '…';
                    pager.appendChild(dots);
                    return;
                }
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = p;
                if (p === current) btn.classList.add('active');
                btn.addEventListener('click', function () { current = p; render(); });
                pager.appendChild(btn);
            });

            var next = document.createElement('button');
            next.type = 'button';
            next.textContent = '›';
            next.disabled = current === totalPages;
            next.setAttribute('aria-label', 'Berikutnya');
            next.addEventListener('click', function () { if (current < totalPages) { current++; render(); } });
            pager.appendChild(next);
        }

        render();
    });
});
</script>
