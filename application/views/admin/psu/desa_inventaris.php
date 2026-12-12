    <link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>" />
    <script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
    <script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
    <script src="<?= base_url('assets/js/psu_map_style.js?v=' . (defined('ENVIRONMENT') && ENVIRONMENT === 'development' ? time() : '2.1')) ?>"></script>

    <style>
    /* CSS Timeline Riwayat Penanganan PSU */
    .psu-timeline {
        position: relative;
        padding-left: 32px;
        margin-top: 10px;
    }
    .psu-timeline::before {
        content: '';
        position: absolute;
        top: 6px;
        bottom: 6px;
        left: 12px;
        width: 2px;
        background: #cbd5e1;
    }
    .psu-timeline-item {
        position: relative;
        margin-bottom: 18px;
    }
    .psu-timeline-item:last-child {
        margin-bottom: 0;
    }
    .psu-timeline-badge {
        position: absolute;
        left: -32px;
        top: 4px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        text-align: center;
        line-height: 26px;
        font-size: 13px;
        color: #fff;
        box-shadow: 0 0 0 3px #fff, 0 1px 4px rgba(0,0,0,0.2);
        z-index: 2;
    }
    .psu-timeline-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        transition: all 0.2s ease;
    }
    .psu-timeline-card:hover {
        border-color: #94a3b8;
        box-shadow: 0 3px 10px rgba(0,0,0,0.07);
    }
    .psu-timeline-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px dashed #e2e8f0;
        padding-bottom: 6px;
        margin-bottom: 8px;
    }
    .psu-thumb-img {
        width: 58px;
        height: 58px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        transition: transform 0.15s ease;
    }
    .psu-thumb-img:hover {
        transform: scale(1.05);
    }

    /* Pastikan kontrol tabel Inventaris Desa tidak ikut bergeser saat tabel di-scroll */
    #tableInventarisDesa_wrapper {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: hidden !important;
    }

    /* Row 1: Kontrol atas (Length di kiri, Search & Buttons di kanan sejajar) */
    #tableInventarisDesa_wrapper > .row:first-child {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: space-between !important;
        margin-bottom: 0.75rem !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    #tableInventarisDesa_wrapper > .row:first-child > div:first-child {
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: none !important;
        padding-left: 0 !important;
    }
    #tableInventarisDesa_wrapper > .row:first-child > div:last-child {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: none !important;
        padding-right: 0 !important;
    }
    #tableInventarisDesa_filter {
        display: inline-flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 8px !important;
        margin-bottom: 0 !important;
        float: right !important;
        width: 100% !important;
    }
    #tableInventarisDesa_filter label {
        display: inline-flex !important;
        align-items: center !important;
        margin-bottom: 0 !important;
        white-space: nowrap !important;
        font-size: 13px;
        font-weight: 500;
    }
    #tableInventarisDesa_filter label input[type="search"] {
        display: inline-block !important;
        width: 170px !important;
        margin-left: 6px !important;
        margin-bottom: 0 !important;
        height: 32px !important;
    }
    #tableInventarisDesa_filter .btn {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        margin-left: 0 !important;
        height: 32px !important;
        display: inline-flex !important;
        align-items: center !important;
        line-height: 1 !important;
    }

    /* Row 2: Khusus tabel yang memiliki scroll horizontal */
    #tableInventarisDesa_wrapper > .row:nth-child(2) {
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    #tableInventarisDesa_wrapper > .row:nth-child(2) > [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    #tableInventarisDesa_wrapper .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        margin-bottom: 0.5rem !important;
    }

    /* Row 3: Kontrol bawah (Info data di kiri, Nomor halaman di kanan) */
    #tableInventarisDesa_wrapper > .row:last-child {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        margin-top: 0.5rem !important;
    }
    #tableInventarisDesa_wrapper > .row:last-child > div:first-child {
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: none !important;
        padding-left: 0 !important;
    }
    #tableInventarisDesa_wrapper > .row:last-child > div:last-child {
        flex: 0 0 auto !important;
        width: auto !important;
        max-width: none !important;
        padding-right: 0 !important;
    }

    .btn-mini {
        width: 28px !important;
        height: 28px !important;
        min-width: 28px !important;
        padding: 0 !important;
        line-height: 20px !important;
        font-size: 10px !important;
    }

    .btn-mini i {
        font-size: 11px !important;
    }

    /* tambahan  */
    /* Badge kategori PSU */
    .badge-psu {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 8px;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    /* Badge Jalan */
    .badge-jalan {
        background-color: #D97706;
        color: #FFFFFF;
    }

    /* Badge Drainase */
    .badge-drainase {
        background-color: #0891B2;
        color: #FFFFFF;
    }

    /* Ukuran Icon */
    .badge-psu i {
        font-size: 15px;
    }

    /* --- SUMMARY CARDS (baru) — sama dengan halaman Wilayah, hanya bagian ini yang diubah --- */
    .psu-statx{position:relative;overflow:hidden;transition:transform .15s ease, box-shadow .15s ease;}
    .psu-statx:hover{transform:translateY(-2px);box-shadow:0 10px 24px -12px rgba(36,26,18,.35)!important;}
    .psu-statx::before{content:"";position:absolute;left:0;right:0;top:0;height:4px;background:#ea580c;}
    .psu-statx.amber::before{background:#f59e0b;}
    .psu-statx.teal::before{background:#0e7490;}
    .psu-statx.green::before{background:#16a34a;}
    .psu-statx .psu-num{font-family:Georgia,'Times New Roman',serif;font-size:32px;font-weight:700;line-height:1;color:#241a12;}
    .psu-statx .psu-num small{font-size:14px;font-weight:700;color:#6b7268;font-family:system-ui,sans-serif;}
    .psu-statx .psu-bar{height:8px;background:#f1efe4;border-radius:999px;overflow:hidden;margin-top:10px;}
    .psu-statx .psu-bar i{display:block;height:100%;background:#ea580c;border-radius:999px;}
    .psu-statx .psu-foot{font-size:11.5px;color:#6b7268;margin-top:6px;line-height:1.5;}
    .psu-statx .psu-foot b{color:#ea580c;}
    .psu-statx .psu-compose{display:flex;height:8px;border-radius:999px;overflow:hidden;margin-top:8px;background:#f1efe4;}
    .psu-statx .psu-compose i{display:block;height:100%;}
    </style>

    <div class="main-panel">
        <div class="content">
            <div class="container-fluid">
                <!-- BREADCRUMB & HEADER -->
                <div class="page-header mb-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <div class="d-flex align-items-center mb-1">
                                <!-- <a href="<?= base_url('psu/wilayah') ?>" class="btn btn-sm btn-outline-secondary btn-round mr-2">
                                    <i class="la la-arrow-left"></i> Kembali
                                </a> -->
                                <h4 class="page-title mb-0 font-weight-bold text-dark">
                                    <i class="la la-home text-success mr-1"></i> Inventarisasi PSU Desa <?= htmlspecialchars($desa->nama_desa) ?>
                                </h4>
                            </div>
                            <p class="text-muted mb-0 small ml-1">
                                Kecamatan <strong><?= htmlspecialchars($desa->nama_kecamatan) ?></strong> &bull; 
                                Luas Delineasi: <strong><?= number_format($desa->luas_m2, 0, ',', '.') ?> m² (<?= number_format($desa->luas_m2 / 10000, 2) ?> Ha)</strong>
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-primary btn-round btn-sm" id="btnToggleMapDesa">
                                <i class="la la-map mr-1"></i> <span id="toggleMapText">Lihat Peta Desa</span>
                            </button>
                            <a href="<?= base_url('psu/peta') ?>?id_kec=<?= $desa->id_kec ?>&id_desa=<?= $desa->id_desa ?>" class="btn btn-primary btn-round btn-sm text-white shadow-sm font-weight-bold ml-1">
                                <i class="la la-globe mr-1"></i> Buka WebGIS
                            </a>
                        </div>
                    </div>
                </div>

                <?php
                // Hitungan untuk footer card stats saja (data asli, tidak mengubah data lain).
                $_psu_tot_sarana = max(1, (int)$desa_summary['total_sarana']);
                $_psu_baik_pct = round((int)$desa_summary['kondisi_baik'] / $_psu_tot_sarana * 100);
                $_psu_val_pct = round((int)$desa_summary['total_tervalidasi'] / $_psu_tot_sarana * 100);
                $_psu_j_tot = max(1, (int)$desa_summary['jalan_aset_pemda'] + (int)$desa_summary['jalan_aset_lainnya'] + (int)$desa_summary['jalan_perencanaan']);
                $_psu_j_pemda = round((int)$desa_summary['jalan_aset_pemda'] / $_psu_j_tot * 100);
                $_psu_j_lain = round((int)$desa_summary['jalan_aset_lainnya'] / $_psu_j_tot * 100);
                $_psu_j_renc = max(0, 100 - $_psu_j_pemda - $_psu_j_lain);
                $_psu_d_tot = max(1, (int)$desa_summary['drainase_aset_pemda'] + (int)$desa_summary['drainase_aset_lainnya'] + (int)$desa_summary['drainase_perencanaan']);
                $_psu_d_pemda = round((int)$desa_summary['drainase_aset_pemda'] / $_psu_d_tot * 100);
                $_psu_d_lain = round((int)$desa_summary['drainase_aset_lainnya'] / $_psu_d_tot * 100);
                $_psu_d_renc = max(0, 100 - $_psu_d_pemda - $_psu_d_lain);
                ?>
                <!-- SUMMARY CARDS -->
                <div class="row">
                    <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                        <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 flex-shrink-0 bubble-shadow-small" style="width: 48px; height: 48px; min-width: 48px; background: #ea580c;">
                                        <i class="la la-cubes" style="font-size: 24px;"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                        <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;" title="TOTAL FASILITAS">TOTAL FASILITAS</p>
                                        <div class="psu-num"><?= count($sarana_list) ?> <small>Sarana</small></div>
                                    </div>
                                </div>
                                <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Ruas Jalan :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['total_jalan'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Drainase :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['total_drainase'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Kondisi Baik :</span>
                                        <span class="font-weight-bold text-success"><?= $desa_summary['kondisi_baik'] ?></span>
                                    </div>
                                </div>
                                <div class="psu-bar"><i style="width: <?= $_psu_baik_pct ?>%;"></i></div>
                                <div class="psu-foot"><b><?= $_psu_baik_pct ?>%</b> kondisi baik dari <?= $desa_summary['total_sarana'] ?> sarana</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                        <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx amber">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 flex-shrink-0 bubble-shadow-small" style="width: 48px; height: 48px; min-width: 48px; background: #d97706;">
                                        <i class="la la-road" style="font-size: 24px;"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                        <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;" title="Sarana Jalan">Sarana Jalan</p>
                                        <div class="psu-num"><?= $desa_summary['total_jalan'] ?> <small>Sarana</small></div>
                                    </div>
                                </div>
                                <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Aset Pemda  :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['jalan_aset_pemda'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Aset Lainnya :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['jalan_aset_lainnya'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Perencanaan :</span>
                                        <span class="font-weight-bold text-success"><?= $desa_summary['jalan_perencanaan'] ?></span>
                                    </div>
                                </div>
                                <div class="psu-compose"><i style="width: <?= $_psu_j_pemda ?>%; background: #ea580c;"></i><i style="width: <?= $_psu_j_lain ?>%; background: #f59e0b;"></i><i style="width: <?= $_psu_j_renc ?>%; background: #d8d2bd;"></i></div>
                                <div class="psu-foot">Panjang total <b><?= number_format($desa_summary['panjang_jalan'] / 1000, 2) ?> km</b></div>
                            </div>
                        </div>
                    </div>

                    <!-- Sarana Drainase -->
                    <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                        <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx teal">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                                <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-2 flex-shrink-0 bubble-shadow-small" style="width: 44px; height: 44px; min-width: 44px; background: #0e7490;">
                                        <i class="la la-tint" style="font-size: 22px;"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                        <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;" title="Sarana Drainase">Sarana Drainase</p>
                                        <div class="psu-num"><?= $desa_summary['total_drainase'] ?> <small>Sarana</small></div>
                                    </div>
                                </div>
                                <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Aset Pemda  :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['drainase_aset_pemda'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Aset Lainnya :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['drainase_aset_lainnya'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Perencanaan :</span>
                                        <span class="font-weight-bold text-success"><?= $desa_summary['drainase_perencanaan'] ?></span>
                                    </div>
                                </div>
                            <div class="psu-compose"><i style="width: <?= $_psu_d_pemda ?>%; background: #0e7490;"></i><i style="width: <?= $_psu_d_lain ?>%; background: #38bdf8;"></i><i style="width: <?= $_psu_d_renc ?>%; background: #d8d2bd;"></i></div>
                                <div class="psu-foot">Panjang total <b><?= number_format($desa_summary['panjang_drainase'] / 1000, 2) ?> km</b></div>
                            </div>
                        </div>
                    </div>




                    <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                        <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx green">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 flex-shrink-0 bubble-shadow-small" style="width: 48px; height: 48px; min-width: 48px; background: #16a34a;">
                                        <i class="la la-check-circle" style="font-size: 24px;"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                        <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;" title="STATUS VALIDASI">STATUS VALIDASI</p>
                                        <div class="psu-num"><?= $desa_summary['total_tervalidasi'] ?> <small>Valid</small></div>
                                    </div>
                                </div>
                                <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Tervalidasi :</span>
                                        <span class="font-weight-bold text-success"><?= $desa_summary['total_tervalidasi'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Menunggu :</span>
                                        <span class="font-weight-bold text-warning"><?= $desa_summary['total_pending'] ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Total Data :</span>
                                        <span class="font-weight-bold text-dark"><?= $desa_summary['total_sarana'] ?></span>
                                    </div>
                                </div>
                                <div class="psu-bar"><i style="width: <?= $_psu_val_pct ?>%; background: #16a34a;"></i></div>
                                <div class="psu-foot"><b><?= $_psu_val_pct ?>%</b> tervalidasi &middot; <?= $desa_summary['total_pending'] ?> menunggu</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLLAPSIBLE PETA WILAYAH DESA & SARANA -->
                <div class="row mb-3" id="wrapperMapDesa" style="display:none;">
                    <div class="col-md-12">
                        <div class="card card-round border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <h6 class="card-title mb-0 font-weight-bold text-dark">
                                    <i class="la la-map-marked text-success mr-1"></i> Visualisasi Spasial Wilayah & Sarana Desa <?= htmlspecialchars($desa->nama_desa) ?>
                                </h6>
                                <!-- FILTER TOGGLE LAYER (BATAS DESA, JALAN, DRAINASE) -->
                                <div class="d-flex align-items-center flex-wrap" style="gap: 5px;">
                                    <span class="small font-weight-bold text-muted mr-1"><i class="la la-filter"></i> Filter Peta:</span>
                                    <button type="button" class="btn btn-xs btn-success btn-round px-2 py-1 font-weight-bold btn-toggle-layer-desa active shadow-sm" data-target="batas" id="btnFilterBatasDesa" title="Tampilkan / Sembunyikan Batas Desa">
                                        <i class="la la-check-circle mr-1"></i> Batas Desa
                                    </button>
                                    <button type="button" class="btn btn-xs btn-warning btn-round text-white px-2 py-1 font-weight-bold btn-toggle-layer-desa active shadow-sm" data-target="jalan" id="btnFilterJalanDesa" title="Tampilkan / Sembunyikan Jalan Lingkungan">
                                        <i class="la la-check-circle mr-1"></i> Jalan (<?= $desa_summary['total_jalan'] ?>)
                                    </button>
                                    <button type="button" class="btn btn-xs btn-info btn-round px-2 py-1 font-weight-bold btn-toggle-layer-desa active shadow-sm" data-target="drainase" id="btnFilterDrainaseDesa" title="Tampilkan / Sembunyikan Saluran Drainase">
                                        <i class="la la-check-circle mr-1"></i> Drainase (<?= $desa_summary['total_drainase'] ?>)
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-round px-2 py-1 font-weight-bold ml-1" id="btnFilterAllDesa" title="Tampilkan Semua Layer">
                                        Semua
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-0 position-relative">
                                <div id="mapDesaContainer" style="height: 420px; width: 100%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABEL INVENTARISASI SEMUA JENIS PSU PER DESA -->
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="card card-round border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3 flex-wrap gap-2">
                                <div>
                                    <h5 class="card-title mb-0 font-weight-bold text-dark">
                                        <i class="la la-list-alt text-primary mr-1"></i> Daftar Inventarisasi Semua Jenis PSU Desa <?= htmlspecialchars($desa->nama_desa) ?>
                                    </h5>
                                    <small class="text-muted">Memuat sarana Jalan Permukiman dan Saluran Drainase di wilayah ini</small>
                                </div>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                    <div class="d-flex align-items-center">
                                        <label class="small text-muted font-weight-bold mb-0 mr-2">Filter Jenis:</label>
                                        <select id="selectFilterJenis" class="form-control form-control-sm" style="width: 155px;">
                                            <option value="">Semua Jenis</option>
                                            <option value="JALAN">Hanya Jalan</option>
                                            <option value="DRAINASE">Hanya Drainase</option>
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <label class="small text-muted font-weight-bold mb-0 mr-2">Status Aset:</label>
                                        <select id="selectFilterStatusAsset" class="form-control form-control-sm" style="width: 155px;">
                                            <option value="">Semua Status</option>
                                            <option value="Aset Pemda">Aset Pemda</option>
                                            <option value="Aset Lainnya">Aset Lainnya</option>
                                            <option value="Rencana">Rencana</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-3">
                                <table id="tableInventarisDesa" class="table table-hover table-striped table-bordered w-100">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th width="3%" class="text-center">No</th>
                                                <th width="9%" class="text-center">Jenis PSU</th>
                                                <th width="15%">Alamat</th>
                                                <th width="10%">Dimensi Fisik</th>
                                                <th width="14%">Koordinat</th>
                                                <th width="11%">Kondisi Eksisting</th>
                                                <th width="8%" class="text-center">Kondisi</th>
                                                <th width="12%">Sumber Dana</th>
                                                <th width="9%" class="text-center">Status</th>
                                                <th width="4%" class="text-center">Foto</th>
                                                <th width="5%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($sarana_list as $s): 
                                                $isJalan = ($s->jenis_sarana == 'JALAN');
                                                $kondisiClass = 'badge-success';
                                                if (stripos($s->kondisi, 'sedang') !== false) $kondisiClass = 'badge-warning';
                                                elseif (stripos($s->kondisi, 'berat') !== false) $kondisiClass = 'badge-danger';
                                                elseif (stripos($s->kondisi, 'ringan') !== false) $kondisiClass = 'badge-info';
                                                elseif (stripos($s->kondisi, 'sedimen') !== false) $kondisiClass = 'badge-warning text-dark';
                                                elseif (stripos($s->kondisi, 'belum') !== false) $kondisiClass = 'badge-secondary';
                                                $canEdit = false;
                                                $canDelete = false;
                                                $saranaMenu = $s->jenis_sarana === 'JALAN' ? 45 : 46;
                                                $canUpdateMenu = cekAkses($saranaMenu, 'is_update');
                                                $canEdit = $canUpdateMenu && ((int)$s->validasi === 0 || !empty($is_admin));
                                                $canDelete = $canEdit;
                                                $canValidate = $canUpdateMenu && (!empty($is_admin) || !empty($is_verifikator));

                                                $fotos = [];
                                                if (!empty($s->foto)) {
                                                    $decoded = json_decode($s->foto, true);
                                                    if (is_array($decoded)) $fotos = $decoded;
                                                    elseif (is_string($s->foto)) $fotos = [$s->foto];
                                                }

                                                $konstruksiText = $isJalan 
                                                    ? ($s->kondisi_eksisting ?: ($s->jenis_jalan ?: '-'))
                                                    : ($s->kondisi_eksisting ?: '-');

                                                $coordAwalText = '-';
                                                $coordAkhirText = '-';
                                                if (!empty($s->koordinat_polyline)) {
                                                    $cList = json_decode($s->koordinat_polyline, true);
                                                    if (is_array($cList) && count($cList) > 0) {
                                                        $isMulti = (is_array($cList[0]) && count($cList[0]) > 0 && is_array($cList[0][0]));
                                                        $ptAwal = $isMulti ? $cList[0][0] : $cList[0];
                                                        $lastSeg = $isMulti ? end($cList) : $cList;
                                                        $ptAkhir = is_array($lastSeg) ? end($lastSeg) : null;
                                                        if (isset($ptAwal[0]) && isset($ptAwal[1])) {
                                                            $coordAwalText = number_format((float)$ptAwal[1], 3, '.', '') . ', ' . number_format((float)$ptAwal[0], 3, '.', '');
                                                        }
                                                        if (isset($ptAkhir[0]) && isset($ptAkhir[1])) {
                                                            $coordAkhirText = number_format((float)$ptAkhir[1], 3, '.', '') . ', ' . number_format((float)$ptAkhir[0], 3, '.', '');
                                                        }
                                                    }
                                                }
                                            ?>
                                                <tr data-jenis="<?= $s->jenis_sarana ?>" data-id="<?= $s->id ?>" style="cursor: pointer;">
                                                    <td class="text-center align-middle"><?= $no++ ?></td>
                                                <td class="text-center align-middle">
                                                        <?php if ($isJalan): ?>
                                                            <span class="badge-psu badge-jalan">
                                                                <i class="la la-road"></i>
                                                                Jalan
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge-psu badge-drainase">
                                                                <i class="la la-tint"></i>
                                                                Drainase
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>   
                                                    <td class="align-middle">
                                                        <div class="font-weight-bold text-dark"><?= htmlspecialchars($s->nama_sarana) ?></div>
                                                        <small class="text-muted">
                                                            <?= (!empty($s->rt) || !empty($s->rw)) ? 'RT ' . ($s->rt ?: '-') . ' / RW ' . ($s->rw ?: '-') : (!empty($s->nama_perumahan) ? 'Perumahan ' . htmlspecialchars($s->nama_perumahan) : 'RT/RW -') ?>
                                                        </small>
                                                    </td>
                                                    <td class="align-middle">
                                                        <div><strong>P:</strong> <?= number_format($s->panjang_meter, 1) ?> m</div>
                                                        <?php if ($isJalan): ?>

                                                                <div><strong>L:</strong> <?= $s->lebar_meter > 0 ? number_format($s->lebar_meter, 1) . ' m' : '-' ?> </div> 
                                                                <div><strong>Luas:</strong> <?= $s->luas_m2 > 0 ? number_format($s->luas_m2, 1) . ' m²' : '-' ?></div>

                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <?php if ($coordAwalText !== '-' || $coordAkhirText !== '-'): ?>
                                                            <div class="small" style="font-size: 11px; line-height: 1.4;">
                                                                <div><span class="badge badge-light border text-primary px-1 font-weight-bold" style="font-size: 9.5px;">Awal:</span> <span class="font-weight-bold text-dark"><?= $coordAwalText ?></span></div>
                                                                <div class="mt-1"><span class="badge badge-light border text-danger px-1 font-weight-bold" style="font-size: 9.5px;">Akhir:</span> <span class="font-weight-bold text-dark"><?= $coordAkhirText ?></span></div>
                                                            </div>
                                                        <?php else: ?>
                                                            <span class="text-muted small">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <div class="font-weight-bold text-dark"><?= htmlspecialchars($konstruksiText) ?></div>
                                                        <?php if ($isJalan && !empty($s->jenis_jalan) && $s->jenis_jalan != $s->kondisi_eksisting): ?>
                                                            <small class="text-muted d-block"><?= htmlspecialchars($s->jenis_jalan) ?></small>
                                                        <?php elseif (!$isJalan && (!empty($s->jenis_saluran) || !empty($s->tipe_saluran))): ?>
                                                            <?php
                                                                $jnsS = trim($s->jenis_saluran ?? '');
                                                                $tipS = trim($s->tipe_saluran ?? '');
                                                                $displaySaluran = ($jnsS && $tipS && strcasecmp($jnsS, $tipS) !== 0) ? ($jnsS . ' (' . $tipS . ')') : ($jnsS ?: $tipS);
                                                            ?>
                                                            <small class="text-muted d-block"><?= htmlspecialchars($displaySaluran) ?></small>
                                                        <?php endif; ?>
                                                        <?php if ($isJalan && !empty($s->ketebalan)): ?>
                                                            <small class="text-info d-block"><i class="la la-arrows-v"></i> Tebal: <?= htmlspecialchars($s->ketebalan) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <span class="badge <?= $kondisiClass ?> px-2 py-1"><?= $s->kondisi ?: 'Baik' ?></span>
                                                        <!-- <div class="mt-1">
                                                            <?php if ($s->validasi == 1): ?>
                                                                <span class="badge badge-primary px-1" style="font-size:10px;"><i class="la la-check"></i> Valid</span>
                                                            <?php else: ?>
                                                                <span class="badge badge-light border text-muted px-1" style="font-size:10px;">Pending</span>
                                                            <?php endif; ?>
                                                        </div> -->
                                                    </td>
                                                    <td class="align-middle">
                                                        <div><?= htmlspecialchars($s->sumber_dana ?: '-') ?></div>
                                                        <small class="text-muted">
                                                            <?= $s->tahun_bangun ? 'Th. ' . $s->tahun_bangun : '' ?>
                                                            <?= !empty($s->jumlah_dana) && (float)$s->jumlah_dana > 0 ? ' (Rp ' . number_format((float)$s->jumlah_dana, 0, ',', '.') . ')' : '' ?>
                                                        </small>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <?php
                                                            $stAsset = !empty($s->status_asset) ? $s->status_asset : Psu::determineStatusAsset($s->sumber_dana);
                                                            $stClass = 'badge-secondary';
                                                            $stIcon  = 'la-clock-o';
                                                            if ($stAsset === 'Aset Pemda') {
                                                                $stClass = 'badge-primary';
                                                                $stIcon  = 'la-university';
                                                            } elseif ($stAsset === 'Perencanaan') {
                                                                $stClass = 'badge-warning text-dark border border-warning';
                                                                $stIcon  = 'la-calendar-check-o';
                                                            } elseif ($stAsset === 'Aset Lainnya') {
                                                                $stClass = 'badge-secondary';
                                                                $stIcon  = 'la-building';
                                                            }
                                                        ?>
                                                        <span class="badge <?= $stClass ?> px-2 py-1 font-weight-bold" style="font-size: 11px;">
                                                            <i class="la <?= $stIcon ?> mr-1"></i><?= htmlspecialchars($stAsset) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <?php if (!empty($fotos)): ?>
                                                            <button type="button" class="btn btn-sm btn-outline-primary btn-round btn-view-photo p-1"
                                                                    data-fotos='<?= json_encode(array_map(function($f){ return base_url("apinew/images/" . ltrim($f, "/")); }, $fotos)) ?>'
                                                                    title="<?= count($fotos) ?> Foto">
                                                                <i class="la la-image fa-lg"></i>
                                                                <small>(<?= count($fotos) ?>)</small>
                                                            </button>
                                                        <?php else: ?>
                                                            <span class="text-muted" style="font-size:11px;">-</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <div class="btn-group" role="group">
                                                            <?php if ($canValidate): ?>
                                                            <button type="button" class="btn btn-sm <?= $s->validasi == 1 ? 'btn-success' : 'btn-outline-secondary' ?> btn-round btn-toggle-validasi"
                                                                    data-id="<?= $s->id ?>" data-val="<?= $s->validasi ?>"
                                                                    title="<?= $s->validasi == 1 ? 'Batalkan Validasi' : 'Validasi Sarana' ?>">
                                                                <i class="la la-check"></i>
                                                            </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    <!-- MODAL DETAIL & PETA SARANA -->
    <div class="modal fade" id="modalDetailSarana" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-light text-white py-2">
                    <h5 class="modal-title font-weight-bold" id="modalSaranaTitle">
                        <i class="la la-map-marker mr-1"></i> Detail Sarana PSU
                    </h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div id="saranaMapContainer" style="height: 310px; width: 100%;"></div>

                    <!-- TABS: KONDISI TERKINI & RIWAYAT PENANGANAN -->
                    <ul class="nav nav-tabs nav-line nav-color-primary px-4 pt-2 border-bottom bg-white" id="tabDetailSarana" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="tab-kondisi-link" data-toggle="tab" href="#tab-kondisi-content" role="tab">
                                <i class="la la-info-circle mr-1"></i> Kondisi Terkini
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="tab-riwayat-link" data-toggle="tab" href="#tab-riwayat-content" role="tab">
                                <i class="la la-history mr-1"></i> Riwayat & Penanganan 
                                <span class="badge badge-primary ml-1" id="badgeCountRiwayat">0</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- TAB 1: KONDISI TERKINI -->
                        <div class="tab-pane fade show active p-3" id="tab-kondisi-content" role="tabpanel">
                            <div id="saranaDetailContent">
                                <!-- Populated by JS -->
                            </div>
                        </div>

                        <!-- TAB 2: RIWAYAT PENANGANAN / TIMELINE -->
                        <div class="tab-pane fade p-3" id="tab-riwayat-content" role="tabpanel">
                            <div id="alertRiwayatBelumValid" class="alert alert-warning py-2 px-3 mb-3 small d-flex align-items-center" style="display:none;">
                                <i class="la la-exclamation-triangle mr-2 fa-lg"></i>
                                <span><strong>Status Aset Belum Tervalidasi:</strong> Tombol Catat Perbaikan baru dapat digunakan setelah sarana ini tervalidasi oleh Verifikator / Admin.</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded border">
                                <div>
                                    <h6 class="font-weight-bold mb-0 text-dark">
                                        <i class="la la-clock-o mr-1 text-primary"></i> Rekam Jejak Penanganan & Histori
                                    </h6>
                                    <small class="text-muted">Histori pembangunan awal, perbaikan, rehabilitasi, dan peningkatan sarana.</small>
                                </div>
                                <button type="button" class="btn btn-primary btn-round btn-sm text-white font-weight-bold" id="btnTambahRiwayatFromDetail">
                                    <i class="la la-plus-circle mr-1"></i> + Catat Perbaikan / Peningkatan
                                </button>
                            </div>
                            <div id="saranaRiwayatTimeline">
                                <!-- Populated by JS -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Tutup</button>
                    <div>

                        <button type="button" class="btn btn-outline-primary btn-round btn-sm mr-1 font-weight-bold" id="btnBukaRiwayatModal">
                            <i class="la la-plus-circle mr-1"></i> Catat Perbaikan
                        </button>
                        <button type="button" class="btn btn-danger btn-round btn-sm text-white" id="btnEditFromDetailSarana">
                            <i class="la la-edit mr-1"></i> 
                        </button>
                        <?php if ($canDelete): ?>
                        <button type="button" class="btn btn-outline-danger btn-round btn-sm mr-1 btn-hapus-sarana" id="btnHapusFromDetailSarana" data-id="" data-nama="">
                            <i class="la la-trash mr-1"></i> 
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CATAT PERBAIKAN / RIWAYAT PENANGANAN -->
    <div class="modal fade" id="modalTambahRiwayat" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white py-2">
                    <h5 class="modal-title font-weight-bold" id="modalTambahRiwayatTitle">
                        <i class="la la-history mr-1"></i> Catat Perbaikan / Peningkatan Sarana
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formTambahRiwayat" enctype="multipart/form-data">
                    <input type="hidden" name="sarana_id" id="riwayat_sarana_id" value="">
                    <input type="hidden" name="riwayat_id" id="riwayat_id" value="">

                    <div class="modal-body p-3" style="max-height: 75vh; overflow-y: auto;">
                        <!-- BANNER INFO RUAS SARANA -->
                        <div class="alert alert-info py-2 px-3 mb-3 border-0 rounded" id="bannerRuasJalanRiwayat" style="font-size: 13px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong id="riwayatInfoNamaRuas">-</strong> 
                                    <span class="badge badge-light ml-1" id="riwayatInfoDesa">-</span>
                                </div>
                                <div id="riwayatInfoKondisiSaatIni" class="text-right font-weight-bold">
                                    <!-- Info kondisi saat ini -->
                                </div>
                            </div>
                        </div>

                        <!-- PILIHAN TAHAPAN PENANGANAN (PERENCANAAN vs REALISASI) -->
                        <div class="card border border-warning shadow-none mb-3 bg-white">
                            <div class="card-body p-2">
                                <label class="font-weight-bold small text-dark d-block mb-1">
                                    <i class="la la-tasks mr-1 text-primary"></i> Tahapan Penanganan <span class="text-danger">*</span>:
                                </label>
                                <div class="row">
                                    <div class="col-sm-6 mb-1 mb-sm-0">
                                        <div class="custom-control custom-radio p-2 rounded border bg-light h-100" style="cursor: pointer;">
                                            <input type="radio" id="tahap_perencanaan" name="tahap_penanganan" value="perencanaan" class="custom-control-input" checked>
                                            <label class="custom-control-label font-weight-bold text-dark" for="tahap_perencanaan" style="cursor: pointer;">
                                                <span class="badge badge-warning text-dark mr-1"><i class="la la-calendar-check-o"></i> 1. Tahap Perencanaan</span>
                                                <small class="d-block text-muted font-weight-normal mt-1" style="font-size: 11px; line-height: 1.4;">
                                                    Pekerjaan fisik <strong>belum dikerjakan</strong>. Mengubah status aset menjadi <strong>PERENCANAAN</strong> tanpa mengubah data fisik eksisting di lapangan.
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="custom-control custom-radio p-2 rounded border bg-light h-100" style="cursor: pointer;">
                                            <input type="radio" id="tahap_realisasi" name="tahap_penanganan" value="realisasi" class="custom-control-input">
                                            <label class="custom-control-label font-weight-bold text-dark" for="tahap_realisasi" style="cursor: pointer;">
                                                <span class="badge badge-success text-white mr-1"><i class="la la-check-circle"></i> 2. Tahap Realisasi (Selesai)</span>
                                                <small class="d-block text-muted font-weight-normal mt-1" style="font-size: 11px; line-height: 1.4;">
                                                    Pekerjaan fisik <strong>telah selesai</strong>. Mengubah kondisi fisik di peta resmi menjadi konstruksi baru (misal: <strong>Aspal Baik</strong>) & status <strong>Aset Pemda</strong>.
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BANNER NOTIFIKASI REALISASI OTOMATIS DARI PERENCANAAN -->
                        <div class="alert alert-success border border-success py-2 px-3 mb-2 rounded shadow-none" id="alertRealisasiOtomatis" style="display: none; font-size: 11.5px; line-height: 1.45; background-color: #ecfdf5;">
                            <i class="la la-magic text-success font-weight-bold mr-1" style="font-size: 15px;"></i>
                            <strong>Form Otomatis Dimuat dari Usulan Perencanaan:</strong> Target volume penanganan, rencana konstruksi, pagu anggaran, dan identitas paket telah otomatis terisi. Anda dapat langsung menyimpan atau memperbarui data fisik aktual.
                        </div>

                        <!-- BARIS 1: KEGIATAN & TAHUN -->
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small">Kegiatan <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm font-weight-bold" name="kegiatan" id="riwayat_kegiatan" required>
                                        <option value="Urusan penyelenggaraan PSU perumahan." selected>Urusan penyelenggaraan PSU perumahan.</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="labelTahunRiwayat">Target Tahun Anggaran (TA) <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm position-relative">
                                        <input type="text" class="form-control form-control-sm input-yearpicker bg-white" name="tahun" id="riwayat_tahun" placeholder="Pilih tahun..." maxlength="4" autocomplete="off" style="cursor: pointer;" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-light text-primary btn-trigger-yearpicker" style="cursor: pointer;" title="Buka Kalender Tahun"><i class="la la-calendar font-weight-bold" style="font-size: 15px;"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BARIS: NAMA USULAN & KODE PAKET/DPA (BERLAKU UNTUK SEMUA PAKET) -->
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small text-dark" id="labelNamaPaketRiwayat">Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm font-weight-bold" name="nama_paket" id="riwayat_nama_paket" placeholder="Contoh: Peningkatan Jalan Permukiman RW 02" required>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small text-dark" id="labelKodePaketRiwayat">Kode Usulan / No. DPA</label>
                                    <input type="text" class="form-control form-control-sm" name="kode_paket" id="riwayat_kode_paket" placeholder="Otomatis dibuat (cth: RENC-2027-001)">
                                </div>
                            </div>
                        </div>

                        <!-- BARIS VOLUME TARGET PENANGANAN (PANJANG & LEBAR) -->
                        <div class="card border mb-2 p-2 rounded" style="background-color: #f8fafc; border-color: #cbd5e1 !important;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group p-0 mb-1">
                                        <label class="font-weight-bold small text-dark d-flex justify-content-between mb-1">
                                            <span><i class="la la-arrows-h text-primary"></i> Panjang <span class="text-danger">*</span></span>
                                            <small class="text-muted" id="labelPanjangAsetAsli">Total Ruas: - m</small>
                                        </label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.1" class="form-control form-control-sm font-weight-bold text-primary" name="panjang_penanganan" id="riwayat_panjang_penanganan" placeholder="0" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white text-muted">meter</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group p-0 mb-1">
                                        <label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center mb-1">
                                            <span><i class="la la-arrows-v text-primary mr-1"></i> Lebar</span>
                                            <small class="text-muted" id="labelLebarAsetAsli">Lebar Asli: - m</small>
                                        </label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.1" class="form-control form-control-sm font-weight-bold text-info" name="lebar_penanganan" id="riwayat_lebar_penanganan" placeholder="0">
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white text-muted">meter</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="riwayat_partial_notice" class="mt-2 py-1 px-2 rounded" style="font-size: 11px; display: none;">
                            </div>
                        </div>

                        <!-- KOTAK PENGATURAN PECAH RUAS OTOMATIS SAAT REALISASI PARSIAL -->
                        <div id="containerSplitRuasParsial" class="card border rounded mb-3 bg-white shadow-sm" style="display: none; border-color: #f59e0b !important;">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #fed7aa;">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="check_is_split_parsial" name="is_split_parsial" value="1" checked>
                                    <label class="custom-control-label font-weight-bold text-dark" for="check_is_split_parsial" style="cursor: pointer;">
                                        <i class="la la-scissors text-warning mr-1 font-weight-bold" style="font-size: 15px;"></i> Pecah Ruas Otomatis di Peta (Auto-Split Polyline)
                                    </label>
                                </div>
                                <span class="badge badge-warning text-dark font-weight-bold"><i class="la la-magic mr-1"></i> Rekomendasi GIS</span>
                            </div>
                            <div class="card-body p-3" id="bodySplitParsial">
                                <p class="text-muted small mb-2" style="font-size: 11.5px; line-height: 1.45;">
                                    Realisasi penanganan bersifat <strong>parsial</strong> (<span id="textSplitTarget" class="text-primary font-weight-bold">0 m</span> dari total ruas <span id="textSplitTotal" class="text-dark font-weight-bold">0 m</span>). Agar visual peta 100% sesuai fakta lapangan, sistem akan memecah ruas ini menjadi:
                                    <br>
                                    • <strong class="text-success">Segmen 1</strong> (<span class="text-split-target">0 m</span>): Konstruksi Baru (<span id="textSplitKonstruksiBaru">Aspal Baik</span>) & Status Aset Pemda.
                                    <br>
                                    • <strong class="text-warning">Segmen 2</strong> (<span id="textSplitSisa">0 m</span>): Tetap Kondisi Lama (<span id="textSplitKonstruksiLama">Paving Eksisting</span>) siap diusulkan lagi.
                                </p>

                                <!-- PILIHAN SEGMEN (JIKA RUAS MEMILIKI LEBIH DARI 1 SEGMEN) -->
                                <div id="wrapperPilihSegmenSplit" class="p-2 mb-2 rounded bg-light border border-warning shadow-sm" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="font-weight-bold small text-dark mb-0">
                                            <i class="la la-object-group text-warning mr-1 font-weight-bold"></i> Ruas memiliki <span id="badgeJumlahSegmen" class="badge badge-warning text-dark font-weight-bold">2 Segmen</span>. Pilih segmen yang direalisasikan:
                                        </label>
                                        <small class="text-muted" style="font-size: 11px;">Klik tombol atau garis segmen di peta</small>
                                    </div>
                                    <div id="btnGroupPilihSegmen" class="d-flex flex-wrap" style="gap: 6px;"></div>
                                    <input type="hidden" name="split_segment_index" id="split_segment_index" value="0">
                                </div>

                                <label class="font-weight-bold small text-dark mb-1 d-block">
                                    <i class="la la-compass text-primary mr-1"></i> Tentukan Titik Awal Pengerjaan Fisik di Lapangan:
                                </label>

                                <div class="row mb-2">
                                    <div class="col-sm-4 mb-1">
                                        <div class="custom-control custom-radio p-2 rounded border bg-light h-100 option-split-arah" style="cursor: pointer;">
                                            <input type="radio" id="split_arah_pangkal" name="split_arah" value="pangkal" class="custom-control-input radio-split-arah-main" checked>
                                            <label class="custom-control-label font-weight-bold text-dark small" for="split_arah_pangkal" style="cursor: pointer;">
                                                <span class="badge badge-success text-white mr-1"><i class="la la-map-marker"></i> [A] Pangkal</span>
                                                <small class="d-block text-muted font-weight-normal mt-1" style="font-size: 11px;">
                                                    Mulai <strong>STA 0</strong> maju <span class="text-primary font-weight-bold text-split-target">0 m</span>.
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <div class="custom-control custom-radio p-2 rounded border bg-light h-100 option-split-arah" style="cursor: pointer;">
                                            <input type="radio" id="split_arah_tengah" name="split_arah" value="tengah" class="custom-control-input radio-split-arah-main">
                                            <label class="custom-control-label font-weight-bold text-dark small" for="split_arah_tengah" style="cursor: pointer;">
                                                <span class="badge badge-primary text-white mr-1"><i class="la la-arrows-h"></i> [C] Tengah</span>
                                                <small class="d-block text-muted font-weight-normal mt-1" style="font-size: 11px;">
                                                    Mulai <strong>tengah ruas</strong> (pecah 3 segmen).
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-1">
                                        <div class="custom-control custom-radio p-2 rounded border bg-light h-100 option-split-arah" style="cursor: pointer;">
                                            <input type="radio" id="split_arah_ujung" name="split_arah" value="ujung" class="custom-control-input radio-split-arah-main">
                                            <label class="custom-control-label font-weight-bold text-dark small" for="split_arah_ujung" style="cursor: pointer;">
                                                <span class="badge badge-danger text-white mr-1"><i class="la la-map-marker"></i> [B] Ujung</span>
                                                <small class="d-block text-muted font-weight-normal mt-1" style="font-size: 11px;">
                                                    Mulai <strong>STA Akhir</strong> mundur <span class="text-primary font-weight-bold text-split-target">0 m</span>.
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- INPUT JARAK TITIK MULAI (KHUSUS OPSI TENGAH RUAS) -->
                                <div id="wrapperSplitStartPrimary" class="p-2 mb-2 rounded bg-light border border-primary shadow-sm" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="font-weight-bold text-primary small mb-0" for="split_start">
                                            <i class="la la-sliders mr-1"></i> Titik Mulai Pengerjaan (STA Mulai):
                                        </label>
                                        <span class="badge badge-primary font-weight-bold px-2 py-1" id="badgeSplitRange">STA 0 s/d 0 m</span>
                                    </div>
                                    <div class="mb-1">
                                        <span class="badge badge-info text-white font-weight-normal py-1 px-2" style="font-size: 10.5px;">
                                            <i class="la la-hand-pointer-o mr-1"></i> <strong>Tips:</strong> Klik garis jalan di peta atau geser pin biru di bawah untuk menentukan titik awal secara bebas.
                                        </span>
                                    </div>
                                    <div class="input-group input-group-sm mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white text-muted">Mulai pada meter ke-</span>
                                        </div>
                                        <input type="number" step="0.1" min="0" class="form-control form-control-sm font-weight-bold text-primary" id="split_start" name="split_start" value="0" placeholder="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-white text-muted">dari Pangkal (STA 0)</span>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 11px; line-height: 1.45;" id="textSplitTengahDesc">
                                        • Sisa Pangkal (Segmen 1): <strong>0 s/d <span id="textSpanAwal">0</span> m</strong> (Kondisi Eksisting)<br>
                                        • Fisik Baru (Segmen 2): <strong><span id="textSpanMulai">0</span> s/d <span id="textSpanSelesai">0</span> m</strong> (<span class="text-split-target font-weight-bold text-primary">0 m</span> Baru)<br>
                                        • Sisa Ujung (Segmen 3): <strong><span id="textSpanAkhir">0</span> s/d <span id="textSpanTotal">0</span> m</strong> (Kondisi Eksisting)
                                    </small>
                                </div>

                                <!-- MINI MAP PREVIEW -->
                                <div class="mt-2 position-relative border rounded overflow-hidden shadow-sm" style="height: 180px; width: 100%; border-color: #cbd5e1 !important;">
                                    <div id="miniMapSplitPreview" style="height: 100%; width: 100%;"></div>
                                    <div class="position-absolute py-1 px-2 rounded bg-white border shadow-sm d-flex align-items-center flex-wrap" style="bottom: 8px; left: 8px; z-index: 1000; font-size: 10.5px; gap: 6px;">
                                        <span><span class="badge badge-success">A</span> STA 0</span>
                                        <span><span class="badge badge-primary"><i class="la la-map-pin"></i></span> Mulai</span>
                                        <span><span class="badge badge-danger">B</span> Akhir</span>
                                        <span class="badge badge-dark">■ Fisik Baru (Selesai)</span>
                                        <span class="badge badge-warning text-dark border">■ Sisa Belum Ditangani</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PILIHAN PAKET GABUNGAN / MULTI-ASET (1 DPA) -->
                        <div class="card border border-info shadow-none mb-3 bg-white">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="riwayat_is_multi_aset" name="is_multi_aset" value="1">
                                    <label class="custom-control-label font-weight-bold text-dark" for="riwayat_is_multi_aset" style="cursor: pointer;">
                                        <i class="la la-link text-info mr-1"></i> Paket Gabungan 1 DPA (Multi-Aset)
                                    </label>
                                </div>
                                <span class="badge badge-info" id="badgeMultiAsetInfo"><i class="la la-calendar-check-o mr-1"></i> Usulan Bersama (Tahap Rencana)</span>
                            </div>
                            <div class="card-body p-3 d-none" id="containerMultiAsetForm">
                                <div class="alert alert-info py-2 px-3 mb-2" id="multiAsetTahapNotice" style="font-size: 11.5px; line-height: 1.45;">
                                    <i class="la la-info-circle mr-1"></i>
                                    <strong>Paket Gabungan 1 DPA (Multi-Aset):</strong>
                                    Aset-aset pasangan yang dipilih di bawah ini digabungkan ke dalam usulan paket yang sama dengan <strong>Nama Usulan & Kode Paket</strong> di atas. Nilai anggaran dapat dibiarkan Rp 0 atau diisi estimasi awal.
                                </div>
                                <div class="form-group p-0 mb-0">
                                    <label class="font-weight-bold small text-dark mb-1 d-flex justify-content-between">
                                        <span><i class="la la-cubes mr-1 text-primary"></i> Pilih Aset Pasangan (Dikerjakan Bersama dalam 1 Paket) <span class="text-danger">*</span>:</span>
                                        <small class="text-muted" id="labelCountAsetPasangan">Pilih minimal 1 aset</small>
                                    </label>
                                    <select class="form-control form-control-sm select2-multi-aset" id="riwayat_related_sarana_ids" multiple style="width: 100%;">
                                    </select>
                                    <small class="text-muted d-block mt-1" style="font-size: 11px;">
                                        <i class="la la-lightbulb-o text-warning font-weight-bold"></i> Aset yang dipilih otomatis memiliki riwayat yang sama dan saling terhubung di peta maupun timeline.
                                    </small>
                                </div>

                                <!-- DAFTAR VOLUME TARGET PENANGANAN UNTUK SETIAP ASET PASANGAN (BISA BERBEDA PANJANG) -->
                                <div id="wrapperRelatedSaranaVolumes" class="mt-3 pt-2 border-top" style="display: none;">
                                    <label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="la la-sliders text-info mr-1"></i> Panjang Tiap Aset Pasangan:</span>
                                        <small class="text-muted">Bisa diatur volume parsial / berbeda</small>
                                    </label>
                                    <div id="containerRelatedSaranaVolumes">
                                        <!-- Rendered dynamically by JS -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BARIS 2: KONSTRUKSI, JENIS JALAN, KETEBALAN / TYPE SALURAN -->
                        <div class="row">
                            <div class="col-md-4" id="riwayatColKonstruksi">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="labelRencanaKonstruksi">Rencana Konstruksi <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm font-weight-bold" name="kondisi_eksisting" id="riwayat_kondisi_eksisting" required>
                                        <option value="" selected>-- Pilih --</option>
                                        <option value="Aspal">Aspal</option>
                                        <option value="Beton">Beton</option>
                                        <option value="Paving blok">Paving blok</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" id="riwayatWrapperJenisJalan">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="riwayatLabelJenisJalan">Jenis Aspal</label>
                                    <select class="form-control form-control-sm" name="jenis_jalan" id="riwayat_jenis_jalan">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" id="riwayatWrapperKetebalan">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small">Ketebalan <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control form-control-sm" name="ketebalan" id="riwayat_ketebalan" placeholder="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text bg-white text-muted">centimeter</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6" id="riwayatWrapperTypeSaluran" style="display: none;">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="riwayatLabelTypeSaluran">Type Saluran</label>

                                    <!-- Container Beton Konvensional: S1, S2, S3, S4, Lainnya -->
                                    <div id="riwayatContainerTypeBetonKonvensional" style="display: none;">
                                        <select class="form-control form-control-sm" id="riwayat_tipe_saluran_select">
                                            <option value="">-- Pilih Type Saluran --</option>
                                            <option value="S1">S1</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                            <option value="S4">S4</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                        <input type="text" class="form-control form-control-sm mt-1" id="riwayat_tipe_saluran_konvensional_lainnya" placeholder="Ketik type saluran lainnya (manual)..." style="display: none;">
                                    </div>

                                    <!-- Container Input Manual (Selain Beton Konvensional & Pasangan Batu) -->
                                    <div id="riwayatContainerTypeManual" style="display: none;">
                                        <input type="text" class="form-control form-control-sm" id="riwayat_tipe_saluran_manual" placeholder="Ketik type saluran (input manual)...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BARIS 3: SUMBER DANA & PAGU / ANGGARAN (Kondisi default selalu Baik) -->
                        <input type="hidden" name="kondisi" id="riwayat_kondisi" value="Baik">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="labelSumberDanaRiwayat">Usulan Sumber Dana</label>
                                    <select class="form-control form-control-sm" name="sumber_dana" id="riwayat_sumber_dana">
                                        <option value="">-- Pilih Sumber Dana --</option>
                                        <option value="APBD Kabupaten">APBD Kabupaten</option>
                                        <option value="APBD Provinsi">APBD Provinsi</option>
                                        <option value="APBN">APBN</option>
                                        <option value="Dana Desa (DD)">Dana Desa (DD)</option>
                                        <option value="Dana Alokasi Khusus (DAK)">DAK</option>
                                        <option value="Swadaya Masyarakat">Swadaya</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small" id="labelDanaRiwayat">Pagu Indikatif / Estimasi Biaya</label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light font-weight-bold text-muted">Rp</span>
                                        </div>
                                        <input type="text" class="form-control form-control-sm" name="jumlah_dana" id="riwayat_jumlah_dana" placeholder="100.000.000" inputmode="numeric" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PEMBAGIAN ANGGARAN PAKET GABUNGAN DPA (%) -->
                        <div id="wrapperPembagianDanaDpa" class="border rounded p-2 mb-3 bg-light" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-weight-bold small text-dark"><i class="la la-pie-chart text-primary mr-1"></i> Pembagian Anggaran Paket Gabungan DPA (%)</span>
                                <div>
                                    <span id="badgeTotalPersenDpa" class="badge badge-success mr-1">100%</span>
                                    <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" id="btnBagiRataDpa" style="font-size: 11px;">Bagi Rata</button>
                                </div>
                            </div>
                            <div id="listPembagianDanaDpa"></div>
                        </div>

                        <!-- KOTAK INFORMASI KONTRAK & PENYEDIA JASA (MUNCUL OTOMATIS SAAT TAHAP REALISASI) -->
                        <div id="containerKontrakRealisasi" class="card border rounded mb-3 bg-white shadow-sm" style="display: none; border-color: #10b981 !important;">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #a7f3d0;">
                                <span class="font-weight-bold text-dark small">
                                    <i class="la la-file-text-o text-success mr-1 font-weight-bold" style="font-size: 15px;"></i> Informasi Kontrak & Penyedia Jasa (Rekanan)
                                </span>
                                <span class="badge badge-success text-white font-weight-bold"><i class="la la-check mr-1"></i> Data Kontrak</span>
                            </div>
                            <div class="card-body p-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small text-dark">Penyedia Jasa / Pelaksana (CV / PT)</label>
                                            <input type="text" class="form-control form-control-sm" name="penyedia_jasa" id="riwayat_penyedia_jasa" placeholder="Contoh: CV. Mandiri Jaya Abadi">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small text-dark">Nomor Surat Perjanjian / Kontrak (SPK)</label>
                                            <input type="text" class="form-control form-control-sm" name="nomor_kontrak" id="riwayat_nomor_kontrak" placeholder="Contoh: 600/DPKPP-PSU/SPK/2026/012">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small text-dark">Tanggal Kontrak</label>
                                            <input type="date" class="form-control form-control-sm" name="tanggal_kontrak" id="riwayat_tanggal_kontrak">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small text-dark">Nilai Kontrak (Rp)</label>
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend"><span class="input-group-text bg-white">Rp</span></div>
                                                <input type="text" class="form-control form-control-sm" name="nilai_kontrak" id="riwayat_nilai_kontrak" placeholder="Masukkan nilai kontrak">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small text-dark">Waktu Pelaksanaan (Hari)</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" class="form-control form-control-sm" name="waktu_pelaksanaan" id="riwayat_waktu_pelaksanaan" placeholder="Contoh: 90">
                                                <div class="input-group-append"><span class="input-group-text bg-white">hari</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FOTO DOKUMENTASI -->
                        <div class="form-group p-0 mb-2">
                            <label class="font-weight-bold small d-flex justify-content-between align-items-center mb-1">
                                <span><i class="la la-image"></i> Upload Foto Dokumentasi (Dokumen / Rencana / Lapangan)</span>
                                <span class="badge badge-light border text-muted font-weight-normal" id="labelCountFotoRiwayat">0 foto</span>
                            </label>
                            <div class="custom-file mb-1">
                                <input type="file" class="custom-file-input" name="foto[]" id="riwayat_foto_input" accept="image/*" multiple>
                                <label class="custom-file-label small text-truncate" for="riwayat_foto_input" id="labelFotoRiwayatCustom">Pilih foto dokumen / visual kondisi...</label>
                            </div>
                            <div id="previewFotoRiwayatContainer" class="d-flex flex-wrap mt-2 p-2 rounded bg-light border" style="display: none !important; gap: 8px; max-height: 120px; overflow-y: auto;">
                            </div>
                        </div>

                        <!-- CATATAN / KETERANGAN -->
                        <div class="form-group p-0 mb-3">
                            <label class="font-weight-bold small">Catatan / Keterangan Penanganan</label>
                            <textarea class="form-control form-control-sm" name="keterangan" id="riwayat_keterangan" rows="2" placeholder="Contoh: Diusulkan peningkatan jalan dari paving blok yang rusak menjadi aspal hotmix..."></textarea>
                        </div>

                        <!-- CHECKBOX SYNC STATUS UTAMA -->
                        <div class="card bg-light border mb-0 p-3 rounded">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="riwayat_update_sarana_utama" name="update_sarana_utama" value="1" checked>
                                <label class="custom-control-label font-weight-bold text-dark" for="riwayat_update_sarana_utama" style="cursor: pointer;" id="riwayatUpdateLabel">
                                    <i class="la la-calendar-check-o mr-1 text-warning"></i> Set Status Aset Menjadi "PERENCANAAN"
                                </label>
                                <small class="text-muted d-block mt-1" style="font-size: 11px;" id="riwayatUpdateDesc">
                                    Status aset sarana akan menjadi <strong>PERENCANAAN</strong>. Kondisi fisik di lapangan <strong>tetap kondisi asli</strong> sampai fisik selesai dikerjakan.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-round btn-sm font-weight-bold shadow-sm" id="btnSubmitRiwayat">
                            <i class="la la-save mr-1"></i> Simpan Catatan Perbaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PHOTO VIEWER -->
    <div class="modal fade" id="modalPhotoViewer" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0 bg-dark text-white">
                <div class="modal-header py-2 border-0">
                    <h6 class="modal-title font-weight-bold mb-0">Dokumentasi Foto Lapangan</h6>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-2 text-center" id="photoGallery"></div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH SARANA (INVENTARIS DESA) -->
    <div class="modal fade" id="modalTambahSarana" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 94vw; width: 94vw;" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white py-2">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="modalTambahSaranaTitle">
                            <i class="la la-plus-circle mr-1"></i> Tambah Sarana PSU 
                        </h5>
                        <small class="text-white-50">Wilayah: Desa <?= htmlspecialchars($desa->nama_desa) ?>, Kec. <?= htmlspecialchars($desa->nama_kecamatan) ?></small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formTambahSarana" novalidate enctype="multipart/form-data">
                    <input type="hidden" name="id" id="sarana_id" value="">
                    <input type="hidden" name="desa_id" value="<?= ($desa->id_desa ?: $desa->id) ?>">
                    <input type="hidden" name="lingkup_desa" value="1">
                    <div class="modal-body p-3">
                        <div class="row">
                            <!-- KOLOM INPUT FORM -->
                            <div class="col-lg-4 col-xl-5" style="max-height: 560px; overflow-y: auto; padding-right: 15px;">
                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small d-block mb-1">Lokasi PSU</label>
                                    <div class="btn-group btn-group-toggle btn-group-sm w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-primary active font-weight-bold text-white" style="cursor:pointer;">
                                            <input type="radio" name="lokasi_psu_tipe" value="permukiman" checked> <i class="la la-home mr-1"></i> Permukiman
                                        </label>
                                        <label class="btn btn-outline-primary font-weight-bold text-white" style="cursor:pointer;">
                                            <input type="radio" name="lokasi_psu_tipe" value="perumahan"> <i class="la la-building mr-1"></i> Perumahan
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group p-0 mb-2" id="wrapperPilihPerumahan" style="display: none;">
                                    <label class="font-weight-bold small">Nama Perumahan <span class="text-danger">*</span></label>
                                    <select class="form-control form-control-sm" name="komersil_id" id="sarana_komersil_id">
                                        <option value="">-- Pilih Perumahan --</option>
                                        <?php if (!empty($komersil_list)): foreach ($komersil_list as $km): ?>
                                            <option value="<?= (int)$km->id ?>" data-delineasi='<?= htmlspecialchars($km->delineasi ?? "") ?>' data-nama="<?= htmlspecialchars($km->nama_perumahan) ?>">
                                                <?= htmlspecialchars($km->nama_perumahan) ?>
                                            </option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-5">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">Jenis Sarana <span class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm font-weight-bold" name="jenis_sarana" id="sarana_jenis_select" required>
                                                <option value="JALAN" selected>Jalan Permukiman</option>
                                                <option value="DRAINASE">Saluran Drainase</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-7" id="wrapperAlamatSarana">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">Alamat <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="nama_sarana" id="sarana_nama_input" placeholder="Contoh: Jl. Jenderal Sudirman" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="wrapperRtRwSarana">
                                    <div class="col-6">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">RT <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="rt" id="sarana_rt" placeholder="Contoh: 01" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">RW <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm" name="rw" id="sarana_rw" placeholder="Contoh: 02" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row" id="rowDimensiSarana">
                                    <div class="col-4" id="wrapperPanjang">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small" id="labelPanjang">Panjang</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" step="any" class="form-control form-control-sm" name="panjang_meter" id="sarana_panjang_meter" placeholder="Auto garis" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-light text-muted font-weight-bold">m</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4" id="wrapperLebar">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">Lebar <span class="text-danger">*</span></label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" step="any" class="form-control form-control-sm" name="lebar_meter" id="sarana_lebar_meter" placeholder="Contoh: 3.5">
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-light text-muted font-weight-bold">m</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4" id="wrapperLuas">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small">Luas</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" step="any" class="form-control form-control-sm" name="luas_m2" id="sarana_luas_m2" placeholder="Auto">
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-light text-muted font-weight-bold">m²</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- FORM TYPE SALURAN (MENGGANTIKAN LEBAR & LUAS SAAT DRAINASE) -->
                                    <div class="col-8" id="wrapperTypeSaluran" style="display: none;">
                                        <div class="form-group p-0 mb-2">
                                            <label class="font-weight-bold small" id="labelTypeSaluran">Type Saluran</label>

                                            <!-- Container Beton Konvensional: S1, S2, S3, S4, Lainnya -->
                                            <div id="containerTypeBetonKonvensional" style="display: none;">
                                                <select class="form-control form-control-sm" id="sarana_tipe_saluran_select">
                                                    <option value="">-- Pilih Type Saluran --</option>
                                                    <option value="S1">S1</option>
                                                    <option value="S2">S2</option>
                                                    <option value="S3">S3</option>
                                                    <option value="S4">S4</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>
                                                <input type="text" class="form-control form-control-sm mt-1" id="sarana_tipe_saluran_konvensional_lainnya" placeholder="Ketik type saluran lainnya (manual)..." style="display: none;">
                                            </div>

                                            <!-- Container Input Manual (Selain Beton Konvensional & Pasangan Batu) -->
                                            <div id="containerTypeManual" style="display: none;">
                                                <input type="text" class="form-control form-control-sm" id="sarana_tipe_saluran_manual" placeholder="Ketik type saluran (input manual)...">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- OPSI SPESIFIK JALAN -->
                                <div id="groupOpsiJalan">
                                    <div class="row">
                                        <div class="col-6" id="wrapperKondisiJalan">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Kondisi Eksisting <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm font-weight-bold" name="kondisi_eksisting" id="sarana_kondisi_eksisting">
                                                    <option value="" selected>-- Pilih Kondisi Eksisting --</option>
                                                    <option value="Belum ada jalan / tanah">Belum ada jalan / tanah</option>
                                                    <option value="Paving blok">Paving blok</option>
                                                    <option value="Beton">Beton</option>
                                                    <option value="Aspal">Aspal</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6" id="wrapperJenisJalan">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small" id="labelJenisJalan">Jenis Jalan <span class="text-danger req-jenis-jalan" style="display:none;">*</span></label>
                                                <select class="form-control form-control-sm" name="jenis_jalan" id="sarana_jenis_jalan" disabled>
                                                    <option value="">-- Pilih Kondisi Eksisting Dulu --</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- FORM KETEBALAN JALAN (DISEMBUNYIKAN JIKA BELUM ADA, MUNCUL KOSONG UNTUK DIKETIK JIKA SELAIN ITU) -->
                                    <div class="row" id="wrapperKetebalanRow" style="display: none;">
                                        <div class="col-12" id="wrapperKetebalan">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small" id="labelKetebalan">Ketebalan <span class="text-danger">*</span></label>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control form-control-sm" name="ketebalan" id="sarana_ketebalan" placeholder="Contoh: 6 atau 15">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-white text-muted">centimeter</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- OPSI SPESIFIK DRAINASE (HIDDEN DEFAULT) -->
                                <div id="groupOpsiDrainase" style="display:none;">
                                    <div class="row">
                                        <div class="col-6" id="wrapperKondisiDrainase">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Kondisi Eksisting <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm font-weight-bold" name="kondisi_eksisting_drainase" id="sarana_kondisi_eksisting_drainase">
                                                    <option value="" selected>-- Pilih Kondisi Eksisting --</option>
                                                    <option value="Belum ada">Belum ada</option>
                                                    <option value="Saluran tanah">Saluran tanah</option>
                                                    <option value="Terbangun">Terbangun</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6" id="wrapperKonstruksiDrainase">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Jenis Saluran <span class="text-danger req-jenis-saluran" style="display:none;">*</span></label>
                                                <select class="form-control form-control-sm" name="jenis_saluran" id="sarana_jenis_saluran" disabled>
                                                    <option value="" selected>-- Pilih Jenis Saluran --</option>
                                                    <option value="Pasangan Batu / Mortar">Pasangan Batu / Mortar</option>
                                                    <option value="Beton Konvensional">Beton Konvensional</option>
                                                    <option value="U-Ditch / Beton Precast">U-Ditch / Beton Precast</option>
                                                    <option value="Gorong-gorong (Buis Beton)">Gorong-gorong (Buis Beton)</option>
                                                    <option value="Box Culvert">Box Culvert</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12" id="wrapperKlasifikasiSaluran">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Klasifikasi Saluran</label>
                                                <select class="form-control form-control-sm" name="klasifikasi_saluran" id="sarana_klasifikasi_saluran">
                                                    <option value="Tidak Tahu">Tidak Tahu</option>
                                                    <option value="Primer">Primer</option>
                                                    <option value="Sekunder">Sekunder</option>
                                                    <option value="Tersier">Tersier</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- DETAIL KONDISI FISIK & PEMBIAYAAN (DISEMBUNYIKAN JIKA BELUM ADA JALAN / TANAH ATAU BELUM ADA DRAINASE) -->
                                <div id="groupDetailPembangunan" style="display:none;">
                                    <div class="row">
                                        <div class="col-6" id="wrapperKondisiFisik">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Kondisi Fisik</label>
                                                <select class="form-control form-control-sm" name="kondisi" id="sarana_kondisi_select">
                                                    <option value="Baik">Baik</option>
                                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                                    <option value="Rusak Sedang">Rusak Sedang</option>
                                                    <option value="Rusak Berat">Rusak Berat</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6" id="wrapperTahunBangun">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Tahun Pembangunan <span class="text-danger req-tahun-bangun" style="display:none;">*</span></label>
                                                <div class="input-group input-group-sm position-relative">
                                                    <input type="text" class="form-control form-control-sm input-yearpicker bg-white" name="tahun_bangun" id="sarana_tahun_bangun" placeholder="Pilih tahun..." maxlength="4" autocomplete="off" style="cursor: pointer;">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-light text-primary btn-trigger-yearpicker" style="cursor: pointer;" title="Buka Kalender Tahun"><i class="la la-calendar font-weight-bold" style="font-size: 15px;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row" id="wrapperBiaya">
                                        <div class="col-6">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small d-flex justify-content-between align-items-center">
                                                    <span>Sumber Dana <span class="text-danger req-biaya" style="display:none;">*</span></span>
                                                    <span id="badgeStatusAssetPreview" class="badge badge-secondary py-0 px-2" style="font-size: 10px;" title="Status Aset otomatis ditentukan dari Sumber Dana"><i class="la la-clock-o mr-1"></i>Status: Rencana</span>
                                                </label>
                                                <select class="form-control form-control-sm" name="sumber_dana" id="sarana_sumber_dana">
                                                    <option value="">-- Pilih Sumber Dana --</option>
                                                    <option value="APBD Kabupaten">APBD Kabupaten</option>
                                                    <option value="APBD Provinsi">APBD Provinsi</option>
                                                    <option value="APBN">APBN</option>
                                                    <option value="Dana Desa (DD)">Dana Desa (DD)</option>
                                                    <option value="Dana Alokasi Khusus (DAK)">DAK</option>
                                                    <option value="Swadaya Masyarakat">Swadaya</option>
                                                    <option value="Lainnya">Lainnya</option>
                                                </select>
                                                <input type="hidden" name="status_asset" id="sarana_status_asset" value="Rencana">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group p-0 mb-2">
                                                <label class="font-weight-bold small">Jumlah Dana / Biaya <span class="text-danger req-biaya" style="display:none;">*</span></label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light font-weight-bold text-muted">Rp</span>
                                                    </div>
                                                    <input type="text" class="form-control form-control-sm" name="jumlah_dana" id="sarana_jumlah_dana" placeholder="100.000.000" inputmode="numeric" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group p-0 mb-2">
                                    <label class="font-weight-bold small d-flex justify-content-between align-items-center mb-1">
                                        <span><i class="la la-image"></i> Upload Foto Lapangan</span>
                                        <span class="badge badge-light border text-muted font-weight-normal" id="labelCountFoto">0 foto</span>
                                    </label>
                                    <div class="custom-file mb-1">
                                        <input type="file" class="custom-file-input" name="foto[]" id="sarana_foto_input" accept="image/*" multiple>
                                        <label class="custom-file-label small text-truncate" for="sarana_foto_input" id="labelFotoCustom">Pilih satu atau beberapa foto...</label>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 11px;">
                                        <i class="la la-info-circle"></i> Bisa upload beberapa foto sekaligus (JPG, PNG, WebP).
                                    </small>
                                    <!-- CONTAINER FOTO EXISTING (SAAT EDIT) -->
                                    <div id="previewExistingFotoContainer" class="d-flex flex-wrap mt-2 p-2 rounded bg-light border" style="display: none !important; gap: 8px; max-height: 120px; overflow-y: auto;">
                                    </div>
                                    <!-- CONTAINER PREVIEW FOTO -->
                                    <div id="previewFotoContainer" class="d-flex flex-wrap mt-2 p-2 rounded bg-light border" style="display: none !important; gap: 8px; max-height: 180px; overflow-y: auto;">
                                    </div>
                                </div>

                                <div class="form-group p-0 mb-0">
                                    <label class="font-weight-bold small">Keterangan Tambahan</label>
                                    <textarea class="form-control form-control-sm" name="keterangan" rows="2" placeholder="Catatan lokasi/kondisi..."></textarea>
                                </div>
                            </div>

                            <!-- KOLOM PETA GAMBAR MANUAL -->
                            <div class="col-lg-8 col-xl-7">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div>
                                        <span class="badge badge-primary text-white" id="badgeDrawStatus"><i class="la la-pencil"></i> Gambar Manual Ruas Jalan</span>
                                        <span class="small text-muted ml-2">Titik: <b id="statTitik" class="text-dark">0</b> | Segmen: <b id="statSegmen" class="text-dark">0</b> | Panjang: <b id="statPanjang" class="text-primary">0.0 m</b></span>
                                        <span class="badge badge-warning text-dark ml-2 d-none" id="badgePauseInfo" style="font-size:11px;"><i class="la la-pause-circle"></i> Paused — klik peta untuk segmen baru</span>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-xs btn-outline-warning py-0 px-2" id="btnPausePolyline" title="Pause — simpan segmen ini, mulai titik baru dari mana saja" disabled>
                                            <i class="la la-pause"></i> Pause
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-info py-0 px-2 ml-1" id="btnUndoSegmen" title="Hapus segmen terakhir yang di-pause" disabled>
                                            <i class="la la-reply"></i> Hapus Segmen
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 ml-1" id="btnUndoPolyline" title="Batalkan titik terakhir"><i class="la la-undo"></i> Undo Titik</button>
                                        <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 ml-1" id="btnResetPolyline" title="Hapus seluruh garis"><i class="la la-trash"></i> Reset</button>
                                    </div>
                                </div>
                                <div class="input-group input-group-sm mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light font-weight-bold"><i class="la la-map-pin text-danger mr-1"></i> Koordinat Awal</span>
                                    </div>
                                    <input type="text" class="form-control form-control-sm" id="inputKoordinatAwal" placeholder="Contoh: 0.33412, 100.98512 (Lat, Lng)">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-primary btn-sm" id="btnPinKoordinatAwal"><i class="la la-crosshairs"></i> Pin di Peta</button>
                                    </div>
                                </div>
                                <div id="mapDrawSaranaContainer" style="height: 540px; width: 100%; border: 1px solid #ddd; border-radius: 6px;"></div>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="la la-mouse-pointer"></i> <strong>Panduan:</strong> Klik peta untuk menggambar garis. Tekan <strong>Pause</strong> untuk berhenti lalu klik titik baru di tempat lain. Titik kuning = snap ke ujung segmen lain.
                                    </small>
                                    <span class="small font-weight-bold" id="badgeExistingInfo" style="color: #4b5563;">
                                        <i class="la la-map-marker"></i> Terinput di desa ini: <span id="cntExistingPsu" class="badge badge-warning text-white">0 Jalan</span>
                                    </span>
                                </div>
                                <input type="hidden" name="koordinat_polyline" id="sarana_polyline">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-round btn-sm shadow-sm" id="btnSubmitSarana"><i class="la la-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EXPORT DATA SARANA PSU DESA -->
    <div class="modal fade" id="modalExportSaranaDesa" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-success text-white py-2 px-3">
                    <h5 class="modal-title font-weight-bold mb-0" id="modalExportSaranaTitle">
                        <i class="la la-download mr-1"></i> Export Data Sarana PSU Desa <?= htmlspecialchars($desa->nama_desa) ?>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formExportSaranaDesa" action="<?= base_url('psu/export_sarana_desa/' . $desa->id_desa) ?>" method="POST" target="_blank">
                    <div class="modal-body p-3">
                        <!-- FILTER OPSIONAL (JENIS & STATUS ASET) -->
                        <div class="card bg-light border-0 mb-3 p-2">
                            <div class="row">
                                <div class="col-sm-6 mb-2 mb-sm-0">
                                    <label class="small text-muted font-weight-bold mb-1"><i class="la la-filter"></i> Filter Jenis Sarana:</label>
                                    <select name="filter_jenis" id="export_filter_jenis" class="form-control form-control-sm">
                                        <option value="">-- Semua Jenis (Jalan & Drainase) --</option>
                                        <option value="JALAN">Hanya Jalan Permukiman</option>
                                        <option value="DRAINASE">Hanya Saluran Drainase</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="small text-muted font-weight-bold mb-1"><i class="la la-tag"></i> Filter Status Aset:</label>
                                    <select name="filter_status_asset" id="export_filter_status_asset" class="form-control form-control-sm">
                                        <option value="">-- Semua Status Aset --</option>
                                        <option value="Aset Pemda">Aset Pemda</option>
                                        <option value="Aset Lainnya">Aset Lainnya</option>
                                        <option value="Rencana">Rencana</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- PILIHAN KOLOM YANG INGIN DI-EXPORT (SESUAI TABEL DATATABLES) -->
                        <div class="card border mb-3 bg-white shadow-none">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="font-weight-bold small text-dark"><i class="la la-columns mr-1 text-info"></i> Pilih Kolom yang Akan Di-export:</span>
                                    <small class="text-muted d-block" style="font-size: 11px;">Kolom disesuaikan dengan tabel DataTables. Default tercentang semua.</small>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-primary btn-round font-weight-bold py-1 px-2" id="btnExportSaranaSelectAll">
                                        <i class="la la-check-square-o"></i> Pilih Semua
                                    </button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-round font-weight-bold py-1 px-2 ml-1" id="btnExportSaranaDeselectAll">
                                        <i class="la la-square-o"></i> Hapus Semua
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-3">
                                <div class="row">
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_no" name="kolom[]" value="no" checked>
                                            <label class="custom-control-label small" for="col_s_no">No</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_jenis" name="kolom[]" value="jenis_sarana" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_jenis">Jenis PSU</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_alamat" name="kolom[]" value="alamat" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_alamat">Alamat</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_dimensi" name="kolom[]" value="dimensi_fisik" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_dimensi">Dimensi Fisik</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_koordinat" name="kolom[]" value="koordinat" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_koordinat">Koordinat</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_konstruksi" name="kolom[]" value="kondisi_eksisting" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_konstruksi">Kondisi Eksisting</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_kondisi" name="kolom[]" value="kondisi" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_kondisi">Kondisi</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_sumber_dana" name="kolom[]" value="sumber_dana" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_sumber_dana">Sumber Dana</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input chk-col-sarana" id="col_s_status" name="kolom[]" value="status" checked>
                                            <label class="custom-control-label small font-weight-bold" for="col_s_status">Status</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DROPDOWN JENIS EXPORT (EXCEL, PDF) -->
                        <div class="form-group p-0 mb-2">
                            <label class="font-weight-bold small text-dark mb-1">
                                <i class="la la-file-text-o mr-1 text-primary"></i> Jenis / Format Dokumen:
                            </label>
                            <select name="format" id="export_sarana_format" class="form-control form-control-sm font-weight-bold">
                                <option value="xlsx">📊 Microsoft Excel (.xlsx)</option>
                                <option value="pdf">📄 Dokumen PDF (.pdf)</option>
                            </select>
                            <small class="text-muted d-block mt-1">Pilih format dokumen yang diinginkan untuk mengunduh data inventaris.</small>
                        </div>
                    </div>

                    <div class="modal-footer bg-light py-2 px-3">
                        <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-round btn-sm font-weight-bold shadow-sm" id="btnProsesExportSarana">
                            <i class="la la-check-circle mr-1"></i> Proses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        var table = $('#tableInventarisDesa').DataTable({
            pageLength: 10,
            responsive: true,
            language: {
                search: "Cari Sarana:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ sarana",
                paginate: {
                    previous: '<i class="la la-chevron-left"></i>',
                    next: '<i class="la la-chevron-right"></i>'
                }
            },
            initComplete: function() {
                if (!$('#tableInventarisDesa').parent().hasClass('table-responsive')) {
                    $('#tableInventarisDesa').wrap('<div class="table-responsive" style="margin-bottom: 0;"></div>');
                }
            }
        });

        // Tambahkan Tombol Tambah & Export di Samping Kolom Pencarian (1 Baris Sejajar)
        $('#tableInventarisDesa_filter').addClass('d-flex align-items-center justify-content-end flex-nowrap').removeClass('flex-wrap')
            .append(<?= cekAkses([45, 46], 'is_create') ? 'true' : 'false' ?> ? '<button type="button" class="btn btn-info btn-round btn-sm text-white shadow-sm" data-toggle="modal" data-target="#modalTambahSarana"><i class="la la-plus"></i> Tambah Sarana PSU</button>' : '')
            .append('<button type="button" class="btn btn-outline-secondary btn-round  btn-sm font-weight-bold shadow-sm" id="btnExportSaranaDesa" data-toggle="modal" data-target="#modalExportSaranaDesa" title="Export Data Sarana PSU Desa ke Excel / PDF"><i class="la la-download mr-1"></i> Export Data</button>');

        // Filter Kategori Jenis (Jalan / Drainase)
        $('#selectFilterJenis').on('change', function() {
            var val = $(this).val();
            table.column(1).search(val ? val : '', true, false).draw();
        });

        // Filter Status Aset
        $('#selectFilterStatusAsset').on('change', function() {
            var val = $(this).val();
            table.column(8).search(val ? val : '', true, false).draw();
        });

        // ==========================================
        // DRAW MANUAL POLYLINE SARANA (INVENTARIS DESA)
        // ==========================================
        var drawSaranaMap      = null;
        var drawSaranaPoints   = [];    // titik segmen aktif (sedang digambar)
        var drawSaranaMarkers  = [];    // marker titik segmen aktif
        var drawSaranaPolyline = null;  // polyline segmen aktif

        // Multi-segment: segmen yang sudah selesai (di-pause)
        var drawSegments       = [];    // [ { points:[L.LatLng,...], markers:[L.CircleMarker,...], poly:L.Polyline } ]
        var drawPaused         = false; // apakah sedang dalam mode pause (menunggu segmen baru)

        // Snap tolerance dalam piksel — klik dalam radius ini akan snap ke ujung segmen terdekat
        var SNAP_PX = 18;

        // Layer Group untuk Sarana yang sudah ada di desa ini
        var existingJalanLayer = L.layerGroup();
        var existingDrainaseLayer = L.layerGroup();
        var countExistingJalan = 0;
        var countExistingDrainase = 0;

        var existingSaranaDesa = [
            <?php foreach ($sarana_list as $s): ?>
                <?php if (!empty($s->koordinat_polyline)): ?>
                {
                    id: <?= (int)$s->id ?>,
                    jenis_sarana: '<?= $s->jenis_sarana ?>',
                    nama_sarana: <?= json_encode($s->nama_sarana) ?>,
                    panjang: <?= (float)$s->panjang_meter ?>,
                    kondisi_eksisting: <?= json_encode($s->kondisi_eksisting ?: '-') ?>,
                    sub_jenis: <?= json_encode($s->jenis_sarana == 'JALAN' ? ($s->jenis_jalan ?: '-') : ((!empty($s->jenis_saluran) && !empty($s->tipe_saluran) && strcasecmp($s->jenis_saluran, $s->tipe_saluran) !== 0) ? ($s->jenis_saluran . ' (' . $s->tipe_saluran . ')') : ($s->jenis_saluran ?: $s->tipe_saluran ?: '-'))) ?>,
                    kondisi: <?= json_encode($s->kondisi ?: 'Baik') ?>,
                    coords: <?= $s->koordinat_polyline ?>
                },
                <?php endif; ?>
            <?php endforeach; ?>
        ];

        function getActiveSaranaDrawStyle() {
            var jns = $('#sarana_jenis_select').val();
            if (jns === 'DRAINASE') {
                var eks = $('#sarana_kondisi_eksisting_drainase').val();
                var jenis = $('#sarana_jenis_saluran').val();
                var tipe = (typeof getDrainaseTipeSaluran === 'function') ? getDrainaseTipeSaluran() : '';
                var sub = (jenis && tipe && jenis.toLowerCase() !== tipe.toLowerCase()) ? (jenis + ' (' + tipe + ')') : (jenis || tipe);
                var kond = $('#sarana_kondisi_select').val() || $('#sarana_kondisi').val();
                return getPsuLineStyle('DRAINASE', eks, sub, kond);
            } else {
                var eks = $('#sarana_kondisi_eksisting').val();
                var sub = $('#sarana_jenis_jalan').val();
                var kond = $('#sarana_kondisi_select').val() || $('#sarana_kondisi').val();
                return getPsuLineStyle('JALAN', eks, sub, kond);
            }
        }

        function buildExistingSaranaLayers() {
            existingJalanLayer.clearLayers();
            existingDrainaseLayer.clearLayers();
            countExistingJalan = 0;
            countExistingDrainase = 0;

            existingSaranaDesa.forEach(function(item) {
                try {
                    var latlngs = (typeof parsePsuCoordsToLatLngs === 'function') 
                        ? parsePsuCoordsToLatLngs(item.coords) 
                        : item.coords.map(function(c) { return [c[1], c[0]]; });
                    var isJln = (item.jenis_sarana === 'JALAN');
                    var lineStyle = getPsuLineStyle(item.jenis_sarana, item.kondisi_eksisting, item.sub_jenis, item.kondisi, item.status_asset);
                    var colorDesc = getPsuColorDescription(item.jenis_sarana, item.kondisi_eksisting, item.sub_jenis, item.kondisi, item.status_asset);

                    var poly = L.polyline(latlngs, {
                        color: lineStyle.color,
                        weight: lineStyle.weight,
                        opacity: lineStyle.opacity,
                        dashArray: lineStyle.dashArray
                    });

                    var labelPsu = (isJln ? 'Ruas Jalan: ' : 'Saluran: ') + item.nama_sarana;
                    var infoSub = (item.sub_jenis && item.sub_jenis !== '-') ? ' (' + item.sub_jenis + ')' : '';
                    poly.bindTooltip('<strong>' + labelPsu + '</strong><br>P: ' + item.panjang.toFixed(1) + ' m | ' + item.kondisi_eksisting + infoSub + '<br><small class="text-muted">' + colorDesc + '</small>', { sticky: true });

                    poly.on('click', function(e) {
                        drawSaranaPoints.push(e.latlng);
                        var curStyle = getActiveSaranaDrawStyle();
                        var m = L.circleMarker(e.latlng, { radius: 5, color: '#fff', fillColor: curStyle.color, fillOpacity: 1, weight: 2 }).addTo(drawSaranaMap);
                        drawSaranaMarkers.push(m);
                        updateSaranaDraw();
                    });

                    if (isJln) {
                        existingJalanLayer.addLayer(poly);
                        countExistingJalan++;
                    } else {
                        existingDrainaseLayer.addLayer(poly);
                        countExistingDrainase++;
                    }
                } catch(e) {
                    console.error("Gagal render existing sarana line:", e);
                }
            });
        }

        function syncExistingSaranaOnDrawMap() {
            if (!drawSaranaMap) return;
            var jenis = $('#sarana_jenis_select').val();
            if (jenis === 'DRAINASE') {
                if (drawSaranaMap.hasLayer(existingJalanLayer)) {
                    drawSaranaMap.removeLayer(existingJalanLayer);
                }
                if (!drawSaranaMap.hasLayer(existingDrainaseLayer)) {
                    drawSaranaMap.addLayer(existingDrainaseLayer);
                }
                $('#cntExistingPsu').removeClass('badge-warning').addClass('badge-info').text(countExistingDrainase + ' Drainase');
                $('#lblLegendExisting').html('<span style="color:#b45309; font-weight:bold;">Drainase existing (' + countExistingDrainase + ')</span>');
                $('#legendLineExisting').css({'background':'#b45309', 'border-style':'solid'});
                $('#lblLegendNew').text('Saluran drainase baru');
            } else {
                if (drawSaranaMap.hasLayer(existingDrainaseLayer)) {
                    drawSaranaMap.removeLayer(existingDrainaseLayer);
                }
                if (!drawSaranaMap.hasLayer(existingJalanLayer)) {
                    drawSaranaMap.addLayer(existingJalanLayer);
                }
                $('#cntExistingPsu').removeClass('badge-info').addClass('badge-warning').text(countExistingJalan + ' Jalan');
                $('#lblLegendExisting').html('<span style="color:#1d4ed8; font-weight:bold;">Jalan existing (' + countExistingJalan + ')</span>');
                $('#legendLineExisting').css({'background':'#1d4ed8', 'border-style':'solid'});
                $('#lblLegendNew').text('Ruas jalan baru');
            }
        }

        function getActiveSaranaColor() {
            return getActiveSaranaDrawStyle().color;
        }

        function initDrawSarana() {
            if (!drawSaranaMap) {
                drawSaranaMap = L.map('mapDrawSaranaContainer').setView([0.334, 100.985], 14);
                var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' });
                var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 22, attribution: 'Tiles &copy; Esri' }).addTo(drawSaranaMap);
                var cartoKey = <?= json_encode(defined('CARTO_API_KEY') ? CARTO_API_KEY : '') ?>;
                var cartoUrl = 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' + (cartoKey ? '?key=' + encodeURIComponent(cartoKey) + '&api_key=' + encodeURIComponent(cartoKey) : '');
                var cartoLight = L.tileLayer(cartoUrl, { subdomains: 'abcd', maxZoom: 19, attribution: '&copy; CARTO' });
                L.control.layers(PerkimBasemaps.withGoogle({  "Peta Satelit (Esri)": esriSat, "Peta Standar (OSM)": osm, "Peta Terang (Carto)": cartoLight }), null, { position: 'topright' }).addTo(drawSaranaMap);

                <?php if (!empty($desa->polygon_coordinates)): ?>
                try {
                    var dCoords = <?= $desa->polygon_coordinates ?>;
                    var dLatLngs = dCoords.map(function(c) { return [c[1], c[0]]; });
                    var boundaryLayer = L.polygon(dLatLngs, {
                        color: '#10b981',
                        weight: 2,
                        dashArray: '5, 5',
                        fillColor: '#10b981',
                        fillOpacity: 0.10
                    }).addTo(drawSaranaMap);

                    drawSaranaMap.fitBounds(boundaryLayer.getBounds(), { padding: [30, 30] });
                } catch(e) {
                    console.error("Gagal render batas desa pada peta tambah sarana:", e);
                }
                <?php endif; ?>

                // Inisialisasi layer sarana yang sudah ada di desa ini
                buildExistingSaranaLayers();
                syncExistingSaranaOnDrawMap();

                // Custom Legend di sudut kiri bawah peta
                var legendDraw = L.control({ position: 'bottomleft' });
                legendDraw.onAdd = function() {
                    var div = L.DomUtil.create('div', 'p-2 bg-white rounded shadow-sm border small');
                    div.style.lineHeight = '1.4';
                    div.style.fontSize = '11px';
                    div.innerHTML = '<div class="font-weight-bold mb-1"><i class="la la-info-circle"></i> Keterangan Garis:</div>' +
                        '<div><span id="legendLineExisting" style="display:inline-block; width:18px; height:4px; background:#1d4ed8; vertical-align:middle; margin-right:5px;"></span> <span id="lblLegendExisting">Sarana existing</span></div>' +
                        '<div><span style="display:inline-block; width:18px; height:4px; background:#10b981; vertical-align:middle; margin-right:5px;"></span> Batas Desa <?= htmlspecialchars($desa->nama_desa) ?></div>' +
                        '<div><span style="display:inline-block; width:18px; height:4px; background:#ea580c; vertical-align:middle; margin-right:5px; border-bottom: 2px solid #fff;"></span> <span id="lblLegendNew">Trase baru digambar</span></div>' +
                        '<div class="text-muted mt-1" style="font-size:10px;">*Warna memudar seiring rusaknya kondisi fisik</div>';
                    return div;
                };
                legendDraw.addTo(drawSaranaMap);

                var drawCursorLine = null;
                var drawCursorTooltip = null;

                drawSaranaMap.on('mousemove', function(e) {
                    if (drawSaranaPoints.length > 0 && !drawPaused) {
                        var lastPt = drawSaranaPoints[drawSaranaPoints.length - 1];
                        var segDist = 0;
                        drawSegments.forEach(function(seg) {
                            for (var i = 0; i < seg.points.length - 1; i++) {
                                segDist += seg.points[i].distanceTo(seg.points[i + 1]);
                            }
                        });
                        for (var i = 0; i < drawSaranaPoints.length - 1; i++) {
                            segDist += drawSaranaPoints[i].distanceTo(drawSaranaPoints[i + 1]);
                        }
                        var dist = segDist + lastPt.distanceTo(e.latlng);
                        if (!drawCursorLine) {
                            drawCursorLine = L.polyline([lastPt, e.latlng], {
                                color: '#f59e0b',
                                weight: 2,
                                dashArray: '5, 5',
                                interactive: false
                            }).addTo(drawSaranaMap);
                        } else {
                            drawCursorLine.setLatLngs([lastPt, e.latlng]);
                        }
                        if (!drawCursorTooltip) {
                            drawCursorTooltip = L.tooltip({
                                permanent: true,
                                direction: 'right',
                                offset: [12, 0],
                                className: 'bg-dark text-white border-0 px-2 py-1 rounded shadow-sm font-weight-bold'
                            }).setLatLng(e.latlng).setContent(dist.toFixed(1) + ' m').addTo(drawSaranaMap);
                        } else {
                            drawCursorTooltip.setLatLng(e.latlng).setContent(dist.toFixed(1) + ' m');
                        }
                    } else {
                        if (drawCursorLine) { drawSaranaMap.removeLayer(drawCursorLine); drawCursorLine = null; }
                        if (drawCursorTooltip) { drawSaranaMap.removeLayer(drawCursorTooltip); drawCursorTooltip = null; }
                    }
                });

                drawSaranaMap.on('mouseout', function() {
                    if (drawCursorLine) { drawSaranaMap.removeLayer(drawCursorLine); drawCursorLine = null; }
                    if (drawCursorTooltip) { drawSaranaMap.removeLayer(drawCursorTooltip); drawCursorTooltip = null; }
                });

                drawSaranaMap.on('click', function(e) {
                    // Snap ke ujung segmen terdekat jika dalam toleransi
                    var snapped = snapToSegmentEndpoint(e.latlng);
                    var pt = snapped || e.latlng;

                    drawSaranaPoints.push(pt);
                    var curStyle = getActiveSaranaDrawStyle();
                    var markerColor = snapped ? '#f59e0b' : curStyle.color; // warna kuning jika snap
                    var m = L.circleMarker(pt, {
                        radius: snapped ? 7 : 5,
                        color: '#fff',
                        fillColor: markerColor,
                        fillOpacity: 1,
                        weight: 2
                    }).addTo(drawSaranaMap);
                    drawSaranaMarkers.push(m);
                    drawPaused = false;
                    updateSaranaDraw();
                });
            } else {
                drawSaranaMap.invalidateSize();
                syncExistingSaranaOnDrawMap();
            }
        }

        // Cari titik awal/akhir segmen yang sudah selesai terdekat dengan klik.
        // Jika dalam SNAP_PX piksel, kembalikan LatLng ujungnya (agar terhubung presisi).
        function snapToSegmentEndpoint(latlng) {
            if (!drawSaranaMap || drawSegments.length === 0) return null;
            var best = null, bestDist = Infinity;
            drawSegments.forEach(function(seg) {
                if (seg.points.length === 0) return;
                [seg.points[0], seg.points[seg.points.length - 1]].forEach(function(ep) {
                    var px = drawSaranaMap.latLngToContainerPoint(ep);
                    var cpx = drawSaranaMap.latLngToContainerPoint(latlng);
                    var d = Math.sqrt(Math.pow(px.x - cpx.x, 2) + Math.pow(px.y - cpx.y, 2));
                    if (d < SNAP_PX && d < bestDist) {
                        bestDist = d;
                        best = ep;
                    }
                });
            });
            return best;
        }

        // Pause: simpan segmen aktif → mulai fresh (titik baru dari mana saja)
        function pauseCurrentSegment() {
            if (drawSaranaPoints.length < 1) return;
            var style = getActiveSaranaDrawStyle();
            // Buat polyline segmen (minimal 2 titik)
            var segPoly = null;
            if (drawSaranaPoints.length >= 2) {
                segPoly = L.polyline(drawSaranaPoints.slice(), {
                    color: style.color, weight: style.weight,
                    opacity: style.opacity, dashArray: style.dashArray
                }).addTo(drawSaranaMap);
            }
            // Tandai titik awal & akhir segmen dengan warna khusus
            drawSaranaMarkers.forEach(function(m, i) {
                if (i === 0 || i === drawSaranaMarkers.length - 1) {
                    m.setStyle({ radius: 7, fillColor: '#f59e0b', weight: 3 });
                    m.bindTooltip(i === 0 ? 'Pangkal segmen' : 'Ujung segmen', { permanent: false });
                }
            });
            drawSegments.push({
                points:  drawSaranaPoints.slice(),
                markers: drawSaranaMarkers.slice(),
                poly:    segPoly
            });
            // Reset segmen aktif
            drawSaranaPoints  = [];
            drawSaranaMarkers = [];
            if (drawSaranaPolyline) {
                drawSaranaMap.removeLayer(drawSaranaPolyline);
                drawSaranaPolyline = null;
            }
            drawPaused = true;
            updateSaranaDraw();
        }

        function updateSaranaDraw() {
            var style = getActiveSaranaDrawStyle();

            // Render segmen aktif
            if (drawSaranaPolyline) {
                drawSaranaMap.removeLayer(drawSaranaPolyline);
                drawSaranaPolyline = null;
            }
            if (drawSaranaPoints.length >= 2) {
                drawSaranaPolyline = L.polyline(drawSaranaPoints, {
                    color: style.color,
                    weight: style.weight,
                    opacity: style.opacity,
                    dashArray: style.dashArray
                }).addTo(drawSaranaMap);
            }
            drawSaranaMarkers.forEach(function(m) {
                m.setStyle({ fillColor: style.color });
            });

            // Hitung total panjang: semua segmen selesai + segmen aktif
            var totalMeters = 0;
            drawSegments.forEach(function(seg) {
                for (var i = 0; i < seg.points.length - 1; i++) {
                    totalMeters += seg.points[i].distanceTo(seg.points[i + 1]);
                }
            });
            for (var i = 0; i < drawSaranaPoints.length - 1; i++) {
                totalMeters += drawSaranaPoints[i].distanceTo(drawSaranaPoints[i + 1]);
            }

            var totalTitik = drawSaranaPoints.length;
            drawSegments.forEach(function(seg) { totalTitik += seg.points.length; });

            $('#statTitik').text(totalTitik);
            $('#statSegmen').text(drawSegments.length + (drawSaranaPoints.length > 0 ? 1 : 0));
            $('#statPanjang').text(totalMeters.toFixed(1) + ' m');
            $('#sarana_panjang_meter').val(totalMeters.toFixed(1));

            var lebar = parseFloat($('#sarana_lebar_meter').val()) || 0;
            if (lebar > 0 && totalMeters > 0) {
                $('#sarana_luas_m2').val((totalMeters * lebar).toFixed(1));
            }

            // Format koordinat GeoJSON [lng, lat]:
            // Jika ada multi-segment (ada segmen tersimpan di drawSegments):
            // simpan sebagai Multi-segment [[[lng,lat],...], [[lng,lat],...]] agar TIDAK bersatu/menyambung sendiri saat disimpan.
            // Jika hanya 1 segmen (drawSegments kosong): simpan sebagai [[lng,lat],...] (backward compatible).
            var savedCoords = [];
            var activeSegCoords = drawSaranaPoints.map(function(p) { return [p.lng, p.lat]; });

            if (drawSegments.length > 0) {
                // Ada multi-segment
                drawSegments.forEach(function(seg) {
                    if (seg.points.length >= 2) {
                        savedCoords.push(seg.points.map(function(p) { return [p.lng, p.lat]; }));
                    }
                });
                if (activeSegCoords.length >= 2) {
                    savedCoords.push(activeSegCoords);
                }
                $('#sarana_polyline').val(savedCoords.length > 0 ? JSON.stringify(savedCoords) : '');
            } else {
                // Single segment
                $('#sarana_polyline').val(activeSegCoords.length >= 2 ? JSON.stringify(activeSegCoords) : '');
            }

        // Update status tombol pause
            var hasPts = (drawSaranaPoints.length > 0);
            var hasSegs = (drawSegments.length > 0);
            $('#btnPausePolyline')
                .prop('disabled', !hasPts)
                .toggleClass('btn-warning', hasPts)
                .toggleClass('btn-outline-warning', !hasPts);
            $('#btnUndoSegmen')
                .prop('disabled', !hasSegs)
                .toggleClass('btn-info', hasSegs)
                .toggleClass('btn-outline-info', !hasSegs);
            // Badge status
            if (drawPaused && drawSaranaPoints.length === 0) {
                $('#badgePauseInfo').show();
            } else {
                $('#badgePauseInfo').hide();
            }
        }

        function trimDrawnPolylineToLength(targetMeters) {
            if (!targetMeters || targetMeters <= 0) return;

            var allSegs = [];
            drawSegments.forEach(function(seg) {
                if (seg.points && seg.points.length >= 2) allSegs.push(seg.points.slice());
            });
            if (drawSaranaPoints.length >= 2) {
                allSegs.push(drawSaranaPoints.slice());
            }
            if (allSegs.length === 0) return;

            var totalCurrent = 0;
            allSegs.forEach(function(pts) {
                for (var i = 0; i < pts.length - 1; i++) {
                    totalCurrent += pts[i].distanceTo(pts[i + 1]);
                }
            });
            if (targetMeters >= totalCurrent) return;

            var remaining = targetMeters;
            var newSegs = [];
            for (var s = 0; s < allSegs.length; s++) {
                var pts = allSegs[s];
                var kept = [pts[0]];
                var done = false;
                for (var i = 0; i < pts.length - 1; i++) {
                    var p1 = pts[i], p2 = pts[i + 1];
                    var d = p1.distanceTo(p2);
                    if (d <= remaining) {
                        kept.push(p2);
                        remaining -= d;
                    } else {
                        var ratio = d > 0 ? (remaining / d) : 0;
                        var cutPt = L.latLng(
                            p1.lat + (p2.lat - p1.lat) * ratio,
                            p1.lng + (p2.lng - p1.lng) * ratio
                        );
                        kept.push(cutPt);
                        done = true;
                        break;
                    }
                }
                if (kept.length >= 2) newSegs.push(kept);
                if (done) break;
            }
            if (newSegs.length === 0) return;

            drawSegments.forEach(function(seg) {
                if (seg.poly && drawSaranaMap) drawSaranaMap.removeLayer(seg.poly);
                if (seg.markers) seg.markers.forEach(function(m) { if (drawSaranaMap) drawSaranaMap.removeLayer(m); });
            });
            drawSaranaMarkers.forEach(function(m) { if (drawSaranaMap) drawSaranaMap.removeLayer(m); });
            drawSegments = [];
            drawSaranaMarkers = [];

            var style = getActiveDrawStyle();
            for (var k = 0; k < newSegs.length - 1; k++) {
                var sPts = newSegs[k];
                var sPoly = L.polyline(sPts, { color: style.color, weight: style.weight, opacity: 0.9, dashArray: style.dashArray || null }).addTo(drawSaranaMap);
                var sMarkers = sPts.map(function(pt) {
                    return L.circleMarker(pt, { radius: 4, color: '#ffffff', weight: 1.5, fillColor: style.color, fillOpacity: 1 }).addTo(drawSaranaMap);
                });
                drawSegments.push({ points: sPts, markers: sMarkers, poly: sPoly });
            }

            drawSaranaPoints = newSegs[newSegs.length - 1];
            drawSaranaPoints.forEach(function(pt) {
                var m = L.circleMarker(pt, { radius: 5, color: '#ffffff', weight: 1.5, fillColor: style.color, fillOpacity: 1 }).addTo(drawSaranaMap);
                drawSaranaMarkers.push(m);
            });

            updateDrawSaranaUI();
            $('#sarana_panjang_meter').val(targetMeters);
        }

        var _trimPanjangTimer = null;
        $(document).on('input change', '#sarana_panjang_meter', function() {
            var val = parseFloat($(this).val());
            clearTimeout(_trimPanjangTimer);
            _trimPanjangTimer = setTimeout(function() {
                if (!isNaN(val) && val > 0) {
                    trimDrawnPolylineToLength(val);
                }
            }, 350);
        });

        function pinKoordinatAwalFromInput() {
            var raw = $.trim($('#inputKoordinatAwal').val());
            if (!raw || !drawSaranaMap) return;
            var parts = raw.split(/[\s,;]+/).filter(Boolean);
            if (parts.length < 2) {
                Swal.fire('Format Salah', 'Masukkan koordinat dengan format: Lat, Lng (contoh: 0.33412, 100.98512)', 'warning');
                return;
            }
            var lat = parseFloat(parts[0]);
            var lng = parseFloat(parts[1]);
            if (isNaN(lat) || isNaN(lng) || lat < -90 || lat > 90 || lng < -180 || lng > 180) {
                Swal.fire('Koordinat Tidak Valid', 'Pastikan nilai Latitude (-90 s/d 90) dan Longitude (-180 s/d 180) benar.', 'warning');
                return;
            }
            var pt = L.latLng(lat, lng);
            drawPaused = false;
            drawSaranaPoints.push(pt);
            var curStyle = getActiveSaranaDrawStyle();
            var m = L.circleMarker(pt, {
                radius: 6,
                color: '#fff',
                fillColor: curStyle.color,
                fillOpacity: 1,
                weight: 2
            }).addTo(drawSaranaMap);
            drawSaranaMarkers.push(m);
            updateSaranaDraw();
            drawSaranaMap.setView(pt, Math.max(drawSaranaMap.getZoom(), 17));
        }

        $(document).on('click', '#btnPinKoordinatAwal', function() {
            pinKoordinatAwalFromInput();
        });
        $(document).on('keydown', '#inputKoordinatAwal', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                pinKoordinatAwalFromInput();
            }
        });
        $(document).on('change', '#inputKoordinatAwal', function() {
            if ($.trim($(this).val())) {
                pinKoordinatAwalFromInput();
            }
        });


        var jenisPavingList = ["Segi Enam (Segi 6)", "Segi Delapan (Segi 8)", "Bata (Persegi)", "Cacing (Wave)", "Trihex", "Ilusi 3D", "Lainnya"];
        var jenisBetonList  = ["Beton FC 16", "Beton FC 20", "Beton FC 25", "Beton K-225", "Beton K-250", "Beton K-300", "Ready mix dan SITE mix", "Lainnya"];
        var jenisAspalList  = ["HMA(Hot Mix Asphalt)", "Aspal Porous", "Makadam / Telford", "Lainnya"];

        function handleTypeSaluranVisibility() {
            var isDrainase = $('#sarana_jenis_select').val() === 'DRAINASE';
            if (!isDrainase) {
                $('#wrapperTypeSaluran').hide();
                return;
            }

            var kEks = $('#sarana_kondisi_eksisting_drainase').val();
            if (kEks !== 'Terbangun') {
                $('#wrapperTypeSaluran').hide();
                $('#wrapperPanjang').removeClass('col-4').addClass('col-12');
                return;
            }

            var jenis = $('#sarana_jenis_saluran').val();
            if (!jenis || jenis.indexOf('Pasangan Batu') !== -1) {
                // Jika Pasangan batu -> form type di-hide
                $('#wrapperTypeSaluran').hide();
                $('#wrapperPanjang').removeClass('col-4').addClass('col-12');
                $('#sarana_tipe_saluran_select').val('');
                $('#sarana_tipe_saluran_konvensional_lainnya').val('').hide();
                $('#sarana_tipe_saluran_manual').val('');
            } else if (jenis === 'Beton Konvensional') {
                // Jika Beton Konvensional -> type nya (S1, S2, S3, S4, Lainnya)
                $('#wrapperPanjang').removeClass('col-12').addClass('col-4');
                $('#wrapperTypeSaluran').show();
                $('#containerTypeBetonKonvensional').show();
                $('#containerTypeManual').hide();
                $('#sarana_tipe_saluran_manual').val('');
                if ($('#sarana_tipe_saluran_select').val() === 'Lainnya') {
                    $('#sarana_tipe_saluran_konvensional_lainnya').show();
                } else {
                    $('#sarana_tipe_saluran_konvensional_lainnya').hide();
                }
            } else {
                // Selain itu -> form kosong untuk input manual
                $('#wrapperPanjang').removeClass('col-12').addClass('col-4');
                $('#wrapperTypeSaluran').show();
                $('#containerTypeBetonKonvensional').hide();
                $('#containerTypeManual').show();
                $('#sarana_tipe_saluran_select').val('');
                $('#sarana_tipe_saluran_konvensional_lainnya').val('').hide();
            }
        }

        function getDrainaseTipeSaluran() {
            if ($('#sarana_jenis_select').val() !== 'DRAINASE') return '';
            var kEks = $('#sarana_kondisi_eksisting_drainase').val();
            if (kEks !== 'Terbangun') return '';
            var jns = $('#sarana_jenis_saluran').val();
            if (!jns || jns.indexOf('Pasangan Batu') !== -1) {
                return '';
            }
            if (jns === 'Beton Konvensional') {
                var sel = $('#sarana_tipe_saluran_select').val();
                if (sel === 'Lainnya') {
                    var custom = $.trim($('#sarana_tipe_saluran_konvensional_lainnya').val());
                    return custom || 'Lainnya';
                }
                return sel || '';
            }
            return $.trim($('#sarana_tipe_saluran_manual').val());
        }

        function checkDrainaseVisibility() {
            var val = $('#sarana_kondisi_eksisting_drainase').val();
            if (!val) {
                // Belum dipilih (masih placeholder)
                $('#wrapperKondisiDrainase').removeClass('col-12').addClass('col-6');
                $('#wrapperKonstruksiDrainase').show();
                $('#sarana_jenis_saluran').prop('disabled', true).val('');
                $('.req-jenis-saluran').hide();
                $('#wrapperTypeSaluran').hide();
                $('#wrapperPanjang').removeClass('col-4').addClass('col-12');
                $('#groupDetailPembangunan').slideUp(200);
                $('#sarana_tahun_bangun').prop('required', false).val('');
                $('.req-tahun-bangun').hide();
                $('#sarana_sumber_dana').prop('required', false).val('');
                $('#sarana_jumlah_dana').prop('required', false).val('');
                $('.req-biaya').hide();
                return;
            }

            if (val === 'Belum ada' || val === 'Saluran tanah') {
                $('#wrapperKonstruksiDrainase').hide();
                handleTypeSaluranVisibility();
                $('#wrapperKondisiDrainase').removeClass('col-6').addClass('col-12');
                $('#groupDetailPembangunan').slideUp(200);
                $('#sarana_tahun_bangun').prop('required', false).val('');
                $('.req-tahun-bangun').hide();
                $('#sarana_sumber_dana').prop('required', false).val('');
                $('#sarana_jumlah_dana').prop('required', false).val('');
                $('.req-biaya').hide();
            } else {
                // Terbangun
                $('#wrapperKondisiDrainase').removeClass('col-12').addClass('col-6');
                $('#wrapperKonstruksiDrainase').show();
                $('#sarana_jenis_saluran').prop('disabled', false);
                $('.req-jenis-saluran').show();
                handleTypeSaluranVisibility();
                $('#groupDetailPembangunan').slideDown(200);
                $('#wrapperKondisiFisik').removeClass('col-12').addClass('col-6');
                $('#wrapperTahunBangun').show();
                $('#sarana_tahun_bangun').prop('required', true);
                $('.req-tahun-bangun').show();
                $('#sarana_sumber_dana').prop('required', true);
                $('#sarana_jumlah_dana').prop('required', true);
                $('.req-biaya').show();
                $('#wrapperBiaya').show();
            }
        }

        function checkKondisiEksistingVisibility() {
            var jenis = $('#sarana_jenis_select').val();
            if (jenis === 'DRAINASE') {
                $('#wrapperKondisiJalan').removeClass('col-6').addClass('col-12');
                $('#wrapperJenisJalan').hide();
                $('#wrapperKetebalanRow').hide();
                checkDrainaseVisibility();
                return;
            }

            var kondisiEksisting = $('#sarana_kondisi_eksisting').val();
            var $selectJenis = $('#sarana_jenis_jalan');
            var prevVal = $selectJenis.val();
            $selectJenis.empty();

            if (!kondisiEksisting) {
                // Belum dipilih (masih placeholder)
                $('#wrapperKondisiJalan').removeClass('col-12').addClass('col-6');
                $('#wrapperJenisJalan').show();
                $('#labelJenisJalan').html('Jenis Jalan <span class="text-danger req-jenis-jalan" style="display:none;">*</span>');
                $selectJenis.prop('disabled', true).append($('<option>', { value: '', text: '-- Pilih Kondisi Eksisting Dulu --' }));
                $('#wrapperKetebalanRow').hide();
                $('#sarana_ketebalan').val('');
                $('#groupDetailPembangunan').slideUp(200);
                $('#sarana_tahun_bangun').prop('required', false).val('');
                $('.req-tahun-bangun').hide();
                $('#sarana_sumber_dana').prop('required', false).val('');
                $('#sarana_jumlah_dana').prop('required', false).val('');
                $('.req-biaya').hide();
                return;
            }

            var isBelumAda = kondisiEksisting.indexOf('Belum ada') !== -1 || kondisiEksisting.toLowerCase().indexOf('belum') !== -1;

            if (isBelumAda) {
                // Jika belum ada -> ketebalan di-hide
                $('#wrapperKondisiJalan').removeClass('col-6').addClass('col-12');
                $('#wrapperJenisJalan').hide();
                $('#wrapperKetebalanRow').hide();
                $('#sarana_ketebalan').prop('required', false).val('');
                $('#groupDetailPembangunan').slideUp(200);
                $('#sarana_tahun_bangun').prop('required', false).val('');
                $('.req-tahun-bangun').hide();
                $('#sarana_sumber_dana').prop('required', false).val('');
                $('#sarana_jumlah_dana').prop('required', false).val('');
                $('.req-biaya').hide();
            } else {
                // Selain itu -> tampilkan ketebalan kosong yang bisa untuk diketik
                $('#wrapperKondisiJalan').removeClass('col-12').addClass('col-6');
                $('#wrapperJenisJalan').show();
                $selectJenis.prop('disabled', false);
                $('#wrapperKetebalanRow').show();
                $('#sarana_ketebalan').prop('required', true);
                $('#groupDetailPembangunan').slideDown(200);
                $('#sarana_tahun_bangun').prop('required', true);
                $('.req-tahun-bangun').show();
                $('#sarana_sumber_dana').prop('required', true);
                $('#sarana_jumlah_dana').prop('required', true);
                $('.req-biaya').show();
                $('#wrapperBiaya').show();

                if (kondisiEksisting === 'Paving blok') {
                    $('#labelJenisJalan').html('Jenis Paving <span class="text-danger">*</span>');
                    $selectJenis.append($('<option>', { value: '', text: '-- Pilih Jenis Paving --' }));
                    jenisPavingList.forEach(function(opt) {
                        $selectJenis.append($('<option>', { value: opt, text: opt }));
                    });
                    if (prevVal && jenisPavingList.includes(prevVal)) {
                        $selectJenis.val(prevVal);
                    }
                } else if (kondisiEksisting === 'Beton') {
                    $('#labelJenisJalan').html('Jenis Beton <span class="text-danger">*</span>');
                    $selectJenis.append($('<option>', { value: '', text: '-- Pilih Jenis Beton --' }));
                    jenisBetonList.forEach(function(opt) {
                        $selectJenis.append($('<option>', { value: opt, text: opt }));
                    });
                    if (prevVal && jenisBetonList.includes(prevVal)) {
                        $selectJenis.val(prevVal);
                    }
                } else if (kondisiEksisting === 'Aspal') {
                    $('#labelJenisJalan').html('Jenis Aspal <span class="text-danger">*</span>');
                    $selectJenis.append($('<option>', { value: '', text: '-- Pilih Jenis Aspal --' }));
                    jenisAspalList.forEach(function(opt) {
                        $selectJenis.append($('<option>', { value: opt, text: opt }));
                    });
                    if (prevVal && jenisAspalList.includes(prevVal)) {
                        $selectJenis.val(prevVal);
                    }
                } else {
                    $('#labelJenisJalan').text('Jenis Jalan');
                    $selectJenis.append($('<option>', { value: kondisiEksisting, text: kondisiEksisting }));
                }
            }
        }

        $('#sarana_kondisi_eksisting').on('change', function() {
            checkKondisiEksistingVisibility();
        });

        $('#sarana_kondisi_eksisting_drainase').on('change', function() {
            checkDrainaseVisibility();
        });

        function updateKondisiFisikOptions(selectedVal) {
            var jenis = $('#sarana_jenis_select').val();
            var curVal = selectedVal !== undefined ? selectedVal : ($('#sarana_kondisi_select').val() || 'Baik');
            var $sel = $('#sarana_kondisi_select');
            $sel.empty();

            var options = [];
            if (jenis === 'DRAINASE') {
                options = ['Baik', 'Sedimentasi', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'];
            } else {
                options = ['Baik', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat'];
            }

            options.forEach(function(opt) {
                $sel.append($('<option>', { value: opt, text: opt }));
            });

            if (options.includes(curVal)) {
                $sel.val(curVal);
            } else {
                $sel.val('Baik');
            }
        }

        $('#sarana_jenis_select').on('change', function() {
            var val = $(this).val();
            updateKondisiFisikOptions();
            if (val === 'DRAINASE') {
                $('#groupOpsiJalan').hide();
                $('#groupOpsiDrainase').show();
                $('#sarana_kondisi_eksisting').prop('required', false).prop('disabled', true);
                $('#sarana_jenis_jalan').prop('required', false).prop('disabled', true);
                $('#sarana_ketebalan').prop('required', false).prop('disabled', true);
                $('#sarana_kondisi_eksisting_drainase').prop('required', true).prop('disabled', false);
                $('#wrapperLebar').hide();
                $('#wrapperLuas').hide();
                $('#sarana_lebar_meter').prop('required', false).val('');
                $('#sarana_luas_m2').val('');
                $('#labelPanjang').text('Panjang Saluran');
                checkDrainaseVisibility();
                handleTypeSaluranVisibility();
                $('#badgeDrawStatus').removeClass('badge-primary badge-warning').addClass('badge-info')
                    .html('<i class="la la-pencil"></i> Gambar Manual Saluran Drainase');
                $('#sarana_nama_input').attr('placeholder', 'Contoh: Jalan Damai gg 1');
                $('#btnSubmitSarana').removeClass('btn-primary').addClass('btn-info text-white')
                    .html('<i class="la la-save"></i> Simpan Saluran Drainase');
            } else {
                $('#groupOpsiJalan').show();
                $('#groupOpsiDrainase').hide();
                $('#sarana_kondisi_eksisting').prop('required', true).prop('disabled', false);
                $('#sarana_kondisi_eksisting_drainase').prop('required', false).prop('disabled', true);
                $('#sarana_jenis_saluran').prop('required', false).prop('disabled', true);
                $('#wrapperTypeSaluran').hide();
                $('#wrapperPanjang').removeClass('col-12').addClass('col-4');
                $('#wrapperLebar').show();
                $('#wrapperLuas').show();
                $('#sarana_lebar_meter').prop('required', true);
                $('#labelPanjang').text('Panjang');
                $('#wrapperKondisiFisik').removeClass('col-12').addClass('col-6');
                $('#wrapperTahunBangun').show();
                $('#wrapperBiaya').show();
                checkKondisiEksistingVisibility();
                $('#badgeDrawStatus').removeClass('badge-info').addClass('badge-primary')
                    .html('<i class="la la-pencil"></i> Gambar Manual Ruas Jalan');
                $('#sarana_nama_input').attr('placeholder', 'Contoh: Jl. Anggrek / RT 02 RW 01');
                $('#btnSubmitSarana').removeClass('btn-info text-white').addClass('btn-primary')
                    .html('<i class="la la-save"></i> Simpan Sarana PSU');
            }
            // Update marker colors
            var curStyle = getActiveSaranaDrawStyle();
            drawSaranaMarkers.forEach(function(m) {
                m.setStyle({ fillColor: curStyle.color });
            });
            updateSaranaDraw();
            syncExistingSaranaOnDrawMap();
        });

        $('#sarana_kondisi_eksisting, #sarana_kondisi_eksisting_drainase, #sarana_jenis_jalan, #sarana_kondisi, #sarana_kondisi_select').on('change', function() {
            updateSaranaDraw();
        });

        $('#sarana_jenis_saluran').on('change', function() {
            handleTypeSaluranVisibility();
            updateSaranaDraw();
        });

        $('#sarana_tipe_saluran_select').on('change', function() {
            if ($(this).val() === 'Lainnya') {
                $('#sarana_tipe_saluran_konvensional_lainnya').show().focus();
            } else {
                $('#sarana_tipe_saluran_konvensional_lainnya').hide().val('');
            }
            updateSaranaDraw();
        });

        $('#sarana_tipe_saluran_konvensional_lainnya, #sarana_tipe_saluran_manual').on('input', function() {
            updateSaranaDraw();
        });

        function formatRupiah(angka) {
            var str = (angka !== null && angka !== undefined) ? String(angka) : '';
            var number_string = str.replace(/[^,\d]/g, ''),
                split    = number_string.split(','),
                integerPart = split[0].replace(/^0+(?=\d)/, ''),
                sisa     = integerPart.length % 3,
                rupiah   = integerPart.substr(0, sisa),
                ribuan   = integerPart.substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                var separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        $(document).on('keyup input', '#sarana_jumlah_dana, #riwayat_jumlah_dana', function() {
            this.value = formatRupiah(this.value);
        });

        // Pause: simpan segmen aktif, mulai fresh dari titik mana saja
        $('#btnPausePolyline').on('click', function() {
            pauseCurrentSegment();
        });

        // Hapus segmen terakhir yang di-pause
        $('#btnUndoSegmen').on('click', function() {
            if (drawSegments.length === 0) return;
            var seg = drawSegments.pop();
            // Hapus marker segmen dari peta
            seg.markers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
            // Hapus polyline segmen dari peta
            if (seg.poly) drawSaranaMap.removeLayer(seg.poly);
            drawPaused = drawSegments.length > 0;
            updateSaranaDraw();
        });

        $('#btnUndoPolyline').on('click', function() {
            if (drawSaranaPoints.length > 0) {
                drawSaranaPoints.pop();
                var m = drawSaranaMarkers.pop();
                if (m) drawSaranaMap.removeLayer(m);
                updateSaranaDraw();
            }
        });

        $('#btnResetPolyline').on('click', function() {
            // Hapus semua segmen selesai
            drawSegments.forEach(function(seg) {
                seg.markers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
                if (seg.poly) drawSaranaMap.removeLayer(seg.poly);
            });
            drawSegments = [];
            drawPaused = false;

            // Hapus segmen aktif
            drawSaranaPoints = [];
            drawSaranaMarkers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
            drawSaranaMarkers = [];
            if (drawSaranaPolyline) {
                drawSaranaMap.removeLayer(drawSaranaPolyline);
                drawSaranaPolyline = null;
            }
            $('#statTitik').text('0');
            $('#statSegmen').text('0');
            $('#statPanjang').text('0.0 m');
            $('#sarana_panjang_meter').val('');
            $('#sarana_luas_m2').val('');
            $('#sarana_polyline').val('');
            updateSaranaDraw();
        });

        $('#sarana_lebar_meter').on('input', function() {
            var panjang = parseFloat($('#sarana_panjang_meter').val()) || 0;
            var lebar = parseFloat($(this).val()) || 0;
            if (panjang > 0 && lebar > 0) {
                $('#sarana_luas_m2').val((panjang * lebar).toFixed(1));
            }
        });

        // ==========================================
        // MULTIPLE FOTO UPLOAD & LIVE PREVIEW
        // ==========================================
        var dtFoto = new DataTransfer();

        $('#sarana_foto_input').on('change', function(e) {
            var files = this.files;
            for (var i = 0; i < files.length; i++) {
                dtFoto.items.add(files[i]);
            }
            this.files = dtFoto.files;
            renderFotoPreview();
        });

        function renderFotoPreview() {
            var $container = $('#previewFotoContainer');
            $container.empty();
            var count = dtFoto.files.length;
            $('#labelCountFoto').text(count + ' foto');

            if (count === 0) {
                $container.attr('style', 'display: none !important;');
                $('#labelFotoCustom').text('Pilih satu atau beberapa foto...');
                return;
            }

            $container.attr('style', 'display: flex !important; flex-wrap: wrap; gap: 8px; max-height: 180px; overflow-y: auto;');
            $('#labelFotoCustom').text(count + ' foto terpilih');

            for (var i = 0; i < dtFoto.files.length; i++) {
                (function(index) {
                    var file = dtFoto.files[index];
                    var reader = new FileReader();
                    reader.onload = function(event) {
                        var card = $(
                            '<div class="position-relative border rounded shadow-sm bg-white p-1 text-center" style="width: 78px; flex-shrink: 0;">' +
                                '<img src="' + event.target.result + '" class="rounded" style="width: 100%; height: 55px; object-fit: cover;" alt="Preview">' +
                                '<button type="button" class="btn btn-danger btn-xs py-0 px-1 position-absolute btn-remove-foto" data-index="' + index + '" style="top: -5px; right: -5px; border-radius: 50%; font-size: 10px; line-height: 1.2; width: 18px; height: 18px; padding: 0;" title="Hapus foto ini">&times;</button>' +
                                '<small class="d-block text-truncate text-muted mt-1" style="font-size: 9px;" title="' + file.name + '">' + file.name + '</small>' +
                            '</div>'
                        );
                        $container.append(card);
                    };
                    reader.readAsDataURL(file);
                })(i);
            }
        }

        $(document).on('click', '.btn-remove-foto', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var removeIdx = parseInt($(this).data('index'));
            var newDt = new DataTransfer();
            for (var i = 0; i < dtFoto.files.length; i++) {
                if (i !== removeIdx) {
                    newDt.items.add(dtFoto.files[i]);
                }
            }
            dtFoto = newDt;
            var inputEl = document.getElementById('sarana_foto_input');
            if (inputEl) inputEl.files = dtFoto.files;
            renderFotoPreview();
        });

        function updateStatusAssetPreview() {
            var sDana = $('#sarana_sumber_dana').val() || '';
            var upper = sDana.toUpperCase();
            var status = 'Rencana';
            var badgeClass = 'badge-secondary';
            var icon = 'la-clock-o';
            if (!sDana || sDana === '' || sDana === '-') {
                status = 'Rencana';
                badgeClass = 'badge-secondary';
                icon = 'la-clock-o';
            } else if (
                upper.indexOf('APBD KABUPATEN') !== -1 ||
                upper.indexOf('APBD KABUPAEN') !== -1 ||
                upper.indexOf('APBD PROVINSI') !== -1 ||
                upper.indexOf('APBN') !== -1 ||
                upper.indexOf('DAK') !== -1 ||
                upper.indexOf('DANA ALOKASI KHUSUS') !== -1
            ) {
                status = 'Aset Pemda';
                badgeClass = 'badge-primary';
                icon = 'la-university';
            } else {
                status = 'Aset Lainnya';
                badgeClass = 'badge-warning text-dark';
                icon = 'la-building';
            }
            $('#sarana_status_asset').val(status);
            $('#badgeStatusAssetPreview').attr('class', 'badge ' + badgeClass + ' py-0 px-2').html('<i class="la ' + icon + ' mr-1"></i>Status: ' + status);
        }

        $('#sarana_sumber_dana').on('change', updateStatusAssetPreview);

        function resetFormDesaInventaris() {
            $('#sarana_id').val('');
            $('#formTambahSarana')[0].reset();
            $('#modalTambahSaranaTitle').html('<i class="la la-plus-circle mr-1"></i> Tambah Sarana PSU ');
            $('#btnSubmitSarana').prop('disabled', false);
            $('#previewExistingFotoContainer').empty().attr('style', 'display: none !important;');
            dtFoto = new DataTransfer();
            var inputEl = document.getElementById('sarana_foto_input');
            if (inputEl) inputEl.value = '';
            renderFotoPreview();
            if (typeof drawSaranaMap !== 'undefined' && drawSaranaMap) {
                // Bersihkan semua segmen selesai
                drawSegments.forEach(function(seg) {
                    seg.markers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
                    if (seg.poly) drawSaranaMap.removeLayer(seg.poly);
                });
                drawSegments = [];
                drawPaused = false;
                // Bersihkan segmen aktif
                drawSaranaPoints = [];
                drawSaranaMarkers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
                drawSaranaMarkers = [];
                if (drawSaranaPolyline) {
                    drawSaranaMap.removeLayer(drawSaranaPolyline);
                    drawSaranaPolyline = null;
                }
                $('#statTitik').text('0');
                $('#statSegmen').text('0');
                $('#statPanjang').text('0.0 m');
                $('#sarana_polyline').val('');
            }
            $('#sarana_kondisi_eksisting').val('');
            $('#sarana_kondisi_eksisting_drainase').val('');
            $('#sarana_jenis_jalan').val('');
            $('#sarana_jenis_saluran').val('');
            $('#sarana_jenis_select').trigger('change');
            checkKondisiEksistingVisibility();
            checkDrainaseVisibility();
            updateStatusAssetPreview();
        }

        $('#modalTambahSarana').on('hidden.bs.modal', function() {
            resetFormDesaInventaris();
        });

        $('#modalTambahSarana').on('shown.bs.modal', function() {
            initDrawSarana();
            if (drawSaranaMap) {
                drawSaranaMap.invalidateSize();
            }
            syncExistingSaranaOnDrawMap();
        });

        // Cegah hilangnya backdrop dan class modal-open ketika perpindahan modal
        $(document).on('hidden.bs.modal', '.modal', function() {
            if ($('.modal.show, .modal:visible').length > 0) {
                $('body').addClass('modal-open');
            }
        });

        var perumahanBoundaryLayer = null;

        $(document).on('change', 'input[name="lokasi_psu_tipe"]', function() {
            var val = $(this).val();
            if (val === 'perumahan') {
                $('#wrapperPilihPerumahan').show();
                $('#wrapperAlamatSarana, #wrapperRtRwSarana').hide();
                $('#sarana_nama_input, #sarana_rt, #sarana_rw').prop('required', false);
            } else {
                $('#wrapperPilihPerumahan').hide();
                $('#sarana_komersil_id').val('');
                $('#wrapperAlamatSarana, #wrapperRtRwSarana').show();
                $('#sarana_nama_input, #sarana_rt, #sarana_rw').prop('required', true);
                if (perumahanBoundaryLayer && drawSaranaMap) {
                    drawSaranaMap.removeLayer(perumahanBoundaryLayer);
                    perumahanBoundaryLayer = null;
                }
            }
        });

        $(document).on('change', '#sarana_komersil_id', function() {
            if (perumahanBoundaryLayer && drawSaranaMap) {
                drawSaranaMap.removeLayer(perumahanBoundaryLayer);
                perumahanBoundaryLayer = null;
            }
            var $opt = $(this).find('option:selected');
            var rawDel = $opt.attr('data-delineasi');
            if (rawDel && drawSaranaMap) {
                try {
                    var coords = JSON.parse(rawDel);
                    if (Array.isArray(coords) && coords.length >= 3) {
                        var latLngs = coords.map(function(pt) { return [parseFloat(pt[1]), parseFloat(pt[0])]; });
                        perumahanBoundaryLayer = L.polygon(latLngs, {
                            color: '#1b10b9',
                            weight: 2.5,
                            dashArray: '5, 5',
                            fillColor: '#1466c5',
                            fillOpacity: 0.15,
                            interactive: false
                        }).addTo(drawSaranaMap);
                        drawSaranaMap.fitBounds(perumahanBoundaryLayer.getBounds(), { padding: [20, 20] });
                    }
                } catch (e) {}
            }
        });

        $('#formTambahSarana').on('submit', function(e) {
            e.preventDefault();
            if ($(this).data('submitting')) return false;
            var poly = $('#sarana_polyline').val();
            if (!poly) {
                Swal.fire('Perhatian', 'Silakan gambar garis koordinat sarana pada peta terlebih dahulu (minimal 2 titik)!', 'warning');
                return;
            }

            var isPerumahanMode = ($('input[name="lokasi_psu_tipe"]:checked').val() === 'perumahan');
            if (isPerumahanMode) {
                if (!$('#sarana_komersil_id').val()) {
                    Swal.fire('Perhatian', 'Silakan pilih Nama Perumahan terlebih dahulu!', 'warning');
                    $('#sarana_komersil_id').focus();
                    return;
                }
            } else {
                var namaSaranaVal = $.trim($('#sarana_nama_input').val());
                if (!namaSaranaVal) {
                    Swal.fire('Perhatian', 'Alamat wajib diisi!', 'warning');
                    $('#sarana_nama_input').focus();
                    return;
                }

                var rt = $.trim($('input[name="rt"]').val());
                if (!rt) {
                    Swal.fire('Perhatian', 'RT wajib diisi!', 'warning');
                    $('input[name="rt"]').focus();
                    return;
                }

                var rw = $.trim($('input[name="rw"]').val());
                if (!rw) {
                    Swal.fire('Perhatian', 'RW wajib diisi!', 'warning');
                    $('input[name="rw"]').focus();
                    return;
                }
            }

            if ($('#sarana_jenis_select').val() === 'JALAN') {
                var lebar = parseFloat($('#sarana_lebar_meter').val());
                if (isNaN(lebar) || lebar <= 0) {
                    Swal.fire('Perhatian', 'Lebar sarana (m) wajib diisi dan harus lebih dari 0!', 'warning');
                    $('#sarana_lebar_meter').focus();
                    return;
                }
                var kEks = $('#sarana_kondisi_eksisting').val();
                if (!kEks) {
                    Swal.fire('Perhatian', 'Kondisi eksisting jalan wajib dipilih!', 'warning');
                    $('#sarana_kondisi_eksisting').focus();
                    return;
                }
                if (kEks !== 'Belum ada jalan / tanah') {
                    var jJalan = $('#sarana_jenis_jalan').val();
                    if (!jJalan) {
                        Swal.fire('Perhatian', 'Jenis jalan / konstruksi wajib dipilih!', 'warning');
                        $('#sarana_jenis_jalan').focus();
                        return;
                    }
                    var tebal = $.trim($('#sarana_ketebalan').val());
                    if (!tebal) {
                        Swal.fire('Perhatian', 'Ketebalan jalan wajib diisi!', 'warning');
                        $('#sarana_ketebalan').focus();
                        return;
                    }
                }
            } else {
                var kEksDrainase = $('#sarana_kondisi_eksisting_drainase').val();
                if (!kEksDrainase) {
                    Swal.fire('Perhatian', 'Kondisi eksisting drainase wajib dipilih!', 'warning');
                    $('#sarana_kondisi_eksisting_drainase').focus();
                    return;
                }
                if (kEksDrainase === 'Terbangun') {
                    var jSaluran = $('#sarana_jenis_saluran').val();
                    if (!jSaluran) {
                        Swal.fire('Perhatian', 'Jenis saluran drainase wajib dipilih!', 'warning');
                        $('#sarana_jenis_saluran').focus();
                        return;
                    }
                }
            }

            if ($('#groupDetailPembangunan').is(':visible') && $('#wrapperTahunBangun').is(':visible')) {
                var thn = $.trim($('#sarana_tahun_bangun').val());
                if (!thn || parseInt(thn) <= 0) {
                    Swal.fire('Perhatian', 'Tahun pembangunan wajib diisi!', 'warning');
                    $('#sarana_tahun_bangun').focus();
                    return;
                }
            }

            if ($('#groupDetailPembangunan').is(':visible') && $('#wrapperBiaya').is(':visible')) {
                var sDana = $.trim($('#sarana_sumber_dana').val());
                if (!sDana) {
                    Swal.fire('Perhatian', 'Sumber dana wajib dipilih!', 'warning');
                    $('#sarana_sumber_dana').focus();
                    return;
                }
                var rawDana = ($('#sarana_jumlah_dana').val() || '').replace(/[^0-9]/g, '');
                if (rawDana === '') {
                    Swal.fire('Perhatian', 'Jumlah dana / biaya wajib diisi (boleh Rp 0)!', 'warning');
                    $('#sarana_jumlah_dana').focus();
                    return;
                }
            }

            $('#formTambahSarana').data('submitting', true);
            var btn = $('#btnSubmitSarana').prop('disabled', true).html('<i class="la la-spinner la-spin"></i> Menyimpan...');
            var formData = new FormData(this);
            if ($('#sarana_jenis_select').val() === 'DRAINASE') {
                formData.set('lebar_meter', '0');
                formData.set('luas_m2', '0');
                var kEksDrainase = $('#sarana_kondisi_eksisting_drainase').val();
                formData.set('kondisi_eksisting', kEksDrainase);
                formData.set('jenis_jalan', '');
                formData.set('ketebalan', '');

                if (kEksDrainase === 'Terbangun') {
                    var tipeSal = getDrainaseTipeSaluran();
                    var jenisSal = $('#sarana_jenis_saluran').val();
                    formData.set('jenis_saluran', jenisSal);
                    formData.set('tipe_saluran', tipeSal);
                } else {
                    formData.set('tipe_saluran', '');
                    formData.set('jenis_saluran', kEksDrainase === 'Saluran tanah' ? 'Saluran tanah' : '');
                }

                if (kEksDrainase === 'Belum ada' || kEksDrainase === 'Saluran tanah') {
                    formData.set('kondisi', 'Belum Ada');
                    formData.set('tahun_bangun', '');
                    formData.set('jumlah_dana', '');
                    formData.set('sumber_dana', '');
                }
            } else {
                var kEksisting = $('#sarana_kondisi_eksisting').val();
                var isBelumAda = !kEksisting || kEksisting.indexOf('Belum ada') !== -1 || kEksisting.toLowerCase().indexOf('belum') !== -1;
                formData.set('kondisi_eksisting', kEksisting);
                if (isBelumAda) {
                    formData.set('kondisi', 'Belum Ada');
                    formData.set('tahun_bangun', '');
                    formData.set('jumlah_dana', '');
                    formData.set('sumber_dana', '');
                    formData.set('jenis_jalan', 'Tanah');
                    formData.set('ketebalan', '');
                } else {
                    formData.set('jenis_jalan', $('#sarana_jenis_jalan').val());
                    formData.set('ketebalan', $.trim($('#sarana_ketebalan').val()));
                }
            }

            // Tampilan memakai titik ribuan; nilai yang dikirim tetap angka murni.
            formData.set('jumlah_dana', String(formData.get('jumlah_dana') || '').replace(/[^0-9]/g, ''));

            $.ajax({
                url: '<?= base_url("psu/simpanSarana") ?>',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(resp) {
                    btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Sarana PSU');
                    if (resp.success) {
                        Swal.fire('Berhasil', resp.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Gagal', resp.message, 'error');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Sarana PSU');
                    Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan data', 'error');
                }
            });
        });

        // Peta Wilayah Desa & Sarana
        var mapDesa = null;
        var mapDesaInitialized = false;
        var layerGroupDesaBatas = null;
        var layerGroupDesaJalan = null;
        var layerGroupDesaDrainase = null;
        var desaLayerControl = null;

        $('#btnToggleMapDesa').on('click', function() {
            var $wrapper = $('#wrapperMapDesa');
            if ($wrapper.is(':visible')) {
                $wrapper.slideUp();
                $('#toggleMapText').text('Lihat Peta Desa');
            } else {
                $wrapper.slideDown(function() {
                    $('#toggleMapText').text('Sembunyikan Peta');
                    initDesaMap();
                });
            }
        });

        function initDesaMap() {
            if (!mapDesaInitialized) {
                mapDesaInitialized = true;
                mapDesa = L.map('mapDesaContainer').setView([0.334, 100.985], 14);

                var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                });

                var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxNativeZoom: 19, maxZoom: 22,
                    attribution: 'Tiles &copy; Esri'
                }).addTo(mapDesa);

                var cartoKey = <?= json_encode(defined('CARTO_API_KEY') ? CARTO_API_KEY : '') ?>;
                var cartoUrl = 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' + (cartoKey ? '?key=' + encodeURIComponent(cartoKey) + '&api_key=' + encodeURIComponent(cartoKey) : '');
                var cartoLight = L.tileLayer(cartoUrl, {
                    subdomains: 'abcd',
                    maxZoom: 19,
                    attribution: '&copy; CARTO'
                });

                var baseMaps = {

                    "Peta Standar (OSM)": osm,
                    "Peta Satelit (Esri)": esriSat,
                    "Peta Terang (Carto)": cartoLight
                };

                // Inisialisasi LayerGroup untuk Filter Peta Desa (Batas Desa, Jalan, Drainase)
                layerGroupDesaBatas = L.featureGroup().addTo(mapDesa);
                layerGroupDesaJalan = L.featureGroup().addTo(mapDesa);
                layerGroupDesaDrainase = L.featureGroup().addTo(mapDesa);

                var overlayMaps = {
                    "<span style='color:#059669; font-weight:bold;'>&#9632; Batas Desa</span>": layerGroupDesaBatas,
                    "<span style='color:#f59e0b; font-weight:bold;'>&#9644; Jalan Lingkungan</span>": layerGroupDesaJalan,
                    "<span style='color:#06b6d4; font-weight:bold;'>&#9644; Saluran Drainase</span>": layerGroupDesaDrainase
                };

                desaLayerControl = L.control.layers(PerkimBasemaps.withGoogle(baseMaps), overlayMaps, { collapsed: false, position: 'topright' }).addTo(mapDesa);

                mapDesa.on('overlayadd overlayremove', function() {
                    syncDesaFilterButtons();
                });

                var bounds = L.latLngBounds([]);

                // 1. Gambar Polygon Batas Desa (ke layerGroupDesaBatas)
                <?php if (!empty($desa->polygon_coordinates)): ?>
                try {
                    var polyRaw = <?= $desa->polygon_coordinates ?>;
                    var latLngs = [];
                    for (var i = 0; i < polyRaw.length; i++) {
                        latLngs.push([polyRaw[i][1], polyRaw[i][0]]);
                    }
                    var desaPolygon = L.polygon(latLngs, {
                        color: '#059669',
                        weight: 3,
                        fillColor: '#10b981',
                        fillOpacity: 0.15
                    }).addTo(layerGroupDesaBatas);

                    desaPolygon.bindPopup('<strong>Batas Desa <?= htmlspecialchars($desa->nama_desa) ?></strong><br>Luas: <?= number_format($desa->luas_m2/10000, 2) ?> Ha');
                    bounds.extend(desaPolygon.getBounds());
                } catch(e) {
                    console.error("Gagal parse batas polygon desa:", e);
                }
                <?php endif; ?>

                // 2. Gambar Semua Polyline Sarana Desa Ini (ke layerGroupDesaJalan / layerGroupDesaDrainase)
                <?php foreach ($sarana_list as $s): ?>
                    <?php if (!empty($s->koordinat_polyline)): ?>
                    try {
                        var sCoords = <?= $s->koordinat_polyline ?>;
                        var sLatLngs = (typeof parsePsuCoordsToLatLngs === 'function')
                            ? parsePsuCoordsToLatLngs(sCoords)
                            : sCoords.map(function(c) { return [c[1], c[0]]; });
                        if (sLatLngs && sLatLngs.length > 0) {
                            var isJln = String('<?= $s->jenis_sarana ?>').toUpperCase() === 'JALAN';
                            var subJenis = <?= json_encode($s->jenis_sarana == 'JALAN' ? ($s->jenis_jalan ?: '-') : ((!empty($s->jenis_saluran) && !empty($s->tipe_saluran) && strcasecmp($s->jenis_saluran, $s->tipe_saluran) !== 0) ? ($s->jenis_saluran . ' (' . $s->tipe_saluran . ')') : ($s->jenis_saluran ?: $s->tipe_saluran ?: '-'))) ?>;
                            var lineStyle = (typeof getPsuLineStyle === 'function') ? getPsuLineStyle('<?= $s->jenis_sarana ?>', <?= json_encode($s->kondisi_eksisting ?: '') ?>, subJenis, <?= json_encode($s->kondisi ?: 'Baik') ?>, <?= json_encode($s->status_asset ?: '') ?>) : { color: (isJln ? '#1d4ed8' : '#047857'), weight: 4, opacity: 0.9 };
                            var colorDesc = (typeof getPsuColorDescription === 'function') ? getPsuColorDescription('<?= $s->jenis_sarana ?>', <?= json_encode($s->kondisi_eksisting ?: '') ?>, subJenis, <?= json_encode($s->kondisi ?: 'Baik') ?>, <?= json_encode($s->status_asset ?: '') ?>) : subJenis;
                            var targetLayerGroup = isJln ? layerGroupDesaJalan : layerGroupDesaDrainase;

                            var polyline = L.polyline(sLatLngs, {
                                color: lineStyle.color,
                                weight: lineStyle.weight,
                                opacity: lineStyle.opacity,
                                dashArray: lineStyle.dashArray
                            }).addTo(targetLayerGroup);

                            polyline.bindPopup('<strong><?= htmlspecialchars($s->nama_sarana) ?></strong><br>' +
                                            '<span class="badge ' + (isJln ? 'badge-warning' : 'badge-info') + ' text-white"><?= $s->jenis_sarana ?></span> ' +
                                            'Panjang: <?= number_format($s->panjang_meter, 1) ?> m<br><small class="text-muted">' + colorDesc + '</small>');
                            polyline.bindTooltip('<strong><?= htmlspecialchars($s->nama_sarana) ?></strong> (' + (isJln ? 'Jalan' : 'Drainase') + ')<br><small>' + colorDesc + '</small>', { sticky: true });
                            bounds.extend(polyline.getBounds());
                        }
                    } catch(e) {
                        console.error("Gagal parse koordinat polyline:", e);
                    }
                    <?php endif; ?>
                <?php endforeach; ?>

                if (bounds.isValid()) {
                    mapDesa.fitBounds(bounds, { padding: [30, 30] });
                }
            } else {
                mapDesa.invalidateSize();
            }
        }

        // Event Handler Filter Tombol Peta Desa
        $(document).on('click', '.btn-toggle-layer-desa', function(e) {
            e.preventDefault();
            var target = $(this).data('target');
            var targetLayer = null;

            if (target === 'batas') targetLayer = layerGroupDesaBatas;
            else if (target === 'jalan') targetLayer = layerGroupDesaJalan;
            else if (target === 'drainase') targetLayer = layerGroupDesaDrainase;

            if (!targetLayer || !mapDesa) return;

            if (mapDesa.hasLayer(targetLayer)) {
                mapDesa.removeLayer(targetLayer);
            } else {
                mapDesa.addLayer(targetLayer);
            }
            syncDesaFilterButtons();
        });

        $(document).on('click', '#btnFilterAllDesa', function(e) {
            e.preventDefault();
            if (!mapDesa) return;
            if (layerGroupDesaBatas && !mapDesa.hasLayer(layerGroupDesaBatas)) mapDesa.addLayer(layerGroupDesaBatas);
            if (layerGroupDesaJalan && !mapDesa.hasLayer(layerGroupDesaJalan)) mapDesa.addLayer(layerGroupDesaJalan);
            if (layerGroupDesaDrainase && !mapDesa.hasLayer(layerGroupDesaDrainase)) mapDesa.addLayer(layerGroupDesaDrainase);
            syncDesaFilterButtons();
        });

        function syncDesaFilterButtons() {
            if (!mapDesa) return;
            var hasBatas = layerGroupDesaBatas && mapDesa.hasLayer(layerGroupDesaBatas);
            var hasJalan = layerGroupDesaJalan && mapDesa.hasLayer(layerGroupDesaJalan);
            var hasDrain = layerGroupDesaDrainase && mapDesa.hasLayer(layerGroupDesaDrainase);

            setFilterBtnState($('#btnFilterBatasDesa'), hasBatas, 'btn-success');
            setFilterBtnState($('#btnFilterJalanDesa'), hasJalan, 'btn-warning text-white');
            setFilterBtnState($('#btnFilterDrainaseDesa'), hasDrain, 'btn-info');
        }

        function setFilterBtnState($btn, isActive, activeColorClass) {
            if (isActive) {
                $btn.addClass('active ' + activeColorClass).removeClass('btn-outline-secondary');
                $btn.find('i').removeClass('la-circle').addClass('la-check-circle');
            } else {
                $btn.removeClass('active ' + activeColorClass).addClass('btn-outline-secondary');
                $btn.find('i').removeClass('la-check-circle').addClass('la-circle');
            }
        }

        // Modal Detail Sarana
        var saranaMap = null;
        var saranaPolyline = null;

        function openDetailSarana(id) {
            if (!id) return;
            $.getJSON('<?= base_url("psu/getDetailSarana/") ?>' + id, function(resp) {
                if (resp.success) {
                    var d = resp.data;
                    $('#btnHapusFromDetailSarana').data('id', d.id).data('nama', d.nama_sarana || '').attr('data-id', d.id).attr('data-nama', d.nama_sarana || '');
                    var isJalan = (d.jenis_sarana === 'JALAN');
                    var badgeJenis = isJalan 
                        ? '<span class=" text-dark"><i class="la la-road"></i> Jalan</span>'
                        : '<span class=" text-dark"><i class="la la-tint"></i> Drainase</span>';

                    $('#modalSaranaTitle').html(badgeJenis );

                    var konstruksi = isJalan ? (d.kondisi_eksisting || d.jenis_jalan || '-') : (d.kondisi_eksisting || '-');

                    var rowItem = function(label, valHtml) {
                        return '<tr>' +
                            '<td class="py-1 pl-0 font-weight-bold text-muted text-nowrap align-top" style="width: 140px; min-width: 140px;">' + label + '</td>' +
                            '<td class="py-1 px-1 text-center font-weight-bold text-muted align-top" style="width: 15px; min-width: 15px;">:</td>' +
                            '<td class="py-1 pr-0 text-dark font-weight-bold align-top">' + valHtml + '</td>' +
                        '</tr>';
                    };

                    var leftRows = '';
                    leftRows += rowItem('Kecamatan', (d.nama_kecamatan || '-'));
                    leftRows += rowItem('Desa', (d.nama_desa || '-'));
                    leftRows += rowItem('Alamat', (d.nama_sarana || '-'));
                    leftRows += rowItem('RT / RW', ((d.rt || '-') + ' / ' + (d.rw || '-')));
                    var pjgVal = parseFloat(d.panjang_meter || 0) || 0;
                    leftRows += rowItem('Panjang Ruas', pjgVal.toFixed(1) + ' meter');
                    var pjgPen = parseFloat(d.panjang_penanganan || 0) || 0;
                    var isPerenc = (parseInt(d.is_perencanaan || 0, 10) === 1 || d.status_asset === 'Perencanaan');
                    if (isPerenc && pjgPen > 0) {
                        var pctPlan = pjgVal > 0 ? Math.round((pjgPen / pjgVal) * 100) : 100;
                        leftRows += rowItem('Panjang Perencanaan', '<span class="badge badge-warning text-dark border border-warning font-weight-bold"><i class="la la-scissors mr-1"></i>' + pjgPen.toFixed(1) + ' m (' + pctPlan + '%)</span>');
                    }
                    var planObj = d.latest_perencanaan || d.active_riwayat;
                    if (isPerenc && planObj) {
                        var jnsRenc = isJalan ? (planObj.jenis_jalan || planObj.kondisi_eksisting || '-') : (planObj.jenis_saluran || planObj.kondisi_eksisting || '-');
                        leftRows += rowItem('Jenis Direncanakan', '<span class="badge badge-info text-white font-weight-bold">' + jnsRenc + '</span>');
                    }
                    var lbrVal = parseFloat(d.lebar_meter || 0) || 0;
                    var lbrPen = parseFloat(d.lebar_penanganan || 0) || 0;
                    if (isJalan) {
                        leftRows += rowItem('Lebar Ruas', (lbrVal > 0 ? lbrVal.toFixed(1) + ' m' : '-'));
                        if (d.status_asset === 'Perencanaan' && lbrPen > 0 && lbrPen !== lbrVal) {
                            leftRows += rowItem('Target Lebar', '<span class="badge badge-info text-white font-weight-bold"><i class="la la-expand mr-1"></i>Rencana ' + lbrPen.toFixed(1) + ' m (Asli: ' + lbrVal.toFixed(1) + ' m)</span>');
                        }
                        var luasVal = parseFloat(d.luas_m2 || 0) || 0;
                        leftRows += rowItem('Luas', (luasVal > 0 ? luasVal.toFixed(1) + ' m²' : '-'));
                        leftRows += rowItem('Ketebalan', (d.ketebalan && $.trim(d.ketebalan) !== '' ? d.ketebalan : '-'));
                    }

                    var rightRows = '';
                    rightRows += rowItem('Kondisi Eksistensi', konstruksi);
                    if (isJalan && d.jenis_jalan && d.jenis_jalan !== d.kondisi_eksisting) {
                        rightRows += rowItem('Jenis Jalan', d.jenis_jalan);
                    }
                    if (!isJalan && (d.jenis_saluran || d.tipe_saluran)) {
                        var displaySaluran = ((d.jenis_saluran && d.tipe_saluran && d.jenis_saluran !== d.tipe_saluran) ? (d.jenis_saluran + ' (' + d.tipe_saluran + ')') : (d.jenis_saluran || d.tipe_saluran));
                        rightRows += rowItem('Jenis Saluran', displaySaluran);
                    }
                    if (!isJalan && d.klasifikasi_saluran) {
                        rightRows += rowItem('Klasifikasi Saluran', d.klasifikasi_saluran);
                    }
                    if (d.kondisi && d.kondisi !== 'Belum Ada') {
                        rightRows += rowItem('Kondisi Fisik', '<span class="badge badge-info px-2 py-1">' + d.kondisi + '</span>');
                    }
                    if (d.tahun_bangun) {
                        rightRows += rowItem('Tahun Bangun', d.tahun_bangun);
                    }
                    if (d.sumber_dana || d.jumlah_dana) {
                        var sDanaVal = (d.sumber_dana || '-') + (d.jumlah_dana ? ' (Rp ' + formatRupiah(d.jumlah_dana) + ')' : '');
                        rightRows += rowItem('Sumber Dana', sDanaVal);
                    }
                    var stAsset = d.status_asset || 'Rencana';
                    if (stAsset === 'Perencanaan') stAsset = 'Rencana';
                    var stBadge = 'badge-secondary';
                    var stIcon = 'la-clock-o';
                    if (stAsset === 'Aset Pemda') {
                        stBadge = 'badge-primary';
                        stIcon = 'la-university';
                    } else if (stAsset === 'Perencanaan') {
                        stBadge = 'badge-warning text-dark border border-warning font-weight-bold';
                        stIcon = 'la-calendar-check-o';
                    } else if (stAsset === 'Aset Lainnya') {
                        stBadge = 'badge-warning text-dark';
                        stIcon = 'la-building';
                    }
                    var stRencanaBadge = (parseInt(d.is_perencanaan || 0, 10) === 1) ? ' <span class="badge badge-warning text-dark px-2 py-1 ml-1"><i class="la la-clock-o mr-1"></i>Perencanaan</span>' : '';
                    rightRows += rowItem('Status Aset', '<span class="badge ' + stBadge + ' px-2 py-1"><i class="la ' + stIcon + ' mr-1"></i>' + stAsset + '</span>' + stRencanaBadge);
                    rightRows += rowItem('Status Validasi', (d.validasi == 1 ? '<span class="badge badge-success px-2 py-1"><i class="la la-check mr-1"></i>Tervalidasi</span>' : '<span class="badge badge-secondary px-2 py-1">Pending</span>'));

                    var perencanaanAlert = '';
                    if (parseInt(d.is_perencanaan || 0, 10) === 1 || d.status_asset === 'Perencanaan') {
                        perencanaanAlert = '<div class="alert alert-warning border border-warning py-2 px-3 mb-3 rounded d-flex justify-content-between align-items-center flex-wrap" style="font-size: 13px; gap: 8px;">' +
                            '<div>' +
                                '<strong class="text-dark"><i class="la la-calendar-check-o mr-1 text-warning"></i> STATUS ASET: DALAM PERENCANAAN</strong>' +
                                '<div class="small text-muted">Sarana ini telah masuk dalam rencana kerja penanganan. Pekerjaan fisik lapangan belum diserahterimakan.</div>' +
                            '</div>' +
                            '<button type="button" class="btn btn-success btn-sm btn-round text-white font-weight-bold btn-realisasikan-sarana ml-2" data-id="' + d.id + '">' +
                                '<i class="la la-check-circle mr-1"></i> Realisasikan Fisik Selesai' +
                            '</button>' +
                        '</div>';
                    }

                    var html = perencanaanAlert + '<div class="row">' +
                        '<div class="col-md-6">' +
                            '<table class="table table-sm table-borderless mb-0" style="font-size: 13px; line-height: 1.5;">' +
                                '<tbody>' + leftRows + '</tbody>' +
                            '</table>' +
                        '</div>' +
                        '<div class="col-md-6">' +
                            '<table class="table table-sm table-borderless mb-0" style="font-size: 13px; line-height: 1.5;">' +
                                '<tbody>' + rightRows + '</tbody>' +
                            '</table>' +
                        '</div>' +
                    '</div>';

                    if (d.keterangan) {
                        html += '<div class="alert alert-light border mt-3 mb-0 p-2" style="font-size: 13px;">' +
                            '<table class="table table-sm table-borderless mb-0">' +
                                '<tbody>' +
                                    rowItem('Keterangan', d.keterangan) +
                                '</tbody>' +
                            '</table>' +
                        '</div>';
                    }

                    // Banner info link riwayat aktif
                    if (d.active_riwayat) {
                        var ar = d.active_riwayat;
                        var arTahap = (ar.status_asset === 'Perencanaan' || (ar.kegiatan && ar.kegiatan.indexOf('[PERENCANAAN]') !== -1))
                            ? 'perencanaan' : 'realisasi';
                        var arBadgeClass = arTahap === 'perencanaan' ? 'badge-warning text-dark' : 'badge-success text-white';
                        var arIcon = arTahap === 'perencanaan' ? 'la-calendar-check-o' : 'la-check-circle';
                        var arLabel = arTahap === 'perencanaan' ? 'Perencanaan' : 'Realisasi';
                        var arKeg = ar.kegiatan ? ar.kegiatan.replace('[PERENCANAAN] ', '') : '-';
                        html += '<div class="alert alert-primary border border-primary py-2 px-3 mt-3 mb-0 rounded d-flex justify-content-between align-items-center flex-wrap" style="font-size: 12px; gap: 6px; background-color: #eff6ff;">' +
                            '<div>' +
                                '<i class="la la-link mr-1 text-primary"></i>' +
                                '<strong class="text-dark">Terhubung ke Riwayat Aktif:</strong> ' +
                                '<span class="badge ' + arBadgeClass + ' ml-1"><i class="la ' + arIcon + ' mr-1"></i>' + arLabel + '</span> ' +
                                '<span class="text-muted">' + arKeg + (ar.tahun ? ' (' + ar.tahun + ')' : '') + '</span>' +
                                '<div class="text-muted mt-1" style="font-size: 11px;"><i class="la la-info-circle mr-1"></i>Ketika kondisi terkini diedit, riwayat aktif ini juga akan ikut diperbarui secara otomatis.</div>' +
                            '</div>' +
                            '<button type="button" class="btn btn-xs btn-outline-primary btn-round py-0 px-2 font-weight-bold" onclick="$(\'#tab-riwayat-link\').tab(\'show\')" title="Lihat Riwayat Aktif">' +
                                '<i class="la la-history mr-1"></i>Lihat Riwayat' +
                            '</button>' +
                        '</div>';
                    }

                    $('#saranaDetailContent').html(html);
                    currentSaranaDetail = d;
                    $('#tab-kondisi-link').tab('show');
                    loadRiwayatSarana(d.id, false);

                    var isValidated = (parseInt(d.validasi, 10) === 1);

                    $('#btnEditFromDetailSarana').toggle(Boolean(d.can_edit)).data('id', d.id);
                    $('#btnBukaRiwayatModal, #btnTambahRiwayatFromDetail').toggle(Boolean(d.can_create_history)).data('id', d.id);

                    // Button Catat Perbaikan hanya bisa diklik jika aset sudah tervalidasi
                    if (isValidated) {
                        $('#btnBukaRiwayatModal, #btnTambahRiwayatFromDetail')
                            .prop('disabled', false)
                            .removeClass('disabled')
                            .attr('title', 'Catat Perbaikan / Peningkatan');
                        $('#alertRiwayatBelumValid').hide();
                    } else {
                        $('#btnBukaRiwayatModal, #btnTambahRiwayatFromDetail')
                            .prop('disabled', true)
                            .addClass('disabled')
                            .attr('title', 'Catat Perbaikan hanya bisa diklik jika status aset sudah divalidasi');
                        $('#alertRiwayatBelumValid').show();
                    }
                    $('#modalDetailSarana').modal('show');

                    setTimeout(function() {
                        if (!saranaMap) {
                            saranaMap = L.map('saranaMapContainer', {
                                center: [-0.5, 101.5],
                                zoom: 13
                            });

                            var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap'
                            });

                            var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                                maxNativeZoom: 19, maxZoom: 22,
                                attribution: 'Tiles &copy; Esri'
                            }).addTo(saranaMap);

                            var cartoKey = <?= json_encode(defined('CARTO_API_KEY') ? CARTO_API_KEY : '') ?>;
                            var cartoUrl = 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' + (cartoKey ? '?key=' + encodeURIComponent(cartoKey) + '&api_key=' + encodeURIComponent(cartoKey) : '');
                            var cartoLight = L.tileLayer(cartoUrl, {
                                subdomains: 'abcd',
                                maxZoom: 19,
                                attribution: '&copy; CARTO'
                            });

                            var baseMaps = {


                                "Peta Standar (OSM)": osm,
                                "Peta Satelit (Esri)": esriSat,
                                "Peta Terang (Carto)": cartoLight
                            };

                            L.control.layers(PerkimBasemaps.withGoogle(baseMaps), null, { collapsed: false, position: 'topright' }).addTo(saranaMap);
                        } else {
                            saranaMap.invalidateSize();
                        }

                        if (saranaPolyline) {
                            saranaMap.removeLayer(saranaPolyline);
                            saranaPolyline = null;
                        }

                        try {
                            if (d && d.koordinat_polyline) {
                                var latLngs = (typeof parsePsuCoordsToLatLngs === 'function')
                                    ? parsePsuCoordsToLatLngs(d.koordinat_polyline)
                                    : JSON.parse(d.koordinat_polyline).map(function(c) { return [c[1], c[0]]; });

                                if (latLngs && latLngs.length > 0) {
                                    var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(d) : (d.jenis_jalan || d.jenis_saluran || d.tipe_saluran || '');
                                    var lineStyle = (typeof getPsuLineStyle === 'function') ? getPsuLineStyle(d.jenis_sarana, d.kondisi_eksisting, subJenis, d.kondisi, d.status_asset) : { color: '#047857', weight: 4, opacity: 0.9 };
                                    var colorDesc = (typeof getPsuColorDescription === 'function') ? getPsuColorDescription(d.jenis_sarana, d.kondisi_eksisting, subJenis, d.kondisi, d.status_asset) : subJenis;
                                    saranaPolyline = L.polyline(latLngs, {
                                        color: lineStyle.color,
                                        weight: lineStyle.weight,
                                        opacity: lineStyle.opacity,
                                        dashArray: lineStyle.dashArray
                                    }).addTo(saranaMap);

                                    var pjgVal = parseFloat(d.panjang_meter || 0);
                                    var popupContent = '<strong>' + (d.nama_sarana || '-') + '</strong><br>' + (isNaN(pjgVal) ? '-' : pjgVal.toFixed(1)) + ' meter<br><small class="text-muted">' + colorDesc + '</small>';
                                    saranaPolyline.bindPopup(popupContent);

                                    var bounds = saranaPolyline.getBounds();
                                    if (bounds && bounds.isValid()) {
                                        saranaMap.fitBounds(bounds, { padding: [40, 40] });
                                        var centerPt = bounds.getCenter();
                                        setTimeout(function() {
                                            if (saranaMap && saranaPolyline && centerPt) {
                                                saranaPolyline.openPopup(centerPt);
                                            }
                                        }, 100);
                                    }
                                }
                            }
                        } catch (e) {
                            console.error("Gagal render polyline:", e);
                        }
                    }, 300);
                }
            });
        }

        $(document).on('click', '.btn-detail-sarana', function() {
            openDetailSarana($(this).data('id'));
        });

        $(document).on('click', '#tableInventarisDesa tbody tr', function(e) {
            if ($(e.target).closest('button, a, input, select, .btn').length) return;
            var id = $(this).data('id');
            if (id) openDetailSarana(id);
        });

        // View Foto Lapangan
        $(document).on('click', '.btn-view-photo', function() {
            var fotos = $(this).data('fotos');
            var html = '';
            if (fotos && fotos.length > 0) {
                for (var i = 0; i < fotos.length; i++) {
                    html += '<img src="' + fotos[i] + '" class="img-fluid rounded mb-2 shadow-sm" style="max-height:420px; width:auto;"><br>';
                }
            }
            $('#photoGallery').html(html);
            $('#modalPhotoViewer').modal('show');
        });

        // Toggle Validasi
        $(document).on('click', '.btn-toggle-validasi', function() {
            var id = $(this).data('id');
            var curVal = $(this).data('val');
            var newVal = curVal == 1 ? 0 : 1;
            var confirmMsg = newVal == 1 ? 'Validasi sarana ini?' : 'Batalkan status validasi sarana ini?';

            Swal.fire({
                title: 'Konfirmasi',
                text: confirmMsg,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("psu/toggleValidasi") ?>', { id: id, validasi: newVal }, function(resp) {
                        if (resp.success) {
                            Swal.fire('Berhasil', resp.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', resp.message, 'error');
                        }
                    }, 'json');
                }
            });
        });

        // Hapus Sarana
        $(document).on('click', '.btn-hapus-sarana', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');

            Swal.fire({
                title: 'Hapus Sarana?',
                text: 'Apakah Anda yakin ingin menghapus sarana "' + nama + '"? Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Hapus Data',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("psu/hapusSarana") ?>', { id: id }, function(resp) {
                        if (resp.success) {
                            Swal.fire('Terhapus', resp.message, 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Gagal', resp.message, 'error');
                        }
                    }, 'json');
                }
            });
        });

        function openEditDesaInventaris(id, $triggerBtn) {
            var origBtnHtml = '';
            if ($triggerBtn && $triggerBtn.length) {
                origBtnHtml = $triggerBtn.html();
                $triggerBtn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i>');
            }

            $.getJSON('<?= base_url("psu/getDetailSarana/") ?>' + id, function(resp) {
                if ($triggerBtn && $triggerBtn.length) {
                    $triggerBtn.prop('disabled', false).html(origBtnHtml);
                }
                if (!resp.success || !resp.data) {
                    Swal.fire('Gagal', resp.message || 'Data sarana tidak ditemukan', 'error');
                    return;
                }
                var d = resp.data;
                if (!d.can_edit) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak untuk mengedit sarana ini.', 'warning');
                    return;
                }

                resetFormDesaInventaris();

                // Set Form Mode to EDIT
                $('#sarana_id').val(d.id);
                if (d.komersil_id && parseInt(d.komersil_id, 10) > 0) {
                    $('input[name="lokasi_psu_tipe"][value="perumahan"]').prop('checked', true).trigger('change').closest('label').addClass('active').siblings().removeClass('active');
                    $('#sarana_komersil_id').val(d.komersil_id).trigger('change');
                } else {
                    $('input[name="lokasi_psu_tipe"][value="permukiman"]').prop('checked', true).trigger('change').closest('label').addClass('active').siblings().removeClass('active');
                    $('#sarana_komersil_id').val('');
                }
                var isJalan = (d.jenis_sarana === 'JALAN');
                $('#modalTambahSaranaTitle').html('<i class="la la-edit mr-1"></i> Edit Sarana ' + (isJalan ? 'Ruas Jalan' : 'Saluran Drainase'));
                $('#btnSubmitSarana').html('<i class="la la-save"></i> Perbarui Sarana PSU');

                // Populate Form Fields
                $('#sarana_jenis_select').val(d.jenis_sarana).trigger('change');
                $('#sarana_nama_input').val(d.nama_sarana);
                $('input[name="rt"]').val(d.rt || '');
                $('input[name="rw"]').val(d.rw || '');
                $('#sarana_panjang_meter').val(d.panjang_meter || '');
                $('#sarana_lebar_meter').val(d.lebar_meter || '');
                $('#sarana_luas_m2').val(d.luas_m2 || '');

                if (isJalan) {
                    $('#sarana_kondisi_eksisting').val(d.kondisi_eksisting || 'Aspal');
                    checkKondisiEksistingVisibility();
                    if (d.jenis_jalan) {
                        $('#sarana_jenis_jalan').val(d.jenis_jalan);
                    }
                    $('#sarana_ketebalan').val(d.ketebalan || '');
                } else {
                    $('#sarana_kondisi_eksisting_drainase').val(d.kondisi_eksisting || 'Terbangun');
                    if (d.jenis_saluran) {
                        $('#sarana_jenis_saluran').val(d.jenis_saluran);
                        $('#sarana_klasifikasi_saluran').val(d.klasifikasi_saluran || 'Tidak Tahu');
                    }
                    handleTypeSaluranVisibility();
                    if (d.jenis_saluran === 'Beton Konvensional') {
                        if (['S1', 'S2', 'S3', 'S4'].includes(d.tipe_saluran)) {
                            $('#sarana_tipe_saluran_select').val(d.tipe_saluran);
                            $('#sarana_tipe_saluran_konvensional_lainnya').hide().val('');
                        } else if (d.tipe_saluran) {
                            $('#sarana_tipe_saluran_select').val('Lainnya');
                            $('#sarana_tipe_saluran_konvensional_lainnya').val(d.tipe_saluran).show();
                        }
                    } else if (d.tipe_saluran && d.jenis_saluran !== 'Pasangan Batu / Mortar') {
                        $('#sarana_tipe_saluran_manual').val(d.tipe_saluran);
                    }
                    checkDrainaseVisibility();
                }

                updateKondisiFisikOptions(d.kondisi || 'Baik');
                $('#sarana_tahun_bangun').val(d.tahun_bangun || '');
                $('#sarana_sumber_dana').val(d.sumber_dana || '');
                updateStatusAssetPreview();
                $('#sarana_jumlah_dana').val((d.jumlah_dana !== null && d.jumlah_dana !== undefined && d.jumlah_dana !== '') ? formatRupiah(d.jumlah_dana) : '');
                $('textarea[name="keterangan"]').val(d.keterangan || '');

                // Preview Foto Existing
                var $existContainer = $('#previewExistingFotoContainer');
                $existContainer.empty();
                if (d.fotos_url && d.fotos_url.length > 0) {
                    $existContainer.attr('style', 'display: flex !important; flex-wrap: wrap; gap: 8px; max-height: 120px; overflow-y: auto;');
                    $existContainer.append('<div class="w-100 text-muted small font-weight-bold mb-1"><i class="la la-image"></i> Foto tersimpan saat ini:</div>');
                    d.fotos_url.forEach(function(url) {
                        $existContainer.append(
                            '<div class="border rounded p-1 bg-white shadow-sm" style="width: 60px; height: 50px;">' +
                                '<a href="' + url + '" target="_blank">' +
                                    '<img src="' + url + '" style="width: 100%; height: 100%; object-fit: cover; border-radius: 4px;">' +
                                '</a>' +
                            '</div>'
                        );
                    });
                } else {
                    $existContainer.attr('style', 'display: none !important;');
                }

                // Buka Modal Edit
                $('#modalTambahSarana').modal('show');

                // Render polyline pada peta setelah modal selesai transisi
                $('#modalTambahSarana').one('shown.bs.modal', function() {
                    initDrawSarana();
                    // Reset semua segmen
                    drawSegments.forEach(function(seg) {
                        seg.markers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
                        if (seg.poly) drawSaranaMap.removeLayer(seg.poly);
                    });
                    drawSegments = [];
                    drawPaused = false;
                    drawSaranaPoints = [];
                    drawSaranaMarkers.forEach(function(m) { drawSaranaMap.removeLayer(m); });
                    drawSaranaMarkers = [];
                    if (drawSaranaPolyline) {
                        drawSaranaMap.removeLayer(drawSaranaPolyline);
                        drawSaranaPolyline = null;
                    }

                    if (d.koordinat_polyline) {
                        try {
                            var rawCoords = typeof d.koordinat_polyline === 'string' ? JSON.parse(d.koordinat_polyline) : d.koordinat_polyline;
                            if (Array.isArray(rawCoords) && rawCoords.length > 0) {
                                var curStyle = getActiveSaranaDrawStyle();
                                var isMulti = Array.isArray(rawCoords[0]) && Array.isArray(rawCoords[0][0]);

                                if (isMulti) {
                                    // Multi-segment: render setiap segmen ke drawSegments
                                    rawCoords.forEach(function(segPts, sIdx) {
                                        var segPoints = [];
                                        var segMarkers = [];
                                        segPts.forEach(function(c, pIdx) {
                                            var pt = L.latLng(c[1], c[0]);
                                            segPoints.push(pt);
                                            var isEnd = (pIdx === 0 || pIdx === segPts.length - 1);
                                            var m = L.circleMarker(pt, {
                                                radius: isEnd ? 7 : 5,
                                                color: '#fff',
                                                fillColor: isEnd ? '#f59e0b' : curStyle.color,
                                                fillOpacity: 1,
                                                weight: isEnd ? 3 : 2
                                            }).addTo(drawSaranaMap);
                                            if (isEnd) {
                                                m.bindTooltip(pIdx === 0 ? 'Pangkal segmen ' + (sIdx + 1) : 'Ujung segmen ' + (sIdx + 1), { permanent: false });
                                            }
                                            segMarkers.push(m);
                                        });
                                        var segPoly = (segPoints.length >= 2) ? L.polyline(segPoints, {
                                            color: curStyle.color, weight: curStyle.weight,
                                            opacity: curStyle.opacity, dashArray: curStyle.dashArray
                                        }).addTo(drawSaranaMap) : null;

                                        drawSegments.push({
                                            points: segPoints,
                                            markers: segMarkers,
                                            poly: segPoly
                                        });
                                    });
                                    drawPaused = true;
                                    updateSaranaDraw();
                                    // Fit bounds ke semua segmen
                                    var allBounds = L.latLngBounds([]);
                                    drawSegments.forEach(function(s) {
                                        if (s.poly) allBounds.extend(s.poly.getBounds());
                                    });
                                    if (allBounds.isValid()) {
                                        drawSaranaMap.fitBounds(allBounds, { padding: [40, 40] });
                                    }
                                } else {
                                    // Single segment
                                    rawCoords.forEach(function(c) {
                                        var pt = L.latLng(c[1], c[0]);
                                        drawSaranaPoints.push(pt);
                                        var m = L.circleMarker(pt, { radius: 5, color: '#fff', fillColor: curStyle.color, fillOpacity: 1, weight: 2 }).addTo(drawSaranaMap);
                                        drawSaranaMarkers.push(m);
                                    });
                                    updateSaranaDraw();
                                    if (drawSaranaPolyline) {
                                        drawSaranaMap.fitBounds(drawSaranaPolyline.getBounds(), { padding: [40, 40] });
                                    }
                                }
                            }
                        } catch(e) {
                            console.error('Error load polyline:', e);
                        }
                    }
                    if (drawSaranaMap) {
                        drawSaranaMap.invalidateSize();
                    }
                });
            }).fail(function() {
                if ($triggerBtn && $triggerBtn.length) {
                    $triggerBtn.prop('disabled', false).html(origBtnHtml);
                }
                Swal.fire('Error', 'Gagal memuat data dari server', 'error');
            });
        }

        $(document).on('click', '.btn-edit-sarana', function() {
            var id = $(this).data('id');
            openEditDesaInventaris(id, $(this));
        });

        $('#btnEditFromDetailSarana').on('click', function() {
            var id = $(this).data('id');
            if (!id) return;
            var $btn = $(this);
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Memuat...');

            if ($('#modalDetailSarana').hasClass('show')) {
                $('#modalDetailSarana').one('hidden.bs.modal', function() {
                    $btn.prop('disabled', false).html(origHtml);
                    openEditDesaInventaris(id);
                }).modal('hide');
            } else {
                $btn.prop('disabled', false).html(origHtml);
                openEditDesaInventaris(id);
            }
        });

        // =========================================================================
        // JAVASCRIPT RIWAYAT PENANGANAN & PERBAIKAN SARANA (ROAD/DRAIN LIFECYCLE)
        // =========================================================================

        var currentSaranaDetail = null;

        var cachedRiwayatDesaMap = {};

        function loadRiwayatSarana(saranaId, openTab) {
            $('#saranaRiwayatTimeline').html('<div class="text-center py-4 text-muted"><i class="la la-spinner la-spin fa-2x"></i><br>Memuat rekam jejak riwayat penanganan...</div>');

            $.getJSON('<?= base_url("psu/get_riwayat/") ?>' + saranaId, function(resp) {
                if (resp.success) {
                    currentSaranaDetail = resp.sarana;
                    if (resp.latest_perencanaan) {
                        currentSaranaDetail.latest_perencanaan = resp.latest_perencanaan;
                    }
                    var list = resp.data || [];
                    $('#badgeCountRiwayat').text(list.length);
                    cachedRiwayatDesaMap = {};

                    var isValidated = (resp.sarana && parseInt(resp.sarana.validasi, 10) === 1);
                    if (isValidated) {
                        $('#btnBukaRiwayatModal, #btnTambahRiwayatFromDetail')
                            .prop('disabled', false)
                            .removeClass('disabled')
                            .attr('title', 'Catat Perbaikan / Peningkatan');
                        $('#alertRiwayatBelumValid').hide();
                    } else {
                        $('#btnBukaRiwayatModal, #btnTambahRiwayatFromDetail')
                            .prop('disabled', true)
                            .addClass('disabled')
                            .attr('title', 'Catat Perbaikan hanya bisa diklik jika status aset sudah divalidasi');
                        $('#alertRiwayatBelumValid').show();
                    }

                    if (list.length === 0) {
                        var btnFirstHtml = '';
                        if (resp.sarana.can_create_history) {
                            btnFirstHtml = '<button type="button" class="btn btn-primary btn-sm btn-round text-white font-weight-bold" onclick="bukaModalCatatRiwayat()">' +
                                '<i class="la la-plus-circle mr-1"></i> Catat Penanganan Pertama' +
                            '</button>';
                        } else {
                            btnFirstHtml = '<button type="button" class="btn btn-secondary btn-sm btn-round text-white font-weight-bold disabled" disabled title="Catat Perbaikan hanya bisa diklik jika status aset sudah divalidasi">' +
                                '<i class="la la-lock mr-1"></i> Catat Penanganan (Menunggu Validasi)' +
                            '</button>';
                        }
                        $('#saranaRiwayatTimeline').html(
                            '<div class="text-center py-4 bg-light rounded border text-muted">' +
                                '<i class="la la-history fa-3x mb-2 d-block text-secondary"></i>' +
                                '<p class="mb-2 font-weight-bold">Belum ada catatan riwayat penanganan untuk sarana ini.</p>' +
                                btnFirstHtml +
                            '</div>'
                        );
                    } else {
                        var html = '<div class="psu-timeline">';
                        list.forEach(function(item) {
                            cachedRiwayatDesaMap[item.id] = item;
                            var keg = item.kegiatan || 'Penanganan Sarana';
                            var badgeColor = '#64748b';
                            var badgeIcon = 'la-clock-o';

                            if (keg.indexOf('Peningkatan') !== -1 || keg.indexOf('Ganti Permukaan') !== -1) {
                                badgeColor = '#1d4ed8'; // Blue
                                badgeIcon = 'la-arrow-up';
                            } else if (keg.indexOf('Rehabilitasi') !== -1 || keg.indexOf('Pemeliharaan') !== -1 || keg.indexOf('Perbaikan') !== -1 || keg.indexOf('Normalisasi') !== -1) {
                                badgeColor = '#0ea5e9'; // Cyan
                                badgeIcon = 'la-wrench';
                            } else if (keg.indexOf('Survey') !== -1) {
                                badgeColor = '#f59e0b'; // Amber
                                badgeIcon = 'la-search';
                            } else if (keg.indexOf('Awal') !== -1 || keg.indexOf('Pembangunan') !== -1) {
                                badgeColor = '#10b981'; // Green
                                badgeIcon = 'la-flag';
                            }

                            var kondBadge = 'badge-success';
                            var kondText = item.kondisi || 'Baik';
                            if (kondText.indexOf('Berat') !== -1) {
                                kondBadge = 'badge-danger';
                            } else if (kondText.indexOf('Sedang') !== -1) {
                                kondBadge = 'badge-warning text-dark';
                            } else if (kondText.indexOf('Ringan') !== -1) {
                                kondBadge = 'badge-info';
                            }

                            var fotosHtml = '';
                            if (item.fotos && item.fotos.length > 0) {
                                fotosHtml += '<div class="mt-2 d-flex flex-wrap" style="gap: 6px;">';
                                item.fotos.forEach(function(fUrl) {
                                    fotosHtml += '<img src="' + fUrl + '" class="psu-thumb-img" onclick="showPopupPhotoSingle(\'' + fUrl + '\', \'' + (item.kegiatan || 'Riwayat') + ' (' + item.tahun + ')\')" title="Klik untuk memperbesar">';
                                });
                                fotosHtml += '</div>';
                            }

                            var danaText = '-';
                            if (item.sumber_dana || item.jumlah_dana > 0) {
                                danaText = (item.sumber_dana || '-') + (item.jumlah_dana > 0 ? ' (Rp ' + formatRupiah(item.jumlah_dana) + ')' : '');
                            }

                            var stAssetHtml = '';
                            if (resp.active_riwayat && parseInt(resp.active_riwayat.id, 10) === parseInt(item.id, 10)) {
                                stAssetHtml += '<span class="badge badge-primary text-white border border-primary ml-1 font-weight-bold" style="font-size:11px;" title="Riwayat yang saat ini terhubung langsung dengan Kondisi Terkini"><i class="la la-link mr-1"></i>Aktif (Kondisi Terkini)</span>';
                            }
                            if (item.status_asset === 'Perencanaan' || keg.indexOf('PERENCANAAN') !== -1) {
                                stAssetHtml += '<span class="badge badge-warning text-dark border border-warning ml-1 font-weight-bold" style="font-size:11px;"><i class="la la-calendar-check-o mr-1"></i>Tahap Perencanaan</span>';
                            } else if (item.status_asset) {
                                stAssetHtml += '<span class="badge badge-light border text-muted ml-1" style="font-size:11px;">' + item.status_asset + '</span>';
                            }

                            var actionBtns = '';
                            if (resp.can_edit) {
                                actionBtns = '<button type="button" class="btn btn-xs btn-outline-warning btn-round btn-edit-riwayat btn-mini mr-1" data-id="' + item.id + '" title="Edit Riwayat Ini">' +
                                    '<i class="la la-edit"></i>' +
                                '</button>' +
                                '<button type="button" class="btn btn-xs btn-outline-danger btn-round btn-hapus-riwayat btn-mini" data-id="' + item.id + '" data-sarana-id="' + saranaId + '" title="Hapus Riwayat Ini">' +
                                    '<i class="la la-trash"></i>' +
                                '</button>';
                            }

                            var konstruksiLabel = (item.kondisi_eksisting || '-');
                            if (item.jenis_jalan && item.jenis_jalan !== item.kondisi_eksisting) {
                                konstruksiLabel += ' (' + item.jenis_jalan + ')';
                            } else if (item.jenis_saluran && item.jenis_saluran !== item.kondisi_eksisting) {
                                if (item.kondisi_eksisting === 'Terbangun') {
                                    konstruksiLabel = item.jenis_saluran;
                                } else {
                                    konstruksiLabel += ' (' + item.jenis_saluran + ')';
                                }
                            }
                            if (item.tipe_saluran) {
                                konstruksiLabel += ' <span class="badge badge-light border text-muted font-weight-normal">' + item.tipe_saluran + '</span>';
                            }

                            var volPanjang = parseFloat(item.panjang_penanganan || 0);
                            var totalPanjang = parseFloat((resp.sarana && resp.sarana.panjang_meter) ? resp.sarana.panjang_meter : 0);
                            var volumeBadge = '';
                            if (volPanjang > 0) {
                                if (totalPanjang > 0 && volPanjang < totalPanjang) {
                                    var pctVol = Math.round((volPanjang / totalPanjang) * 100);
                                    volumeBadge = '<span class="badge badge-warning text-dark border border-warning font-weight-bold mr-1" title="Penanganan Parsial">' +
                                        '<i class="la la-scissors mr-1"></i>Parsial ' + volPanjang + ' m / ' + totalPanjang + ' m (' + pctVol + '%)' +
                                    '</span>';
                                } else {
                                    volumeBadge = '<span class="badge badge-light border text-dark mr-1" title="Volume Ditangani">' +
                                        '<i class="la la-arrows-h mr-1"></i>Volume ' + volPanjang + ' m' +
                                    '</span>';
                                }
                            }

                            html += '<div class="psu-timeline-item">' +
                                '<div class="psu-timeline-badge" style="background-color: ' + badgeColor + ';" title="' + keg + '">' +
                                    '<i class="la ' + badgeIcon + '"></i>' +
                                '</div>' +
                                '<div class="psu-timeline-card">' +
                                    '<div class="psu-timeline-head">' +
                                        '<div class="d-flex align-items-center flex-wrap" style="gap: 6px;">' +
                                            '<span class="badge badge-dark px-2 py-1 font-weight-bold" style="font-size: 13px;">' + (item.tahun || '-') + '</span>' +
                                            '<span class="font-weight-bold text-dark" style="font-size: 14px;">' + keg + '</span>' +
                                            stAssetHtml +
                                        '</div>' +
                                        '<div>' + actionBtns + '</div>' +
                                    '</div>' +
                                    '<div class="row" style="font-size: 12.5px; line-height: 1.6;">' +
                                        '<div class="col-sm-6">' +
                                            '<div><span class="text-muted">Konstruksi:</span> <strong class="text-dark">' + konstruksiLabel + '</strong>' + (item.ketebalan ? ' <span class="badge badge-light border text-muted font-weight-normal">' + item.ketebalan + '</span>' : '') + '</div>' +
                                            '<div><span class="text-muted">Kondisi Fisik:</span> <span class="badge ' + kondBadge + ' px-2 py-1 font-weight-bold mr-1">' + kondText + '</span>' + (volumeBadge ? volumeBadge : '') + '</div>' +
                                        '</div>' +
                                        '<div class="col-sm-6">' +
                                            '<div><span class="text-muted">Sumber & Biaya:</span> <strong class="text-dark">' + danaText + '</strong></div>' +
                                            (item.tanggal_penanganan ? '<div><span class="text-muted">Tanggal:</span> ' + item.tanggal_penanganan + '</div>' : '') +
                                        '</div>' +
                                    '</div>';

                            // BANNER PAKET USULAN / DPA (MULTI-ASET MAUPUN SINGLE ASET)
                            if (item.nama_paket || item.kode_paket || item.is_multi_aset == 1) {
                                var isMulti = (item.is_multi_aset == 1);
                                var btnRealisasiPaket = '';
                                if ((item.status_asset === 'Perencanaan' || keg.indexOf('PERENCANAAN') !== -1) && resp.can_edit) {
                                    var btnTitle = isMulti ? 'Realisasikan Paket Ini' : 'Realisasikan Usulan Ini';
                                    btnRealisasiPaket = '<button type="button" class="btn btn-xs btn-success btn-round py-1 px-2 btn-trigger-realisasi-paket ml-auto font-weight-bold shadow-sm" ' +
                                        'data-sarana-id="' + saranaId + '" ' +
                                        'data-riwayat-id="' + item.id + '" ' +
                                        'data-kode-paket="' + (item.kode_paket || '') + '" ' +
                                        'data-nama-paket="' + (item.nama_paket || '') + '" ' +
                                        'data-related-ids="' + (item.related_sarana_id || '') + '">' +
                                        '<i class="la la-check-circle mr-1"></i> ' + btnTitle +
                                    '</button>';
                                }

                                if (isMulti) {
                                    var relatedHtml = '';
                                    if (item.related_sarana_list && item.related_sarana_list.length > 0) {
                                        relatedHtml = '<div class="mt-2 d-flex align-items-center flex-wrap" style="gap: 5px;">' +
                                            '<span class="text-muted small font-weight-bold"><i class="la la-cubes text-primary"></i> Aset Pasangan 1 Paket:</span> ';
                                        item.related_sarana_list.forEach(function(rel) {
                                            var iconRel = (rel.jenis_sarana === 'JALAN' ? '🛣️ JALAN' : '🌊 DRAINASE');
                                            var volDesc = '';
                                            if (rel.panjang_penanganan > 0 && parseFloat(rel.panjang_penanganan) < parseFloat(rel.panjang_meter || 0)) {
                                                volDesc = ' • Target ' + parseFloat(rel.panjang_penanganan).toFixed(0) + ' m';
                                            } else if (rel.panjang_meter > 0) {
                                                volDesc = ' • ' + parseFloat(rel.panjang_meter).toFixed(0) + ' m';
                                            }
                                            if (rel.lebar_penanganan > 0 && parseFloat(rel.lebar_penanganan) !== parseFloat(rel.lebar_meter || 0)) {
                                                volDesc += ' × ' + parseFloat(rel.lebar_penanganan).toFixed(1) + ' m';
                                            } else if (rel.lebar_meter > 0) {
                                                volDesc += ' × ' + parseFloat(rel.lebar_meter).toFixed(1) + ' m';
                                            }
                                            relatedHtml += '<button type="button" class="btn btn-xs btn-outline-primary btn-round py-0 px-2 btn-open-related-sarana font-weight-bold" data-id="' + rel.id + '" title="Klik untuk membuka ruas aset ini">' +
                                                iconRel + ': ' + (rel.nama_sarana || 'Ruas Sarana') + ' (' + (rel.nama_desa || '') + volDesc + ')' +
                                            '</button>';
                                        });
                                        relatedHtml += '</div>';
                                    }

                                    html += '<div class="alert alert-info border border-info py-2 px-3 my-2 rounded shadow-none" style="background-color: #f0f9ff;">' +
                                        '<div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">' +
                                            '<div>' +
                                                '<span class="badge badge-primary font-weight-bold mr-1"><i class="la la-link mr-1"></i>Paket Gabungan 1 DPA</span> ' +
                                                '<strong class="text-dark">' + (item.nama_paket || 'Paket Bersama') + '</strong> ' +
                                                (item.kode_paket ? '<span class="badge badge-light border text-primary font-weight-bold ml-1">' + item.kode_paket + '</span>' : '') +
                                            '</div>' +
                                            btnRealisasiPaket +
                                        '</div>' +
                                        relatedHtml +
                                    '</div>';
                                } else {
                                    html += '<div class="alert alert-light border py-1 px-3 my-2 rounded shadow-none" style="background-color: #f8fafc; font-size: 12px;">' +
                                        '<div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 6px;">' +
                                            '<div>' +
                                                '<i class="la la-folder-open text-primary mr-1"></i> ' +
                                                '<span class="text-muted">Usulan / No. DPA:</span> <strong class="text-dark">' + (item.nama_paket || '-') + '</strong> ' +
                                                (item.kode_paket ? '<span class="badge badge-light border text-primary font-weight-bold ml-1">' + item.kode_paket + '</span>' : '') +
                                            '</div>' +
                                            btnRealisasiPaket +
                                        '</div>' +
                                    '</div>';
                                }

                                if (item.penyedia_jasa || item.nomor_kontrak || (item.nilai_kontrak && parseFloat(item.nilai_kontrak) > 0)) {
                                    html += '<div class="small text-muted mb-2 px-2 py-1 rounded bg-white border" style="font-size: 11.5px;">' +
                                        (item.penyedia_jasa ? '<span class="mr-3"><i class="la la-building text-primary mr-1"></i>Pelaksana: <strong class="text-dark">' + item.penyedia_jasa + '</strong></span>' : '') +
                                        (item.nomor_kontrak ? '<span class="mr-3"><i class="la la-file-text-o text-muted mr-1"></i>No. Kontrak: <span class="font-monospace text-dark">' + item.nomor_kontrak + '</span></span>' : '') +
                                        (item.nilai_kontrak && parseFloat(item.nilai_kontrak) > 0 ? '<span class="text-success font-weight-bold"><i class="la la-money mr-1"></i>Rp ' + Number(item.nilai_kontrak).toLocaleString("id-ID") + '</span>' : '') +
                                    '</div>';
                                }
                            }

                            html += (item.keterangan ? '<div class="alert alert-light border mt-2 mb-0 py-1 px-2 text-muted" style="font-size: 12px;"><i class="la la-info-circle mr-1 text-primary"></i>' + item.keterangan + '</div>' : '') +
                                    fotosHtml +
                                '</div>' +
                            '</div>';
                        });
                        html += '</div>';
                        $('#saranaRiwayatTimeline').html(html);
                    }

                    if (openTab) {
                        $('#tab-riwayat-link').tab('show');
                    }
                } else {
                    $('#saranaRiwayatTimeline').html('<div class="alert alert-danger p-2 small">' + (resp.message || 'Gagal memuat riwayat') + '</div>');
                }
            });
        }

        function showPopupPhotoSingle(url, title) {
            $('#photoGallery').html('<img src="' + url + '" class="img-fluid rounded shadow-sm" style="max-height: 480px; width: auto;">');
            $('#modalPhotoViewer .modal-title').text(title || 'Dokumentasi Foto');
            $('#modalPhotoViewer').modal('show');
        }

        // Cache kandidat sarana & package map untuk pengaturan volume aset pasangan
        var cachedCandidatesMap = {};
        var currentPackageMap = {};

        var miniMapsRel = {};

        function renderRelatedSaranaVolumeCards(selectedIds) {
            var $wrapper = $('#wrapperRelatedSaranaVolumes');
            var $container = $('#containerRelatedSaranaVolumes');
            if (!selectedIds || selectedIds.length === 0) {
                $wrapper.hide();
                for (var k in miniMapsRel) {
                    try { miniMapsRel[k].map.remove(); } catch(e) {}
                }
                miniMapsRel = {};
                $container.empty();
                return;
            }
            $wrapper.show();

            // Hapus card yang sudah di-unselect
            $container.children('.card-related-item').each(function() {
                var cardId = $(this).data('id');
                if (selectedIds.indexOf(cardId.toString()) === -1 && selectedIds.indexOf(parseInt(cardId)) === -1) {
                    if (miniMapsRel[cardId]) {
                        try { miniMapsRel[cardId].map.remove(); } catch(e) {}
                        delete miniMapsRel[cardId];
                    }
                    $(this).remove();
                }
            });

            // Tambahkan card untuk aset yang baru dipilih
            selectedIds.forEach(function(sId) {
                var numId = parseInt(sId);
                if ($('#card_rel_' + numId).length === 0 && cachedCandidatesMap[numId]) {
                    var c = cachedCandidatesMap[numId];
                    var jns = (c.jenis_sarana === 'JALAN' ? 'Jalan' : 'Drainase');
                    var jnsBadge = (c.jenis_sarana === 'JALAN' ? 'badge-warning text-white' : 'badge-info text-white');
                    var cPanjang = c.panjang_meter ? parseFloat(c.panjang_meter).toFixed(1) : '0';
                    var cLebar = c.lebar_meter ? parseFloat(c.lebar_meter).toFixed(1) : '0';

                    // Ambil target panjang penanganan dari perencanaan (prioritas currentPackageMap atau c.panjang_penanganan)
                    var targetP = null;
                    if (currentPackageMap[numId] && currentPackageMap[numId].panjang_penanganan > 0) {
                        targetP = currentPackageMap[numId].panjang_penanganan;
                    } else if (currentPackageMap[numId.toString()] && currentPackageMap[numId.toString()].panjang_penanganan > 0) {
                        targetP = currentPackageMap[numId.toString()].panjang_penanganan;
                    } else if (c.panjang_penanganan > 0) {
                        targetP = c.panjang_penanganan;
                    } else if (c.panjang_meter > 0) {
                        targetP = c.panjang_meter;
                    }

                    // Ambil target lebar penanganan dari perencanaan
                    var targetL = null;
                    if (currentPackageMap[numId] && currentPackageMap[numId].lebar_penanganan > 0) {
                        targetL = currentPackageMap[numId].lebar_penanganan;
                    } else if (currentPackageMap[numId.toString()] && currentPackageMap[numId.toString()].lebar_penanganan > 0) {
                        targetL = currentPackageMap[numId.toString()].lebar_penanganan;
                    } else if (c.lebar_penanganan > 0) {
                        targetL = c.lebar_penanganan;
                    } else if (c.lebar_meter > 0) {
                        targetL = c.lebar_meter;
                    }

                    var initPanjang = (targetP !== null && targetP !== '') ? parseFloat(targetP) : '';
                    var initLebar   = (targetL !== null && targetL !== '') ? parseFloat(targetL) : '';

                    var cardHtml = '<div class="card border rounded mb-2 bg-white p-2 shadow-sm card-related-item" id="card_rel_' + numId + '" data-id="' + numId + '" style="border-color: #cbd5e1 !important;">' +
                        '<input type="hidden" name="related_sarana_ids[]" value="' + numId + '">' +
                        '<div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">' +
                            '<div class="font-weight-bold small text-dark text-truncate mr-2">' +
                                '<span class="badge ' + jnsBadge + ' mr-1">' + jns + '</span> <strong>' + c.nama_sarana + '</strong> <small class="text-muted">(' + (c.nama_desa || '-') + ')</small>' +
                            '</div>' +
                            '<span class="badge badge-light border text-muted font-weight-normal text-nowrap">Kondisi: ' + (c.kondisi_eksisting || '-') + ' (' + (c.kondisi || 'Baik') + ')</span>' +
                        '</div>' +
                        '<div class="row">' +
                            '<div class="col-md-6 col-sm-6">' +
                                '<div class="form-group p-0 mb-1">' +
                                    '<label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center mb-1">' +
                                        '<span><i class="la la-arrows-h text-primary mr-1"></i> Panjang <span class="text-danger">*</span></span>' +
                                        '<small class="text-muted">Total Ruas: ' + cPanjang + ' m</small>' +
                                    '</label>' +
                                    '<div class="input-group input-group-sm">' +
                                        '<input type="number" step="0.1" class="form-control form-control-sm font-weight-bold text-primary input-related-panjang" ' +
                                            'name="related_panjang[' + numId + ']" id="related_panjang_' + numId + '" ' +
                                            'data-id="' + numId + '" data-total="' + (c.panjang_meter || 0) + '" ' +
                                            'value="' + initPanjang + '" placeholder="0" required>' +
                                        '<div class="input-group-append">' +
                                            '<span class="input-group-text bg-white text-muted">meter</span>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div class="col-md-6 col-sm-6">' +
                                '<div class="form-group p-0 mb-1">' +
                                    '<label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center mb-1">' +
                                        '<span><i class="la la-arrows-v text-primary mr-1"></i> Lebar</span>' +
                                        '<small class="text-muted">Lebar Asli: ' + cLebar + ' m</small>' +
                                    '</label>' +
                                    '<div class="input-group input-group-sm">' +
                                        '<input type="number" step="0.1" class="form-control form-control-sm font-weight-bold text-info input-related-lebar" ' +
                                            'name="related_lebar[' + numId + ']" id="related_lebar_' + numId + '" ' +
                                            'data-id="' + numId + '" data-total="' + (c.lebar_meter || 0) + '" ' +
                                            'value="' + initLebar + '" placeholder="0">' +
                                        '<div class="input-group-append">' +
                                            '<span class="input-group-text bg-white text-muted">meter</span>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                        '<div class="notice-related-partial mt-2 py-1 px-2 rounded" id="notice_rel_' + numId + '" style="font-size: 11px; display: none;"></div>' +
                        '<!-- KOTAK PENGATURAN PECAH RUAS OTOMATIS ASET PASANGAN -->' +
                        '<div id="box_split_rel_' + numId + '" class="box-split-rel card border rounded mt-2 mb-1 bg-white shadow-sm" style="display: none; border-color: #f59e0b !important;">' +
                            '<div class="card-header bg-light py-1 px-2 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #fed7aa;">' +
                                '<div class="custom-control custom-checkbox">' +
                                    '<input type="checkbox" class="custom-control-input check-split-rel" id="check_split_rel_' + numId + '" name="related_is_split[' + numId + ']" value="1" data-id="' + numId + '" checked>' +
                                    '<label class="custom-control-label font-weight-bold text-dark" for="check_split_rel_' + numId + '" style="cursor: pointer; font-size: 11.5px;">' +
                                        '<i class="la la-scissors text-warning mr-1 font-weight-bold"></i> Pecah Ruas Otomatis di Peta (Auto-Split Polyline)' +
                                    '</label>' +
                                '</div>' +
                                '<span class="badge badge-warning text-dark font-weight-bold" style="font-size: 9.5px;"><i class="la la-magic mr-1"></i> Rekomendasi GIS</span>' +
                            '</div>' +
                            '<div class="card-body p-2" id="body_split_rel_' + numId + '">' +
                                '<p class="text-muted small mb-2" style="font-size: 11px; line-height: 1.4;">' +
                                    'Realisasi parsial. Ruas dipecah menjadi <strong class="text-success">Segmen 1</strong> (<span id="text_split_rel_target_' + numId + '" class="text-primary font-weight-bold">0 m</span> baru) dan <strong class="text-warning">Segmen 2</strong> (<span id="text_split_rel_sisa_' + numId + '" class="text-warning font-weight-bold">0 m</span> sisa lama).' +
                                '</p>' +
                                '<label class="font-weight-bold text-dark mb-1 d-block" style="font-size: 11px;">' +
                                    '<i class="la la-compass text-primary mr-1"></i> Tentukan Titik Awal Pengerjaan Fisik:' +
                                '</label>' +
                                '<div class="row no-gutters mb-2">' +
                                    '<div class="col-4 pr-1">' +
                                        '<div class="custom-control custom-radio p-1 rounded border bg-light h-100" style="cursor: pointer;">' +
                                            '<input type="radio" id="split_rel_arah_pangkal_' + numId + '" name="related_split_arah[' + numId + ']" value="pangkal" class="custom-control-input radio-split-rel" data-id="' + numId + '" checked>' +
                                            '<label class="custom-control-label font-weight-bold text-dark small" for="split_rel_arah_pangkal_' + numId + '" style="cursor: pointer; font-size: 10px;">' +
                                                '<span class="badge badge-success text-white">[A] Pangkal</span>' +
                                                '<small class="d-block text-muted font-weight-normal mt-1">STA 0 ➔</small>' +
                                            '</label>' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="col-4 px-1">' +
                                        '<div class="custom-control custom-radio p-1 rounded border bg-light h-100" style="cursor: pointer;">' +
                                            '<input type="radio" id="split_rel_arah_tengah_' + numId + '" name="related_split_arah[' + numId + ']" value="tengah" class="custom-control-input radio-split-rel" data-id="' + numId + '">' +
                                            '<label class="custom-control-label font-weight-bold text-dark small" for="split_rel_arah_tengah_' + numId + '" style="cursor: pointer; font-size: 10px;">' +
                                                '<span class="badge badge-primary text-white">[C] Tengah</span>' +
                                                '<small class="d-block text-muted font-weight-normal mt-1">3 Segmen</small>' +
                                            '</label>' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="col-4 pl-1">' +
                                        '<div class="custom-control custom-radio p-1 rounded border bg-light h-100" style="cursor: pointer;">' +
                                            '<input type="radio" id="split_rel_arah_ujung_' + numId + '" name="related_split_arah[' + numId + ']" value="ujung" class="custom-control-input radio-split-rel" data-id="' + numId + '">' +
                                            '<label class="custom-control-label font-weight-bold text-dark small" for="split_rel_arah_ujung_' + numId + '" style="cursor: pointer; font-size: 10px;">' +
                                                '<span class="badge badge-danger text-white">[B] Ujung</span>' +
                                                '<small class="d-block text-muted font-weight-normal mt-1">STA Akhir ➔</small>' +
                                            '</label>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                                '<div id="wrapper_split_rel_start_' + numId + '" class="p-1 mb-2 rounded bg-light border border-primary wrapper-split-rel-start" style="display: none; font-size: 11px;">' +
                                    '<div class="mb-1"><span class="badge badge-info text-white font-weight-normal py-1 px-2" style="font-size: 10px;"><i class="la la-hand-pointer-o mr-1"></i> Klik garis jalan di peta / geser pin biru untuk pilih titik awal</span></div>' +
                                    '<div class="input-group input-group-sm mb-1">' +
                                        '<div class="input-group-prepend"><span class="input-group-text bg-white text-muted">Mulai meter ke-</span></div>' +
                                        '<input type="number" step="0.1" min="0" class="form-control form-control-sm font-weight-bold text-primary input-related-split-start" id="split_rel_start_' + numId + '" name="related_split_start[' + numId + ']" data-id="' + numId + '" value="0" placeholder="0">' +
                                        '<div class="input-group-append"><span class="input-group-text bg-white text-muted">dari STA 0</span></div>' +
                                    '</div>' +
                                    '<small class="text-muted d-block" id="text_split_rel_tengah_desc_' + numId + '" style="font-size: 10.5px; line-height: 1.4;"></small>' +
                                '</div>' +
                                '<div class="position-relative border rounded overflow-hidden shadow-sm" style="height: 140px; width: 100%; border-color: #cbd5e1 !important;">' +
                                    '<div id="miniMapSplitRel_' + numId + '" style="height: 100%; width: 100%;"></div>' +
                                    '<div class="position-absolute py-1 px-2 rounded bg-white border shadow-sm d-flex align-items-center flex-wrap" style="bottom: 4px; left: 4px; z-index: 1000; font-size: 9.5px; gap: 4px;">' +
                                        '<span><span class="badge badge-success">A</span> STA 0</span>' +
                                        '<span><span class="badge badge-primary"><i class="la la-map-pin"></i></span> Mulai</span>' +
                                        '<span><span class="badge badge-danger">B</span> Ujung</span>' +
                                        '<span class="badge badge-dark">■ Baru</span>' +
                                        '<span class="badge badge-warning text-dark border">■ Sisa</span>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</div>';

                    $container.append(cardHtml);
                    updateNoticeRelated(numId);
                }
            });
        }

        function renderMiniMapSplitRel(numId) {
            var c = cachedCandidatesMap[numId];
            if (!c || !c.koordinat_polyline) return;

            var coords = null;
            try {
                coords = (typeof flattenPsuCoords === 'function') 
                    ? flattenPsuCoords(c.koordinat_polyline)
                    : (typeof c.koordinat_polyline === 'string' ? JSON.parse(c.koordinat_polyline) : c.koordinat_polyline);
            } catch(e) {
                return;
            }
            if (!coords || coords.length < 2) return;

            var $inputPjg = $('#related_panjang_' + numId);
            var curP = parseFloat($inputPjg.val()) || 0;
            var totalP = parseFloat(c.panjang_meter || 0);
            var arah = $('input[name="related_split_arah[' + numId + ']"]:checked').val() || 'pangkal';

            if (arah === 'tengah') {
                $('#wrapper_split_rel_start_' + numId).show();
                var $startInput = $('#split_rel_start_' + numId);
                var curStartVal = parseFloat($startInput.val());
                var maxStart = Math.max(0, totalP - curP);
                $startInput.attr('max', maxStart);

                if (isNaN(curStartVal) || curStartVal < 0 || (curStartVal === 0 && maxStart > 0)) {
                    curStartVal = Math.round((maxStart / 2) * 10) / 10;
                    $startInput.val(curStartVal);
                } else if (curStartVal > maxStart) {
                    curStartVal = maxStart;
                    $startInput.val(curStartVal);
                }
            } else {
                $('#wrapper_split_rel_start_' + numId).hide();
            }

            var mapObj = miniMapsRel[numId];
            if (!mapObj) {
                var mapEl = document.getElementById('miniMapSplitRel_' + numId);
                if (!mapEl) return;
                var newMap = L.map('miniMapSplitRel_' + numId, {
                    attributionControl: true,
                    zoomControl: true,
                    maxZoom: 20
                });
                var miniRelEsri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 22, attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community' }).addTo(newMap);

                var miniRelOsm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 });
                var miniRelCarto = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { subdomains: 'abcd', maxZoom: 19 });
                L.control.layers(PerkimBasemaps.withGoogle({

                    'Satelit (Esri)': miniRelEsri,
                    'Peta (OSM)': miniRelOsm,
                    'Terang (Carto)': miniRelCarto
                }), null, { collapsed: true, position: 'topright' }).addTo(newMap);
                var lg = L.layerGroup().addTo(newMap);
                newMap.on('click', function(e) {
                    handleMiniMapSplitRelClick(numId, e.latlng);
                });
                miniMapsRel[numId] = { map: newMap, layerGroup: lg };
                mapObj = miniMapsRel[numId];
            }

            mapObj.layerGroup.clearLayers();

            if (arah === 'tengah') {
                $('#miniMapSplitRel_' + numId).css('cursor', 'crosshair');
                var splitStart = parseFloat($('#split_rel_start_' + numId).val()) || 0;
                var midRes = splitPolylineMiddleGeodesicJS(coords, splitStart, curP);

                // Garis Segmen 1: Sisa Pangkal (Orange putus-putus)
                if (midRes.sisa_awal && midRes.sisa_awal.length >= 2) {
                    var latLngsAwal = midRes.sisa_awal.map(function(pt) { return [pt[1], pt[0]]; });
                    var polyAwal = L.polyline(latLngsAwal, {
                        color: '#f59e0b',
                        weight: 4,
                        opacity: 0.95,
                        dashArray: '5, 5'
                    }).addTo(mapObj.layerGroup);
                    polyAwal.bindTooltip('Segmen 1 (Sisa Pangkal: ' + midRes.len_awal + ' m)<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                    polyAwal.on('click', function(e) { handleMiniMapSplitRelClick(numId, e.latlng); });
                }

                // Garis Segmen 2: Fisik Baru Tengah (Hitam Solid)
                var latLngsTengah = midRes.tertangani.map(function(pt) { return [pt[1], pt[0]]; });
                var polyTengah = L.polyline(latLngsTengah, {
                    color: '#0f172a',
                    weight: 5,
                    opacity: 0.95
                }).addTo(mapObj.layerGroup);
                polyTengah.bindTooltip('Segmen 2 (Fisik Baru: ' + curP + ' m)<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                polyTengah.on('click', function(e) { handleMiniMapSplitRelClick(numId, e.latlng); });

                // Garis Segmen 3: Sisa Ujung (Orange putus-putus)
                if (midRes.sisa_akhir && midRes.sisa_akhir.length >= 2) {
                    var latLngsAkhir = midRes.sisa_akhir.map(function(pt) { return [pt[1], pt[0]]; });
                    var polyAkhir = L.polyline(latLngsAkhir, {
                        color: '#f59e0b',
                        weight: 4,
                        opacity: 0.95,
                        dashArray: '5, 5'
                    }).addTo(mapObj.layerGroup);
                    polyAkhir.bindTooltip('Segmen 3 (Sisa Ujung: ' + midRes.len_akhir + ' m)<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                    polyAkhir.on('click', function(e) { handleMiniMapSplitRelClick(numId, e.latlng); });
                }

                // Marker Pin Titik Mulai (Biru) - Draggable & Interaktif
                if (midRes.tertangani && midRes.tertangani.length > 0) {
                    var ptMulaiRel = midRes.tertangani[0];
                    var iconMulaiRel = L.divIcon({
                        className: 'custom-div-icon',
                        html: '<div style="background-color: #2563eb; color: white; font-weight: bold; font-size: 10px; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 1px 4px rgba(0,0,0,0.4); cursor: move;"><i class="la la-map-pin"></i></div>',
                        iconSize: [22, 22],
                        iconAnchor: [11, 11]
                    });
                    var markerMulaiRel = L.marker([ptMulaiRel[1], ptMulaiRel[0]], {
                        icon: iconMulaiRel,
                        draggable: true,
                        zIndexOffset: 1000
                    }).addTo(mapObj.layerGroup);

                    markerMulaiRel.bindTooltip('<strong>Mulai: STA ' + splitStart.toFixed(1) + ' m</strong><br><small>Klik peta atau geser pin ini</small>', {
                        permanent: false,
                        direction: 'top',
                        offset: [0, -10]
                    });

                    markerMulaiRel.on('dragend', function(e) {
                        handleMiniMapSplitRelClick(numId, e.target.getLatLng());
                    });
                }

                var endSTA = (midRes.len_awal + curP).toFixed(1);
                $('#text_split_rel_tengah_desc_' + numId).html(
                    '• Sisa Pangkal (Segmen 1): <strong>0 s/d ' + midRes.len_awal + ' m</strong><br>' +
                    '• Fisik Baru (Segmen 2): <strong>' + midRes.len_awal + ' s/d ' + endSTA + ' m</strong> (' + curP + ' m Baru)<br>' +
                    '• Sisa Ujung (Segmen 3): <strong>' + endSTA + ' s/d ' + totalP.toFixed(1) + ' m</strong>'
                );

            } else {
                $('#miniMapSplitRel_' + numId).css('cursor', '');
                var splitRes = splitPolylineGeodesicJS(coords, curP, arah);
                var latLngsTertangani = splitRes.tertangani.map(function(pt) { return [pt[1], pt[0]]; });
                var latLngsSisa = splitRes.sisa.map(function(pt) { return [pt[1], pt[0]]; });

                // Garis Segmen 1 (Tertangani - hitam solid)
                var polyTertangani = L.polyline(latLngsTertangani, {
                    color: '#0f172a',
                    weight: 5,
                    opacity: 0.95
                }).addTo(mapObj.layerGroup);
                polyTertangani.bindTooltip('Segmen 1 (Baru: ' + curP + ' m)', { sticky: true });

                // Garis Segmen 2 (Sisa - oranye putus-putus)
                var polySisa = L.polyline(latLngsSisa, {
                    color: '#f59e0b',
                    weight: 4,
                    opacity: 0.95,
                    dashArray: '5, 5'
                }).addTo(mapObj.layerGroup);
                var sisaP = (totalP - curP).toFixed(1);
                polySisa.bindTooltip('Segmen 2 (Sisa Lama: ' + sisaP + ' m)', { sticky: true });
            }

            // Marker Titik Pangkal [A]
            var ptAwal = coords[0];
            var iconA = L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #10b981; color: white; font-weight: bold; font-size: 10px; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 1px 3px rgba(0,0,0,0.4);">A</div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });
            L.marker([ptAwal[1], ptAwal[0]], { icon: iconA }).addTo(mapObj.layerGroup)
                .bindTooltip('<strong>[A] STA 0</strong>', { permanent: true, direction: 'top', offset: [0, -8] });

            // Marker Titik Ujung [B]
            var ptAkhir = coords[coords.length - 1];
            var iconB = L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #ef4444; color: white; font-weight: bold; font-size: 10px; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 1px 3px rgba(0,0,0,0.4);">B</div>',
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });
            L.marker([ptAkhir[1], ptAkhir[0]], { icon: iconB }).addTo(mapObj.layerGroup)
                .bindTooltip('<strong>[B] Ujung</strong>', { permanent: true, direction: 'top', offset: [0, -8] });

            var fullLatLngs = coords.map(function(pt) { return [pt[1], pt[0]]; });
            var bounds = L.latLngBounds(fullLatLngs);
            mapObj.map.fitBounds(bounds, { padding: [20, 20] });

            setTimeout(function() {
                if (mapObj && mapObj.map) mapObj.map.invalidateSize();
            }, 150);
        }

        function handleMiniMapSplitRelClick(numId, latlng) {
            var arah = $('input[name="related_split_arah[' + numId + ']"]:checked').val() || 'pangkal';
            if (arah !== 'tengah') return;

            var c = cachedCandidatesMap[numId];
            if (!c || !c.koordinat_polyline) return;
            var coords = null;
            try {
                coords = (typeof flattenPsuCoords === 'function') 
                    ? flattenPsuCoords(c.koordinat_polyline)
                    : (typeof c.koordinat_polyline === 'string' ? JSON.parse(c.koordinat_polyline) : c.koordinat_polyline);
            } catch(e) { return; }
            if (!coords || coords.length < 2) return;

            var snap = findSnapPointAndDistanceOnPolyline(coords, latlng.lat, latlng.lng);
            var totalP = parseFloat(c.panjang_meter || 0);
            var curP = parseFloat($('#related_panjang_' + numId).val()) || 0;
            var maxStart = Math.max(0, totalP - curP);

            var chosenStart = Math.min(snap.distance, maxStart);
            chosenStart = Math.max(0, chosenStart);
            chosenStart = Math.round(chosenStart * 10) / 10;

            $('#split_rel_start_' + numId).val(chosenStart);
            renderMiniMapSplitRel(numId);
        }

        function updateNoticeRelated(id) {
            var $inputPjg = $('#related_panjang_' + id);
            var $inputLbr = $('#related_lebar_' + id);
            var totalP = parseFloat($inputPjg.data('total') || 0);
            var curP = parseFloat($inputPjg.val());
            var totalL = parseFloat($inputLbr.data('total') || 0);
            var curL = parseFloat($inputLbr.val());
            var $notice = $('#notice_rel_' + id);

            var pjgMsg = '';
            var isPartial = false;
            if (!isNaN(curP) && curP > 0 && totalP > 0) {
                if (curP < totalP) {
                    isPartial = true;
                    var sisa = (totalP - curP).toFixed(1);
                    var pct = Math.round((curP / totalP) * 100);
                    pjgMsg = '<i class="la la-scissors text-warning mr-1 font-weight-bold"></i> <strong>Penanganan Parsial (' + pct + '%):</strong> Diusulkan penanganan <strong>' + curP + ' m</strong> dari total ruas <strong>' + totalP + ' m</strong>. Sisa <strong>' + sisa + ' m</strong> belum tertangani (tetap kondisi eksisting).';
                } else if (curP > totalP) {
                    pjgMsg = '<i class="la la-plus-circle text-primary mr-1 font-weight-bold"></i> <strong>Perpanjangan:</strong> Target penanganan (' + curP + ' m) melebihi panjang ruas awal (' + totalP + ' m).';
                } else {
                    pjgMsg = '<i class="la la-check-circle text-success mr-1 font-weight-bold"></i> <strong>Penanganan Penuh (100%):</strong> Menangani seluruh panjang ruas aset (' + totalP + ' m).';
                }
            }

            var lbrMsg = '';
            if (!isNaN(curL) && curL > 0 && totalL > 0) {
                if (curL > totalL) {
                    var diff = (curL - totalL).toFixed(1);
                    lbrMsg = '<i class="la la-expand text-info ml-2 mr-1 font-weight-bold"></i> <strong>Pelebaran +' + diff + ' m:</strong> Dari lebar asli ' + totalL + ' m menjadi <strong>' + curL + ' m</strong>.';
                } else if (curL < totalL) {
                    lbrMsg = '<span class="text-muted ml-2">Lebar: ' + curL + ' m (Asli: ' + totalL + ' m)</span>';
                }
            }

            if (pjgMsg || lbrMsg) {
                $notice.removeClass('alert-warning text-dark border-warning alert-success text-success border-success alert-info text-primary border-info')
                    .addClass(isPartial ? 'alert-warning text-dark border border-warning' : 'alert-success text-success border border-success')
                    .html(pjgMsg + (pjgMsg && lbrMsg ? '<br>' : '') + lbrMsg)
                    .show();
            } else {
                $notice.hide();
            }

            // Cek apakah mode Realisasi Parsial untuk mengaktifkan Kotak Pemecahan Ruas (Auto-Split Polyline) Pasangan
            var isRealMode = $('#tahap_realisasi').is(':checked');
            var c = cachedCandidatesMap[id];
            var hasCoords = (c && c.koordinat_polyline);

            if (isRealMode && isPartial && hasCoords) {
                $('#box_split_rel_' + id).show();
                $('#text_split_rel_target_' + id).text(curP + ' m');
                var sisaP = (totalP - curP).toFixed(1);
                $('#text_split_rel_sisa_' + id).text(sisaP + ' m');
                renderMiniMapSplitRel(id);
            } else {
                $('#box_split_rel_' + id).hide();
            }
        }

        // Listener otomatis kalkulasi target panjang & lebar untuk aset pasangan
        $(document).on('input keyup change', '.input-related-panjang, .input-related-lebar', function() {
            var id = $(this).data('id');
            updateNoticeRelated(id);
        });

        $(document).on('change', '.radio-split-rel', function() {
            var id = $(this).data('id');
            renderMiniMapSplitRel(id);
        });

        $(document).on('input keyup change', '.input-related-split-start', function() {
            var id = $(this).data('id');
            renderMiniMapSplitRel(id);
        });

        $(document).on('change', '.check-split-rel', function() {
            var id = $(this).data('id');
            if ($(this).is(':checked')) {
                $('#body_split_rel_' + id).slideDown(150);
                renderMiniMapSplitRel(id);
            } else {
                $('#body_split_rel_' + id).slideUp(150);
            }
        });

        // Mengambil daftar sarana lain untuk dipilih sebagai pasangan 1 paket DPA
        function loadCandidateSaranaRelation(saranaId, selectedIds, prePackageMap) {
            currentPackageMap = prePackageMap || {};
            var $select = $('#riwayat_related_sarana_ids');
            $select.empty().append('<option value="" disabled>Memuat daftar aset pasangan...</option>');
            $('#containerRelatedSaranaVolumes').empty();
            $('#wrapperRelatedSaranaVolumes').hide();

            $.getJSON('<?= base_url("psu/get_candidate_sarana_relation/") ?>' + saranaId, function(resp) {
                $select.empty();
                cachedCandidatesMap = {};
                var selArray = [];
                if (resp.success && resp.candidates && resp.candidates.length > 0) {
                    selArray = selectedIds && $('#riwayat_is_multi_aset').is(':checked') ? selectedIds.map(function(id) { return parseInt(id, 10); }) : [];
                    resp.candidates.forEach(function(c) {
                        cachedCandidatesMap[parseInt(c.id)] = c;
                        var jns = (c.jenis_sarana === 'JALAN' ? '🛣️ JALAN' : '🌊 DRAINASE');
                        var pjg = c.panjang_meter ? ' (' + parseFloat(c.panjang_meter).toFixed(0) + ' m)' : '';
                        var text = '[' + jns + '] ' + c.nama_sarana + pjg + ' (' + c.nama_desa + (c.rt ? ', RT ' + c.rt : '') + ') - ' + (c.kondisi_eksisting || '-') + ' (' + (c.kondisi || 'Baik') + ')';
                        var opt = $('<option>', {
                            value: c.id,
                            text: text
                        });
                        if (selArray.indexOf(parseInt(c.id)) !== -1) {
                            opt.prop('selected', true);
                        }
                        $select.append(opt);
                    });
                    $('#labelCountAsetPasangan').text(resp.candidates.length + ' aset lain tersedia');
                    renderRelatedSaranaVolumeCards(selArray);
                } else {
                    $select.append('<option value="" disabled>Tidak ada aset lain dalam wilayah ini</option>');
                    $('#labelCountAsetPasangan').text('0 aset tersedia');
                }

                if ($.fn.select2) {
                    $select.select2({
                        placeholder: "-- Klik untuk memilih 1 atau lebih aset yang dikerjakan bersama --",
                        allowClear: true,
                        dropdownParent: $('#modalTambahRiwayat')
                    }).off('change.relVolumes').on('change.relVolumes', function() {
                        var curSel = $(this).val() || [];
                        renderRelatedSaranaVolumeCards(curSel);
                    });
                    $select.val(selArray.map(function(x){ return x.toString(); })).trigger('change.select2');
                }
            }).fail(function() {
                $select.empty().append('<option value="" disabled>Gagal memuat daftar aset</option>');
            });
        }

        var currentModalPlanData = null;

        function bukaModalCatatRiwayat(preSarana, modeTahap, preKodePaket, preNamaPaket, preRelatedIds, preRiwayatPlan) {
            var s = preSarana || currentSaranaDetail;
            if (!s) {
                Swal.fire('Info', 'Pilih sarana terlebih dahulu', 'info');
                return;
            }

            if (!s.can_create_history) {
                Swal.fire('Akses ditolak', 'Mencatat penanganan memerlukan izin Create dan sarana yang telah divalidasi.', 'warning');
                return;
            }

            if (parseInt(s.validasi, 10) !== 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aset Belum Divalidasi',
                    text: 'Catat Perbaikan hanya bisa diklik jika status aset sudah divalidasi.'
                });
                return;
            }

            $('#formTambahRiwayat')[0].reset();
            $('#riwayat_sarana_id').val(s.id);
            $('#riwayat_id').val('');
            $('#previewFotoRiwayatContainer').empty().hide();
            $('#labelCountFotoRiwayat').text('0 foto');
            $('#labelFotoRiwayatCustom').text('Pilih foto dokumen / visual kondisi...');
            $('#alertRealisasiOtomatis').hide();
            selectedSplitSegmentIndex = 0;
            $('#split_segment_index').val(0);

            // Cari data perencanaan jika tersedia (dari objek langsung, s.latest_perencanaan, atau cache timeline)
            var plan = preRiwayatPlan || s.latest_perencanaan || null;
            if (!plan && typeof cachedRiwayatDesaMap !== 'undefined') {
                for (var k in cachedRiwayatDesaMap) {
                    var r = cachedRiwayatDesaMap[k];
                    if (r && (r.status_asset === 'Perencanaan' || (r.kegiatan && r.kegiatan.indexOf('PERENCANAAN') !== -1))) {
                        plan = r;
                        break;
                    }
                }
            }
            currentModalPlanData = plan;

            if (plan) {
                if (!preKodePaket && plan.kode_paket) preKodePaket = plan.kode_paket;
                if (!preNamaPaket && plan.nama_paket) preNamaPaket = plan.nama_paket;
                if ((!preRelatedIds || preRelatedIds.length === 0) && plan.related_sarana_id) {
                    try { preRelatedIds = [].concat(JSON.parse(plan.related_sarana_id)); }
                    catch(e) { preRelatedIds = ('' + plan.related_sarana_id).split(',').map(function(x){ return parseInt(x); }); }
                }
            }
            if (!preKodePaket && s.kode_paket) preKodePaket = s.kode_paket;
            if (!preNamaPaket && s.nama_paket) preNamaPaket = s.nama_paket;

            // Setup Multi-Aset 1 DPA (Checkbox hanya mengontrol relasi aset pasangan)
            var isPreMulti = (preRelatedIds && preRelatedIds.length > 0) || (plan && plan.is_multi_aset == 1);
            if (isPreMulti) {
                $('#riwayat_is_multi_aset').prop('checked', true);
                $('#containerMultiAsetForm').removeClass('d-none');
            } else {
                $('#riwayat_is_multi_aset').prop('checked', false);
                $('#containerMultiAsetForm').addClass('d-none');
            }

            if (preKodePaket) {
                $.getJSON('<?= base_url("psu/get_riwayat_paket?kode_paket=") ?>' + encodeURIComponent(preKodePaket), function(pResp) {
                    var pMap = (pResp && pResp.success) ? pResp.package_map : {};
                    var allIds = (preRelatedIds && preRelatedIds.length > 0) ? preRelatedIds : (pResp && pResp.sarana_ids ? pResp.sarana_ids.filter(function(x){ return parseInt(x) !== parseInt(s.id); }) : []);
                    if (allIds && allIds.length > 0) {
                        $('#riwayat_is_multi_aset').prop('checked', true);
                        $('#containerMultiAsetForm').removeClass('d-none');
                    }
                    loadCandidateSaranaRelation(s.id, allIds, pMap);
                }).fail(function() {
                    loadCandidateSaranaRelation(s.id, preRelatedIds || [], {});
                });
            } else {
                loadCandidateSaranaRelation(s.id, preRelatedIds || [], {});
            }

            var isJalan = (s.jenis_sarana === 'JALAN');
            var jenisBadge = isJalan ? '<span class="badge badge-warning text-white mr-1">Jalan</span>' : '<span class="badge badge-info text-white mr-1">Drainase</span>';
            $('#riwayatInfoNamaRuas').html(jenisBadge + ' ' + (s.nama_sarana || 'Ruas Sarana'));
            $('#riwayatInfoDesa').text((s.nama_desa || '-') + ' (RT ' + (s.rt || '-') + ' / RW ' + (s.rw || '-') + ')');

            var curKond = (s.kondisi_eksisting || '-');
            if (isJalan) {
                if (s.jenis_jalan && s.jenis_jalan !== s.kondisi_eksisting) curKond += ' (' + s.jenis_jalan + ')';
            } else {
                var subS = (s.jenis_saluran || s.tipe_saluran);
                if (subS && subS !== s.kondisi_eksisting) curKond += ' (' + ((s.jenis_saluran && s.tipe_saluran && s.jenis_saluran !== s.tipe_saluran) ? (s.jenis_saluran + ' ' + s.tipe_saluran) : subS) + ')';
            }
            curKond += ' • Kondisi: ' + (s.kondisi || 'Baik') + (s.tahun_bangun ? ' (TA ' + s.tahun_bangun + ')' : '');
            $('#riwayatInfoKondisiSaatIni').html('<span class="text-muted small">Kondisi Saat Ini:</span> <span class="badge badge-secondary px-2 py-1">' + curKond + '</span>');

            var curYear = new Date().getFullYear();
            $('#riwayat_tahun').val(curYear);
            $('#riwayat_kondisi').val('Baik');
            $('#riwayat_update_sarana_utama').prop('checked', Boolean(s && s.can_edit)).prop('disabled', !(s && s.can_edit));

            // Siapkan opsi dropdown konstruksi
            if (isJalan) {
                $('#riwayat_kondisi_eksisting').html(
                    '<option value="" selected>-- Pilih --</option>' +
                    '<option value="Aspal">Aspal</option>' +
                    '<option value="Beton">Beton</option>' +
                    '<option value="Paving blok">Paving blok</option>'
                ).val('');
                $('#riwayatColKonstruksi').removeClass('col-md-6 col-md-12').addClass('col-md-4');
                $('#riwayatWrapperKetebalan').show();
                $('#riwayatWrapperTypeSaluran').hide();
            } else {
                $('#riwayat_kondisi_eksisting').html(
                    '<option value="" selected>-- Pilih --</option>' +
                    '<option value="Pasangan Batu / Mortar">Pasangan Batu / Mortar</option>' +
                    '<option value="Beton Konvensional">Beton Konvensional</option>' +
                    '<option value="U-Ditch / Beton Precast">U-Ditch / Beton Precast</option>' +
                    '<option value="Gorong-gorong (Buis Beton)">Gorong-gorong (Buis Beton)</option>' +
                    '<option value="Box Culvert">Box Culvert</option>' +
                    '<option value="Lainnya">Lainnya</option>'
                );
                $('#riwayatWrapperJenisJalan').hide();
                $('#riwayatWrapperKetebalan').hide();
            }

            $('#riwayat_kegiatan').html(
                '<option value="Urusan penyelenggaraan PSU perumahan." selected>Urusan penyelenggaraan PSU perumahan.</option>' +
                '<option value="Lainnya">Lainnya</option>'
            );

            // Tentukan apakah masuk ke Mode Realisasi (dari usulan perencanaan)
            var isTargetRealisasi = (modeTahap === 'realisasi' || (!modeTahap && s.status_asset === 'Perencanaan'));

            if (isTargetRealisasi && (plan || s.status_asset === 'Perencanaan')) {
                // =========================================================================
                // FORM OTOMATIS TERISI DARI PERENCANAAN (TIDAK PERLU INPUT ULANG)
                // =========================================================================
                $('#tahap_realisasi').prop('checked', true).trigger('change');
                $('#alertRealisasiOtomatis').show();

                // 1. Kegiatan (bersihkan tag [PERENCANAAN])
                var rawKeg = (plan && plan.kegiatan) ? plan.kegiatan : '';
                var cleanKeg = rawKeg.replace(/\[PERENCANAAN\]\s*/gi, '').trim();
                if (cleanKeg && $('#riwayat_kegiatan option[value="' + cleanKeg + '"]').length > 0) {
                    $('#riwayat_kegiatan').val(cleanKeg);
                } else if (cleanKeg) {
                    $('#riwayat_kegiatan').append(new Option(cleanKeg, cleanKeg, true, true));
                } else {
                    $('#riwayat_kegiatan').val('Urusan penyelenggaraan PSU perumahan.');
                }

                // 2. Tahun (prioritas tahun rencana atau tahun saat ini)
                var planYear = (plan && plan.tahun) ? plan.tahun : curYear;
                $('#riwayat_tahun').val(planYear);

                // 3. Nama Paket Pekerjaan
                var rawNama = preNamaPaket || (plan ? plan.nama_paket : (s.nama_paket || ''));
                if (!rawNama) {
                    rawNama = 'Pekerjaan ' + (s.nama_sarana || 'Ruas Sarana') + ' (' + curYear + ')';
                } else {
                    rawNama = rawNama.replace(/^Usulan\s+Paket\s+Perencanaan\s+/i, 'Pekerjaan ')
                                    .replace(/^Usulan\s+Peningkatan\s+/i, 'Peningkatan ')
                                    .replace(/^Usulan\s+/i, 'Pekerjaan ');
                }
                $('#riwayat_nama_paket').val(rawNama);

                // 4. Kode Paket / No. DPA
                var rawKode = preKodePaket || (plan ? plan.kode_paket : (s.kode_paket || ''));
                if (!rawKode) {
                    rawKode = 'PKT-' + curYear + '-' + Math.floor(1000 + Math.random() * 9000);
                } else if (rawKode.startsWith('RENC-')) {
                    rawKode = rawKode.replace('RENC-', 'PKT-');
                }
                $('#riwayat_kode_paket').val(rawKode);

                // 5. Target Volume Penanganan (Diambil dari perencanaan, BUKAN panjang ruas awal!)
                var pPanjang = (plan && plan.panjang_penanganan > 0) ? plan.panjang_penanganan : (s.panjang_penanganan > 0 ? s.panjang_penanganan : s.panjang_meter);
                var pLebar = (plan && plan.lebar_penanganan > 0) ? plan.lebar_penanganan : (s.lebar_penanganan > 0 ? s.lebar_penanganan : s.lebar_meter);
                $('#riwayat_panjang_penanganan').val(pPanjang ? parseFloat(pPanjang) : '');
                $('#riwayat_lebar_penanganan').val(pLebar ? parseFloat(pLebar) : '');
                $('#labelPanjangAsetAsli').text('Total Ruas: ' + (s.panjang_meter ? parseFloat(s.panjang_meter).toFixed(1) + ' m' : '-'));
                $('#labelLebarAsetAsli').text('Lebar Asli: ' + (s.lebar_meter ? parseFloat(s.lebar_meter).toFixed(1) + ' m' : '-'));
                $('#riwayat_panjang_penanganan').trigger('input');

                // 6. Rencana Konstruksi Baru
                if (isJalan) {
                    var planKonst = (plan && plan.kondisi_eksisting) ? plan.kondisi_eksisting : (s.kondisi_eksisting || 'Aspal');
                    $('#riwayat_kondisi_eksisting').val(planKonst).trigger('change');
                    if (plan && plan.jenis_jalan) {
                        $('#riwayat_jenis_jalan').val(plan.jenis_jalan);
                    }
                    if (plan && plan.ketebalan) {
                        $('#riwayat_ketebalan').val(plan.ketebalan);
                    }
                } else {
                    var planKonstDrain = (plan && plan.jenis_saluran) ? plan.jenis_saluran : ((plan && plan.kondisi_eksisting && plan.kondisi_eksisting !== 'Terbangun') ? plan.kondisi_eksisting : (s.jenis_saluran || (s.kondisi_eksisting !== 'Terbangun' ? s.kondisi_eksisting : '') || 'Pasangan Batu / Mortar'));
                    $('#riwayat_kondisi_eksisting').val(planKonstDrain).trigger('change');
                    var planTipeDrain = (plan && plan.tipe_saluran) ? plan.tipe_saluran : (s.tipe_saluran || '');
                    if (planKonstDrain === 'Beton Konvensional') {
                        if (['S1', 'S2', 'S3', 'S4'].indexOf(planTipeDrain) !== -1) {
                            $('#riwayat_tipe_saluran_select').val(planTipeDrain);
                            $('#riwayat_tipe_saluran_konvensional_lainnya').hide();
                        } else if (planTipeDrain) {
                            $('#riwayat_tipe_saluran_select').val('Lainnya');
                            $('#riwayat_tipe_saluran_konvensional_lainnya').val(planTipeDrain).show();
                        }
                    } else {
                        $('#riwayat_tipe_saluran_manual').val(planTipeDrain);
                    }
                }

                // 7. Kondisi Target
                $('#riwayat_kondisi').val((plan && plan.kondisi) ? plan.kondisi : 'Baik');

                // 8. Sumber Dana & Nilai Anggaran
                var planSumber = (plan && plan.sumber_dana) ? plan.sumber_dana : (s.sumber_dana || '');
                if (planSumber) $('#riwayat_sumber_dana').val(planSumber);
                var planDana = (plan && plan.jumlah_dana > 0) ? plan.jumlah_dana : (s.jumlah_dana > 0 ? s.jumlah_dana : 0);
                if (planDana > 0) $('#riwayat_jumlah_dana').val(formatRupiah(planDana));

                // 9. Keterangan
                if (plan && plan.keterangan) {
                    $('#riwayat_keterangan').val(plan.keterangan);
                }
            } else {
                // Mode Default / Perencanaan Baru
                if (isTargetRealisasi) {
                    $('#tahap_realisasi').prop('checked', true).trigger('change');
                } else {
                    $('#tahap_perencanaan').prop('checked', true).trigger('change');
                }

                $('#riwayat_kegiatan').val('Urusan penyelenggaraan PSU perumahan.');
                var randSuffix = Math.floor(1000 + Math.random() * 9000);
                var isPlanInit = !isTargetRealisasi;
                var autoNama = preNamaPaket || ('Pekerjaan ' + (s.nama_sarana || 'Ruas Sarana') + ' (' + curYear + ')');
                var autoKode = preKodePaket || ((isPlanInit ? 'RENC-' : 'PKT-') + curYear + '-' + randSuffix);
                $('#riwayat_nama_paket').val(autoNama);
                $('#riwayat_kode_paket').val(autoKode);

                var defPanjang = s.panjang_meter ? parseFloat(s.panjang_meter) : '';
                var defLebar = s.lebar_meter ? parseFloat(s.lebar_meter) : '';
                $('#riwayat_panjang_penanganan').val(defPanjang);
                $('#riwayat_lebar_penanganan').val(defLebar);
                $('#labelPanjangAsetAsli').text('Total Ruas: ' + (defPanjang !== '' ? parseFloat(defPanjang).toFixed(1) + ' m' : '-'));
                $('#labelLebarAsetAsli').text('Lebar Asli: ' + (defLebar !== '' ? parseFloat(defLebar).toFixed(1) + ' m' : '-'));
                $('#riwayat_panjang_penanganan').trigger('input');
                if (!isTargetRealisasi) {
                    $('#riwayat_kondisi_eksisting').val('').trigger('change');
                } else if (isJalan) {
                    $('#riwayat_kondisi_eksisting').val('Aspal').trigger('change');
                } else {
                    var defKonstDrain = s.jenis_saluran || (s.kondisi_eksisting !== 'Terbangun' ? s.kondisi_eksisting : '') || 'Pasangan Batu / Mortar';
                    $('#riwayat_kondisi_eksisting').val(defKonstDrain).trigger('change');
                    if (s.tipe_saluran) {
                        if (defKonstDrain === 'Beton Konvensional') {
                            if (['S1', 'S2', 'S3', 'S4'].indexOf(s.tipe_saluran) !== -1) {
                                $('#riwayat_tipe_saluran_select').val(s.tipe_saluran);
                                $('#riwayat_tipe_saluran_konvensional_lainnya').hide();
                            } else {
                                $('#riwayat_tipe_saluran_select').val('Lainnya');
                                $('#riwayat_tipe_saluran_konvensional_lainnya').val(s.tipe_saluran).show();
                            }
                        } else {
                            $('#riwayat_tipe_saluran_manual').val(s.tipe_saluran);
                        }
                    }
                }
            }

            $('#modalTambahRiwayat').modal('show');
        }

        // Hitung otomatis penanganan parsial vs penuh & pelebaran pada modal riwayat (Aset Utama)
        function updateNoticePrimary() {
            var s = currentSaranaDetail;
            var totalP = s && s.panjang_meter ? parseFloat(s.panjang_meter) : 0;
            var curP = parseFloat($('#riwayat_panjang_penanganan').val());
            var totalL = s && s.lebar_meter ? parseFloat(s.lebar_meter) : 0;
            var curL = parseFloat($('#riwayat_lebar_penanganan').val());
            var $notice = $('#riwayat_partial_notice');

            var pjgMsg = '';
            var isPartial = false;
            if (!isNaN(curP) && curP > 0 && totalP > 0) {
                if (curP < totalP) {
                    isPartial = true;
                    var sisa = (totalP - curP).toFixed(1);
                    var pct = Math.round((curP / totalP) * 100);
                    pjgMsg = '<i class="la la-scissors text-warning mr-1 font-weight-bold"></i> <strong>Penanganan Parsial (' + pct + '%):</strong> Diusulkan penanganan <strong>' + curP + ' m</strong> dari total ruas <strong>' + totalP + ' m</strong>. Sisa <strong>' + sisa + ' m</strong> belum tertangani (tetap kondisi eksisting).';
                } else if (curP > totalP) {
                    pjgMsg = '<i class="la la-plus-circle text-primary mr-1 font-weight-bold"></i> <strong>Perpanjangan / Tambah Volume:</strong> Target penanganan (' + curP + ' m) melebihi panjang ruas awal (' + totalP + ' m).';
                } else {
                    pjgMsg = '<i class="la la-check-circle text-success mr-1 font-weight-bold"></i> <strong>Penanganan Penuh (100%):</strong> Menangani seluruh panjang ruas aset (' + totalP + ' m).';
                }
            }

            var lbrMsg = '';
            if (!isNaN(curL) && curL > 0 && totalL > 0) {
                if (curL > totalL) {
                    var diff = (curL - totalL).toFixed(1);
                    lbrMsg = '<i class="la la-expand text-info ml-2 mr-1 font-weight-bold"></i> <strong>Pelebaran +' + diff + ' m:</strong> Dari lebar asli ' + totalL + ' m menjadi <strong>' + curL + ' m</strong>.';
                } else if (curL < totalL) {
                    lbrMsg = '<span class="text-muted ml-2">Lebar: ' + curL + ' m (Asli: ' + totalL + ' m)</span>';
                }
            }

            if (pjgMsg || lbrMsg) {
                $notice.removeClass('alert-warning text-dark border-warning alert-success text-success border-success alert-info text-primary border-info')
                    .addClass(isPartial ? 'alert-warning text-dark border border-warning' : 'alert-success text-success border border-success')
                    .html(pjgMsg + (lbrMsg ? ' ' + lbrMsg : ''))
                    .show();
            } else {
                $notice.hide();
            }

            // Cek apakah mode Realisasi Parsial untuk mengaktifkan Kotak Pemecahan Ruas (Auto-Split Polyline)
            var isRealMode = $('#tahap_realisasi').is(':checked');
            var hasCoords = (s && s.koordinat_polyline);
            if (isRealMode && isPartial && hasCoords) {
                $('#containerSplitRuasParsial').show();
                $('#textSplitTarget, .text-split-target').text(curP + ' m');
                $('#textSplitTotal').text(totalP + ' m');
                var sisaP = (totalP - curP).toFixed(1);
                $('#textSplitSisa').text(sisaP + ' m');
                var konstBaru = $('#riwayat_kondisi_eksisting').val() || 'Aspal';
                $('#textSplitKonstruksiBaru').text(konstBaru + ' Baik');
                $('#textSplitKonstruksiLama').text((s.kondisi_eksisting || 'Eksisting') + ' Lama');

                // Cek apakah multi-segmen
                var segments = (typeof getPsuSegments === 'function') ? getPsuSegments(s.koordinat_polyline) : [];
                if (segments.length > 1) {
                    $('#wrapperPilihSegmenSplit').show();
                    $('#badgeJumlahSegmen').text(segments.length + ' Segmen');
                    var btnsHtml = '';
                    for (var i = 0; i < segments.length; i++) {
                        var sLen = (typeof calcPsuSegmentLength === 'function') ? calcPsuSegmentLength(segments[i]) : 0;
                        var isActive = (i === selectedSplitSegmentIndex);
                        btnsHtml += '<button type="button" class="btn btn-sm btn-pilih-segmen-split ' + (isActive ? 'btn-primary font-weight-bold shadow-sm' : 'btn-outline-secondary bg-white') + '" data-index="' + i + '" style="font-size: 11px; padding: 3px 9px;">' +
                                    '<i class="la la-map-pin mr-1"></i> Segmen ' + (i + 1) + ' (' + sLen + ' m)' +
                                    '</button>';
                    }
                    $('#btnGroupPilihSegmen').html(btnsHtml);
                } else {
                    $('#wrapperPilihSegmenSplit').hide();
                    selectedSplitSegmentIndex = 0;
                    $('#split_segment_index').val(0);
                }

                renderMiniMapSplitPreview();
            } else {
                $('#containerSplitRuasParsial').hide();
            }
        }

        $('#riwayat_panjang_penanganan, #riwayat_lebar_penanganan').on('input keyup change', function() {
            updateNoticePrimary();
        });

        // =========================================================================
        // HELPER AUTO-SPLIT POLYLINE & MINI MAP PREVIEW (REALISASI PARSIAL)
        // =========================================================================
        function haversineDistanceJS(lon1, lat1, lon2, lat2) {
            var R = 6371000;
            var dLat = (lat2 - lat1) * Math.PI / 180;
            var dLon = (lon2 - lon1) * Math.PI / 180;
            var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        function splitPolylineGeodesicJS(coords, targetMeters, direction) {
            if (!coords || coords.length < 2) {
                return { tertangani: coords || [], sisa: coords || [] };
            }
            direction = (direction || 'pangkal').toLowerCase();
            if (direction === 'ujung') {
                var revCoords = coords.slice().reverse();
                var res = splitPolylineGeodesicJS(revCoords, targetMeters, 'pangkal');
                return {
                    tertangani: res.tertangani.slice().reverse(),
                    sisa: res.sisa.slice().reverse()
                };
            }

            var totalDist = 0;
            var segDists = [];
            for (var i = 0; i < coords.length - 1; i++) {
                var d = haversineDistanceJS(coords[i][0], coords[i][1], coords[i + 1][0], coords[i + 1][1]);
                segDists.push(d);
                totalDist += d;
            }

            if (targetMeters <= 0) {
                return { tertangani: [coords[0]], sisa: coords };
            }
            if (targetMeters >= totalDist) {
                return { tertangani: coords, sisa: [coords[coords.length - 1]] };
            }

            var accum = 0;
            for (var i = 0; i < segDists.length; i++) {
                var d = segDists[i];
                if ((accum + d) >= targetMeters) {
                    var rem = targetMeters - accum;
                    var t = d > 0 ? (rem / d) : 0;
                    var pA = coords[i];
                    var pB = coords[i + 1];
                    var pSplit = [
                        pA[0] + t * (pB[0] - pA[0]),
                        pA[1] + t * (pB[1] - pA[1])
                    ];
                    var part1 = coords.slice(0, i + 1).concat([pSplit]);
                    var part2 = [pSplit].concat(coords.slice(i + 1));
                    return { tertangani: part1, sisa: part2 };
                }
                accum += d;
            }
            return { tertangani: coords, sisa: [coords[coords.length - 1]] };
        }

        function splitPolylineMiddleGeodesicJS(coords, startMeters, targetMeters) {
            if (!coords || coords.length < 2) {
                return {
                    sisa_awal: [],
                    tertangani: coords || [],
                    sisa_akhir: [],
                    len_awal: 0,
                    len_tertangani: parseFloat(targetMeters) || 0,
                    len_akhir: 0
                };
            }

            var totalDist = 0;
            for (var i = 0; i < coords.length - 1; i++) {
                totalDist += haversineDistanceJS(coords[i][0], coords[i][1], coords[i + 1][0], coords[i + 1][1]);
            }

            startMeters = Math.max(0, parseFloat(startMeters) || 0);
            targetMeters = Math.max(0, parseFloat(targetMeters) || 0);

            // Jika startMeters <= 0.1, sama dengan pengerjaan dari pangkal (2 segmen)
            if (startMeters <= 0.1) {
                var res = splitPolylineGeodesicJS(coords, targetMeters, 'pangkal');
                return {
                    sisa_awal: [],
                    tertangani: res.tertangani,
                    sisa_akhir: res.sisa,
                    len_awal: 0,
                    len_tertangani: Math.round(targetMeters * 10) / 10,
                    len_akhir: Math.round(Math.max(0, totalDist - targetMeters) * 10) / 10
                };
            }

            // Jika target sampai ujung ruas atau melebihi, sisa akhir = 0 (2 segmen)
            if ((startMeters + targetMeters) >= (totalDist - 0.1)) {
                var res = splitPolylineGeodesicJS(coords, startMeters, 'pangkal');
                return {
                    sisa_awal: res.tertangani,
                    tertangani: res.sisa,
                    sisa_akhir: [],
                    len_awal: Math.round(startMeters * 10) / 10,
                    len_tertangani: Math.round(Math.max(0, totalDist - startMeters) * 10) / 10,
                    len_akhir: 0
                };
            }

            // Kasus 3-Segmen murni (Sisa Awal, Tertangani di Tengah, Sisa Akhir)
            var cut1 = splitPolylineGeodesicJS(coords, startMeters, 'pangkal');
            var cut2 = splitPolylineGeodesicJS(cut1.sisa, targetMeters, 'pangkal');

            return {
                sisa_awal: cut1.tertangani,
                tertangani: cut2.tertangani,
                sisa_akhir: cut2.sisa,
                len_awal: Math.round(startMeters * 10) / 10,
                len_tertangani: Math.round(targetMeters * 10) / 10,
                len_akhir: Math.round(Math.max(0, totalDist - (startMeters + targetMeters)) * 10) / 10
            };
        }

        // Helper Snap Titik Klik Peta ke Polyline Jalan & Hitung STA Jarak
        function findSnapPointAndDistanceOnPolyline(coords, clickLat, clickLon) {
            if (!coords || coords.length < 2) return { distance: 0, latLng: [clickLat, clickLon] };

            var bestDistToSegment = Infinity;
            var bestSegIndex = 0;
            var bestT = 0;
            var bestSnapPt = [coords[0][0], coords[0][1]];

            for (var i = 0; i < coords.length - 1; i++) {
                var pA = coords[i];     // [lonA, latA]
                var pB = coords[i + 1]; // [lonB, latB]

                var midLatRad = ((pA[1] + pB[1]) / 2) * Math.PI / 180;
                var cosLat = Math.cos(midLatRad);

                var dx = (pB[0] - pA[0]) * cosLat * 111319.5;
                var dy = (pB[1] - pA[1]) * 111319.5;
                var px = (clickLon - pA[0]) * cosLat * 111319.5;
                var py = (clickLat - pA[1]) * 111319.5;

                var segLenSq = dx * dx + dy * dy;
                var t = 0;
                if (segLenSq > 0.0001) {
                    t = (px * dx + py * dy) / segLenSq;
                    t = Math.max(0, Math.min(1, t));
                }

                var snapLon = pA[0] + t * (pB[0] - pA[0]);
                var snapLat = pA[1] + t * (pB[1] - pA[1]);

                var distToClick = haversineDistanceJS(clickLon, clickLat, snapLon, snapLat);
                if (distToClick < bestDistToSegment) {
                    bestDistToSegment = distToClick;
                    bestSegIndex = i;
                    bestT = t;
                    bestSnapPt = [snapLon, snapLat];
                }
            }

            var distanceAlongLine = 0;
            for (var j = 0; j < bestSegIndex; j++) {
                distanceAlongLine += haversineDistanceJS(coords[j][0], coords[j][1], coords[j + 1][0], coords[j + 1][1]);
            }
            var segDist = haversineDistanceJS(coords[bestSegIndex][0], coords[bestSegIndex][1], coords[bestSegIndex + 1][0], coords[bestSegIndex + 1][1]);
            distanceAlongLine += bestT * segDist;

            return {
                distance: Math.round(distanceAlongLine * 10) / 10,
                latLng: [bestSnapPt[1], bestSnapPt[0]],
                distToSegment: Math.round(bestDistToSegment * 10) / 10
            };
        }

        var selectedSplitSegmentIndex = 0;

        $(document).on('click', '.btn-pilih-segmen-split', function(e) {
            e.preventDefault();
            var idx = parseInt($(this).data('index'));
            selectedSplitSegmentIndex = idx;
            $('#split_segment_index').val(idx);
            $('.btn-pilih-segmen-split').each(function() {
                var curIdx = parseInt($(this).data('index'));
                if (curIdx === idx) {
                    $(this).removeClass('btn-outline-secondary bg-white').addClass('btn-primary font-weight-bold shadow-sm');
                } else {
                    $(this).removeClass('btn-primary font-weight-bold shadow-sm').addClass('btn-outline-secondary bg-white');
                }
            });
            renderMiniMapSplitPreview();
        });

        function handleMiniMapSplitClick(latlng) {
            var arah = $('input[name="split_arah"]:checked').val() || 'pangkal';
            if (arah !== 'tengah') return;

            var s = currentSaranaDetail;
            if (!s || !s.koordinat_polyline) return;
            var segments = (typeof getPsuSegments === 'function') ? getPsuSegments(s.koordinat_polyline) : [];
            if (!segments || segments.length === 0) return;

            if (selectedSplitSegmentIndex >= segments.length) selectedSplitSegmentIndex = 0;
            var activeCoords = segments[selectedSplitSegmentIndex];
            if (!activeCoords || activeCoords.length < 2) return;

            var snap = findSnapPointAndDistanceOnPolyline(activeCoords, latlng.lat, latlng.lng);
            var activeSegLen = (typeof calcPsuSegmentLength === 'function') ? calcPsuSegmentLength(activeCoords) : parseFloat(s.panjang_meter || 0);
            var curP = parseFloat($('#riwayat_panjang_penanganan').val()) || 0;
            var maxStart = Math.max(0, activeSegLen - curP);

            var chosenStart = Math.min(snap.distance, maxStart);
            chosenStart = Math.max(0, chosenStart);
            chosenStart = Math.round(chosenStart * 10) / 10;

            $('#split_start').val(chosenStart);
            renderMiniMapSplitPreview();
        }

        var miniMapSplit = null;
        var miniSplitLayerGroup = null;

        function renderMiniMapSplitPreview() {
            var s = currentSaranaDetail;
            if (!s || !s.koordinat_polyline) return;

            var segments = (typeof getPsuSegments === 'function') 
                ? getPsuSegments(s.koordinat_polyline) 
                : [];
            if (!segments || segments.length === 0) return;

            if (selectedSplitSegmentIndex >= segments.length) {
                selectedSplitSegmentIndex = 0;
            }

            var activeCoords = segments[selectedSplitSegmentIndex];
            if (!activeCoords || activeCoords.length < 2) return;

            var curP = parseFloat($('#riwayat_panjang_penanganan').val()) || 0;
            var totalP = parseFloat(s.panjang_meter || 0);
            var activeSegLen = (typeof calcPsuSegmentLength === 'function') 
                ? calcPsuSegmentLength(activeCoords) 
                : totalP;
            if (activeSegLen <= 0) activeSegLen = totalP;

            var arah = $('input[name="split_arah"]:checked').val() || 'pangkal';

            if (arah === 'tengah') {
                $('#wrapperSplitStartPrimary').show();
                var maxStart = Math.max(0, activeSegLen - curP);
                var $startInput = $('#split_start');
                $startInput.attr('max', maxStart);

                var curStartVal = parseFloat($startInput.val());
                if (isNaN(curStartVal) || curStartVal < 0 || (curStartVal === 0 && maxStart > 0)) {
                    curStartVal = Math.round((maxStart / 2) * 10) / 10;
                    $startInput.val(curStartVal);
                } else if (curStartVal > maxStart) {
                    curStartVal = maxStart;
                    $startInput.val(curStartVal);
                }
            } else {
                $('#wrapperSplitStartPrimary').hide();
            }

            if (!miniMapSplit) {
                miniMapSplit = L.map('miniMapSplitPreview', {
                    attributionControl: true,
                    zoomControl: true,
                    maxZoom: 20
                });
                var miniSplitEsri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 22, attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community' }).addTo(miniMapSplit);
                var miniSplitEsri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxNativeZoom: 19, maxZoom: 22
                });
                var miniSplitOsm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                });
                var miniSplitCarto = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                    subdomains: 'abcd',
                    maxZoom: 19
                });
                L.control.layers(PerkimBasemaps.withGoogle({

                    'Satelit (Esri)': miniSplitEsri,
                    'Peta (OSM)': miniSplitOsm,
                    'Terang (Carto)': miniSplitCarto
                }), null, { collapsed: true, position: 'topright' }).addTo(miniMapSplit);
                miniSplitLayerGroup = L.layerGroup().addTo(miniMapSplit);

                miniMapSplit.on('click', function(e) {
                    handleMiniMapSplitClick(e.latlng);
                });
            }

            miniSplitLayerGroup.clearLayers();

            // 1. Gambar segmen-segmen LAIN yang TIDAK DIPILIH (terpisah, tidak bersambung)
            if (segments.length > 1) {
                for (var sIdx = 0; sIdx < segments.length; sIdx++) {
                    if (sIdx === selectedSplitSegmentIndex) continue;
                    (function(idx) {
                        var otherSeg = segments[idx];
                        if (!otherSeg || otherSeg.length < 2) return;
                        var otherLatLngs = otherSeg.map(function(c) { return [c[1], c[0]]; });
                        var otherPoly = L.polyline(otherLatLngs, {
                            color: '#64748b',
                            weight: 5,
                            opacity: 0.65,
                            dashArray: '6, 6'
                        }).addTo(miniSplitLayerGroup);

                        var otherLen = (typeof calcPsuSegmentLength === 'function') ? calcPsuSegmentLength(otherSeg) : 0;
                        otherPoly.bindTooltip('<strong>Segmen ' + (idx + 1) + '</strong> (' + otherLen + ' m)<br><span class="text-primary"><i class="la la-hand-pointer-o"></i> Klik untuk pilih segmen ini</span>', { sticky: true });

                        var selectThisSeg = function() {
                            selectedSplitSegmentIndex = idx;
                            $('#split_segment_index').val(idx);
                            $('.btn-pilih-segmen-split').each(function() {
                                var curIdx = parseInt($(this).data('index'));
                                if (curIdx === idx) {
                                    $(this).removeClass('btn-outline-secondary bg-white').addClass('btn-primary font-weight-bold shadow-sm');
                                } else {
                                    $(this).removeClass('btn-primary font-weight-bold shadow-sm').addClass('btn-outline-secondary bg-white');
                                }
                            });
                            renderMiniMapSplitPreview();
                        };

                        otherPoly.on('click', function(e) {
                            L.DomEvent.stopPropagation(e);
                            selectThisSeg();
                        });

                        // Badge penanda segmen unselected di tengah garis
                        var midIdx = Math.floor(otherSeg.length / 2);
                        var midPt = otherSeg[midIdx];
                        var iconSeg = L.divIcon({
                            className: 'custom-div-icon',
                            html: '<div style="background-color: #475569; color: white; font-weight: bold; font-size: 10px; padding: 1px 6px; border-radius: 10px; border: 1.5px solid white; box-shadow: 0 1px 4px rgba(0,0,0,0.4); white-space: nowrap; cursor: pointer;">Segmen ' + (idx + 1) + '</div>',
                            iconSize: [60, 18],
                            iconAnchor: [30, 9]
                        });
                        var markerSeg = L.marker([midPt[1], midPt[0]], { icon: iconSeg }).addTo(miniSplitLayerGroup);
                        markerSeg.on('click', function(e) {
                            L.DomEvent.stopPropagation(e);
                            selectThisSeg();
                        });
                    })(sIdx);
                }
            }

            // 2. Gambar kalkulasi split pada SEGMEN AKTIF yang dipilih
            if (arah === 'tengah') {
                $('#miniMapSplitPreview').css('cursor', 'crosshair');
                var splitStart = parseFloat($('#split_start').val()) || 0;
                var midRes = splitPolylineMiddleGeodesicJS(activeCoords, splitStart, curP);

                // Garis Segmen 1 (Sisa Pangkal - warna oranye garis putus-putus)
                if (midRes.sisa_awal && midRes.sisa_awal.length >= 2) {
                    var latLngsAwal = midRes.sisa_awal.map(function(c) { return [c[1], c[0]]; });
                    var polyAwal = L.polyline(latLngsAwal, {
                        color: '#f59e0b',
                        weight: 5,
                        opacity: 0.95,
                        dashArray: '6, 6'
                    }).addTo(miniSplitLayerGroup);
                    polyAwal.bindTooltip('Sisa Pangkal: ' + midRes.len_awal + ' m<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                    polyAwal.on('click', function(e) { handleMiniMapSplitClick(e.latlng); });
                }

                // Garis Tertangani Tengah (Fisik Baru - warna gelap solid)
                var latLngsTengah = midRes.tertangani.map(function(c) { return [c[1], c[0]]; });
                var polyTengah = L.polyline(latLngsTengah, {
                    color: '#0f172a',
                    weight: 6,
                    opacity: 0.95
                }).addTo(miniSplitLayerGroup);
                polyTengah.bindTooltip('Fisik Baru: ' + curP + ' m<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                polyTengah.on('click', function(e) { handleMiniMapSplitClick(e.latlng); });

                // Garis Segmen 3 (Sisa Ujung - warna oranye garis putus-putus)
                if (midRes.sisa_akhir && midRes.sisa_akhir.length >= 2) {
                    var latLngsAkhir = midRes.sisa_akhir.map(function(c) { return [c[1], c[0]]; });
                    var polyAkhir = L.polyline(latLngsAkhir, {
                        color: '#f59e0b',
                        weight: 5,
                        opacity: 0.95,
                        dashArray: '6, 6'
                    }).addTo(miniSplitLayerGroup);
                    polyAkhir.bindTooltip('Sisa Ujung: ' + midRes.len_akhir + ' m<br><small>Klik untuk pilih titik mulai</small>', { sticky: true });
                    polyAkhir.on('click', function(e) { handleMiniMapSplitClick(e.latlng); });
                }

                // Marker Pin Titik Mulai (Biru) - Draggable
                if (midRes.tertangani && midRes.tertangani.length > 0) {
                    var ptMulai = midRes.tertangani[0];
                    var iconMulai = L.divIcon({
                        className: 'custom-div-icon',
                        html: '<div style="background-color: #2563eb; color: white; font-weight: bold; font-size: 11px; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.5); cursor: move;"><i class="la la-map-pin"></i></div>',
                        iconSize: [26, 26],
                        iconAnchor: [13, 13]
                    });
                    var markerMulai = L.marker([ptMulai[1], ptMulai[0]], {
                        icon: iconMulai,
                        draggable: true,
                        zIndexOffset: 1000
                    }).addTo(miniSplitLayerGroup);

                    markerMulai.bindTooltip('<strong>Titik Mulai: STA ' + splitStart.toFixed(1) + ' m</strong><br><small class="text-muted">Klik peta atau geser pin ini untuk ubah</small>', {
                        permanent: false,
                        direction: 'top',
                        offset: [0, -12]
                    });

                    markerMulai.on('dragend', function(e) {
                        handleMiniMapSplitClick(e.target.getLatLng());
                    });
                }

                var endSTA = (splitStart + curP).toFixed(1);
                $('#badgeSplitRange').text('STA ' + splitStart.toFixed(1) + ' s/d ' + endSTA + ' m');
                $('#textSpanAwal').text(splitStart.toFixed(1));
                $('#textSpanMulai').text(splitStart.toFixed(1));
                $('#textSpanSelesai').text(endSTA);
                $('#textSpanAkhir').text(endSTA);
                $('#textSpanTotal').text(activeSegLen.toFixed(1));

            } else {
                $('#miniMapSplitPreview').css('cursor', '');
                var splitRes = splitPolylineGeodesicJS(activeCoords, curP, arah);

                var latLngsTertangani = splitRes.tertangani.map(function(c) { return [c[1], c[0]]; });
                var latLngsSisa = splitRes.sisa.map(function(c) { return [c[1], c[0]]; });

                // Garis Tertangani (Fisik Baru - warna gelap solid)
                var polyTertangani = L.polyline(latLngsTertangani, {
                    color: '#0f172a',
                    weight: 6,
                    opacity: 0.95
                }).addTo(miniSplitLayerGroup);
                polyTertangani.bindTooltip('Tertangani Baru: ' + curP + ' m', { sticky: true });

                // Garis Sisa (warna oranye garis putus-putus)
                var polySisa = L.polyline(latLngsSisa, {
                    color: '#f59e0b',
                    weight: 5,
                    opacity: 0.95,
                    dashArray: '6, 6'
                }).addTo(miniSplitLayerGroup);
                var sisaP = Math.max(0, activeSegLen - curP).toFixed(1);
                polySisa.bindTooltip('Sisa Belum Ditangani: ' + sisaP + ' m', { sticky: true });
            }

            // 3. Marker Titik Pangkal [A] (Hijau) pada segmen terpilih
            var ptAwal = activeCoords[0];
            var iconA = L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #10b981; color: white; font-weight: bold; font-size: 11px; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.4);">A</div>',
                iconSize: [22, 22],
                iconAnchor: [11, 11]
            });
            var labelA = (segments.length > 1) 
                ? '<strong>Titik [A] Pangkal Segmen ' + (selectedSplitSegmentIndex + 1) + ' (STA 0)</strong>'
                : '<strong>Titik [A] Pangkal (STA 0)</strong>';
            L.marker([ptAwal[1], ptAwal[0]], { icon: iconA }).addTo(miniSplitLayerGroup)
                .bindTooltip(labelA, { permanent: true, direction: 'top', offset: [0, -10] });

            // 4. Marker Titik Ujung [B] (Merah) pada segmen terpilih
            var ptAkhir = activeCoords[activeCoords.length - 1];
            var iconB = L.divIcon({
                className: 'custom-div-icon',
                html: '<div style="background-color: #ef4444; color: white; font-weight: bold; font-size: 11px; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.4);">B</div>',
                iconSize: [22, 22],
                iconAnchor: [11, 11]
            });
            var labelB = (segments.length > 1)
                ? '<strong>Titik [B] Ujung Segmen ' + (selectedSplitSegmentIndex + 1) + ' (STA Akhir)</strong>'
                : '<strong>Titik [B] Ujung (STA Akhir)</strong>';
            L.marker([ptAkhir[1], ptAkhir[0]], { icon: iconB }).addTo(miniSplitLayerGroup)
                .bindTooltip(labelB, { permanent: true, direction: 'top', offset: [0, -10] });

            // 5. Bounds mencakup SELURUH segmen yang ada
            var allLatLngs = [];
            segments.forEach(function(seg) {
                if (Array.isArray(seg)) {
                    seg.forEach(function(c) {
                        if (Array.isArray(c) && c.length >= 2) {
                            allLatLngs.push([c[1], c[0]]);
                        }
                    });
                }
            });
            if (allLatLngs.length > 0) {
                miniMapSplit.fitBounds(L.latLngBounds(allLatLngs), { padding: [25, 25] });
            }

            setTimeout(function() {
                if (miniMapSplit) miniMapSplit.invalidateSize();
            }, 150);
        }

        $('input[name="split_arah"]').on('change', function() {
            renderMiniMapSplitPreview();
        });

        $('#split_start').on('input keyup change', function() {
            renderMiniMapSplitPreview();
        });

        $('#check_is_split_parsial').on('change', function() {
            if ($(this).is(':checked')) {
                $('#bodySplitParsial').slideDown(150);
                renderMiniMapSplitPreview();
            } else {
                $('#bodySplitParsial').slideUp(150);
            }
        });

        $('#modalTambahRiwayat').on('shown.bs.modal', function() {
            if ($('#containerSplitRuasParsial').is(':visible')) {
                renderMiniMapSplitPreview();
                if (miniMapSplit) miniMapSplit.invalidateSize();
            }
            for (var relMapId in miniMapsRel) {
                if ($('#box_split_rel_' + relMapId).is(':visible')) {
                    renderMiniMapSplitRel(relMapId);
                    if (miniMapsRel[relMapId] && miniMapsRel[relMapId].map) {
                        miniMapsRel[relMapId].map.invalidateSize();
                    }
                }
            }
        });

        // Toggle Checkbox Multi-Aset 1 DPA
        $('#riwayat_is_multi_aset').on('change', function() {
            if ($(this).is(':checked')) {
                $('#containerMultiAsetForm').removeClass('d-none');
            } else {
                $('#containerMultiAsetForm').addClass('d-none');
                $('#riwayat_related_sarana_ids').val(null).trigger('change.select2');
                renderRelatedSaranaVolumeCards([]);
                refreshPembagianDanaDpa(false);
            }
        });

        $('input[name="tahap_penanganan"]').on('change', function() {
            var val = $('input[name="tahap_penanganan"]:checked').val();
            if (val === 'perencanaan') {
                $('#modalTambahRiwayatTitle').html('<i class="la la-calendar-check-o mr-1 text-warning"></i> 1. Rencanakan Peningkatan / Perbaikan Sarana');
                $('#labelNamaPaketRiwayat').html('Pekerjaan <span class="text-danger">*</span>');
                $('#labelKodePaketRiwayat').html('Kode Usulan Perencanaan');
                $('#riwayat_nama_paket').attr('placeholder', 'Contoh: Peningkatan Jalan Permukiman RW 02');
                $('#riwayat_kode_paket').attr('placeholder', 'Otomatis dibuat (cth: RENC-2027-001)');
                $('#labelRencanaKonstruksi').html('Rencana Konstruksi Baru <span class="text-danger">*</span>');
                $('#labelTahunRiwayat').html('Target Tahun Anggaran (TA) <span class="text-danger">*</span>');
                $('#labelDanaRiwayat').html('Pagu Indikatif / Estimasi Biaya');
                $('#labelSumberDanaRiwayat').html('Usulan Sumber Dana');
                $('#btnSubmitRiwayat').html('<i class="la la-calendar-check-o mr-1"></i> Simpan Usulan Perencanaan (Status Aset: PERENCANAAN)');
                $('#riwayatUpdateLabel').html('<i class="la la-calendar-check-o mr-1 text-warning"></i> Set Status Aset Menjadi "PERENCANAAN"');
                $('#riwayatUpdateDesc').html('Status aset sarana akan menjadi <strong>PERENCANAAN</strong>. Kondisi fisik di lapangan <strong>tetap kondisi asli</strong> sampai fisik selesai dikerjakan.');

                $('#multiAsetTahapNotice').html('<i class="la la-info-circle mr-1"></i> <strong>Paket Gabungan 1 DPA (Multi-Aset):</strong> Aset-aset pasangan yang dipilih di bawah ini digabungkan ke dalam usulan paket yang sama dengan <strong>Nama Usulan & Kode Paket</strong> di atas.');
                $('#badgeMultiAsetInfo').html('<i class="la la-calendar-check-o mr-1"></i> Usulan Bersama (Tahap Rencana)');
                $('#alertRealisasiOtomatis').hide();
                $('#containerSplitRuasParsial').hide();
                $('.box-split-rel').hide();
                $('#containerKontrakRealisasi').slideUp(150);
                var curCode = $('#riwayat_kode_paket').val();
                if (curCode && curCode.startsWith('PKT-')) {
                    $('#riwayat_kode_paket').val(curCode.replace('PKT-', 'RENC-'));
                }
            } else {
                if (currentModalPlanData) {
                    $('#alertRealisasiOtomatis').show();
                }
                $('#containerKontrakRealisasi').slideDown(150);
                updateNoticePrimary();
                $('.card-related-item').each(function() {
                    var cId = $(this).data('id');
                    updateNoticeRelated(cId);
                });
                $('#modalTambahRiwayatTitle').html('<i class="la la-check-circle mr-1 text-success"></i> 2. Realisasikan Fisik (Pekerjaan Lapangan Selesai)');
                $('#labelNamaPaketRiwayat').html('Pekerjaan <span class="text-danger">*</span>');
                $('#labelKodePaketRiwayat').html('Kode / No. Rekening DPA');
                $('#riwayat_nama_paket').attr('placeholder', 'Contoh: Peningkatan Jalan Lingkungan Permukiman RW 02');
                $('#riwayat_kode_paket').attr('placeholder', 'No. Rekening DPA / Kontrak (cth: PKT-2027-001)');
                $('#labelRencanaKonstruksi').html('Konstruksi Fisik Baru Selesai <span class="text-danger">*</span>');
                $('#labelTahunRiwayat').html('Tahun Realisasi Pekerjaan <span class="text-danger">*</span>');
                $('#labelDanaRiwayat').html('Realisasi Anggaran / Nilai Kontrak');
                $('#labelSumberDanaRiwayat').html('Sumber Dana Aktual');
                $('#btnSubmitRiwayat').html('<i class="la la-check-circle mr-1"></i> Simpan Realisasi Fisik (Kondisi Resmi Berubah)');
                $('#riwayatUpdateLabel').html('<i class="la la-refresh mr-1 text-primary"></i> Perbarui Kondisi Fisik di Peta Menjadi Kondisi Baru');
                $('#riwayatUpdateDesc').html('Status fisik sarana di peta dan dashboard akan resmi berganti menjadi <strong>konstruksi baru</strong> dan status aset menjadi <strong>Aset Pemda</strong>.');

                $('#multiAsetTahapNotice').html('<i class="la la-check-circle mr-1"></i> <strong>Tahap Realisasi (Selesai):</strong> Memperbarui kondisi fisik seluruh aset yang terikat paket ini menjadi <strong>Aset Pemda</strong> dengan nomor kontrak DPA yang sama.');
                $('#badgeMultiAsetInfo').html('<i class="la la-cubes mr-1"></i> Paket Pekerjaan Bersama');
                var curCode = $('#riwayat_kode_paket').val();
                if (curCode && curCode.startsWith('RENC-')) {
                    $('#riwayat_kode_paket').val(curCode.replace('RENC-', 'PKT-'));
                }
            }
        });

        // Klik tombol aset pasangan untuk berpindah ke detail aset terkait
        $(document).on('click', '.btn-open-related-sarana', function(e) {
            e.preventDefault();
            var targetId = $(this).data('id');
            if (!targetId) return;
            openDetailSarana(targetId);
            setTimeout(function() {
                $('#tab-riwayat-link').tab('show');
            }, 300);
        });

        // Klik tombol "Realisasikan Paket Ini / Usulan Ini" dari kartu riwayat
        $(document).on('click', '.btn-trigger-realisasi-paket', function(e) {
            e.preventDefault();
            var sId = $(this).data('sarana-id');
            var rId = $(this).data('riwayat-id');
            var kd = $(this).data('kode-paket');
            var nm = $(this).data('nama-paket');
            var rawRel = $(this).data('related-ids');
            var relIds = rawRel ? rawRel.toString().split(',').map(function(x) { return parseInt(x); }) : [];
            var planItem = (cachedRiwayatDesaMap && rId) ? cachedRiwayatDesaMap[rId] : null;

            var s = currentSaranaDetail;
            if (s && s.id == sId) {
                bukaModalCatatRiwayat(s, 'realisasi', kd, nm, relIds, planItem);
            } else {
                $.getJSON('<?= base_url("psu/getDetailSarana/") ?>' + sId, function(resp) {
                    if (resp.success) {
                        bukaModalCatatRiwayat(resp.data, 'realisasi', kd, nm, relIds, planItem || resp.data.latest_perencanaan);
                    }
                });
            }
        });

        $(document).on('click', '.btn-realisasikan-sarana', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $.getJSON('<?= base_url("psu/getDetailSarana/") ?>' + id, function(resp) {
                if (resp.success) {
                    var s = resp.data;
                    var plan = s.latest_perencanaan || null;
                    var relIds = [];
                    if (plan && plan.related_sarana_id) {
                        try { relIds = [].concat(JSON.parse(plan.related_sarana_id)); }
                        catch(ex) { relIds = ('' + plan.related_sarana_id).split(',').map(function(x){ return parseInt(x); }); }
                    }
                    var kd = plan ? plan.kode_paket : (s.kode_paket || '');
                    var nm = plan ? plan.nama_paket : (s.nama_paket || '');
                    bukaModalCatatRiwayat(s, 'realisasi', kd, nm, relIds, plan);
                }
            });
        });

        // Edit Riwayat Penanganan (Perencanaan atau Realisasi)
        $(document).on('click', '.btn-edit-riwayat', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var item = cachedRiwayatDesaMap[id];
            if (!item) {
                Swal.fire('Error', 'Data riwayat tidak ditemukan dalam sesi aktif', 'error');
                return;
            }

            var s = currentSaranaDetail;
            if (!s) return;

            $('#formTambahRiwayat')[0].reset();
            $('#riwayat_sarana_id').val(item.sarana_id);
            $('#riwayat_id').val(item.id);
            $('#previewFotoRiwayatContainer').empty().hide();
            $('#labelCountFotoRiwayat').text('0 foto');
            $('#labelFotoRiwayatCustom').text('Pilih file baru jika ingin menambah / mengganti foto...');

            var isJalan = (s.jenis_sarana === 'JALAN' || !s.jenis_sarana);
            var jenisBadge = isJalan ? '<span class="badge badge-warning text-white mr-1">Jalan</span>' : '<span class="badge badge-info text-white mr-1">Drainase</span>';
            $('#riwayatInfoNamaRuas').html(jenisBadge + ' ' + (s.nama_sarana || '-'));
            $('#riwayatInfoDesa').text((s.nama_desa || '-') + ' (RT ' + (s.rt || '-') + ' / RW ' + (s.rw || '-') + ')');

            var curKond = (s.kondisi_eksisting || '-') + ' • Kondisi: ' + (s.kondisi || 'Baik') + (s.tahun_bangun ? ' (TA ' + s.tahun_bangun + ')' : '');
            var stAssetLabel = s.status_asset || 'Aset Pemda';
            var stAssetBadge = (stAssetLabel === 'Perencanaan')
                ? '<span class="badge badge-warning text-dark border border-warning px-2 py-1"><i class="la la-calendar-check-o"></i> DALAM PERENCANAAN</span>'
                : '<span class="badge badge-secondary px-2 py-1">' + stAssetLabel + '</span>';

            $('#riwayatInfoKondisiSaatIni').html('<div class="small text-muted">Kondisi Lapangan: <span class="font-weight-bold text-dark">' + curKond + '</span></div><div>Status Aset: ' + stAssetBadge + '</div>');

            // Deteksi apakah riwayat ini tahap perencanaan atau realisasi
            var isPlan = (item.status_asset === 'Perencanaan' || (item.kegiatan && item.kegiatan.indexOf('PERENCANAAN') !== -1));
            if (isPlan) {
                $('#tahap_perencanaan').prop('checked', true).trigger('change');
            } else {
                $('#tahap_realisasi').prop('checked', true).trigger('change');
            }

            // Pre-fill data
            var cleanKeg = item.kegiatan ? item.kegiatan.replace(/^\[PERENCANAAN\]\s*/i, '').trim() : '';
            if (cleanKeg && $('#riwayat_kegiatan option[value="' + cleanKeg + '"]').length === 0) {
                $('#riwayat_kegiatan').append(new Option(cleanKeg, cleanKeg, true, true));
            }
            $('#riwayat_kegiatan').val(cleanKeg || 'Urusan penyelenggaraan PSU perumahan.');
            $('#riwayat_tahun').val(item.tahun || '');
            if (isJalan) {
                if (item.kondisi_eksisting) {
                    $('#riwayat_kondisi_eksisting').val(item.kondisi_eksisting).trigger('change');
                }
                if (item.jenis_jalan) {
                    $('#riwayat_jenis_jalan').val(item.jenis_jalan);
                }
                $('#riwayat_ketebalan').val(item.ketebalan || '');
            } else {
                var valSal = item.jenis_saluran || ((item.kondisi_eksisting && item.kondisi_eksisting !== 'Terbangun') ? item.kondisi_eksisting : '') || 'Pasangan Batu / Mortar';
                $('#riwayat_kondisi_eksisting').val(valSal).trigger('change');
                if (item.tipe_saluran) {
                    if (valSal === 'Beton Konvensional') {
                        if (['S1', 'S2', 'S3', 'S4'].indexOf(item.tipe_saluran) !== -1) {
                            $('#riwayat_tipe_saluran_select').val(item.tipe_saluran);
                            $('#riwayat_tipe_saluran_konvensional_lainnya').hide();
                        } else {
                            $('#riwayat_tipe_saluran_select').val('Lainnya');
                            $('#riwayat_tipe_saluran_konvensional_lainnya').val(item.tipe_saluran).show();
                        }
                    } else {
                        $('#riwayat_tipe_saluran_manual').val(item.tipe_saluran);
                    }
                }
            }
            $('#riwayat_kondisi').val(item.kondisi || 'Baik');
            $('#riwayat_sumber_dana').val(item.sumber_dana || '');

            // Pre-fill Volume & Segmen
            $('#riwayat_panjang_penanganan').val(item.panjang_penanganan || (s ? s.panjang_meter : ''));
            $('#riwayat_lebar_penanganan').val(item.lebar_penanganan || (s ? s.lebar_meter : ''));
                    var curTotalPanjang = s && s.panjang_meter ? parseFloat(s.panjang_meter) : 0;
            $('#labelPanjangAsetAsli').text('Total Ruas: ' + (curTotalPanjang ? curTotalPanjang.toFixed(1) + ' m' : '-'));
            var curTotalLebar = s && s.lebar_meter ? parseFloat(s.lebar_meter) : 0;
            $('#labelLebarAsetAsli').text('Lebar Asli: ' + (curTotalLebar ? curTotalLebar.toFixed(1) + ' m' : '-'));
            $('#riwayat_panjang_penanganan').trigger('input');
            var danaPaket = item.is_multi_aset == 1 ? (item.total_dana_paket ?? item.jumlah_dana) : item.jumlah_dana;
            $('#riwayat_jumlah_dana').val(danaPaket > 0 ? formatRupiah(danaPaket) : '');
            $('#riwayat_keterangan').val(item.keterangan || '');
            $('#riwayat_update_sarana_utama').prop('checked', Boolean(s && s.can_edit)).prop('disabled', !(s && s.can_edit));

            // Pre-fill data Nama Usulan & Kode Paket (untuk semua paket)
            $('#riwayat_kode_paket').val(item.kode_paket || '');
            $('#riwayat_nama_paket').val(item.nama_paket || '');

            // Pre-fill data multi-aset 1 DPA jika ada aset pasangan
            var isMulti = (item.is_multi_aset == 1 || (item.related_sarana_id && item.related_sarana_id != ''));
            var relIds = [];
            if (item.related_sarana_id) {
                try {
                    relIds = [].concat(JSON.parse(item.related_sarana_id));
                } catch(e) {
                    relIds = ('' + item.related_sarana_id).split(',').map(function(x) { return x.trim(); });
                }
            }
            if (isMulti) {
                $('#riwayat_is_multi_aset').prop('checked', true);
                $('#containerMultiAsetForm').removeClass('d-none');
            } else {
                $('#riwayat_is_multi_aset').prop('checked', false);
                $('#containerMultiAsetForm').addClass('d-none');
            }
            if (item.kode_paket) {
                $.getJSON('<?= base_url("psu/get_riwayat_paket/") ?>' + encodeURIComponent(item.kode_paket), function(pResp) {
                    var pMap = (pResp && pResp.success) ? pResp.package_map : {};
                    loadCandidateSaranaRelation(item.sarana_id, relIds, pMap);
                }).fail(function() {
                    loadCandidateSaranaRelation(item.sarana_id, relIds, {});
                });
            } else {
                loadCandidateSaranaRelation(item.sarana_id, relIds, {});
            }

            $('#modalTambahRiwayatTitle').html('<i class="la la-edit mr-1 text-warning"></i> Edit ' + (isPlan ? 'Usulan Perencanaan Sarana' : 'Realisasi Penanganan Sarana'));
            $('#btnSubmitRiwayat').html('<i class="la la-save mr-1"></i> Simpan Perubahan Riwayat');

            $('#modalTambahRiwayat').modal('show');
        });

        // Toggle dropdown jenis konstruksi pada modal riwayat
        $('#riwayat_kondisi_eksisting').on('change', function() {
            var val = $(this).val();
            var isJalan = (currentSaranaDetail && currentSaranaDetail.jenis_sarana === 'JALAN');

            if (isJalan) {
                $('#riwayatWrapperTypeSaluran').hide();
                $('#riwayatWrapperKetebalan').show();
                $('#riwayatColKonstruksi').removeClass('col-md-6 col-md-12').addClass('col-md-4');
                var $sel = $('#riwayat_jenis_jalan');
                $sel.empty();

                if (val === 'Paving blok') {
                    $('#riwayatLabelJenisJalan').text('Jenis Paving');
                    jenisPavingList.forEach(function(opt) {
                        $sel.append($('<option>', { value: opt, text: opt }));
                    });
                    $('#riwayatWrapperJenisJalan').show();
                } else if (val === 'Beton') {
                    $('#riwayatLabelJenisJalan').text('Jenis Beton');
                    jenisBetonList.forEach(function(opt) {
                        $sel.append($('<option>', { value: opt, text: opt }));
                    });
                    $('#riwayatWrapperJenisJalan').show();
                } else if (val === 'Aspal') {
                    $('#riwayatLabelJenisJalan').text('Jenis Aspal');
                    jenisAspalList.forEach(function(opt) {
                        $sel.append($('<option>', { value: opt, text: opt }));
                    });
                    $('#riwayatWrapperJenisJalan').show();
                } else {
                    $('#riwayatWrapperJenisJalan').hide();
                }
            } else {
                $('#riwayatWrapperJenisJalan').hide();
                $('#riwayatWrapperKetebalan').hide();

                // Samakan dengan form Jenis Saluran pada modal Tambah Sarana PSU Permukiman
                if (!val || val.indexOf('Pasangan Batu') !== -1) {
                    $('#riwayatWrapperTypeSaluran').hide();
                    $('#riwayatColKonstruksi').removeClass('col-md-4 col-md-6').addClass('col-md-12');
                    $('#riwayat_tipe_saluran_select').val('');
                    $('#riwayat_tipe_saluran_konvensional_lainnya').val('').hide();
                    $('#riwayat_tipe_saluran_manual').val('');
                } else if (val === 'Beton Konvensional') {
                    $('#riwayatColKonstruksi').removeClass('col-md-4 col-md-12').addClass('col-md-6');
                    $('#riwayatWrapperTypeSaluran').show();
                    $('#riwayatContainerTypeBetonKonvensional').show();
                    $('#riwayatContainerTypeManual').hide();
                    $('#riwayat_tipe_saluran_manual').val('');
                    if ($('#riwayat_tipe_saluran_select').val() === 'Lainnya') {
                        $('#riwayat_tipe_saluran_konvensional_lainnya').show();
                    } else {
                        $('#riwayat_tipe_saluran_konvensional_lainnya').hide();
                    }
                } else {
                    $('#riwayatColKonstruksi').removeClass('col-md-4 col-md-12').addClass('col-md-6');
                    $('#riwayatWrapperTypeSaluran').show();
                    $('#riwayatContainerTypeBetonKonvensional').hide();
                    $('#riwayatContainerTypeManual').show();
                    $('#riwayat_tipe_saluran_select').val('');
                    $('#riwayat_tipe_saluran_konvensional_lainnya').val('').hide();
                }
            }
        });

        $('#riwayat_tipe_saluran_select').on('change', function() {
            if ($(this).val() === 'Lainnya') {
                $('#riwayat_tipe_saluran_konvensional_lainnya').show().focus();
            } else {
                $('#riwayat_tipe_saluran_konvensional_lainnya').hide().val('');
            }
        });

        function getRiwayatTipeSaluran() {
            var isJalan = (currentSaranaDetail && currentSaranaDetail.jenis_sarana === 'JALAN');
            if (isJalan) return '';
            var jns = $('#riwayat_kondisi_eksisting').val();
            if (!jns || jns.indexOf('Pasangan Batu') !== -1) {
                return '';
            }
            if (jns === 'Beton Konvensional') {
                var sel = $('#riwayat_tipe_saluran_select').val();
                if (sel === 'Lainnya') {
                    var custom = $.trim($('#riwayat_tipe_saluran_konvensional_lainnya').val());
                    return custom || 'Lainnya';
                }
                return sel || '';
            }
            return $.trim($('#riwayat_tipe_saluran_manual').val());
        }

        // Format Rupiah jumlah dana riwayat
        $('#riwayat_jumlah_dana').on('keyup change', function() {
            this.value = formatRupiah(this.value);
            updateNominalPembagianDpa();
        });

        function parseDanaNumeric(val) {
            return parseInt(String(val || '').replace(/[^0-9]/g, ''), 10) || 0;
        }

        function updateNominalPembagianDpa() {
            var totalDana = parseDanaNumeric($('#riwayat_jumlah_dana').val());
            var totalPersen = 0;
            $('#listPembagianDanaDpa .input-persen-dpa').each(function() {
                var p = parseFloat($(this).val()) || 0;
                totalPersen += p;
                var nom = Math.round(totalDana * (p / 100));
                $(this).closest('.row-pembagian-dpa').find('.nominal-dpa-label').text('Rp ' + nom.toLocaleString('id-ID'));
            });
            var roundedTotal = Math.round(totalPersen * 100) / 100;
            var $badge = $('#badgeTotalPersenDpa');
            $badge.text(roundedTotal + '%');
            if (roundedTotal === 100) {
                $badge.removeClass('badge-danger').addClass('badge-success');
            } else {
                $badge.removeClass('badge-success').addClass('badge-danger');
            }
        }

        function refreshPembagianDanaDpa(forceReset) {
            var tahap = $('input[name="tahap_penanganan"]:checked').val();
            var $relCards = $('.card-related-item');
            var $wrap = $('#wrapperPembagianDanaDpa');
            var $list = $('#listPembagianDanaDpa');

            if (tahap !== 'realisasi' || $relCards.length === 0) {
                $wrap.hide();
                $list.empty();
                return;
            }

            var items = [];
            var primaryName = $('#riwayat_sarana_nama').text().trim() || 'Sarana Utama';
            items.push({ key: 'utama', name: primaryName + ' (Utama)', inputName: 'persentase_utama' });
            $relCards.each(function() {
                var rId = $(this).data('id');
                var rName = $(this).find('strong').first().text().trim() || ('Sarana #' + rId);
                items.push({ key: 'rel_' + rId, name: rName, inputName: 'related_persentase[' + rId + ']' });
            });

            var existingVals = {};
            if (!forceReset) {
                $list.find('.input-persen-dpa').each(function() {
                    existingVals[$(this).data('key')] = $(this).val();
                });
            }

            var count = items.length;
            var basePct = Math.floor((100 / count) * 100) / 100;
            var firstPct = Math.round((100 - basePct * (count - 1)) * 100) / 100;

            $list.empty();
            items.forEach(function(it, idx) {
                var val = (!forceReset && existingVals[it.key] !== undefined) ? existingVals[it.key] : (idx === 0 ? firstPct : basePct);
                var rowHtml = '<div class="d-flex align-items-center justify-content-between mb-1 row-pembagian-dpa" style="gap: 8px;">' +
                    '<div class="small text-truncate flex-grow-1" title="' + it.name.replace(/"/g, '&quot;') + '">' + it.name + '</div>' +
                    '<div class="input-group input-group-sm" style="width: 105px; flex-shrink: 0;">' +
                        '<input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm text-right input-persen-dpa" data-key="' + it.key + '" name="' + it.inputName + '" value="' + val + '">' +
                        '<div class="input-group-append"><span class="input-group-text px-1">%</span></div>' +
                    '</div>' +
                    '<div class="small font-weight-bold text-success text-right nominal-dpa-label" style="width: 115px; flex-shrink: 0;">Rp 0</div>' +
                '</div>';
                $list.append(rowHtml);
            });

            $wrap.show();
            updateNominalPembagianDpa();
        }

        $(document).on('input change', '.input-persen-dpa', function() {
            updateNominalPembagianDpa();
        });
        $(document).on('click', '#btnBagiRataDpa', function() {
            refreshPembagianDanaDpa(true);
        });
        $(document).on('change', 'input[name="tahap_penanganan"]', function() {
            refreshPembagianDanaDpa(false);
        });
        var listRelNode = document.getElementById('relatedSaranaSelectedContainer');
        if (listRelNode && window.MutationObserver) {
            new MutationObserver(function() {
                refreshPembagianDanaDpa(false);
            }).observe(listRelNode, { childList: true });
        }

        // Preview upload foto riwayat
        $('#riwayat_foto_input').on('change', function() {
            var files = this.files;
            var $preview = $('#previewFotoRiwayatContainer');
            $preview.empty();

            if (files && files.length > 0) {
                $('#labelCountFotoRiwayat').text(files.length + ' foto dipilih');
                $('#labelFotoRiwayatCustom').text(files.length + ' file foto siap diupload');
                $preview.show();

                Array.from(files).forEach(function(file) {
                    if (file.type.match('image.*')) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $preview.append(
                                '<div class="position-relative d-inline-block mr-1 mb-1">' +
                                    '<img src="' + e.target.result + '" class="rounded border" style="width: 55px; height: 55px; object-fit: cover;">' +
                                '</div>'
                            );
                        };
                        reader.readAsDataURL(file);
                    }
                });
            } else {
                $('#labelCountFotoRiwayat').text('0 foto');
                $('#labelFotoRiwayatCustom').text('Pilih foto perbaikan (0%, 50%, 100%)...');
                $preview.hide();
            }
        });

        // Tombol buka modal riwayat
        $('#btnTambahRiwayatFromDetail, #btnBukaRiwayatModal').on('click', function(e) {
            var s = currentSaranaDetail;
            if (s && parseInt(s.validasi, 10) !== 1) {
                e.preventDefault();
                e.stopPropagation();
                Swal.fire({
                    icon: 'warning',
                    title: 'Aset Belum Divalidasi',
                    text: 'Catat Perbaikan hanya bisa diklik jika status aset sudah divalidasi.'
                });
                return false;
            }
            bukaModalCatatRiwayat();
        });

        // Tombol riwayat langsung dari baris tabel
        $(document).on('click', '.btn-riwayat-sarana', function() {
            var id = $(this).data('id');
            openDetailSarana(id);
            setTimeout(function() {
                $('#tab-riwayat-link').tab('show');
            }, 350);
        });

        // Submit simpan riwayat
        $('#formTambahRiwayat').on('submit', function(e) {
            e.preventDefault();
            var $btn = $('#btnSubmitRiwayat');
            $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Menyimpan...');

            var formData = new FormData(this);
            if (!$.trim($('#riwayat_kondisi_eksisting').val())) {
                $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan');
                Swal.fire('Perhatian', 'Rencana Konstruksi Baru wajib dipilih!', 'warning');
                $('#riwayat_kondisi_eksisting').focus();
                return;
            }
            if (!$.trim($('#riwayat_sumber_dana').val())) {
                $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan');
                Swal.fire('Perhatian', 'Usulan Sumber Dana wajib dipilih!', 'warning');
                $('#riwayat_sumber_dana').focus();
                return;
            }
            var tahapVal = formData.get('tahap_penanganan');
            if (tahapVal === 'realisasi') {
                if (!$.trim($('#riwayat_penyedia_jasa').val())) {
                    $btn.prop('disabled', false).html('<i class="la la-check-circle mr-1"></i> Simpan Realisasi Fisik (Kondisi Resmi Berubah)');
                    Swal.fire('Perhatian', 'Penyedia Jasa / Pelaksana wajib diisi!', 'warning');
                    $('#riwayat_penyedia_jasa').focus();
                    return;
                }
                if (!$.trim($('#riwayat_nomor_kontrak').val())) {
                    $btn.prop('disabled', false).html('<i class="la la-check-circle mr-1"></i> Simpan Realisasi Fisik (Kondisi Resmi Berubah)');
                    Swal.fire('Perhatian', 'Nomor Kontrak (SPK) wajib diisi!', 'warning');
                    $('#riwayat_nomor_kontrak').focus();
                    return;
                }
                if (!$.trim($('#riwayat_tanggal_kontrak').val())) {
                    $btn.prop('disabled', false).html('<i class="la la-check-circle mr-1"></i> Simpan Realisasi Fisik (Kondisi Resmi Berubah)');
                    Swal.fire('Perhatian', 'Tanggal Kontrak wajib diisi!', 'warning');
                    $('#riwayat_tanggal_kontrak').focus();
                    return;
                }
                if (!$.trim($('#riwayat_nilai_kontrak').val())) {
                    $btn.prop('disabled', false).html('<i class="la la-check-circle mr-1"></i> Simpan Realisasi Fisik (Kondisi Resmi Berubah)');
                    Swal.fire('Perhatian', 'Nilai Kontrak (Rp) wajib diisi!', 'warning');
                    $('#riwayat_nilai_kontrak').focus();
                    return;
                }
            }
            var isJalan = (currentSaranaDetail && currentSaranaDetail.jenis_sarana === 'JALAN');
            if (isJalan) {
                var rjJalan = $('#riwayat_jenis_jalan').val();
                if (!rjJalan) {
                    $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan Catatan Perbaikan');
                    Swal.fire('Perhatian', 'Jenis jalan wajib dipilih!', 'warning');
                    $('#riwayat_jenis_jalan').focus();
                    return;
                }
                var rTebal = $.trim($('#riwayat_ketebalan').val());
                if (!rTebal) {
                    $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan Catatan Perbaikan');
                    Swal.fire('Perhatian', 'Ketebalan jalan wajib diisi!', 'warning');
                    $('#riwayat_ketebalan').focus();
                    return;
                }
            } else {
                var chosenJenisSaluran = $('#riwayat_kondisi_eksisting').val();
                var tipeSaluran = getRiwayatTipeSaluran();
                formData.set('jenis_saluran', chosenJenisSaluran);
                formData.set('tipe_saluran', tipeSaluran);
                formData.set('kondisi_eksisting', 'Terbangun');
                formData.set('jenis_jalan', '');
                formData.set('ketebalan', '');
            }
            // Tampilan memakai titik ribuan; nilai yang dikirim tetap angka murni.
            formData.set('jumlah_dana', String(formData.get('jumlah_dana') || '').replace(/[^0-9]/g, ''));
            $.ajax({
                url: '<?= base_url("psu/simpan_riwayat") ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(resp) {
                    $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan Catatan Perbaikan');
                    if (resp.success) {
                        $('#modalTambahRiwayat').modal('hide');
                        Swal.fire({
                            title: 'Berhasil!',
                            text: resp.message || 'Riwayat penanganan berhasil dicatat',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        var sId = $('#riwayat_sarana_id').val();
                        loadRiwayatSarana(sId, true);
                        // Refresh data tabel/peta jika kondisi sarana utama diperbarui
                        if ($('#riwayat_update_sarana_utama').is(':checked')) {
                            setTimeout(function() {
                                location.reload();
                            }, 1600);
                        }
                    } else {
                        Swal.fire('Gagal', resp.message || 'Gagal menyimpan riwayat penanganan', 'error');
                    }
                },
                error: function() {
                    $btn.prop('disabled', false).html('<i class="la la-save mr-1"></i> Simpan Catatan Perbaikan');
                    Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan riwayat', 'error');
                }
            });
        });

        // Hapus riwayat penanganan
        $(document).on('click', '.btn-hapus-riwayat', function() {
            var rId = $(this).data('id');
            var sId = $(this).data('sarana-id');
            Swal.fire({
                title: 'Hapus Riwayat Penanganan?',
                text: 'Data riwayat penanganan ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("psu/hapus_riwayat/") ?>' + rId, {}, function(resp) {
                        if (resp.success) {
                            Swal.fire({
                                title: 'Terhapus!',
                                text: resp.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadRiwayatSarana(sId, true);
                            setTimeout(function() {
                                location.reload();
                            }, 1200);
                        } else {
                            Swal.fire('Gagal', resp.message, 'error');
                        }
                    }, 'json').fail(function() {
                        Swal.fire('Error', 'Gagal menghapus data riwayat dari server', 'error');
                    });
                }
            });
        });

        $('#modalDetailSarana').on('shown.bs.modal', function () {
            if (saranaMap) {
                saranaMap.invalidateSize();
                if (saranaPolyline) {
                    var bounds = saranaPolyline.getBounds();
                    if (bounds && bounds.isValid()) {
                        saranaMap.fitBounds(bounds, { padding: [40, 40] });
                    }
                }
            }
        });

        // ==========================================
        // EXPORT DATA INVENTARIS SARANA PSU DESA
        // ==========================================
        // Sinkronisasi filter saat tombol export diklik
        $('#btnExportSaranaDesa').on('click', function() {
            var activeJenis = $('#selectFilterJenis').val();
            var activeStatus = $('#selectFilterStatusAsset').val();
            if (activeJenis) {
                $('#export_filter_jenis').val(activeJenis);
            }
            if (activeStatus) {
                $('#export_filter_status_asset').val(activeStatus);
            }
        });

        // Tombol Pilih Semua Kolom
        $('#btnExportSaranaSelectAll').on('click', function() {
            $('.chk-col-sarana').prop('checked', true);
        });

        // Tombol Hapus Semua Kolom
        $('#btnExportSaranaDeselectAll').on('click', function() {
            $('.chk-col-sarana').prop('checked', false);
        });

        // Validasi Form Export Sarana
        $('#formExportSaranaDesa').on('submit', function(e) {
            var checkedCount = $('.chk-col-sarana:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Silakan centang minimal 1 kolom yang ingin di-export.',
                    icon: 'warning',
                    confirmButtonColor: '#3085d6'
                });
                return false;
            }

            var $btn = $('#btnProsesExportSarana');
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Memproses...');
            setTimeout(function() {
                $btn.prop('disabled', false).html(origHtml);
                $('#modalExportSaranaDesa').modal('hide');
            }, 1500);

            return true;
        });

        // Multi-modal stacking handler (memastikan modal yang dibuka di atas modal lain muncul paling depan)
        $(document).on('show.bs.modal', '.modal', function () {
            var zIndex = 1050 + (10 * $('.modal:visible').length);
            $(this).css('z-index', zIndex);
            setTimeout(function() {
                $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
            }, 0);
        });

        $(document).on('hidden.bs.modal', '.modal', function () {
            if ($('.modal:visible').length > 0) {
                $('body').addClass('modal-open');
            }
        });
    });
    </script>
