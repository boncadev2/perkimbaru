<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
    .main-panel.detail-dashboard {
        --detail-ink: #1e293b;
        --detail-muted: #475569;
        --detail-line: #e7edf3;
        --detail-orange: #c2410c;
        background: linear-gradient(rgba(255, 247, 237, .6), rgba(248, 250, 252, .75)),
            url("<?= base_url('assets/img/bgrahman.jpeg') ?>") center / cover fixed !important;
    }
    .detail-dashboard > .content { padding: 24px 28px 32px; background: transparent !important; }
    .detail-shell { max-width: 1240px; margin: 0 auto; }
    .detail-panel {
        min-width: 0;
        border: 1px solid var(--detail-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .06);
    }
    .detail-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        padding: 20px 24px;
        border-top: 4px solid var(--detail-orange);
    }
    .detail-hero-label {
        margin: 0 0 4px;
        color: var(--detail-orange);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .detail-hero h1 { margin: 0; color: var(--detail-ink); font-size: 24px; font-weight: 800; }
    .detail-hero-description { margin: 5px 0 0; color: var(--detail-muted); font-size: 13px; }
    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        color: #9a3412;
        background: #fff7ed;
        font-size: 13px;
        font-weight: 700;
    }
    .detail-back:hover { color: #9a3412; background: #ffedd5; text-decoration: none; }
    .detail-panel h2, .detail-section-title { margin: 0; color: var(--detail-ink); font-size: 16px; font-weight: 800; }
    .detail-breakdown { margin: 0; }
    .detail-breakdown > div {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 0;
    }
    .detail-breakdown > div + div { border-top: 1px solid var(--detail-line); }
    .detail-breakdown dt { color: var(--detail-muted); font-size: 13px; font-weight: 600; }
    .detail-breakdown dd { margin: 0; color: var(--detail-ink); font-size: 14px; font-weight: 800; font-variant-numeric: tabular-nums; }
    .detail-card-head { display: flex; align-items: center; gap: 10px; }
    .detail-icon {
        display: grid;
        flex: 0 0 38px;
        height: 38px;
        place-items: center;
        border-radius: 9px;
        color: var(--detail-accent, #9a3412);
        background: var(--detail-tint, #ffedd5);
        font-size: 20px;
    }
    .detail-value {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 5px;
        margin: 10px 0 0;
        color: var(--detail-ink);
        font-size: 29px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        line-height: 1.15;
    }
    .detail-value small { color: var(--detail-muted); font-size: 12px; font-weight: 700; }
    .detail-section-title { margin: 22px 0 10px; }
    .detail-card-grid { display: grid; gap: 14px; grid-template-columns: repeat(var(--detail-columns, 3), minmax(0, 1fr)); }
    .detail-card { padding: 15px 17px; border-top: 3px solid var(--detail-accent, #c2410c); }
    .detail-card :is(h2, h3) { margin: 0; color: var(--detail-ink); font-size: 14px; font-weight: 800; }
    .detail-card .detail-breakdown { margin-top: 7px; }
    .detail-card .detail-breakdown > div:first-child { border-top: 1px solid var(--detail-line); }
    .detail-card[data-accent="green"] { --detail-accent: #15803d; --detail-tint: #dcfce7; }
    .detail-card[data-accent="red"] { --detail-accent: #b91c1c; --detail-tint: #fee2e2; }
    .detail-card[data-accent="teal"] { --detail-accent: #0e7490; --detail-tint: #cffafe; }
    .detail-card[data-accent="indigo"] { --detail-accent: #4338ca; --detail-tint: #e0e7ff; }
    @media (max-width: 850px) {
        .detail-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .detail-dashboard > .content { padding: 16px 12px 24px; }
        .detail-hero { padding: 16px; }
        .detail-card-grid { grid-template-columns: minmax(0, 1fr); }
    }
</style>
