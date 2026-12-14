<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>" />
<script src="<?= base_url('assets/js/perkim-basemaps.js?v=3') ?>"></script>
<script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=' . (defined('ENVIRONMENT') && ENVIRONMENT === 'development' ? time() : '2.2')) ?>"></script>

<style>
.paket-stat-card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.paket-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
}
.paket-stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}
.badge-perencanaan {
    background-color: #f59e0b;
    color: #fff;
    font-weight: 600;
}
.badge-realisasi {
    background-color: #10b981;
    color: #fff;
    font-weight: 600;
}
.badge-multi-aset {
    background-color: #6366f1;
    color: #fff;
    font-size: 10.5px;
}
.nav-pills-paket .nav-link {
    border-radius: 20px;
    padding: 7px 18px;
    font-weight: 600;
    font-size: 12.5px;
    color: #475569;
    border: 1px solid #cbd5e1;
    margin-right: 8px;
    background: #fff;
}
.nav-pills-paket .nav-link.active {
    background-color: #1e3a8a !important;
    color: #fff !important;
    border-color: #1e3a8a !important;
}
.table-paket thead th {
    background-color: #1e40af;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 12px;
    vertical-align: middle;
    border: none;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}
.paket-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
    cursor: pointer;
    border: 1px solid #cbd5e1;
    transition: transform 0.15s ease;
}
.paket-thumb:hover {
    transform: scale(1.06);
}

/* Pastikan kontrol tabel Paket tidak ikut bergeser saat tabel di-scroll */
#tablePaket_wrapper {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
}

/* Row 1: Kontrol atas (Length di kiri, Search & Buttons di kanan) */
#tablePaket_wrapper > .row:first-child {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin-bottom: 0.75rem !important;
    width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
}
#tablePaket_wrapper > .row:first-child > div:first-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
    padding-left: 0 !important;
}
#tablePaket_wrapper > .row:first-child > div:last-child {
    flex: 1 1 auto !important;
    width: auto !important;
    max-width: none !important;
    padding-right: 0 !important;
}
#tablePaket_filter {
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
#tablePaket_filter label {
    display: inline-flex !important;
    align-items: center !important;
    margin-bottom: 0 !important;
    white-space: nowrap !important;
    font-size: 13px;
    font-weight: 500;
}
#tablePaket_filter label input[type="search"] {
    display: inline-block !important;
    width: 180px !important;
    margin-left: 6px !important;
    margin-bottom: 0 !important;
    height: 32px !important;
}
#tablePaket_filter .btn {
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    margin-left: 0 !important;
    height: 32px !important;
    display: inline-flex !important;
    align-items: center !important;
    line-height: 1 !important;
}

/* Row 2: Khusus tabel yang memiliki scroll horizontal */
#tablePaket_wrapper > .row:nth-child(2) {
    width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
}
#tablePaket_wrapper > .row:nth-child(2) > [class*="col-"] {
    width: 100% !important;
    max-width: 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}
#tablePaket_wrapper .table-responsive {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    margin-bottom: 0.5rem !important;
}

/* Row 3: Kontrol bawah (Info data di kiri, Nomor halaman di kanan) */
#tablePaket_wrapper > .row:last-child {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-top: 0.5rem !important;
}
#tablePaket_wrapper > .row:last-child > div:first-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
    padding-left: 0 !important;
}
#tablePaket_wrapper > .row:last-child > div:last-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
    padding-right: 0 !important;
}
</style>

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <!-- PAGE HEADER -->
            <div class="page-header mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-1 font-weight-bold text-dark">
                            <i class="la la-cubes text-primary mr-1"></i> Rekap Kegiatan & DPA
                        </h4>
                        <p class="text-muted mb-0 small">
                            Monitoring terpadu paket pekerjaan fisik PSU (Perencanaan / Usulan DPA & Realisasi Fisik Lapangan Selesai)
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('psu/jalan') ?>" class="btn btn-outline-primary btn-round btn-sm font-weight-bold mr-1">
                            <i class="la la-road mr-1"></i> Data Jalan
                        </a>
                        <a href="<?= base_url('psu/drainase') ?>" class="btn btn-outline-info btn-round btn-sm font-weight-bold mr-1">
                            <i class="la la-tint mr-1"></i> Data Drainase
                        </a>
                        <a href="<?= base_url('psu/peta') ?>" class="btn btn-primary btn-round btn-sm text-white shadow-sm font-weight-bold">
                            <i class="la la-globe mr-1"></i> Buka WebGIS
                        </a>
                    </div>
                </div>
            </div>

            <!-- SUMMARY STAT CARDS -->
            <div class="row mb-3">
                <!-- Total Kegiatan -->
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="card paket-stat-card h-100 p-3 bg-white">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase font-weight-bold" style="letter-spacing:0.4px;">Total Kegiatan</small>
                                <h3 class="mb-0 font-weight-bold text-dark mt-1"><?= number_format($summary_paket->total_paket ?? 0) ?></h3>
                                <small class="text-muted">Kegiatan terdaftar</small>
                            </div>
                            <div class="paket-stat-icon bg-primary text-white">
                                <i class="la la-cubes"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paket Perencanaan -->
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="card paket-stat-card h-100 p-3 bg-white border-left border-warning" style="border-left-width: 4px !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-warning text-uppercase font-weight-bold" style="letter-spacing:0.4px;">Tahap Perencanaan</small>
                                <h3 class="mb-0 font-weight-bold text-dark mt-1"><?= number_format($summary_paket->total_perencanaan ?? 0) ?> <span class="small font-weight-normal text-muted" style="font-size:12px;">paket</span></h3>
                                <small class="text-muted">Pagu: <strong>Rp <?= number_format($summary_paket->dana_perencanaan ?? 0, 0, ',', '.') ?></strong></small>
                            </div>
                            <div class="paket-stat-icon bg-warning text-white">
                                <i class="la la-clock-o"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paket Realisasi -->
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="card paket-stat-card h-100 p-3 bg-white border-left border-success" style="border-left-width: 4px !important;">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-success text-uppercase font-weight-bold" style="letter-spacing:0.4px;">Realisasi Fisik</small>
                                <h3 class="mb-0 font-weight-bold text-dark mt-1"><?= number_format($summary_paket->total_realisasi ?? 0) ?> <span class="small font-weight-normal text-muted" style="font-size:12px;">paket</span></h3>
                                <small class="text-muted">Realisasi: <strong>Rp <?= number_format($summary_paket->dana_realisasi ?? 0, 0, ',', '.') ?></strong></small>
                            </div>
                            <div class="paket-stat-icon bg-success text-white">
                                <i class="la la-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FILTER CARD -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold text-dark" style="font-size: 13.5px;">
                        <i class="la la-filter text-primary mr-1"></i> Filter Pencarian Kegiatan & Paket
                    </span>
                    <button class="btn btn-sm btn-link text-muted p-0 text-decoration-none" type="button" data-toggle="collapse" data-target="#collapseFilter">
                        <i class="la la-angle-down"></i> Sembunyikan / Tampilkan
                    </button>
                </div>
                <div class="collapse show" id="collapseFilter">
                    <div class="card-body py-3 bg-light">
                        <form method="GET" action="<?= base_url('psu/paket') ?>" id="formFilterPaket">
                            <div class="row">
                                <div class="col-md-2 col-sm-6 mb-2">
                                    <label class="small font-weight-bold mb-1">Tahun Anggaran</label>
                                    <select name="tahun" id="filterTahun" class="form-control form-control-sm">
                                        <option value="">Semua Tahun</option>
                                        <?php if (!empty($summary_paket->tahun_list)): ?>
                                            <?php foreach ($summary_paket->tahun_list as $th): ?>
                                                <option value="<?= htmlspecialchars($th) ?>" <?= ($filters['tahun'] == $th) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($th) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6 mb-2">
                                    <label class="small font-weight-bold mb-1">Sumber Dana</label>
                                    <select name="sumber_dana" id="filterSumberDana" class="form-control form-control-sm">
                                        <option value="">Semua Sumber Dana</option>
                                        <?php if (!empty($summary_paket->sumber_dana_list)): ?>
                                            <?php foreach ($summary_paket->sumber_dana_list as $sd): ?>
                                                <option value="<?= htmlspecialchars($sd) ?>" <?= ($filters['sumber_dana'] == $sd) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($sd) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 col-sm-6 mb-2">
                                    <label class="small font-weight-bold mb-1">Tahap Kegiatan</label>
                                    <select name="status_tahap" id="filterStatusTahap" class="form-control form-control-sm">
                                        <option value="">Semua Tahap</option>
                                        <option value="perencanaan" <?= ($filters['status_tahap'] == 'perencanaan') ? 'selected' : '' ?>>Perencanaan / Usulan</option>
                                        <option value="realisasi" <?= ($filters['status_tahap'] == 'realisasi') ? 'selected' : '' ?>>Realisasi Fisik</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <label class="small font-weight-bold mb-1">Kecamatan</label>
                                    <select name="id_kec" id="filterKecamatan" class="form-control form-control-sm">
                                        <option value="">Semua Kecamatan</option>
                                        <?php if (!empty($kecamatan_list)): ?>
                                            <?php foreach ($kecamatan_list as $kec): ?>
                                                <option value="<?= $kec->id_kec ?>" <?= ($filters['id_kec'] == $kec->id_kec) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($kec->nama_kecamatan) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <label class="small font-weight-bold mb-1">Desa / Kelurahan</label>
                                    <select name="id_desa" id="filterDesa" class="form-control form-control-sm">
                                        <option value="">Semua Desa</option>
                                        <?php if (!empty($desa_list)): ?>
                                            <?php foreach ($desa_list as $ds): ?>
                                                <option value="<?= $ds->id_desa ?>" <?= ($filters['id_desa'] == ($ds->id_desa)) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($ds->nama_desa) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-2">
                                <a href="<?= base_url('psu/paket') ?>" class="btn btn-secondary btn-round btn-sm mr-1">
                                    <i class="la la-refresh mr-1"></i> Reset Filter
                                </a>
                                <button type="submit" class="btn btn-primary btn-round btn-sm">
                                    <i class="la la-filter mr-1"></i> Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MAIN DATA CARD WITH TABS -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <ul class="nav nav-pills nav-pills-paket mb-0" id="tabPaketStatus" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" href="javascript:void(0)" data-filter="ALL">
                                    <i class="la la-list mr-1"></i> Semua Paket 
                                    <span class="badge badge-light ml-1 font-weight-bold"><?= count($paket_list) ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="javascript:void(0)" data-filter="PERENCANAAN">
                                    <i class="la la-clock-o text-warning mr-1"></i> Perencanaan / Usulan
                                    <span class="badge badge-warning ml-1 text-white"><?= $summary_paket->total_perencanaan ?? 0 ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="javascript:void(0)" data-filter="REALISASI">
                                    <i class="la la-check-circle text-success mr-1"></i> Realisasi Fisik Selesai
                                    <span class="badge badge-success ml-1 text-white"><?= $summary_paket->total_realisasi ?? 0 ?></span>
                                </a>
                            </li>
                        </ul>
                        <div class="text-muted small">
                            Total Data: <strong><?= count($paket_list) ?></strong> kegiatan
                        </div>
                    </div>
                </div>

                <div class="card-body p-3">
                    <table id="tablePaket" class="table table-bordered table-hover table-striped table-paket w-100" style="font-size: 12.5px;">
                            <thead>
                                <tr>
                                    <th style="width: 40px;" class="text-center">No</th>
                                    <th style="width: 130px;">Kode / No</th>
                                    <th>Nama Kegiatan & Pekerjaan</th>
                                    <th style="width: 70px;" class="text-center">Tahun</th>
                                    <th style="width: 170px;">Lokasi Wilayah</th>
                                    <th style="width: 130px;">Volume Fisik</th>
                                    <th style="width: 130px;" class="text-right">Pagu / Nilai (Rp)</th>
                                    <th style="width: 110px;" class="text-center">Status Tahap</th>
                                    <th style="width: 90px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($paket_list)): ?>
                                    <?php $no = 1; foreach ($paket_list as $p): ?>
                                        <?php 
                                            $isPlan = ($p->status_tahap === 'perencanaan');
                                            $statusBadge = $isPlan 
                                                ? '<span class="badge badge-warning text-white"><i class="la la-clock-o mr-1"></i>Perencanaan</span>' 
                                                : '<span class="badge badge-success"><i class="la la-check mr-1"></i>Realisasi</span>';
                                            $statusText = $isPlan ? 'PERENCANAAN' : 'REALISASI';
                                            
                                            $desaStr = !empty($p->desa_names) ? implode(', ', $p->desa_names) : '-';
                                            $kecStr  = !empty($p->kecamatan_names) ? implode(', ', $p->kecamatan_names) : '-';
                                            $itemCount = count($p->items ?? []);

                                            // Deteksi Jenis Sarana (JALAN vs DRAINASE) & Dimensi
                                            $isDrainase = (strtoupper($p->jenis_sarana ?? '') === 'DRAINASE');
                                            $lebarArr = [];
                                            $tebalArr = [];
                                            $tipeSalArr = [];

                                            if (!empty($p->items)) {
                                                foreach ($p->items as $it) {
                                                    $js = strtoupper(trim($it->jenis_sarana ?? ''));
                                                    if ($js === 'DRAINASE') $isDrainase = true;

                                                    $l = (float)($it->lebar_penanganan > 0 ? $it->lebar_penanganan : ($it->lebar_asli ?? 0));
                                                    if ($l > 0) {
                                                        $lStr = number_format($l, 1, ',', '.');
                                                        if (!in_array($lStr, $lebarArr)) $lebarArr[] = $lStr;
                                                    }

                                                    $t = trim($it->ketebalan ?? '');
                                                    if ($t !== '' && $t !== '-') {
                                                        if (is_numeric($t)) $t .= ' cm';
                                                        if (!in_array($t, $tebalArr)) $tebalArr[] = $t;
                                                    }

                                                    $ts = trim($it->tipe_saluran ?? '');
                                                    if (empty($ts) || $ts === '-') {
                                                        $ts = trim($it->riwayat_jenis_saluran ?? ($it->jenis_saluran ?? ''));
                                                    }
                                                    if (empty($ts) || $ts === '-') {
                                                        $ts = trim($it->riwayat_kondisi_eksisting ?? ($it->kondisi_eksisting ?? ''));
                                                    }
                                                    if ($ts !== '' && $ts !== '-' && strtolower($ts) !== 'terbangun') {
                                                        if (!in_array($ts, $tipeSalArr)) $tipeSalArr[] = $ts;
                                                    }
                                                }
                                            }

                                            if (!$isDrainase && empty($p->items)) {
                                                $checkText = strtolower(($p->kegiatan ?? '') . ' ' . ($p->nama_paket ?? ''));
                                                if (strpos($checkText, 'drainase') !== false || strpos($checkText, 'saluran') !== false || strpos($checkText, 'parit') !== false || strpos($checkText, 'gorong') !== false) {
                                                    $isDrainase = true;
                                                }
                                            }

                                            $dispLebar = (!empty($p->display_lebar) && $p->display_lebar !== '-') ? $p->display_lebar : (!empty($lebarArr) ? implode(' / ', $lebarArr) . ' m' : '-');
                                            $dispTebal = (!empty($p->display_ketebalan) && $p->display_ketebalan !== '-') ? $p->display_ketebalan : (!empty($tebalArr) ? implode(' / ', $tebalArr) : '-');
                                            $dispTipeSal = (!empty($p->display_tipe_saluran) && $p->display_tipe_saluran !== '-') ? $p->display_tipe_saluran : (!empty($tipeSalArr) ? implode(' / ', $tipeSalArr) : '-');
                                        ?>
                                        <tr data-status="<?= $statusText ?>">
                                            <td class="text-center align-middle"><?= $no++ ?></td>
                                            <td class="align-middle">
                                                <span class="font-weight-bold text-primary font-monospace" style="letter-spacing:0.3px;">
                                                    <?= htmlspecialchars($p->kode_paket) ?>
                                                </span>
                                                <?php if ($p->is_multi_aset || $itemCount > 1): ?>
                                                    <div><span class="badge badge-multi-aset mt-1"><i class="la la-cubes mr-1"></i>Multi-Ruas (<?= $itemCount ?>)</span></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle">
                                                <div class="font-weight-bold text-dark" style="font-size: 13px;">
                                                    <?= htmlspecialchars($p->kegiatan) ?>
                                                </div>
                                                <div class="font-weight-bold text-dark" style="font-size: 13px;">
                                                    <?= htmlspecialchars($p->nama_paket) ?>
                                                </div>
                                                <div class="small text-muted mt-1">
                                                    
                                                    <span class="badge badge-light border mr-1"><i class="la la-money text-muted"></i> <?= htmlspecialchars($p->sumber_dana ?: '-') ?></span>
                                                    <?php if (!empty($p->penyedia_jasa)): ?>
                                                        <span class="badge badge-light border text-primary"><i class="la la-building mr-1"></i><?= htmlspecialchars($p->penyedia_jasa) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if (!empty($p->nomor_kontrak)): ?>
                                                    <div class="small text-muted mt-1" style="font-size: 11px;">
                                                        <i class="la la-file-text-o mr-1"></i>No. Kontrak: <span class="font-monospace text-dark"><?= htmlspecialchars($p->nomor_kontrak) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center align-middle font-weight-bold">
                                                <?= htmlspecialchars($p->tahun ?: '-') ?>
                                            </td>
                                            <td class="align-middle">
                                                <div class="font-weight-bold text-dark"><i class="la la-map-marker text-danger mr-1"></i><?= htmlspecialchars($desaStr) ?></div>
                                                <div class="small text-muted">Kec. <?= htmlspecialchars($kecStr) ?></div>
                                            </td>
                                            <td class="align-middle" data-order="<?= (float)$p->total_panjang ?>">
                                                <?php if ($isDrainase): ?>
                                                    <div style="line-height: 1.45;">
                                                        <div>
                                                            <span class="text-muted small font-weight-bold">P:</span>
                                                            <strong class="text-dark"><?= number_format($p->total_panjang, 1, ',', '.') ?> m</strong>
                                                        </div>
                                                        <div class="mt-1">
                                                            <span class="text-muted small font-weight-bold">Tipe:</span>
                                                            <span class="badge badge-light border text-primary font-weight-bold" style="font-size: 11px; white-space: normal; text-align: left; line-height: 1.3;">
                                                                <i class="la la-tint mr-1"></i><?= htmlspecialchars($dispTipeSal) ?>
                                                            </span>
                                                        </div>
                                                        <?php if ($itemCount > 1): ?>
                                                            <div class="text-muted small mt-1" style="font-size: 10.5px;"><?= $itemCount ?> saluran/segmen</div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div style="line-height: 1.45;">
                                                        <div>
                                                            <span class="text-muted small font-weight-bold">P:</span>
                                                            <strong class="text-dark"><?= number_format($p->total_panjang, 1, ',', '.') ?> m</strong>
                                                        </div>
                                                        <div>
                                                            <span class="text-muted small font-weight-bold">L:</span>
                                                            <span class="text-dark font-weight-bold" style="font-size: 11.5px;"><?= htmlspecialchars($dispLebar) ?></span>
                                                        </div>
                                                        <div>
                                                            <span class="text-muted small font-weight-bold">Tebal:</span>
                                                            <span class="text-info font-weight-bold" style="font-size: 11.5px;">
                                                                <i class="la la-arrows-v"></i> <?= htmlspecialchars($dispTebal) ?>
                                                            </span>
                                                        </div>
                                                        <?php if ($itemCount > 1): ?>
                                                            <div class="text-muted small mt-1" style="font-size: 10.5px;"><?= $itemCount ?> ruas/segmen</div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle text-right font-weight-bold text-dark">
                                                <?php if (!empty($p->nilai_kontrak) && $p->nilai_kontrak > 0): ?>
                                                    <div class="text-success font-weight-bold" title="Nilai Kontrak Realisasi">
                                                        Rp <?= number_format($p->nilai_kontrak, 0, ',', '.') ?>
                                                    </div>
                                                    <?php if (!empty($p->perencanaan_awal) && $p->perencanaan_awal->pagu_anggaran > 0): ?>
                                                        <div class="small text-muted font-weight-normal mt-1" style="font-size: 11px;" title="Pagu Rencana Awal">
                                                            <i class="la la-clock-o text-warning"></i> Pagu: Rp <?= number_format($p->perencanaan_awal->pagu_anggaran, 0, ',', '.') ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?= ($p->total_dana_paket > 0) ? 'Rp ' . number_format($p->total_dana_paket, 0, ',', '.') : '-' ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <?= $statusBadge ?>
                                                <div class="small text-muted mt-1 font-italic"><?= htmlspecialchars($p->status_asset ?: '-') ?></div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type="button" class="btn btn-primary btn-round btn-xs btn-detail-paket shadow-sm" 
                                                        data-kode="<?= htmlspecialchars($p->kode_paket) ?>" 
                                                        title="Lihat Detail & Peta Spasial Paket">
                                                    <i class="la la-eye"></i> Detail
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                </div>
            </div>

        </div>
    </div>

<!-- ========================================================================= -->
<!-- MODAL DETAIL PAKET & PETA SPASIAL LEAFLET                                 -->
<!-- ========================================================================= -->
<div class="modal fade" id="modalDetailPaket" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 70vw; width: 70vw; margin: 15px auto;" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title font-weight-bold" id="modalPaketTitle">
                    <i class="la la-cubes mr-1"></i> Detail Paket Kegiatan Spasial
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <!-- Interactive Leaflet Map for Entire Package Polylines (Proporsional & Jelas) -->
                <div style="position: relative; width: 100%;">
                    <div id="paketMapContainer" style="height: 400px; width: 100%; background: #0f172a;"></div>
                    <div id="mapFloatingInfo" style="position: absolute; top: 12px; left: 60px; z-index: 1000; background: rgba(15, 23, 42, 0.88); backdrop-filter: blur(4px); color: #fff; padding: 6px 14px; border-radius: 20px; font-size: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.35); border: 1px solid rgba(255,255,255,0.18); display: flex; align-items: center;">
                        <i class="la la-map-marker text-warning mr-1"></i> <span id="mapFloatingText">Peta Spasial Kegiatan</span>
                        <button type="button" class="btn btn-xs btn-outline-light font-weight-bold ml-3" id="btnToggleExpandMap" style="border-radius: 12px; font-size: 11px; padding: 2px 8px;">
                            <i class="la la-arrows-v"></i> <span id="textToggleExpandMap">Perbesar 550px</span>
                        </button>
                    </div>
                </div>

                <div class="p-3">
                    <!-- Package Info Banner -->
                    <div class="card bg-light border-0 mb-3">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge badge-dark font-monospace" id="modalKodePaket" style="font-size: 13px;">-</span>
                                        <span id="modalBadgeStatus">-</span>
                                        <span class="badge badge-primary" id="modalBadgeMulti" style="display:none;">Multi-Ruas</span>
                                    </div>
                                    <h5 class="font-weight-bold text-dark mb-1" id="modalNamaPaket">-</h5>
                                    <div class="text-muted small">
                                        <span id="modalLokasi">-</span> &bull; 
                                        Tahun Anggaran: <strong id="modalTahun">-</strong> &bull; 
                                        Sumber Dana: <strong id="modalSumberDana">-</strong>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-right mt-2 mt-md-0 border-left pl-3">
                                    <small class="text-muted text-uppercase font-weight-bold d-block">Pagu / Nilai Anggaran</small>
                                    <h4 class="font-weight-bold text-success mb-1" id="modalDana">-</h4>
                                    <small class="text-muted d-block">
                                        Total Volume: <strong id="modalPanjang" class="text-dark">-</strong> m (<span id="modalLuas">-</span> m²)
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Histori Perencanaan Awal (Untuk Paket Realisasi yang Memiliki Usulan Rencana) -->
                    <div id="boxHistoriPerencanaan" class="card border-0 shadow-none mb-3" style="display:none; background-color: #fffbeb; border-left: 4px solid #f59e0b !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap" style="gap: 6px;">
                                <h6 class="font-weight-bold text-dark mb-0" style="font-size: 13px;">
                                    <i class="la la-history text-warning mr-1"></i> Histori Usulan Perencanaan Awal
                                </h6>
                                <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 11px;">
                                    <i class="la la-check-circle mr-1"></i> Telah Selesai Direalisasikan
                                </span>
                            </div>
                            <div class="row" style="font-size: 12px;">
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Nama Usulan Rencana</span>
                                    <span class="font-weight-bold text-dark" id="modalHistoriNamaPlan">-</span>
                                    <div class="small text-muted font-monospace mt-1 d-flex align-items-center flex-wrap" style="gap:4px;">
                                        <span id="modalHistoriKodePlan">-</span>
                                        <button type="button" class="btn btn-xs btn-outline-warning btn-round py-0 px-2 font-weight-bold btn-buka-detail-plan" id="btnBukaDetailPlan" style="display:none;" title="Lihat detail usulan perencanaan ini">
                                            <i class="la la-external-link mr-1"></i> Buka Rencana
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Pagu Rencana Awal</span>
                                    <h6 class="font-weight-bold text-dark mb-0" id="modalHistoriPaguAwal">-</h6>
                                    <small class="text-muted" id="modalHistoriTahunPlan">-</small>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Nilai Kontrak Realisasi</span>
                                    <h6 class="font-weight-bold text-success mb-0" id="modalHistoriNilaiKontrak">-</h6>
                                    <small class="text-muted">Realisasi Fisik</small>
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Efisiensi / Penghematan</span>
                                    <div class="font-weight-bold" id="modalHistoriEfisiensi">-</div>
                                    <small class="text-muted" id="modalHistoriPersenEfisiensi">-</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Kontrak & Pelaksana (Untuk Realisasi) -->
                    <div id="boxKontrakPaket" class="card border-0 shadow-none mb-3" style="display:none; background-color: #f0f7ff; border-left: 4px solid #1572e8 !important;">
                        <div class="card-body p-3">
                            <h6 class="font-weight-bold text-primary mb-2" style="font-size: 13px;">
                                <i class="la la-file-contract mr-1"></i> Informasi Kontrak & Pelaksanaan Lapangan
                            </h6>
                            <div class="row" style="font-size: 12px;">
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Penyedia Jasa (Kontraktor)</span>
                                    <span class="font-weight-bold text-dark" id="modalPenyediaJasa">-</span>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Nomor & Tgl Kontrak</span>
                                    <div class="font-weight-bold text-dark" id="modalNomorKontrak">-</div>
                                    <div class="small text-muted" id="modalTanggalKontrak">-</div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0 border-right">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Nilai Kontrak</span>
                                    <h6 class="font-weight-bold text-primary mb-0" id="modalNilaiKontrak">-</h6>
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted d-block small font-weight-bold text-uppercase">Waktu & Pengawas</span>
                                    <div class="font-weight-bold text-dark" id="modalWaktuPelaksanaan">-</div>
                                    <div class="small text-muted" id="modalKonsultanPengawas">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paired Alert if available -->
                    <div id="alertPairedPackage" class="alert alert-info py-2 px-3 small d-flex justify-content-between align-items-center" style="display:none !important;">
                        <div>
                            <i class="la la-info-circle mr-1"></i>
                            <span id="alertPairedText">Paket ini terhubung dengan kode paket terkait.</span>
                        </div>
                        <button type="button" class="btn btn-xs btn-primary btn-round font-weight-bold shadow-sm" id="btnLihatPaired">
                            <i class="la la-external-link mr-1"></i> Lihat Paket Terkait
                        </button>
                    </div>

                    <!-- TAB SECTION: DAFTAR RUAS & FOTO DOKUMENTASI -->
                    <ul class="nav nav-tabs nav-line nav-color-primary border-bottom mb-3" id="tabDetailPaket" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold" id="tab-ruas-link" data-toggle="tab" href="#tab-ruas-content" role="tab">
                                <i class="la la-road mr-1"></i> Daftar Ruas / Segmen Sarana (<span id="countRuas">0</span>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" id="tab-foto-link" data-toggle="tab" href="#tab-foto-content" role="tab">
                                <i class="la la-photo mr-1"></i> Foto Dokumentasi (<span id="countFoto">0</span>)
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- TAB 1: DAFTAR RUAS -->
                        <div class="tab-pane fade show active" id="tab-ruas-content" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-hover w-100" id="tableRuasPaket" style="font-size: 12px;">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 35px;" class="text-center">No</th>
                                            <th>Nama Sarana</th>
                                            <th style="width: 90px;" class="text-center">Jenis</th>
                                            <th>Wilayah / Desa</th>
                                            <th style="width: 90px;" class="text-right">Panjang (m)</th>
                                            <th style="width: 125px;" class="text-right">Dimensi / Tipe</th>
                                            <th style="width: 100px;">Kondisi Akhir</th>
                                            <th style="width: 70px;" class="text-center">Aksi Peta</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyRuasPaket">
                                        <!-- Populated by JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 2: FOTO DOKUMENTASI -->
                        <div class="tab-pane fade" id="tab-foto-content" role="tabpanel">
                            <div id="galleryFotoPaket" class="d-flex flex-wrap gap-2">
                                <!-- Populated by JS -->
                            </div>
                            <div id="emptyFotoPaket" class="text-center py-4 text-muted small" style="display:none;">
                                <i class="la la-image" style="font-size: 32px; color: #cbd5e1;"></i>
                                <p class="mb-0 mt-1">Belum ada foto dokumentasi untuk kegiatan ini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">
                    Tutup
                </button>
                <div id="modalActionButtons">
                    <!-- Dynamic button for realization if applicable -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW FOTO BESAR -->
<div class="modal fade" id="modalPreviewFotoPaket" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title font-weight-bold" id="previewFotoTitle">Dokumentasi Foto Paket</h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img id="imgPreviewBesar" src="" alt="Preview Foto" class="img-fluid" style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<!-- MODAL EXPORT DATA REKAP KEGIATAN & KONTRAK PSU -->
<div class="modal fade" id="modalExportPaket" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white py-2 px-3">
                <h5 class="modal-title font-weight-bold mb-0" id="modalExportPaketTitle">
                    <i class="la la-download mr-1"></i> Export Data Rekap Kegiatan & Kontrak PSU
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formExportPaket" action="<?= base_url('psu/export_paket') ?>" method="POST" target="_blank">
                <!-- Hidden inputs for active page filters -->
                <input type="hidden" name="tahun" id="export_filter_tahun" value="<?= htmlspecialchars($filters['tahun'] ?? '') ?>">
                <input type="hidden" name="sumber_dana" id="export_filter_sumber_dana" value="<?= htmlspecialchars($filters['sumber_dana'] ?? '') ?>">
                <input type="hidden" name="id_kec" id="export_filter_id_kec" value="<?= htmlspecialchars($filters['id_kec'] ?? '') ?>">
                <input type="hidden" name="id_desa" id="export_filter_id_desa" value="<?= htmlspecialchars($filters['id_desa'] ?? '') ?>">

                <div class="modal-body p-3">
                    <!-- FILTER SUMMARY NOTICE -->
                    <div class="alert alert-light border py-2 px-3 mb-3 small d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <span class="font-weight-bold text-dark"><i class="la la-filter text-primary mr-1"></i> Cakupan Data Export:</span>
                            <span id="exportFilterSummaryText" class="text-muted ml-1">Mengikuti filter halaman yang sedang aktif.</span>
                        </div>
                        <span class="badge badge-primary px-2 py-1"><i class="la la-database mr-1"></i> Total: <?= count($paket_list) ?> Kegiatan</span>
                    </div>

                    <!-- PILIHAN TAHAP KEGIATAN (PERENCANAAN / REALISASI / KEDUANYA) -->
                    <div class="card border mb-3 bg-white shadow-none">
                        <div class="card-header bg-light py-2 px-3">
                            <span class="font-weight-bold small text-dark">
                                <i class="la la-tasks mr-1 text-primary"></i> Pilihan Tahap Kegiatan yang Di-export:
                            </span>
                        </div>
                        <div class="card-body p-2 p-sm-3">
                            <div class="row">
                                <div class="col-sm-4 mb-2 mb-sm-0">
                                    <div class="custom-control custom-radio p-2 border rounded bg-light h-100" style="cursor: pointer;">
                                        <input type="radio" id="export_tahap_keduanya" name="status_tahap" value="" class="custom-control-input export-tahap-radio" checked>
                                        <label class="custom-control-label font-weight-bold text-dark w-100 mb-0" for="export_tahap_keduanya" style="cursor: pointer;">
                                            <span class="badge badge-primary px-2 py-1"><i class="la la-list-alt mr-1"></i> Keduanya</span>
                                            <small class="text-muted d-block font-weight-normal mt-1" style="font-size: 11px;">Perencanaan & Realisasi</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-2 mb-sm-0">
                                    <div class="custom-control custom-radio p-2 border rounded bg-light h-100" style="cursor: pointer;">
                                        <input type="radio" id="export_tahap_perencanaan" name="status_tahap" value="perencanaan" class="custom-control-input export-tahap-radio">
                                        <label class="custom-control-label font-weight-bold text-dark w-100 mb-0" for="export_tahap_perencanaan" style="cursor: pointer;">
                                            <span class="badge badge-warning text-dark px-2 py-1"><i class="la la-clock-o mr-1"></i> Perencanaan</span>
                                            <small class="text-muted d-block font-weight-normal mt-1" style="font-size: 11px;">Tahap Usulan / Rencana</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="custom-control custom-radio p-2 border rounded bg-light h-100" style="cursor: pointer;">
                                        <input type="radio" id="export_tahap_realisasi" name="status_tahap" value="realisasi" class="custom-control-input export-tahap-radio">
                                        <label class="custom-control-label font-weight-bold text-dark w-100 mb-0" for="export_tahap_realisasi" style="cursor: pointer;">
                                            <span class="badge badge-success px-2 py-1"><i class="la la-check-circle mr-1"></i> Realisasi</span>
                                            <small class="text-muted d-block font-weight-normal mt-1" style="font-size: 11px;">Pekerjaan Fisik Selesai</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PILIHAN KOLOM YANG INGIN DI-EXPORT (CHECKLIST) -->
                    <div class="card border mb-3 bg-white shadow-none">
                        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="font-weight-bold small text-dark"><i class="la la-columns mr-1 text-info"></i> Pilih Kolom yang Akan Di-export:</span>
                                <small class="text-muted d-block" style="font-size: 11px;">Centang kolom yang ingin ditampilkan pada hasil unduhan.</small>
                            </div>
                            <div>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-round font-weight-bold py-1 px-2" id="btnExportPaketSelectAll">
                                    <i class="la la-check-square-o"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-secondary btn-round font-weight-bold py-1 px-2 ml-1" id="btnExportPaketDeselectAll">
                                    <i class="la la-square-o"></i> Hapus Semua
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="row">
                                <!-- Data Umum & Kontrak -->
                                <div class="col-12 mb-2">
                                    <span class="badge badge-light border text-primary font-weight-bold px-2 py-1" style="font-size: 11px;">
                                        <i class="la la-file-text-o mr-1"></i> Data Kontrak & Pekerjaan
                                    </span>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_no" name="kolom[]" value="no" checked>
                                        <label class="custom-control-label small" for="col_p_no">No</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_nama" name="kolom[]" value="nama_kegiatan" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_nama">Nama Kegiatan & Pekerjaan</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_penyedia" name="kolom[]" value="penyedia_jasa" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_penyedia">Pengelola Jasa (Penyedia)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_tgl_kontrak" name="kolom[]" value="tanggal_kontrak" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_tgl_kontrak">Tanggal Kontrak</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_no_kontrak" name="kolom[]" value="nomor_kontrak" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_no_kontrak">Nomor Kontrak</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_pagu" name="kolom[]" value="pagu" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_pagu">Pagu / Nilai Kontrak</label>
                                    </div>
                                </div>

                                <!-- Spesifikasi Sarana Jalan & Drainase -->
                                <div class="col-12 mt-2 mb-2 pt-2 border-top">
                                    <span class="badge badge-light border text-warning font-weight-bold px-2 py-1 mr-1" style="font-size: 11px;">
                                        <i class="la la-road mr-1"></i> Spesifikasi Jalan
                                    </span>
                                    <span class="badge badge-light border text-info font-weight-bold px-2 py-1" style="font-size: 11px;">
                                        <i class="la la-tint mr-1"></i> Spesifikasi Drainase
                                    </span>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_jalan_panjang" name="kolom[]" value="jalan_panjang" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_jalan_panjang">Panjang Jalan (m)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_jalan_lebar" name="kolom[]" value="jalan_lebar" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_jalan_lebar">Lebar Jalan (m)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_jalan_tebal" name="kolom[]" value="jalan_ketebalan" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_jalan_tebal">Ketebalan Jalan (cm)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_drainase_panjang" name="kolom[]" value="drainase_panjang" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_drainase_panjang">Panjang Drainase (m)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_drainase_tipe" name="kolom[]" value="drainase_tipe" checked>
                                        <label class="custom-control-label small font-weight-bold text-dark" for="col_p_drainase_tipe">Tipe Saluran Drainase</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_koordinat" name="kolom[]" value="titik_koordinat" checked>
                                        <label class="custom-control-label small font-weight-bold text-danger" for="col_p_koordinat"><i class="la la-map-pin mr-1"></i>Titik Koordinat (Titik Awal)</label>
                                    </div>
                                </div>

                                <!-- Kolom Tambahan (Opsional) -->
                                <div class="col-12 mt-2 mb-2 pt-2 border-top">
                                    <span class="badge badge-light border text-secondary font-weight-bold px-2 py-1" style="font-size: 11px;">
                                        <i class="la la-plus mr-1"></i> Kolom Tambahan (Opsional)
                                    </span>
                                </div>
                                <div class="col-sm-6 col-md-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_kode" name="kolom[]" value="kode_paket">
                                        <label class="custom-control-label small" for="col_p_kode">Kode Paket</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_tahun" name="kolom[]" value="tahun">
                                        <label class="custom-control-label small" for="col_p_tahun">Tahun Anggaran</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_wilayah" name="kolom[]" value="wilayah">
                                        <label class="custom-control-label small" for="col_p_wilayah">Lokasi Wilayah</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-paket" id="col_p_status" name="kolom[]" value="status_tahap">
                                        <label class="custom-control-label small" for="col_p_status">Status Tahap</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DROPDOWN JENIS EXPORT (EXCEL, PDF) -->
                    <div class="form-group p-0 mb-2">
                        <label class="font-weight-bold small text-dark mb-1">
                            <i class="la la-file-text-o mr-1 text-primary"></i> Format Dokumen Export:
                        </label>
                        <select name="format" id="export_paket_format" class="form-control form-control-sm font-weight-bold">
                            <option value="xlsx">📊 Microsoft Excel (.xlsx)</option>
                            <option value="pdf">📄 Dokumen PDF (.pdf)</option>
                        </select>
                        <small class="text-muted d-block mt-1">Pilih format Microsoft Excel (.xlsx) atau Dokumen PDF (.pdf).</small>
                    </div>
                </div>

                <div class="modal-footer bg-light py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-round btn-sm font-weight-bold shadow-sm" id="btnProsesExportPaket">
                        <i class="la la-check-circle mr-1"></i> Proses Export
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Inisialisasi DataTables
    var table = $('#tablePaket').DataTable({
        pageLength: 25,
        responsive: true,
        language: {
            search: "Cari Paket / Kegiatan:",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada paket kegiatan yang sesuai",
            info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ paket",
            infoEmpty: "Menampilkan 0 s/d 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: {
                first: "Awal",
                last: "Akhir",
                next: "&raquo;",
                previous: "&laquo;"
            }
        },
        order: [[3, 'desc'], [0, 'asc']],
        initComplete: function() {
            if (!$('#tablePaket').parent().hasClass('table-responsive')) {
                $('#tablePaket').wrap('<div class="table-responsive" style="margin-bottom: 0;"></div>');
            }
        }
    });

    // Tambahkan Tombol Tambah & Export di Samping Kanan Kolom Pencarian (Cari Paket / Kegiatan:)
    $('#tablePaket_filter').addClass('d-flex align-items-center justify-content-end flex-nowrap').removeClass('flex-wrap')
        .append('<button type="button" class="btn btn-success btn-round btn-sm font-weight-bold shadow-sm ml-2" id="btnTambahPaket" data-toggle="modal" data-target="#modalTambahPaket"><i class="la la-plus-circle mr-1"></i> Tambah Kegiatan </button>')
        .append('<button type="button" class="btn btn-outline-secondary btn-round btn-sm font-weight-bold shadow-sm ml-2" id="btnExportPaket" data-toggle="modal" data-target="#modalExportPaket" title="Export Rekap Kegiatan ke Excel / PDF"><i class="la la-download mr-1"></i> Export Data</button>');

    // 2. Tab Filter DataTables (Semua / Perencanaan / Realisasi)
    $('#tabPaketStatus .nav-link').on('click', function() {
        $('#tabPaketStatus .nav-link').removeClass('active');
        $(this).addClass('active');

        var filter = $(this).data('filter');
        if (filter === 'ALL') {
            table.column(7).search('').draw();
        } else if (filter === 'PERENCANAAN') {
            table.column(7).search('Perencanaan').draw();
        } else if (filter === 'REALISASI') {
            table.column(7).search('Realisasi').draw();
        }
    });

    // 3. Dropdown Kecamatan -> Desa Filter
    $('#filterKecamatan').on('change', function() {
        var idKec = $(this).val();
        var $desaSelect = $('#filterDesa');
        $desaSelect.html('<option value="">Memuat desa...</option>');

        if (!idKec) {
            $desaSelect.html('<option value="">Semua Desa</option>');
            return;
        }

        $.ajax({
            url: '<?= base_url("psu/getDesaByKecamatan") ?>',
            type: 'GET',
            data: { id_kec: idKec },
            dataType: 'json',
            success: function(res) {
                var opts = '<option value="">Semua Desa</option>';
                if (res.success && res.data && res.data.length > 0) {
                    $.each(res.data, function(i, d) {
                        var did = d.id_desa;
                        opts += '<option value="' + did + '">' + (d.nama_desa || '-') + '</option>';
                    });
                }
                $desaSelect.html(opts);
            },
            error: function() {
                $desaSelect.html('<option value="">Gagal memuat desa</option>');
            }
        });
    });

    // 4. Inisialisasi Peta Spasial Paket (Leaflet)
    var paketMap = null;
    var paketLayerGroup = null;
    var segmentLayers = {};
    var lastValidBounds = null;

    function initPaketMap() {
        if (!paketMap) {
            paketMap = L.map('paketMapContainer', {
                zoomControl: true,
                maxZoom: 21
            }).setView([0.3344, 101.0255], 11);

            // Basemap Layers
            var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });


            var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 19, maxZoom: 22,
                attribution: 'Tiles &copy; Esri'
            });

            // Default: Esri World Imagery
            esriSat.addTo(paketMap);

            var baseMaps = {

                "Esri World Imagery": esriSat,
                "OpenStreetMap": osm
            };

            PerkimBasemaps.addLayerControl(paketMap, baseMaps, null, { position: 'topright', collapsed: false });
            paketLayerGroup = L.featureGroup().addTo(paketMap);
        }
    }

    function refreshPaketMapSize() {
        if (paketMap) {
            paketMap.invalidateSize();
            if (lastValidBounds) {
                paketMap.fitBounds(lastValidBounds, { padding: [50, 50], maxZoom: 18 });
            }
        }
    }

    $('#modalDetailPaket').on('shown.bs.modal', function() {
        setTimeout(refreshPaketMapSize, 100);
        setTimeout(refreshPaketMapSize, 350);
    });

    // Fungsi terpusat memuat & menampilkan detail paket via AJAX
    function loadAndShowDetailPaket(kodePaket, triggerBtn) {
        if (!kodePaket) return;

        var $btn = triggerBtn ? $(triggerBtn) : null;
        var origHtml = $btn ? $btn.html() : '';
        if ($btn) {
            $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Memuat...');
        }

        $.ajax({
            url: '<?= base_url("psu/getDetailPaket") ?>',
            type: 'GET',
            data: { kode_paket: kodePaket },
            dataType: 'json',
            success: function(res) {
                if ($btn) $btn.prop('disabled', false).html(origHtml);
                if (res.success && res.data) {
                    renderDetailPaket(res.data);
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data Tidak Ditemukan',
                            text: res.message || ('Data paket dengan kode "' + kodePaket + '" tidak ditemukan.')
                        });
                    } else {
                        alert(res.message || ('Data paket dengan kode "' + kodePaket + '" tidak ditemukan.'));
                    }
                }
            },
            error: function() {
                if ($btn) $btn.prop('disabled', false).html(origHtml);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Sistem',
                        text: 'Terjadi kesalahan koneksi saat memuat detail paket.'
                    });
                } else {
                    alert('Terjadi kesalahan koneksi saat memuat detail paket.');
                }
            }
        });
    }

    // 5. Klik Tombol "Detail Paket" dari baris tabel
    $(document).on('click', '.btn-detail-paket', function(e) {
        e.preventDefault();
        var kodePaket = $(this).data('kode');
        loadAndShowDetailPaket(kodePaket, this);
    });

    function formatRupiah(num) {
        if (!num || isNaN(num)) return 'Rp 0';
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function renderDetailPaket(d) {
        $('#modalKodePaket').text(d.kode_paket || '-');
        $('#modalNamaPaket').text(d.nama_paket || '-');
        $('#modalTahun').text(d.tahun || '-');
        $('#modalSumberDana').text(d.sumber_dana || '-');

        var isPlan = (d.status_tahap === 'perencanaan');
        if (isPlan) {
            $('#modalBadgeStatus').html('<span class="badge badge-warning text-white"><i class="la la-clock-o mr-1"></i>Perencanaan / Usulan</span>');
        } else {
            $('#modalBadgeStatus').html('<span class="badge badge-success"><i class="la la-check mr-1"></i>Realisasi Fisik Selesai</span>');
        }

        if (d.is_multi_aset || (d.items && d.items.length > 1)) {
            $('#modalBadgeMulti').show();
        } else {
            $('#modalBadgeMulti').hide();
        }

        var desaStr = (d.desa_names && d.desa_names.length > 0) ? d.desa_names.join(', ') : '-';
        var kecStr  = (d.kecamatan_names && d.kecamatan_names.length > 0) ? d.kecamatan_names.join(', ') : '-';
        $('#modalLokasi').html('<i class="la la-map-marker text-danger mr-1"></i>' + desaStr + ' (Kec. ' + kecStr + ')');

        $('#modalDana').text(formatRupiah(d.total_dana_paket));
        $('#modalPanjang').text(Number(d.total_panjang || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }));
        $('#modalLuas').text(Number(d.total_luas || 0).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }));

        // Histori Perencanaan Awal (untuk Realisasi yang memiliki histori rencana)
        if (!isPlan && d.perencanaan_awal) {
            var plan = d.perencanaan_awal;
            var paguAwal = parseFloat(plan.pagu_anggaran) || 0;
            var nilaiKontrak = (d.nilai_kontrak && parseFloat(d.nilai_kontrak) > 0) ? parseFloat(d.nilai_kontrak) : parseFloat(d.total_dana_paket || 0);
            var selisih = paguAwal - nilaiKontrak;
            var pct = paguAwal > 0 ? ((selisih / paguAwal) * 100).toFixed(1) : 0;

            $('#boxHistoriPerencanaan').show();
            $('#modalHistoriNamaPlan').text(plan.nama_paket || '-');
            $('#modalHistoriKodePlan').text(plan.kode_paket ? ('Kode: ' + plan.kode_paket) : '');
            if (plan.kode_paket && plan.kode_paket !== '-') {
                $('#btnBukaDetailPlan').data('kode', plan.kode_paket).show();
            } else {
                $('#btnBukaDetailPlan').hide();
            }
            $('#modalHistoriPaguAwal').text(formatRupiah(paguAwal));
            $('#modalHistoriTahunPlan').text(plan.tahun ? ('Tahun Rencana: ' + plan.tahun) : '');
            $('#modalHistoriNilaiKontrak').text(formatRupiah(nilaiKontrak));

            if (selisih > 0) {
                $('#modalHistoriEfisiensi').html('<span class="text-success font-weight-bold"><i class="la la-arrow-down mr-1"></i>Hemat ' + formatRupiah(selisih) + '</span>');
                $('#modalHistoriPersenEfisiensi').text('Efisiensi ' + pct + '% dari pagu awal');
            } else if (selisih === 0) {
                $('#modalHistoriEfisiensi').html('<span class="text-primary font-weight-bold">Sesuai Pagu (100%)</span>');
                $('#modalHistoriPersenEfisiensi').text('Nilai kontrak sama dengan pagu');
            } else {
                $('#modalHistoriEfisiensi').html('<span class="text-warning font-weight-bold"><i class="la la-arrow-up mr-1"></i>' + formatRupiah(Math.abs(selisih)) + '</span>');
                $('#modalHistoriPersenEfisiensi').text('Penyesuaian di atas pagu awal');
            }
        } else {
            $('#boxHistoriPerencanaan').hide();
        }

        // Informasi Kontrak (untuk Realisasi / jika ada data kontrak)
        if (d.penyedia_jasa || d.nomor_kontrak || (d.nilai_kontrak && parseFloat(d.nilai_kontrak) > 0)) {
            $('#boxKontrakPaket').show();
            $('#modalPenyediaJasa').html('<i class="la la-building text-primary mr-1"></i>' + (d.penyedia_jasa || '-'));
            $('#modalNomorKontrak').text(d.nomor_kontrak || '-');
            $('#modalTanggalKontrak').text(d.tanggal_kontrak ? ('Tgl: ' + d.tanggal_kontrak) : '-');
            $('#modalNilaiKontrak').text(d.nilai_kontrak && parseFloat(d.nilai_kontrak) > 0 ? formatRupiah(d.nilai_kontrak) : '-');
            $('#modalWaktuPelaksanaan').text(d.waktu_pelaksanaan ? (d.waktu_pelaksanaan + ' Hari Kalender') : '-');
            if (d.konsultan_pengawas) {
                $('#modalKonsultanPengawas').html('<span class="text-muted">Pengawas:</span> ' + d.konsultan_pengawas);
            } else {
                $('#modalKonsultanPengawas').text('');
            }
        } else {
            $('#boxKontrakPaket').hide();
        }

        // Paired Package Info
        if (d.paired_code && d.paired_exists) {
            $('#alertPairedPackage').attr('style', 'display: flex !important;');
            var pairLabel = isPlan ? 'Realisasi Fisik Lapangan' : 'Perencanaan Awal';
            $('#alertPairedText').html('Paket ini memiliki pasangan data <strong>' + pairLabel + '</strong> dengan kode: <code>' + d.paired_code + '</code>');
            $('#btnLihatPaired').data('kode', d.paired_code).html('<i class="la la-external-link mr-1"></i> Buka ' + pairLabel).show();
        } else {
            $('#alertPairedPackage').attr('style', 'display: none !important;');
        }

        // Render Ruas Table & Peta Polylines
        initPaketMap();
        paketLayerGroup.clearLayers();
        segmentLayers = {};
        lastValidBounds = null;

        var items = d.items || [];
        $('#countRuas').text(items.length);
        var rowsHtml = '';
        var validBounds = false;
        var validSegmentCount = 0;

        if (items.length > 0) {
            $.each(items, function(idx, it) {
                var p = parseFloat(it.panjang_penanganan > 0 ? it.panjang_penanganan : it.panjang_asli) || 0;
                var l = parseFloat(it.lebar_penanganan > 0 ? it.lebar_penanganan : it.lebar_asli) || 0;
                var jenis = it.jenis_sarana || 'JALAN';
                var badgeJenis = (jenis === 'DRAINASE') 
                    ? '<span class="badge badge-info"><i class="la la-tint mr-1"></i>Drainase</span>' 
                    : '<span class="badge badge-primary"><i class="la la-road mr-1"></i>Jalan</span>';
                
                rowsHtml += '<tr>';
                rowsHtml += '<td class="text-center align-middle font-weight-bold">' + (idx + 1) + '</td>';
                rowsHtml += '<td class="align-middle font-weight-bold text-dark">' + (it.nama_sarana || '-') + '</td>';
                rowsHtml += '<td class="text-center align-middle">' + badgeJenis + '</td>';
                rowsHtml += '<td class="align-middle">' + (it.nama_desa || '-') + ' (Kec. ' + (it.nama_kecamatan || '-') + ')</td>';
                rowsHtml += '<td class="text-right align-middle font-weight-bold">' + p.toLocaleString('id-ID', { minimumFractionDigits: 1 }) + '</td>';
                
                var dimStr = '';
                if ((it.jenis_sarana || '').toUpperCase() === 'DRAINASE') {
                    var tip = it.tipe_saluran || it.jenis_saluran || it.kondisi_eksisting || '-';
                    dimStr = '<span class="badge badge-light border text-primary font-weight-bold" style="white-space:normal; text-align:right;"><i class="la la-tint mr-1"></i>' + tip + '</span>';
                } else {
                    var tebal = it.ketebalan ? (isNaN(it.ketebalan) ? it.ketebalan : it.ketebalan + ' cm') : '';
                    dimStr = '<div>L: <strong>' + l.toLocaleString('id-ID', { minimumFractionDigits: 1 }) + ' m</strong></div>';
                    if (tebal) {
                        dimStr += '<div class="small text-info font-weight-bold"><i class="la la-arrows-v"></i> ' + tebal + '</div>';
                    }
                }
                rowsHtml += '<td class="text-right align-middle">' + dimStr + '</td>';
                rowsHtml += '<td class="align-middle"><span class="badge badge-light border">' + (it.kondisi_akhir || it.kondisi_lapangan || '-') + '</span></td>';
                rowsHtml += '<td class="text-center align-middle">';
                rowsHtml += '<button type="button" class="btn btn-xs btn-outline-primary btn-zoom-segment" data-sarana-id="' + it.sarana_id + '" title="Fokuskan ke ruas ini di peta"><i class="la la-crosshairs"></i> Peta</button>';
                rowsHtml += '</td>';
                rowsHtml += '</tr>';

                // Parsing koordinat polyline
                if (it.koordinat_polyline) {
                    try {
                        var latlngs = (typeof parsePsuCoordsToLatLngs === 'function')
                            ? parsePsuCoordsToLatLngs(it.koordinat_polyline)
                            : [];

                        if (!latlngs || latlngs.length === 0) {
                            var parsed = (typeof it.koordinat_polyline === 'string') 
                                ? JSON.parse(it.koordinat_polyline) 
                                : it.koordinat_polyline;

                            if (Array.isArray(parsed) && parsed.length > 0) {
                                latlngs = [];
                                $.each(parsed, function(_, pt) {
                                    var lat, lng;
                                    if (Array.isArray(pt) && pt.length >= 2) {
                                        var val0 = parseFloat(pt[0]);
                                        var val1 = parseFloat(pt[1]);
                                        if (Math.abs(val0) > 40 && Math.abs(val1) <= 40) {
                                            lat = val1; lng = val0;
                                        } else {
                                            lat = val0; lng = val1;
                                        }
                                    } else if (pt && pt.lat !== undefined && pt.lng !== undefined) {
                                        lat = parseFloat(pt.lat); lng = parseFloat(pt.lng);
                                    }
                                    if (!isNaN(lat) && !isNaN(lng)) {
                                        latlngs.push([lat, lng]);
                                    }
                                });
                            }
                        }

                        if (latlngs && latlngs.length > 0) {
                            validSegmentCount++;
                            var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(it) : (it.jenis_jalan || it.jenis_saluran || '');
                            var lineStyle = (typeof getPsuLineStyle === 'function') 
                                ? getPsuLineStyle(it.jenis_sarana, it.kondisi_eksisting, subJenis, it.kondisi, it.status_asset) 
                                : { color: isPlan ? '#f59e0b' : '#10b981', weight: 6, opacity: 0.95 };

                            var colorLine = lineStyle.color || (isPlan ? '#f59e0b' : '#10b981');
                            var dashArr = isPlan ? '8, 8' : (lineStyle.dashArray || null);

                            var poly = L.polyline(latlngs, {
                                color: colorLine,
                                weight: 6,
                                opacity: 0.95,
                                dashArray: dashArr
                            });

                                var popupHtml = '<div style="font-size:12.5px; min-width:220px; line-height: 1.45;">' +
                                    '<div class="font-weight-bold text-dark border-bottom pb-1 mb-1">' + (idx + 1) + '. ' + (it.nama_sarana || '-') + '</div>' +
                                    '<div class="text-muted small mb-1"><i class="la la-map-marker text-danger"></i> ' + (it.nama_desa || '-') + ' (Kec. ' + (it.nama_kecamatan || '-') + ')</div>' +
                                    '<div class="d-flex justify-content-between mb-1">' +
                                        '<span>Panjang: <strong>' + p.toFixed(1) + ' m</strong></span>' +
                                        '<span>Lebar: <strong>' + l.toFixed(1) + ' m</strong></span>' +
                                    '</div>' +
                                    '<div class="d-flex justify-content-between">' +
                                        '<span>Kondisi: <strong>' + (it.kondisi_akhir || it.kondisi || '-') + '</strong></span>' +
                                        '<span>Status: <strong>' + (it.status_asset || '-') + '</strong></span>' +
                                    '</div>' +
                                    '</div>';

                                poly.bindPopup(popupHtml);
                                poly.addTo(paketLayerGroup);

                                // Tambahkan marker bulat nomor ruas di titik pangkal
                                var startPt = (Array.isArray(latlngs[0]) && Array.isArray(latlngs[0][0])) ? latlngs[0][0] : latlngs[0];
                                var startMarker = L.circleMarker(startPt, {
                                    radius: 10,
                                    fillColor: colorLine,
                                    color: '#ffffff',
                                    weight: 2,
                                    opacity: 1,
                                    fillOpacity: 1
                                }).bindTooltip('Ruas ' + (idx + 1) + ': ' + (it.nama_sarana || ''), { permanent: false, direction: 'top' });
                                startMarker.addTo(paketLayerGroup);

                                segmentLayers[it.sarana_id] = poly;
                                validBounds = true;
                            }
                        
                    } catch (e) {
                        console.error('Error parse polyline ruas:', e);
                    }
                }
            });
        } else {
            rowsHtml = '<tr><td colspan="8" class="text-center py-3 text-muted">Tidak ada rincian ruas sarana terdaftar.</td></tr>';
        }
        $('#tbodyRuasPaket').html(rowsHtml);

        if (validBounds && paketLayerGroup.getLayers().length > 0) {
            lastValidBounds = paketLayerGroup.getBounds();
            $('#mapFloatingText').html('<strong>' + validSegmentCount + ' Ruas Terplot di Peta</strong> | Vol: <strong>' + Number(d.total_panjang || 0).toFixed(1) + ' m</strong>');
        } else {
            lastValidBounds = null;
            $('#mapFloatingText').html('<strong>Peta Spasial</strong> | Belum ada koordinat terplot');
        }

        // Render Foto Gallery
        var fotos = d.fotos || [];
        $('#countFoto').text(fotos.length);
        if (fotos.length > 0) {
            $('#emptyFotoPaket').hide();
            $('#galleryFotoPaket').show();
            var fotoHtml = '';
            $.each(fotos, function(_, f) {
                var srcUrl = '<?= base_url("uploads/psu/") ?>' + f;
                fotoHtml += '<div class="m-1 text-center">';
                fotoHtml += '<img src="' + srcUrl + '" class="paket-thumb" alt="Foto Paket" data-src="' + srcUrl + '">';
                fotoHtml += '</div>';
            });
            $('#galleryFotoPaket').html(fotoHtml);
        } else {
            $('#galleryFotoPaket').hide();
            $('#emptyFotoPaket').show();
        }

        // Action Buttons in Footer
        var actBtns = '';
        if (isPlan) {
            actBtns += '<a href="<?= base_url("psu/jalan") ?>?filter_status=Perencanaan" class="btn btn-warning btn-round btn-sm text-white font-weight-bold mr-1">' +
                       '<i class="la la-wrench mr-1"></i> Realisasikan di Sarana Jalan' +
                       '</a>';
        }
        $('#modalActionButtons').html(actBtns);

        // Show Modal
        $('#modalDetailPaket').modal('show');

        // Multi-stage trigger to ensure Leaflet recalculates size once Bootstrap modal is visible
        setTimeout(refreshPaketMapSize, 150);
        setTimeout(refreshPaketMapSize, 350);
        setTimeout(refreshPaketMapSize, 650);
    }

    // 6. Tombol Fokuskan ke Ruas Tertentu di Peta
    $(document).on('click', '.btn-zoom-segment', function() {
        var sId = $(this).data('sarana-id');
        if (segmentLayers[sId] && paketMap) {
            var b = segmentLayers[sId].getBounds();
            if (b && b.isValid()) {
                paketMap.fitBounds(b, { padding: [50, 50], maxZoom: 18 });
                segmentLayers[sId].openPopup(b.getCenter());
            }
        }
    });

    // 7. Preview Foto Besar
    $(document).on('click', '.paket-thumb', function() {
        var src = $(this).data('src');
        if (src) {
            $('#imgPreviewBesar').attr('src', src);
            $('#modalPreviewFotoPaket').modal('show');
        }
    });

    // 8. Klik Tombol Lihat Paket Terkait (Paired) dari Alert
    $(document).on('click', '#btnLihatPaired', function(e) {
        e.preventDefault();
        var pKode = $(this).data('kode');
        if (!pKode) return;
        loadAndShowDetailPaket(pKode, this);
    });

    // 8b. Klik Tombol Buka Rencana dari Box Histori Perencanaan Awal
    $(document).on('click', '#btnBukaDetailPlan, .btn-buka-detail-plan', function(e) {
        e.preventDefault();
        var pKode = $(this).data('kode');
        if (!pKode) return;
        loadAndShowDetailPaket(pKode, this);
    });

    // 9. Toggle Perbesar / Perkecil Ketinggian Peta Modal
    $('#btnToggleExpandMap').on('click', function(e) {
        e.preventDefault();
        var $map = $('#paketMapContainer');
        if ($map.height() < 480) {
            $map.css('height', '550px');
            $('#textToggleExpandMap').text('Kembalikan 400px');
        } else {
            $map.css('height', '400px');
            $('#textToggleExpandMap').text('Perbesar 550px');
        }
        setTimeout(refreshPaketMapSize, 100);
        setTimeout(refreshPaketMapSize, 300);
    });

    // ==========================================
    // EXPORT DATA REKAP KEGIATAN & KONTRAK PSU
    // ==========================================
    function updateExportSummaryText() {
        var statusTahap = $('input[name="status_tahap"]:checked').val() || '';
        var tahun = $('#export_filter_tahun').val() || '';
        var sumberDana = $('#export_filter_sumber_dana').val() || '';
        var idKec = $('#export_filter_id_kec').val() || '';
        var idDesa = $('#export_filter_id_desa').val() || '';

        var summaryParts = [];
        if (statusTahap === 'perencanaan') {
            summaryParts.push('Tahap: Perencanaan');
        } else if (statusTahap === 'realisasi') {
            summaryParts.push('Tahap: Realisasi');
        } else {
            summaryParts.push('Tahap: Keduanya (Perencanaan & Realisasi)');
        }

        if (tahun) summaryParts.push('Tahun: ' + tahun);
        if (sumberDana) summaryParts.push('Sumber Dana: ' + sumberDana);
        if (idKec && $('#filterKecamatan option:selected').text()) summaryParts.push('Kec: ' + $.trim($('#filterKecamatan option:selected').text()));
        if (idDesa && $('#filterDesa option:selected').text()) summaryParts.push('Desa: ' + $.trim($('#filterDesa option:selected').text()));

        if (summaryParts.length > 0) {
            $('#exportFilterSummaryText').text(summaryParts.join(' | '));
        } else {
            $('#exportFilterSummaryText').text('Semua Data Paket Kegiatan.');
        }
    }

    $('.export-tahap-radio').on('change', function() {
        updateExportSummaryText();
    });

    $('#btnExportPaket').on('click', function() {
        // Sinkronisasi filter aktif dari form filter & tab
        var tahun = $('#filterTahun').val() || '';
        var sumberDana = $('#filterSumberDana').val() || '';
        var statusTahap = $('#filterStatusTahap').val() || '';
        var idKec = $('#filterKecamatan').val() || '';
        var idDesa = $('#filterDesa').val() || '';

        var activeTabFilter = $('#tabPaketStatus .nav-link.active').data('filter');
        if (activeTabFilter === 'PERENCANAAN') {
            statusTahap = 'perencanaan';
            $('#export_tahap_perencanaan').prop('checked', true);
        } else if (activeTabFilter === 'REALISASI') {
            statusTahap = 'realisasi';
            $('#export_tahap_realisasi').prop('checked', true);
        } else {
            if (statusTahap === 'perencanaan') {
                $('#export_tahap_perencanaan').prop('checked', true);
            } else if (statusTahap === 'realisasi') {
                $('#export_tahap_realisasi').prop('checked', true);
            } else {
                $('#export_tahap_keduanya').prop('checked', true);
            }
        }

        $('#export_filter_tahun').val(tahun);
        $('#export_filter_sumber_dana').val(sumberDana);
        $('#export_filter_id_kec').val(idKec);
        $('#export_filter_id_desa').val(idDesa);

        updateExportSummaryText();
    });

    // Pilih Semua Kolom
    $('#btnExportPaketSelectAll').on('click', function() {
        $('.chk-col-paket').prop('checked', true);
    });

    // Hapus Semua Kolom
    $('#btnExportPaketDeselectAll').on('click', function() {
        $('.chk-col-paket').prop('checked', false);
    });

    // Validasi form export
    $('#formExportPaket').on('submit', function(e) {
        if ($('.chk-col-paket:checked').length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Kolom',
                text: 'Harap centang minimal 1 kolom yang ingin di-export!'
            });
            return false;
        }

        var $btn = $('#btnProsesExportPaket');
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Memproses...');
        setTimeout(function() {
            $btn.prop('disabled', false).html(origHtml);
            $('#modalExportPaket').modal('hide');
        }, 1500);

        return true;
    });

    // =========================================================================
    // TAMBAH KEGIATAN PSU / PAKET (MULTI-SARANA)
    // =========================================================================
    function formatRupiahPaket(angka) {
        var number_string = (angka || 0).toString().replace(/[^,\d]/g, '');
        var split = number_string.split(',');
        var sisa = split[0].length % 3;
        var rupiah = split[0].substr(0, sisa);
        var ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) {
            var separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah || '0';
    }

    function hitungTotalDanaSaranaTerpilih() {
        var total = 0;
        var selected = $('#tambah_sarana_ids').find('option:selected');
        selected.each(function() {
            total += parseInt($(this).data('dana') || 0, 10);
        });
        $('#countSaranaTerpilih').text(selected.length + ' sarana dipilih');
        $('#tambah_nilai_kontrak').val(total > 0 ? formatRupiahPaket(total) : '');
    }

    if ($.fn.select2) {
        $('#tambah_sarana_ids').select2({
            dropdownParent: $('#modalTambahPaket'),
            placeholder: 'Cari dan pilih satu atau lebih sarana PSU...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%'
        });
    }

    $('#tambah_sarana_ids').on('change', function() {
        hitungTotalDanaSaranaTerpilih();
    });

    $('#tambah_nilai_kontrak').on('keyup input', function() {
        var raw = ($(this).val() || '').replace(/[^0-9]/g, '');
        $(this).val(raw ? formatRupiahPaket(raw) : '');
    });

    $('#tambah_foto_input').on('change', function() {
        var files = this.files;
        var $preview = $('#previewFotoTambahPaket');
        $preview.empty();
        if (files && files.length > 0) {
            $('#labelCountFotoTambahPaket').text(files.length + ' foto');
            $('#labelFotoTambahPaketCustom').text(files.length + ' file dipilih');
            $preview.css('display', 'flex');
            Array.from(files).forEach(function(file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $preview.append(
                        '<div class="position-relative" style="width: 72px; height: 72px;">' +
                        '<img src="' + e.target.result + '" class="rounded border w-100 h-100" style="object-fit: cover;">' +
                        '</div>'
                    );
                };
                reader.readAsDataURL(file);
            });
        } else {
            $('#labelCountFotoTambahPaket').text('0 foto');
            $('#labelFotoTambahPaketCustom').text('Pilih foto dokumen / visual kondisi...');
            $preview.hide();
        }
    });

    $('#formTambahPaket').on('submit', function(e) {
        e.preventDefault();
        var selectedSarana = $('#tambah_sarana_ids').val();
        if (!selectedSarana || selectedSarana.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Pilih Sarana', text: 'Harap pilih minimal 1 sarana PSU.' });
            return;
        }
        var $btn = $('#btnSimpanTambahPaket');
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Menyimpan...');

        var formData = new FormData(this);
        $.ajax({
            url: '<?= base_url("psu/simpanPaket") ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(resp) {
                if (resp && resp.success) {
                    $('#modalTambahPaket').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: resp.message || 'Kegiatan PSU / Paket berhasil disimpan.',
                        timer: 1600,
                        showConfirmButton: false
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: (resp && resp.message) ? resp.message : 'Gagal menyimpan data.' });
                }
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan/server.' });
            },
            complete: function() {
                $btn.prop('disabled', false).html(origHtml);
            }
        });
    });
});
</script>

<style>
#modalTambahPaket .select2-container--default .select2-selection--multiple {
    height: auto !important;
    min-height: 38px !important;
    max-height: none !important;
    overflow: visible !important;
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 4px 6px;
    background-color: #fff;
}
#modalTambahPaket .select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 4px;
    padding: 0;
    margin: 0;
    white-space: normal !important;
    overflow: visible !important;
}
#modalTambahPaket .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #1572e8;
    border: 1px solid #1266d4;
    color: #fff;
    border-radius: 4px;
    padding: 2px 8px;
    font-size: 12px;
    margin: 2px 0;
    display: inline-flex;
    align-items: center;
}
#modalTambahPaket .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
    margin-right: 6px;
    font-weight: bold;
    border: none;
    background: transparent;
}
#modalTambahPaket .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ffdddd;
}
#modalTambahPaket .select2-results__option[aria-selected=true] {
    background-color: #e8f2ff;
    color: #1572e8;
    font-weight: 600;
}
</style>

<!-- MODAL TAMBAH KEGIATAN PSU / PAKET -->
<div class="modal fade" id="modalTambahPaket" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white py-2">
                <h5 class="modal-title font-weight-bold">
                    <i class="la la-check-circle mr-1"></i> Tambah Kegiatan PSU / Paket (Realisasi Fisik)
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formTambahPaket" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-3">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group p-0 mb-2">
                                <label class="font-weight-bold small text-dark">Kegiatan</label>
                                <input type="text" class="form-control form-control-sm" name="kegiatan" id="tambah_kegiatan" placeholder="Contoh: Peningkatan / Pembangunan PSU Permukiman">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group p-0 mb-2">
                                <label class="font-weight-bold small text-dark">Tahun Realisasi <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-sm" name="tahun" id="tambah_tahun" value="<?= date('Y') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-7">
                            <div class="form-group p-0 mb-2">
                                <label class="font-weight-bold small text-dark">Pekerjaan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="nama_paket" id="tambah_nama_paket" placeholder="Contoh: Peningkatan Jalan Lingkungan Permukiman RW 02" required>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group p-0 mb-2">
                                <label class="font-weight-bold small text-dark">Kode / No. Rekening DPA</label>
                                <input type="text" class="form-control form-control-sm" name="kode_paket" id="tambah_kode_paket" placeholder="Otomatis jika dikosongkan">
                            </div>
                        </div>
                    </div>

                    <!-- PILIHAN MULTI SARANA (SELECT2) -->
                    <div class="form-group p-0 mb-3">
                        <label class="font-weight-bold small text-dark d-flex justify-content-between align-items-center mb-1">
                            <span><i class="la la-cubes text-primary mr-1"></i> Pilihan Sarana PSU (Bisa Multi Sarana) <span class="text-danger">*</span></span>
                            <span class="badge badge-primary" id="countSaranaTerpilih">0 sarana dipilih</span>
                        </label>
                        <select class="form-control" name="sarana_ids[]" id="tambah_sarana_ids" multiple="multiple" style="width: 100%;">
                            <?php if (!empty($sarana_list)): ?>
                                <?php foreach ($sarana_list as $sr): ?>
                                    <?php
                                        $srLabel = '[#' . (int)$sr->id . '] ' . ($sr->nama_sarana ?: '-') . ' (' . ($sr->jenis_sarana ?: '-') . ')';
                                        $srLoc = trim(($sr->nama_desa ?? '') . ', ' . ($sr->nama_kecamatan ?? ''), ', ');
                                        $srDana = (int)($sr->jumlah_dana ?? 0);
                                        $optionText = $srLabel . ($srLoc !== '' ? ' - ' . $srLoc : '') . ' [Rp ' . number_format($srDana, 0, ',', '.') . ']';
                                    ?>
                                    <option value="<?= (int)$sr->id ?>" data-dana="<?= $srDana ?>">
                                        <?= htmlspecialchars($optionText, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- INFORMASI KONTRAK & PENYEDIA JASA -->
                    <div class="card border rounded mb-3 bg-white shadow-sm" style="border-color: #10b981 !important;">
                        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #a7f3d0;">
                            <span class="font-weight-bold text-dark small">
                                <i class="la la-file-text-o text-success mr-1"></i> Informasi Kontrak & Penyedia Jasa (Rekanan)
                            </span>
                            <span class="badge badge-success text-white font-weight-bold"><i class="la la-check mr-1"></i> Data Kontrak</span>
                        </div>
                        <div class="card-body p-3 bg-light">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group p-0 mb-2">
                                        <label class="font-weight-bold small text-dark">Penyedia Jasa / Pelaksana (CV / PT)</label>
                                        <input type="text" class="form-control form-control-sm" name="penyedia_jasa" id="tambah_penyedia_jasa" placeholder="Contoh: CV. Mandiri Jaya Abadi">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group p-0 mb-2">
                                        <label class="font-weight-bold small text-dark">Nomor Surat Perjanjian / Kontrak (SPK)</label>
                                        <input type="text" class="form-control form-control-sm" name="nomor_kontrak" id="tambah_nomor_kontrak" placeholder="Contoh: 600/DPKPP-PSU/SPK/2026/012">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group p-0 mb-2">
                                        <label class="font-weight-bold small text-dark">Tanggal Kontrak</label>
                                        <input type="date" class="form-control form-control-sm" name="tanggal_kontrak" id="tambah_tanggal_kontrak">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group p-0 mb-2">
                                        <label class="font-weight-bold small text-dark">Nilai Kontrak (Rp)</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend"><span class="input-group-text bg-white">Rp</span></div>
                                            <input type="text" class="form-control form-control-sm" name="nilai_kontrak" id="tambah_nilai_kontrak" placeholder="Otomatis dari jumlah dana sarana">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group p-0 mb-2">
                                        <label class="font-weight-bold small text-dark">Waktu Pelaksanaan (Hari)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control form-control-sm" name="waktu_pelaksanaan" id="tambah_waktu_pelaksanaan" placeholder="Contoh: 90">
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
                            <span><i class="la la-image"></i> Upload Foto Dokumentasi</span>
                            <span class="badge badge-light border text-muted font-weight-normal" id="labelCountFotoTambahPaket">0 foto</span>
                        </label>
                        <div class="custom-file mb-1">
                            <input type="file" class="custom-file-input" name="foto[]" id="tambah_foto_input" accept="image/*" multiple>
                            <label class="custom-file-label small text-truncate" for="tambah_foto_input" id="labelFotoTambahPaketCustom">Pilih foto dokumen / visual kondisi...</label>
                        </div>
                        <div id="previewFotoTambahPaket" class="d-flex flex-wrap mt-2 p-2 rounded bg-light border" style="display: none !important; gap: 8px; max-height: 120px; overflow-y: auto;"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-round btn-sm font-weight-bold" id="btnSimpanTambahPaket">
                        <i class="la la-check-circle mr-1"></i> Simpan Kegiatan PSU / Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
