<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$dashboardUrl = cekAkses(1, 'is_view') ? base_url('dashboard') : base_url('web');

$this->load->view('_partials/dashboard_detail_styles');
?>

<style>
    .settlement-dashboard { --detail-columns: 2; }
    .settlement-dashboard .detail-card { padding: 18px 20px; }
    .settlement-dashboard .detail-value { font-size: 34px; }
    .settlement-status {
        margin: 0 0 14px;
        padding: 10px 14px;
        border: 1px solid var(--detail-line);
        border-radius: 8px;
        color: var(--detail-muted);
        background: #fff;
        font-size: 13px;
    }
    .settlement-sanitation-bar {
        display: flex;
        height: 8px;
        margin-top: 8px;
        overflow: hidden;
        border-radius: 999px;
    }
    .settlement-sanitation-bar[hidden] { display: none; }
    .settlement-sanitation-bar span { flex-basis: 0; }
    .settlement-communal { background: #0e7490; }
    .settlement-individual { background: #22c55e; }
    .settlement-sanitation-marker {
        display: inline-block;
        width: 8px;
        height: 8px;
        margin-right: 6px;
        border-radius: 50%;
    }
    @media (max-width: 640px) {
        .settlement-dashboard .detail-card { padding: 16px; }
    }
</style>

<div class="main-panel detail-dashboard settlement-dashboard">
    <div class="content">
        <div class="detail-shell">
            <header class="detail-panel detail-hero">
                <div>
                    <p class="detail-hero-label">Dashboard · Kabupaten Kampar</p>
                    <h1>Ringkasan Permukiman</h1>
                    <p class="detail-hero-description">Data kawasan kumuh, penetapan kawasan prioritas, PISEW, dan sanitasi.</p>
                </div>
                <a href="<?= html_escape($dashboardUrl) ?>" class="detail-back">
                    <i class="la la-arrow-left" aria-hidden="true"></i> Kembali ke Dashboard
                </a>
            </header>

            <p class="settlement-status" id="settlement-status" role="status">Memuat data permukiman…</p>

            <section class="detail-card-grid" aria-label="Indikator permukiman">
                <article class="detail-panel detail-card">
                    <div class="detail-card-head">
                        <span class="detail-icon"><i class="la la-map-marker" aria-hidden="true"></i></span>
                        <h2>Permukiman Kumuh</h2>
                    </div>
                    <p class="detail-value"><span data-settlement-value="jumlahkawasankumuh">–</span> <small>kawasan</small></p>
                    <dl class="detail-breakdown">
                        <div><dt>Luas kawasan kumuh</dt><dd><span data-settlement-value="luaskawasankumuh">–</span> ha</dd></div>
                    </dl>
                </article>

                <article class="detail-panel detail-card" data-accent="indigo">
                    <div class="detail-card-head">
                        <span class="detail-icon"><i class="la la-file-text-o" aria-hidden="true"></i></span>
                        <h2>Permukiman Prioritas</h2>
                    </div>
                    <p class="detail-value"><span data-settlement-value="jumlahskkawasan">–</span> <small>SK kawasan</small></p>
                    <dl class="detail-breakdown">
                        <div><dt>Jumlah desa ber-SK</dt><dd data-settlement-value="jumlahdesabersk">–</dd></div>
                    </dl>
                </article>

                <article class="detail-panel detail-card" data-accent="green">
                    <div class="detail-card-head">
                        <span class="detail-icon"><i class="la la-road" aria-hidden="true"></i></span>
                        <h2>PISEW</h2>
                    </div>
                    <p class="detail-value"><span data-settlement-value="pisew">–</span> <small>lokasi</small></p>
                </article>

                <article class="detail-panel detail-card" data-accent="teal">
                    <div class="detail-card-head">
                        <span class="detail-icon"><i class="la la-tint" aria-hidden="true"></i></span>
                        <h2>Sanitasi / Air Limbah</h2>
                    </div>
                    <p class="detail-value"><span data-settlement-value="jumlahsanitasi">–</span> <small>lokasi</small></p>
                    <dl class="detail-breakdown">
                        <div>
                            <dt><span class="settlement-sanitation-marker settlement-communal" aria-hidden="true"></span>IPAL komunal</dt>
                            <dd data-settlement-value="ipalkomunal">–</dd>
                        </div>
                        <div>
                            <dt><span class="settlement-sanitation-marker settlement-individual" aria-hidden="true"></span>Tangki septik individual</dt>
                            <dd data-settlement-value="septitankindividual">–</dd>
                        </div>
                    </dl>
                    <div class="settlement-sanitation-bar" aria-hidden="true" hidden>
                        <span class="settlement-communal" data-sanitation-part="ipalkomunal"></span>
                        <span class="settlement-individual" data-sanitation-part="septitankindividual"></span>
                    </div>
                </article>
            </section>
        </div>
    </div>

<script>
$(function () {
    const page = document.querySelector('.settlement-dashboard');
    const status = document.getElementById('settlement-status');
    const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });
    const numbers = page.querySelectorAll('[data-settlement-value]');
    const bar = page.querySelector('.settlement-sanitation-bar');

    $.ajax({
        url: '<?= base_url('DashboardDetail/getDataDashboardPermukiman') ?>',
        method: 'POST',
        dataType: 'json'
    }).done(function (response) {
        if (!response || !response.success || !response.data) {
            status.textContent = 'Data permukiman tidak tersedia.';
            return;
        }

        const data = response.data;
        numbers.forEach(function (el) {
            el.textContent = formatter.format(Number(data[el.dataset.settlementValue]) || 0);
        });

        bar.querySelectorAll('[data-sanitation-part]').forEach(function (segment) {
            segment.style.flexGrow = Math.max(0, Number(data[segment.dataset.sanitationPart]) || 0);
        });
        bar.hidden = !(Number(data.ipalkomunal) > 0 || Number(data.septitankindividual) > 0);
        status.hidden = true;
    }).fail(function () {
        status.textContent = 'Data permukiman gagal dimuat.';
    });
});
</script>
