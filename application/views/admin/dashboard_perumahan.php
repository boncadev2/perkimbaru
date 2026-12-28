<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$dashboardUrl = cekAkses(1, 'is_view') ? base_url('dashboard') : base_url('web');
$housingTypes = [
    'umum' => ['label' => 'Rumah Umum', 'color' => '#c2410c'],
    'rusun' => ['label' => 'Rumah Susun', 'color' => '#0e7490'],
    'khusus' => ['label' => 'Rumah Khusus', 'color' => '#4338ca'],
    'tradisional' => ['label' => 'Rumah Tradisional', 'color' => '#15803d'],
];
$housingCards = [
    [
        'label' => 'Rumah Tradisional', 'key' => 'tradisional', 'icon' => 'la-home', 'accent' => 'green',
        'details' => ['lontiok' => 'Rumah Lontiok', 'pabung' => 'Rumah Pabung Limo/Lime'],
    ],
    [
        'label' => 'Rumah Komersil / Subsidi', 'key' => 'komersil', 'unit' => 'komplek', 'icon' => 'la-building-o', 'accent' => 'orange',
        'details' => ['komersilkeseluruhan' => 'Rumah dalam komplek'],
    ],
    [
        'label' => 'Rumah Terdampak Bencana', 'key' => 'rutena', 'icon' => 'la-exclamation-triangle', 'accent' => 'red',
        'details' => ['rutenaterlayani' => 'Sudah ditangani'],
    ],
    [
        'label' => 'Rumah Swadaya', 'key' => 'swadaya', 'icon' => 'la-wrench', 'accent' => 'orange',
        'details' => ['swadayabaru' => 'Pembangunan baru', 'swadayatingkat' => 'Peningkatan kualitas'],
    ],
    [
        'label' => 'Rumah Susun', 'key' => 'rusun', 'icon' => 'la-building', 'accent' => 'teal',
        'details' => [],
    ],
    [
        'label' => 'Rumah Khusus', 'key' => 'khusus', 'icon' => 'la-key', 'accent' => 'indigo',
        'details' => [],
    ],
];
?>

<script src="https://cdn.jsdelivr.net/npm/highcharts@12.4.0/highcharts.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/highcharts@12.4.0/modules/exporting.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/highcharts@12.4.0/modules/accessibility.js" defer></script>

<?php $this->load->view('_partials/dashboard_detail_styles'); ?>

<style>
    .housing-overview { display: grid; gap: 16px; grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr); }
    .housing-overview .detail-panel { padding: 18px 20px; }
    .housing-chart-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(170px, .9fr); align-items: center; gap: 16px; }
    .housing-chart { height: 230px; min-width: 0; }
    .housing-chart-status { display: grid; height: 100%; place-items: center; margin: 0; padding: 12px; color: var(--detail-muted); text-align: center; }
    .housing-chart-fallback {
        position: relative;
        top: 50%;
        width: min(100%, 192px);
        aspect-ratio: 1;
        margin: 0 auto;
        border-radius: 50%;
        transform: translateY(-50%);
    }
    .housing-chart-fallback::after {
        content: "";
        position: absolute;
        inset: 18%;
        border-radius: 50%;
        background: #fff;
    }
    .housing-legend-dot { display: inline-block; width: 9px; height: 9px; margin-right: 6px; border-radius: 50%; }
    .housing-condition { border-top: 3px solid var(--detail-orange); }
    .housing-condition .detail-value { color: var(--detail-orange); font-size: 36px; }
    .housing-condition .detail-breakdown { margin-top: 14px; }
    .housing-condition .detail-breakdown > div:first-child { border-top: 1px solid var(--detail-line); }
    .housing-link { color: #9a3412; font-size: 13px; font-weight: 700; }
    .housing-link:hover { color: #7c2d12; }
    @media (max-width: 1150px) {
        .housing-overview { grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); }
        .housing-chart-layout { grid-template-columns: minmax(0, 1fr); gap: 0; }
    }
    @media (max-width: 640px) {
        .housing-overview .detail-panel { padding: 16px; }
        .housing-overview { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<div class="main-panel detail-dashboard">
    <div class="content">
        <div class="detail-shell">
            <header class="detail-panel detail-hero">
                <div>
                    <p class="detail-hero-label">Dashboard · Kabupaten Kampar</p>
                    <h1>Ringkasan Perumahan</h1>
                    <p class="detail-hero-description">Komposisi jenis rumah, kelayakan hunian, dan program perumahan.</p>
                </div>
                <a href="<?= html_escape($dashboardUrl) ?>" class="detail-back">
                    <i class="la la-arrow-left" aria-hidden="true"></i> Kembali ke Dashboard
                </a>
            </header>

            <div class="housing-overview">
                <section class="detail-panel" aria-labelledby="housing-chart-title">
                    <h2 id="housing-chart-title">Komposisi Rumah Terverifikasi</h2>
                    <div class="housing-chart-layout">
                        <div id="housing-chart" class="housing-chart">
                            <p class="housing-chart-status" role="status">Memuat data perumahan…</p>
                        </div>
                        <dl class="detail-breakdown">
                            <?php foreach ($housingTypes as $key => $type): ?>
                                <div>
                                    <dt><span class="housing-legend-dot" style="background: <?= $type['color'] ?>" aria-hidden="true"></span><?= $type['label'] ?></dt>
                                    <dd data-housing-value="<?= $key ?>">–</dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                </section>

                <section class="detail-panel housing-condition" aria-labelledby="housing-condition-title">
                    <div class="detail-card-head">
                        <span class="detail-icon"><i class="la la-home" aria-hidden="true"></i></span>
                        <h2 id="housing-condition-title">Kondisi Rumah Umum</h2>
                    </div>
                    <p class="detail-value"><span data-housing-value="umum">–</span> <small>unit</small></p>
                    <dl class="detail-breakdown">
                        <div><dt>Layak huni</dt><dd data-housing-value="rlh">–</dd></div>
                        <div>
                            <dt>
                                <?php if (cekAkses(22, 'is_view')): ?>
                                    <a href="<?= base_url('swadaya/rtlh') ?>" class="housing-link">Tidak layak huni <i class="la la-arrow-right" aria-hidden="true"></i></a>
                                <?php else: ?>
                                    Tidak layak huni
                                <?php endif; ?>
                            </dt>
                            <dd data-housing-value="rlth">–</dd>
                        </div>
                    </dl>
                    <?php if (cekAkses(8, 'is_view')): ?>
                        <a href="<?= base_url('rumahUmum') ?>" class="housing-link">Buka Rumah Umum <i class="la la-arrow-right" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </section>
            </div>

            <section aria-labelledby="detail-section-title">
                <h2 id="detail-section-title" class="detail-section-title">Rincian Perumahan</h2>
                <div class="detail-card-grid">
                    <?php foreach ($housingCards as $card): ?>
                        <article class="detail-panel detail-card" data-accent="<?= $card['accent'] ?>">
                            <div class="detail-card-head">
                                <span class="detail-icon"><i class="la <?= $card['icon'] ?>" aria-hidden="true"></i></span>
                                <h3><?= $card['label'] ?></h3>
                            </div>
                            <p class="detail-value"><span data-housing-value="<?= $card['key'] ?>">–</span> <small><?= $card['unit'] ?? 'unit' ?></small></p>
                            <?php if ($card['details']): ?>
                                <dl class="detail-breakdown">
                                    <?php foreach ($card['details'] as $key => $label): ?>
                                        <div><dt><?= $label ?></dt><dd data-housing-value="<?= $key ?>">–</dd></div>
                                    <?php endforeach; ?>
                                </dl>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </div>

<script>
$(function () {
    const chartHost = document.getElementById('housing-chart');
    const chartStatus = chartHost.querySelector('.housing-chart-status');
    const formatter = new Intl.NumberFormat('id-ID');
    const types = <?= json_encode($housingTypes, JSON_HEX_TAG) ?>;
    const numbers = document.querySelectorAll('.detail-dashboard [data-housing-value]');

    $.ajax({
        url: '<?= base_url('DashboardDetail/getDataDashboardPerumahan') ?>',
        method: 'POST',
        dataType: 'json'
    }).done(function (response) {
        if (!response || !response.success || !response.data) {
            chartStatus.textContent = 'Data perumahan tidak tersedia.';
            return;
        }

        const data = response.data;
        numbers.forEach(function (el) {
            el.textContent = formatter.format(Number(data[el.dataset.housingValue]) || 0);
        });

        const points = Object.entries(types).map(function ([key, type]) {
            return { name: type.label, color: type.color, y: Number(data[key]) || 0 };
        });
        if (!points.some(function (point) { return point.y > 0; })) {
            chartStatus.textContent = 'Belum ada data rumah terverifikasi.';
            return;
        }
        if (!window.Highcharts) {
            const total = points.reduce(function (sum, point) { return sum + point.y; }, 0);
            let position = 0;
            const segments = points.map(function (point) {
                const start = position;
                position += point.y / total * 100;
                return point.color + ' ' + start + '% ' + position + '%';
            });
            const fallback = document.createElement('div');
            fallback.className = 'housing-chart-fallback';
            fallback.setAttribute('aria-hidden', 'true');
            fallback.style.backgroundImage = 'conic-gradient(' + segments.join(', ') + ')';
            chartHost.replaceChildren(fallback);
            return;
        }

        Highcharts.chart(chartHost, {
            chart: { type: 'pie', backgroundColor: 'transparent', spacing: [20, 8, 8, 8] },
            title: { text: null },
            lang: { decimalPoint: ',', thousandsSep: '.' },
            accessibility: { description: 'Perbandingan jumlah rumah umum, rumah susun, rumah khusus, dan rumah tradisional terverifikasi.' },
            tooltip: { pointFormat: '<b>{point.y:,.0f} unit</b> · {point.percentage:.1f}%' },
            plotOptions: { pie: { innerSize: '64%', animation: false, allowPointSelect: true, cursor: 'pointer', dataLabels: { enabled: false } } },
            series: [{ name: 'Rumah terverifikasi', data: points }]
        });
    }).fail(function () {
        chartStatus.textContent = 'Data perumahan gagal dimuat.';
    });
});
</script>
