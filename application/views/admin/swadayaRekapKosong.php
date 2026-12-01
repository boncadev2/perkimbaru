<style>
    .swadaya-empty-page {
        background:
            radial-gradient(circle at top right, rgba(255, 237, 213, 0.7), transparent 34%),
            #f8fafc;
    }

    .empty-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 280px;
        gap: 24px;
        align-items: center;
        margin-bottom: 22px;
        padding: 28px;
        border: 1px solid #fed7aa;
        border-radius: 8px;
        color: #ffffff;
        background:
            linear-gradient(135deg, rgba(154, 52, 18, 0.96), rgba(234, 88, 12, 0.88)),
            url("<?=base_url('assets/img/bgrahman2.jpeg')?>") center/cover;
        box-shadow: 0 22px 54px rgba(124, 45, 18, 0.18);
    }

    .empty-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(26px, 3vw, 38px);
        font-weight: 900;
        letter-spacing: 0;
    }

    .empty-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, 0.86);
        line-height: 1.7;
    }

    .empty-icon-panel {
        display: grid;
        min-height: 170px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(12px);
    }

    .empty-icon-panel i {
        color: #ffffff;
        font-size: 72px;
    }

    .empty-card {
        padding: 34px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 16px 42px rgba(15, 23, 42, 0.07);
        text-align: center;
    }

    .empty-card .empty-icon {
        display: inline-grid;
        width: 72px;
        height: 72px;
        place-items: center;
        margin-bottom: 18px;
        border-radius: 8px;
        color: #ea580c;
        background: #fff7ed;
        font-size: 40px;
    }

    .empty-card h2 {
        margin: 0 0 10px;
        color: #111827;
        font-size: 22px;
        font-weight: 900;
    }

    .empty-card p {
        max-width: 620px;
        margin: 0 auto 22px;
        color: #64748b;
        line-height: 1.7;
    }

    .empty-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }

    @media (max-width: 767px) {
        .empty-hero {
            grid-template-columns: 1fr;
            padding: 22px 18px;
        }

        .empty-icon-panel {
            min-height: 120px;
        }
    }
</style>

<div class="main-panel swadaya-empty-page">
    <div class="content">
        <div class="container-fluid">
            <section class="empty-hero">
                <div>
                    <div class="swadaya-eyebrow" style="display:inline-flex;align-items:center;gap:8px;margin-bottom:12px;padding:7px 11px;border-radius:999px;color:#9a3412;background:rgba(255,255,255,.92);font-size:12px;font-weight:900;text-transform:uppercase;">
                        <i class="la la-home"></i> Rumah Swadaya
                    </div>
                    <h1>Capaian Penuntasan RTLH</h1>
                    <p>Belum ada data rumah swadaya yang dapat direkap. Setelah data pembangunan baru atau peningkatan kualitas diinput, ringkasan tahunan akan muncul di halaman ini.</p>
                </div>
                <div class="empty-icon-panel">
                    <i class="la la-clipboard-list"></i>
                </div>
            </section>

            <section class="empty-card">
                <div class="empty-icon"><i class="la la-folder-open"></i></div>
                <h2>Data Rekap Masih Kosong</h2>
                <p>Tambahkan data rumah swadaya terlebih dahulu melalui modul Pembangunan Baru atau Peningkatan Kualitas agar laporan rekap dapat dihitung otomatis.</p>
                <div class="empty-actions">
                    <a href="<?=base_url('swadaya/pembangunanBaru')?>" class="btn btn-primary">
                        <i class="la la-plus mr-1"></i> Pembangunan Baru
                    </a>
                    <a href="<?=base_url('swadaya/peningkatanKualitas')?>" class="btn btn-outline-secondary">
                        <i class="la la-tools mr-1"></i> Peningkatan Kualitas
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
