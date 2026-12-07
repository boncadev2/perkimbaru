<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>" />
<script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
<script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=' . (defined('ENVIRONMENT') && ENVIRONMENT === 'development' ? time() : '2.1')) ?>"></script>
<style>
.preview-popup-img {
    width: 100%;
    max-height: 120px;
    object-fit: cover;
    border-radius: 4px;
    margin-top: 6px;
    cursor: pointer;
    border: 1px solid #e2e8f0;
    transition: transform 0.15s ease;
}
.preview-popup-img:hover {
    transform: scale(1.02);
}

/* Pastikan kontrol tabel Kecamatan: Length di kiri, Filter + Tambah + Export sejajar 1 baris di kanan */
#tableKecamatan_wrapper > .row:first-child {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin-bottom: 0.5rem;
}
#tableKecamatan_wrapper > .row:first-child > div:first-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
}
#tableKecamatan_wrapper > .row:first-child > div:last-child {
    flex: 1 1 auto !important;
    width: auto !important;
    max-width: none !important;
}
#tableKecamatan_filter {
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
#tableKecamatan_filter label {
    display: inline-flex !important;
    align-items: center !important;
    margin-bottom: 0 !important;
    white-space: nowrap !important;
    font-size: 13px;
    font-weight: 500;
}
#tableKecamatan_filter label input[type="search"] {
    display: inline-block !important;
    width: 170px !important;
    margin-left: 6px !important;
    margin-bottom: 0 !important;
    height: 32px !important;
}
#tableKecamatan_filter .btn {
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    margin-left: 0 !important;
    height: 32px !important;
    display: inline-flex !important;
    align-items: center !important;
    line-height: 1 !important;
}

/* Penyesuaian serupa untuk tabel Desa agar rapi */
#tableDesa_wrapper > .row:first-child {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin-bottom: 0.5rem;
}
#tableDesa_wrapper > .row:first-child > div:first-child {
    flex: 0 0 auto !important;
    width: auto !important;
    max-width: none !important;
}
#tableDesa_wrapper > .row:first-child > div:last-child {
    flex: 1 1 auto !important;
    width: auto !important;
    max-width: none !important;
}
#tableDesa_filter {
    display: inline-flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 8px !important;
    margin-bottom: 0 !important;
    float: right !important;
}
#tableDesa_filter label {
    display: inline-flex !important;
    align-items: center !important;
    margin-bottom: 0 !important;
    white-space: nowrap !important;
    font-size: 13px;
}
#tableDesa_filter label input[type="search"] {
    display: inline-block !important;
    width: 150px !important;
    margin-left: 6px !important;
    margin-bottom: 0 !important;
    height: 32px !important;
}
#tableDesa_filter .btn {
    white-space: nowrap !important;
    flex-shrink: 0 !important;
    margin-left: 0 !important;
    height: 32px !important;
    display: inline-flex !important;
    align-items: center !important;
}

/* --- SUMMARY STATS (baru, 30 Nov 2026) — hanya bagian ini yang diubah --- */
.psu-statx{position:relative;overflow:hidden;transition:transform .15s ease, box-shadow .15s ease;}
.psu-statx:hover{transform:translateY(-2px);box-shadow:0 10px 24px -12px rgba(36,26,18,.35)!important;}
.psu-statx::before{content:"";position:absolute;left:0;right:0;top:0;height:4px;background:#ea580c;}
.psu-statx.amber::before{background:#f59e0b;}
.psu-statx.teal::before{background:#0e7490;}
.psu-statx .psu-num{font-size:32px;font-weight:700;line-height:1;color:#241a12;}
.psu-statx .psu-num small{font-size:14px;font-weight:700;color:#6b7268;font-family:'Plus Jakarta Sans',system-ui,sans-serif;}
.psu-statx .psu-bar{height:8px;background:#f1efe4;border-radius:999px;overflow:hidden;margin-top:10px;}
.psu-statx .psu-bar i{display:block;height:100%;background:#ea580c;border-radius:999px;}
.psu-statx .psu-foot{font-size:11.5px;color:#6b7268;margin-top:6px;line-height:1.5;}
.psu-statx .psu-foot b{color:#ea580c;}
.psu-statx .psu-compose{display:flex;height:8px;border-radius:999px;overflow:hidden;margin-top:8px;background:#f1efe4;}
.psu-statx .psu-compose i{display:block;height:100%;}

/* --- ALERT FILTER KECAMATAN (baru) — hanya bagian ini yang diubah --- */
.psu-filter-alert{position:relative;overflow:hidden;background:#fff7ed;border:1px solid #fed7aa;border-left:4px solid #ea580c;border-radius:14px;padding:12px 16px!important;margin-bottom:16px!important;box-shadow:0 4px 14px -8px rgba(36,26,18,.25)!important;}
.psu-filter-alert .psu-filter-icon{width:40px;height:40px;min-width:40px;border-radius:12px;background:#ea580c;color:#fff;display:flex;align-items:center;justify-content:center;font-size:19px;margin-right:12px;}
.psu-filter-alert .psu-filter-eyebrow{font-size:10.5px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#c2410c;margin:0 0 2px;}
.psu-filter-alert .psu-filter-text{font-size:13.5px;color:#57534e;line-height:1.45;margin:0;}
.psu-filter-alert .psu-filter-text strong{font-family:Georgia,'Times New Roman',serif;font-size:16px;color:#241a12;}
.psu-filter-add{background:#ea580c!important;border-color:#ea580c!important;color:#fff!important;}
.psu-filter-add:hover{background:#c2410c!important;border-color:#c2410c!important;}
.psu-filter-ghost{background:#fff!important;border:1px solid #d8d2bd!important;color:#241a12!important;}
.psu-filter-ghost:hover{background:#faf6ef!important;}
.psu-filter-reset{background:transparent!important;border:0!important;color:#6b7268!important;box-shadow:none!important;}
.psu-filter-reset:hover{color:#b42318!important;text-decoration:underline!important;}
@media(max-width:576px){.psu-filter-alert .psu-filter-icon{display:none;}}
</style>

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <!-- PAGE HEADER -->
            <div class="page-header mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-1 font-weight-bold text-dark">
                            <i class="la la-map-marked text-primary mr-1"></i> Delineasi Wilayah PSU
                        </h4>
                        <p class="text-muted mb-0 small">
                            Manajemen batas delineasi wilayah Kecamatan dan Desa/Kelurahan untuk penataan PSU Permukiman Kabupaten Kampar
                        </p>
                    </div>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <a href="<?= base_url('psu/peta') ?>" class="btn btn-primary btn-round btn-sm shadow-sm">
                            <i class="la la-globe mr-1"></i> Lihat di Peta WebGIS
                        </a>
                    </div>
                </div>
            </div>

            <?php
            // Hitungan untuk footer card stats saja (data asli, tidak mengubah data lain).
            $_psu_total_kec = count($kecamatan_list);
            $_psu_ter_kec = 0; foreach ($kecamatan_list as $_k) { if (!empty($_k->polygon_coordinates) && strlen($_k->polygon_coordinates) > 10) { $_psu_ter_kec++; } }
            $_psu_pct_kec = $_psu_total_kec > 0 ? round($_psu_ter_kec / $_psu_total_kec * 100) : 0;
            $_psu_total_desa = count($desa_list);
            $_psu_ter_desa = 0; foreach ($desa_list as $_d) { if (!empty($_d->polygon_coordinates) && strlen($_d->polygon_coordinates) > 10) { $_psu_ter_desa++; } }
            $_psu_pct_desa = $_psu_total_desa > 0 ? round($_psu_ter_desa / $_psu_total_desa * 100) : 0;
            $_psu_j_tot = max(1, (int)$summary['jalan_aset_pemda'] + (int)$summary['jalan_aset_lainnya'] + (int)$summary['jalan_perencanaan']);
            $_psu_j_pemda = round((int)$summary['jalan_aset_pemda'] / $_psu_j_tot * 100);
            $_psu_j_lain = round((int)$summary['jalan_aset_lainnya'] / $_psu_j_tot * 100);
            $_psu_j_renc = max(0, 100 - $_psu_j_pemda - $_psu_j_lain);
            $_psu_d_tot = max(1, (int)$summary['drainase_aset_pemda'] + (int)$summary['drainase_aset_lainnya'] + (int)$summary['drainase_perencanaan']);
            $_psu_d_pemda = round((int)$summary['drainase_aset_pemda'] / $_psu_d_tot * 100);
            $_psu_d_lain = round((int)$summary['drainase_aset_lainnya'] / $_psu_d_tot * 100);
            $_psu_d_renc = max(0, 100 - $_psu_d_pemda - $_psu_d_lain);
            ?>
            <!-- SUMMARY STATS -->
            <div class="row">
                <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                    <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 flex-shrink-0 bubble-shadow-small" style="width: 50px; height: 50px; min-width: 50px; background: #ea580c;">
                                    <i class="la la-building-o" style="font-size: 24px;"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                    <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="KECAMATAN">KECAMATAN</p>
                                    <div class="psu-num"><?= count($kecamatan_list) ?></div>
                                </div>
                            </div>
                            <div class="psu-bar"><i style="width: <?= $_psu_pct_kec ?>%;"></i></div>
                            <div class="psu-foot"><b><?= $_psu_pct_kec ?>%</b> terpetakan &middot; <?= $_psu_ter_kec ?>/<?= $_psu_total_kec ?> kecamatan</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 d-flex align-items-stretch mb-3">
                    <div class="card card-stats card-round border-0 shadow-sm w-100 mb-0 psu-statx amber">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 flex-shrink-0 bubble-shadow-small" style="width: 50px; height: 50px; min-width: 50px; background: #f59e0b;">
                                    <i class="la la-map-pin" style="font-size: 24px;"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0" style="min-width: 0;">
                                    <p class="card-category text-muted mb-1 small font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="DESA / KELURAHAN">DESA / KELURAHAN</p>
                                    <div class="psu-num"><?= count($desa_list) ?></div>
                                </div>
                            </div>
                            <div class="psu-bar"><i style="width: <?= $_psu_pct_desa ?>%; background: #f59e0b;"></i></div>
                            <div class="psu-foot"><b><?= $_psu_pct_desa ?>%</b> terpetakan &middot; <?= $_psu_ter_desa ?>/<?= $_psu_total_desa ?> desa/kelurahan</div>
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
                                    <div class="psu-num"><?= $summary['total_jalan'] ?> <small>Sarana</small></div>
                                </div>
                            </div>
                            <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Aset Pemda  :</span>
                                    <span class="font-weight-bold text-dark"><?= $summary['jalan_aset_pemda'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Aset Lainnya :</span>
                                    <span class="font-weight-bold text-dark"><?= $summary['jalan_aset_lainnya'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Perencanaan :</span>
                                    <span class="font-weight-bold text-success"><?= $summary['jalan_perencanaan'] ?></span>
                                </div>
                            </div>
                            <div class="psu-compose"><i style="width: <?= $_psu_j_pemda ?>%; background: #ea580c;"></i><i style="width: <?= $_psu_j_lain ?>%; background: #f59e0b;"></i><i style="width: <?= $_psu_j_renc ?>%; background: #d8d2bd;"></i></div>
                            <div class="psu-foot">Panjang total <b><?= number_format($summary['panjang_jalan'] / 1000, 2) ?> km</b></div>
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
                                    <div class="psu-num"><?= $summary['total_drainase']  ?> <small>Sarana</small></div>
                                </div>
                            </div>
                            <div class="mt-2" style="font-size: 12.5px; line-height: 1.6;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Aset Pemda  :</span>
                                    <span class="font-weight-bold text-dark"><?= $summary['drainase_aset_pemda'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Aset Lainnya :</span>
                                    <span class="font-weight-bold text-dark"><?= $summary['drainase_aset_lainnya'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Perencanaan :</span>
                                    <span class="font-weight-bold text-success"><?= $summary['drainase_perencanaan'] ?></span>
                                </div>
                            </div>
                          <div class="psu-compose"><i style="width: <?= $_psu_d_pemda ?>%; background: #0e7490;"></i><i style="width: <?= $_psu_d_lain ?>%; background: #38bdf8;"></i><i style="width: <?= $_psu_d_renc ?>%; background: #d8d2bd;"></i></div>
                            <div class="psu-foot">Panjang total <b><?= number_format($summary['panjang_drainase'] / 1000, 2) ?> km</b></div>
                        </div>
                    </div>
                </div>
                
  
            </div>

            <!-- TABS DAFTAR WILAYAH -->
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card card-round border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom-0 pb-0">
                            <ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active font-weight-bold py-1 px-3" id="pills-kec-tab" data-toggle="pill" href="#pills-kec" role="tab" aria-selected="true" style="font-size: 12px;">
                                        <i class="la la-building mr-1"></i> Data Wilayah Kecamatan (<?= count($kecamatan_list) ?>)
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link font-weight-bold py-1 px-3" id="pills-desa-tab" data-toggle="pill" href="#pills-desa" role="tab" aria-selected="false" style="font-size: 12px;">
                                        <i class="la la-home mr-1"></i> Data Wilayah Desa / Kelurahan (<?= count($desa_list) ?>)
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body pt-3">
                            <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                                <!-- TAB KECAMATAN -->
                                <div class="tab-pane fade show active" id="pills-kec" role="tabpanel">
                                    <div class="table-responsive">
                                        <table id="tableKecamatan" class="table table-hover table-striped table-bordered w-100">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th width="5%" class="text-center">No</th>
                                                    <th width="25%">Nama Kecamatan</th>
                                                    <th width="18%">Luas Wilayah</th>
                                                    <th width="15%" class="text-center">Jumlah Desa</th>
                                                    <th width="15%" class="text-center">Total Sarana PSU</th>
                                                    <th width="22%" class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1; foreach ($kecamatan_list as $kec): 
                                                    $hasPoly = !empty($kec->polygon_coordinates) && strlen($kec->polygon_coordinates) > 10;
                                                    $luasHa = $kec->luas_m2 > 0 ? number_format($kec->luas_m2 / 10000, 2) . ' Ha' : '-';
                                                ?>
                                                    <tr class="row-kec-click" data-kecamatan="<?= htmlspecialchars($kec->nama_kecamatan) ?>" style="cursor: pointer;" title="Klik untuk melihat seluruh desa di Kecamatan <?= htmlspecialchars($kec->nama_kecamatan) ?>">
                                                        <td class="text-center align-middle"><?= $no++ ?></td>
                                                        <td class="align-middle">
                                                            <a href="javascript:void(0)" class="font-weight-bold text-primary btn-link-kec text-decoration-none" data-kecamatan="<?= htmlspecialchars($kec->nama_kecamatan) ?>">
                                                                <i class="la la-map-marker text-danger mr-1"></i> <?= $kec->nama_kecamatan ?>
                                                            </a>
                                                            <div class="small text-muted" style="font-size: 11px;"><i class="la la-arrow-right text-primary"></i> Klik untuk lihat <?= $kec->total_desa ?> desa</div>
                                                        </td>
                                                        <td class="align-middle">
                                                            <div><?= number_format($kec->luas_m2, 0, ',', '.') ?> m²</div>
                                                            <small class="text-muted font-weight-bold">(<?= $luasHa ?>)</small>
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <span class="font-weight-bold text-dark btn-badge-kec" data-kecamatan="<?= htmlspecialchars($kec->nama_kecamatan) ?>" style="cursor: pointer;" title="Klik untuk melihat <?= $kec->total_desa ?> desa">
                                                                <?= $kec->total_desa ?> Desa
                                                            </span>
                                                        </td>
                                                        <td class="text-center align-middle font-weight-bold text-dark">
                                                            <?= $kec->total_sarana ?> Lokasi
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <div class="btn-group" role="group">
                                                                <button type="button" class="btn btn-sm btn-primary btn-round btn-filter-kec" data-kecamatan="<?= htmlspecialchars($kec->nama_kecamatan) ?>" title="Lihat seluruh desa di <?= htmlspecialchars($kec->nama_kecamatan) ?>">
                                                                    <i class="la la-home"></i> Desa
                                                                </button>
                                                                <?php if ($hasPoly): ?>
                                                                    <button type="button" class="btn btn-sm btn-success btn-round btn-preview-poly ml-1" 
                                                                            data-id-kec="<?= $kec->id_kec ?>"
                                                                            data-nama="<?= htmlspecialchars($kec->nama_kecamatan) ?>"
                                                                            data-type="Kecamatan"
                                                                            data-poly='<?= htmlspecialchars($kec->polygon_coordinates) ?>'
                                                                            data-luas="<?= (float)$kec->luas_m2 ?>"
                                                                            data-deskripsi="<?= htmlspecialchars($kec->deskripsi ?? '') ?>"
                                                                            data-has-poly="1"
                                                                            title="Lihat Peta Delineasi">
                                                                        <i class="la la-eye"></i> Peta
                                                                    </button>
                                                                <?php elseif (cekAkses(44, 'is_update')): ?>
                                                                    <button type="button" class="btn btn-sm btn-secondary btn-round btn-tambah-map-kec ml-1" 
                                                                            data-id-kec="<?= $kec->id_kec ?>"
                                                                            data-nama="<?= htmlspecialchars($kec->nama_kecamatan) ?>"
                                                                            title="Tambah Delineasi Map Kecamatan <?= htmlspecialchars($kec->nama_kecamatan) ?>">
                                                                        <i class="la la-eye"></i>  Peta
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

                                <!-- TAB DESA -->
                                <div class="tab-pane fade" id="pills-desa" role="tabpanel">

                                    <!-- ALERT FILTER KECAMATAN AKTIF -->
                                    <div id="filterKecActiveAlert" class="alert psu-filter-alert d-none align-items-center justify-content-between flex-wrap" role="alert">
                                        <div class="d-flex align-items-center flex-wrap" style="min-width: 0;">
                                            <span class="psu-filter-icon"><i class="la la-filter"></i></span>
                                            <div style="min-width: 0;">
                                                <p class="psu-filter-eyebrow">Filter Wilayah Aktif</p>
                                                <p class="psu-filter-text">Menampilkan  desa di Kecamatan: <span id="lblActiveKec" class="font-weight-bold"></span></p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                            <!-- <button type="button" class="btn btn-sm btn-round shadow-sm psu-filter-add" id="btnTambahDesaFilter" data-toggle="modal" data-target="#modalTambahDesa" title="Tambah Desa baru di kecamatan ini">
                                                <i class="la la-plus"></i> Tambah Desa di Kecamatan Ini
                                            </button> -->
                                            <button type="button" class="btn btn-sm btn-round font-weight-bold psu-filter-ghost" id="btnBackToKec">
                                                <i class="la la-arrow-left mr-1"></i> Kembali ke Kecamatan
                                            </button>
                                            <button type="button" class="btn btn-sm btn-round psu-filter-reset" id="btnResetFilterKec" title="Tampilkan seluruh desa dari semua kecamatan">
                                                <i class="la la-times mr-1"></i> Tampilkan Semua Desa
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table id="tableDesa" class="table table-hover table-striped table-bordered w-100">
                                            <thead class="bg-success text-white">
                                                <tr>
                                                    <th width="4%" class="text-center">No</th>
                                                    <th width="18%">Nama Desa</th>
                                                    <th width="16%">Kecamatan</th>
                                                    <th width="16%">Luas Delineasi</th>
                                                    <th width="8%" class="text-center">Jalan</th>
                                                    <th width="8%" class="text-center">Drainase</th>
                                                    <th width="8%" class="text-center">Total PSU</th>
                                                    <th width="22%" class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1; foreach ($desa_list as $desa): 
                                                    $hasPoly = !empty($desa->polygon_coordinates) && strlen($desa->polygon_coordinates) > 10;
                                                    $luasHa = $desa->luas_m2 > 0 ? number_format($desa->luas_m2 / 10000, 2) . ' Ha' : '-';
                                                    $desaUrl = base_url('psu/desa/' . ($desa->id_desa ?: $desa->id));
                                                ?>
                                                    <tr class="row-desa-click" data-url="<?= $desaUrl ?>" style="cursor: pointer;" title="Klik untuk membuka inventarisasi PSU Desa <?= htmlspecialchars($desa->nama_desa) ?>">
                                                        <td class="text-center align-middle"><?= $no++ ?></td>
                                                        <td class="align-middle">
                                                            <a href="<?= $desaUrl ?>" class="font-weight-bold text-primary text-decoration-none">
                                                                <i class="la la-home text-success mr-1"></i> <?= $desa->nama_desa ?>
                                                            </a>
                                                            <div class="small text-muted"><i class="la la-external-link-square"></i> Klik lihat daftar inventarisasi</div>
                                                        </td>
                                                        <td class="align-middle text-muted"><?= $desa->nama_kecamatan ?></td>
                                                        <td class="align-middle">
                                                            <?php if ($hasPoly): ?>
                                                                <div><?= number_format($desa->luas_m2, 0, ',', '.') ?> m²</div>
                                                                <small class="text-muted font-weight-bold">(<?= $luasHa ?>)</small>
                                                            <?php else: ?>
                                                                <span class="text-muted small">Belum Terpetakan</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td class="text-center align-middle font-weight-bold text-dark">
                                                            <?= $desa->total_jalan ?>
                                                        </td>
                                                        <td class="text-center align-middle font-weight-bold text-dark">
                                                            <?= $desa->total_drainase ?>
                                                        </td>
                                                        <td class="text-center align-middle font-weight-bold text-dark">
                                                            <?= $desa->total_sarana ?>
                                                        </td>
                                                        <td class="text-center align-middle">
                                                            <div class="btn-group" role="group">
                                                                <a href="<?= $desaUrl ?>" class="btn btn-sm btn-primary btn-round" title="Lihat Inventarisasi PSU Desa">
                                                                    <i class="la la-list"></i> Inventaris
                                                                </a>
                                                                <?php if ($hasPoly || $desa->total_sarana > 0): ?>
                                                                    <button type="button" class="btn btn-sm btn-info btn-round btn-preview-poly ml-1" 
                                                                            data-id="<?= $desa->id ?>"
                                                                            data-id-desa="<?= $desa->id_desa ?>"
                                                                            data-id-kec="<?= $desa->id_kec ?>"
                                                                            data-nama="Desa <?= htmlspecialchars($desa->nama_desa) . ' (' . htmlspecialchars($desa->nama_kecamatan) . ')' ?>"
                                                                            data-nama-desa="<?= htmlspecialchars($desa->nama_desa) ?>"
                                                                            data-nama-kecamatan="<?= htmlspecialchars($desa->nama_kecamatan) ?>"
                                                                            data-desa-id="<?= $desa->id_desa ?>"
                                                                            data-type="Desa"
                                                                            data-poly='<?= htmlspecialchars($desa->polygon_coordinates ?: '') ?>'
                                                                            data-luas="<?= (float)$desa->luas_m2 ?>"
                                                                            data-deskripsi="<?= htmlspecialchars($desa->deskripsi ?? '') ?>"
                                                                            data-total-sarana="<?= (int)$desa->total_sarana ?>"
                                                                            data-total-jalan="<?= (int)$desa->total_jalan ?>"
                                                                            data-total-drainase="<?= (int)$desa->total_drainase ?>"
                                                                            data-has-poly="<?= $hasPoly ? '1' : '0' ?>"
                                                                            title="Lihat Peta Delineasi & Sarana PSU">
                                                                        <i class="la la-eye"></i> Peta
                                                                    </button>
                                                                <?php endif; ?>

                                                                <?php if (!$hasPoly && cekAkses(44, 'is_update')): ?>
                                                                    <button type="button" class="btn btn-sm btn-secondary btn-round btn-tambah-map-desa ml-1" 
                                                                            data-id="<?= $desa->id ?>"
                                                                            data-id-desa="<?= $desa->id_desa ?>"
                                                                            data-id-kec="<?= $desa->id_kec ?>"
                                                                            data-nama-desa="<?= htmlspecialchars($desa->nama_desa) ?>"
                                                                            data-nama-kecamatan="<?= htmlspecialchars($desa->nama_kecamatan) ?>"
                                                                            title="Tambah Delineasi Map Desa <?= htmlspecialchars($desa->nama_desa) ?>">
                                                                        <i class="la la-eye"></i> Peta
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
            </div>

        </div>
    </div>

<!-- MODAL PREVIEW DELINEASI PETA & SARANA PSU -->
<div class="modal fade" id="modalPreviewMap" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 92vw; width: 92vw;" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light text-white py-2 px-3">
                <div class="d-flex align-items-center justify-content-between flex-grow-1 pr-2">
                    <h5 class="modal-title font-weight-bold mb-0 text-white" id="modalMapTitle" style="font-size: 15px;">
                        <i class="la la-map mr-1"></i> Preview Delineasi Wilayah
                    </h5>
                    <div id="modalMapBadges" class="d-none d-md-flex align-items-center" style="gap: 6px;"></div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0 position-relative">
                <div id="previewMapContainer" style="height: 570px; width: 100%;"></div>

                <!-- Floating Filter Layer Bar (Batas Desa, Jalan, Drainase) -->
                <div id="previewMapFilterBar" class="position-absolute bg-white px-2 py-1-5 rounded shadow-sm border" style="top: 15px; left: 45px; z-index: 1000; font-size: 12px; display: none;">
                    <div class="d-flex align-items-center flex-wrap" style="gap: 5px;">
                        <span class="small font-weight-bold text-muted mr-1"><i class="la la-filter"></i> Filter:</span>
                        <button type="button" class="btn btn-xs btn-success btn-round px-2 py-1 font-weight-bold btn-toggle-preview-layer active shadow-sm" data-target="delineasi" id="btnPreviewFilterBatas" title="Tampilkan / Sembunyikan Batas Wilayah">
                            <i class="la la-check-circle mr-1"></i> <span id="lblFilterBatasText">Batas Desa</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-warning btn-round text-white px-2 py-1 font-weight-bold btn-toggle-preview-layer active shadow-sm" data-target="jalan" id="btnPreviewFilterJalan" title="Tampilkan / Sembunyikan Jalan Lingkungan">
                            <i class="la la-check-circle mr-1"></i> Jalan (<span id="lblFilterJalanCount">0</span>)
                        </button>
                        <button type="button" class="btn btn-xs btn-info btn-round px-2 py-1 font-weight-bold btn-toggle-preview-layer active shadow-sm" data-target="drainase" id="btnPreviewFilterDrainase" title="Tampilkan / Sembunyikan Saluran Drainase">
                            <i class="la la-check-circle mr-1"></i> Drainase (<span id="lblFilterDrainaseCount">0</span>)
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-secondary btn-round px-2 py-1 font-weight-bold ml-1" id="btnPreviewFilterAll" title="Tampilkan Semua Layer">
                            Semua
                        </button>
                    </div>
                </div>

                <!-- Loading Overlay saat memuat sarana PSU -->
                <div id="previewMapLoader" class="position-absolute bg-white px-3 py-2 rounded shadow-sm border" style="top: 15px; left: 15px; z-index: 1001; display: none; font-size: 12px; font-weight: 600;">
                    <i class="la la-spinner la-spin text-primary mr-1"></i> Memuat sarana PSU desa...
                </div>

                <!-- Status Info Bar di pojok kiri bawah peta -->
                <div id="previewMapInfoBar" class="position-absolute bg-white px-3 py-2 rounded shadow border small" style="bottom: 25px; left: 15px; z-index: 1000; max-width: 85%; display: none;"></div>

                <!-- Floating Panel List & Check/Uncheck Delineasi Desa (saat preview Kecamatan) -->
                <div id="previewDesaDelineasiPanel" class="position-absolute bg-white rounded shadow border" style="top: 55px; right: 12px; z-index: 1000; width: 250px; max-height: 440px; display: none; font-size: 12px;">
                    <div class="px-2 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold text-dark"><i class="la la-layer-group text-success mr-1"></i> Delineasi Desa (<span id="countDesaDelineasi">0</span>)</span>
                        <div class="custom-control custom-checkbox mb-0">
                            <input type="checkbox" class="custom-control-input" id="chkAllDesaDelineasi" checked>
                            <label class="custom-control-label small font-weight-bold" for="chkAllDesaDelineasi" style="cursor: pointer;">Semua</label>
                        </div>
                    </div>
                    <div id="listDesaDelineasiCheckboxes" class="p-2" style="max-height: 380px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                <div id="previewMapFooterAction" class="d-flex align-items-center" style="gap: 6px;"></div>
                <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW FOTO SARANA -->
<div class="modal fade" id="modalPreviewPhoto" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 1070;">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title font-weight-bold" id="previewPhotoTitle">Dokumentasi Sarana PSU</h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-2 text-center bg-light">
                <img id="previewPhotoImg" src="" class="img-fluid rounded border shadow-sm" style="max-height: 70vh; width: auto; margin: 0 auto; display: block;" alt="Foto Sarana">
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KECAMATAN -->
<div class="modal fade" id="modalTambahKecamatan" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 92vw; width: 92vw;" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light text-dark py-2">
                <h5 class="modal-title font-weight-bold" id="modalKecTitle">
                    <i class="la la-plus-circle mr-1"></i> Tambah Delineasi Wilayah Kecamatan
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formTambahKecamatan">
                <div class="modal-body p-3">
                    <div class="row">
                        <div class="col-lg-4 col-md-5" style="max-height: 540px; overflow-y: auto; padding-right: 15px;">
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Pilih / Nama Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-control" id="selectKecMaster" required>
                                    <option value="">-- Pilih dari Master Kecamatan --</option>
                                    <?php if (!empty($master_kecamatan)): foreach ($master_kecamatan as $mk): ?>
                                        <option value="<?= $mk->id_kec ?>" data-nama="<?= htmlspecialchars($mk->nama_kecamatan) ?>">
                                             <?= htmlspecialchars($mk->nama_kecamatan) ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                                    <option value="custom">+ Input Nama Manual...</option>
                                </select>
                                <input type="hidden" name="id_kec" id="kec_id_kec">
                                <input type="hidden" name="nama_kecamatan" id="kec_nama_val">
                                <input type="text" class="form-control mt-2 d-none" id="kec_nama_custom" placeholder="Ketik nama kecamatan baru...">
                            </div>
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Luas Wilayah (m²)</label>
                                <input type="number" step="any" class="form-control" name="luas_m2" id="kec_luas_m2" placeholder="Otomatis dari peta atau ketik manual">
                                <small class="text-muted font-weight-bold" id="kec_luas_ha">Luas: 0 Ha</small>
                            </div>
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Deskripsi / Catatan</label>
                                <textarea class="form-control" name="deskripsi" id="kec_deskripsi" rows="4" placeholder="Keterangan singkat batas delineasi kecamatan..."></textarea>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="font-weight-bold mb-0"><i class="la la-map"></i> Gambar Batas Polygon Delineasi</label>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" id="btnUndoKecPoint" title="Undo titik terakhir"><i class="la la-undo"></i> Undo</button>
                                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 ml-1" id="btnResetKecPoly" title="Reset polygon"><i class="la la-trash"></i> Reset</button>
                                </div>
                            </div>
                            <div id="mapDrawKecContainer" style="height: 520px; width: 100%; border: 1px solid #ddd; border-radius: 6px;"></div>
                            <small class="text-muted d-block mt-1"><i class="la la-info-circle"></i> Klik berurutan pada peta untuk membuat titik sudut batas polygon delineasi kecamatan.</small>
                            <input type="hidden" name="polygon_coordinates" id="kec_polygon_coords">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-round btn-sm shadow-sm" id="btnSubmitKec"><i class="la la-save"></i> Simpan Kecamatan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DESA -->
<div class="modal fade" id="modalTambahDesa" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 92vw; width: 92vw;" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light text-dark py-2">
                <h5 class="modal-title font-weight-bold" id="modalDesaTitle">
                    <i class="la la-plus-circle mr-1"></i> Tambah Delineasi Wilayah Desa / Kelurahan
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formTambahDesa">
                <div class="modal-body p-3">
                    <div class="row">
                        <div class="col-lg-4 col-md-5" style="max-height: 540px; overflow-y: auto; padding-right: 15px;">
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-control" name="id_kec" id="desa_select_kec" required>
                                    <option value="">-- Pilih Kecamatan --</option>
                                    <?php if (!empty($master_kecamatan)): foreach ($master_kecamatan as $mk): ?>
                                        <option value="<?= $mk->id_kec ?>" data-nama="<?= htmlspecialchars($mk->nama_kecamatan) ?>">
                                            <?= htmlspecialchars($mk->nama_kecamatan) ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                                </select>
                                <input type="hidden" name="nama_kecamatan" id="desa_nama_kec">
                            </div>
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Pilih / Nama Desa <span class="text-danger">*</span></label>
                                <select class="form-control" id="selectDesaMaster" required>
                                    <option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>
                                </select>
                                <input type="hidden" name="id_desa" id="desa_id_desa">
                                <input type="hidden" name="nama_desa" id="desa_nama_val">
                                <input type="text" class="form-control mt-2 d-none" id="desa_nama_custom" placeholder="Ketik nama desa baru...">
                            </div>
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Luas Delineasi (m²)</label>
                                <input type="number" step="any" class="form-control" name="luas_m2" id="desa_luas_m2" placeholder="Otomatis dari peta atau ketik manual">
                                <small class="text-muted font-weight-bold" id="desa_luas_ha">Luas: 0 Ha</small>
                            </div>
                            <div class="form-group p-0 mb-3">
                                <label class="font-weight-bold">Deskripsi / Catatan</label>
                                <textarea class="form-control" name="deskripsi" id="desa_deskripsi" rows="3" placeholder="Keterangan singkat batas delineasi desa..."></textarea>
                            </div>
                        </div>
                        <div class="col-lg-8 col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="font-weight-bold mb-0"><i class="la la-map"></i> Gambar Batas Polygon Delineasi</label>
                                <div>
                                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" id="btnUndoDesaPoint" title="Undo titik terakhir"><i class="la la-undo"></i> Undo</button>
                                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 ml-1" id="btnResetDesaPoly" title="Reset polygon"><i class="la la-trash"></i> Reset</button>
                                </div>
                            </div>
                            <div id="mapDrawDesaContainer" style="height: 520px; width: 100%; border: 1px solid #ddd; border-radius: 6px;"></div>
                            <small class="text-muted d-block mt-1"><i class="la la-info-circle"></i> Klik berurutan pada peta untuk membuat titik sudut batas polygon desa.</small>
                            <input type="hidden" name="polygon_coordinates" id="desa_polygon_coords">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info btn-round btn-sm shadow-sm" id="btnSubmitDesa"><i class="la la-save"></i> Simpan Desa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EXPORT DATA WILAYAH -->
<div class="modal fade" id="modalExportWilayah" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white py-2 px-3">
                <h5 class="modal-title font-weight-bold" id="modalExportTitle">
                    <i class="la la-download mr-1"></i> Export Data Wilayah Kecamatan
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formExportWilayah" action="<?= base_url('psu/export_wilayah') ?>" method="POST" target="_blank">
                <div class="modal-body p-3">
                    <!-- PILIH KATEGORI WILAYAH -->
                    <div class="form-group p-0 mb-3">
                        <label class="font-weight-bold small text-dark d-block mb-1">
                            <i class="la la-map mr-1 text-success"></i> Pilih Kategori Data Wilayah:
                        </label>
                        <div class="row">
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <div class="custom-control custom-radio p-2 rounded border bg-light h-100" style="cursor: pointer;">
                                    <input type="radio" id="export_tipe_kecamatan" name="tipe_wilayah" value="kecamatan" class="custom-control-input" checked>
                                    <label class="custom-control-label font-weight-bold text-dark" for="export_tipe_kecamatan" style="cursor: pointer;">
                                        <i class="la la-building mr-1 text-primary"></i> Data Wilayah Kecamatan
                                        <small class="d-block text-muted font-weight-normal mt-1">
                                            Export daftar seluruh kecamatan, luas wilayah, jumlah desa, dan total sarana PSU.
                                        </small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="custom-control custom-radio p-2 rounded border bg-light h-100" style="cursor: pointer;">
                                    <input type="radio" id="export_tipe_desa" name="tipe_wilayah" value="desa" class="custom-control-input">
                                    <label class="custom-control-label font-weight-bold text-dark" for="export_tipe_desa" style="cursor: pointer;">
                                        <i class="la la-home mr-1 text-success"></i> Data Wilayah Desa / Kelurahan
                                        <small class="d-block text-muted font-weight-normal mt-1">
                                            Export daftar desa/kelurahan, kecamatan induk, luas delineasi, dan rincian sarana PSU.
                                        </small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FILTER KECAMATAN KHUSUS TAB DESA (CONDITIONAL) -->
                    <div class="form-group p-0 mb-3 d-none" id="exportWrapperFilterKec">
                        <label class="font-weight-bold small text-dark mb-1">
                            <i class="la la-filter mr-1 text-primary"></i> Filter Berdasarkan Kecamatan (Opsional):
                        </label>
                        <select name="filter_id_kec" id="export_filter_kec" class="form-control form-control-sm">
                            <option value="">-- Semua Kecamatan (Seluruh Kabupaten) --</option>
                            <?php foreach ($kecamatan_list as $k): ?>
                                <option value="<?= $k->id_kec ?>"><?= htmlspecialchars($k->nama_kecamatan) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- PILIHAN KOLOM YANG INGIN DI-EXPORT (SESUAI DATATABLES) -->
                    <div class="card border mb-3 bg-white shadow-none">
                        <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="font-weight-bold small text-dark"><i class="la la-columns mr-1 text-info"></i> Pilih Kolom yang Akan Di-export:</span>
                                <small class="text-muted d-block" style="font-size: 11px;">Default tercentang semua sesuai urutan dan kolom tabel. Hilangkan centang jika ingin dikecualikan.</small>
                            </div>
                            <div>
                                <button type="button" class="btn btn-xs btn-outline-primary btn-round font-weight-bold py-1 px-2" id="btnExportSelectAll">
                                    <i class="la la-check-square-o"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-secondary btn-round font-weight-bold py-1 px-2 ml-1" id="btnExportDeselectAll">
                                    <i class="la la-square-o"></i> Hapus Semua
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <!-- CONTAINER KOLOM KECAMATAN (FORMAT DATATABLES TAB KECAMATAN) -->
                            <div id="exportColsKecamatan" class="row">
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-kec" id="col_k_no" name="kolom[]" value="no" checked>
                                        <label class="custom-control-label small" for="col_k_no">No (Nomor Urut)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-kec" id="col_k_nama" name="kolom[]" value="nama_kecamatan" checked>
                                        <label class="custom-control-label small font-weight-bold" for="col_k_nama">Nama Kecamatan</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-kec" id="col_k_luas" name="kolom[]" value="luas_wilayah" checked>
                                        <label class="custom-control-label small font-weight-bold" for="col_k_luas">Luas Wilayah (m² & Ha)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-kec" id="col_k_desa" name="kolom[]" value="total_desa" checked>
                                        <label class="custom-control-label small font-weight-bold" for="col_k_desa">Jumlah Desa</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-kec" id="col_k_sarana" name="kolom[]" value="total_sarana" checked>
                                        <label class="custom-control-label small font-weight-bold" for="col_k_sarana">Total Sarana PSU</label>
                                    </div>
                                </div>
                            </div>

                            <!-- CONTAINER KOLOM DESA (FORMAT DATATABLES TAB DESA) -->
                            <div id="exportColsDesa" class="row d-none">
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_no" name="kolom[]" value="no" checked disabled>
                                        <label class="custom-control-label small" for="col_d_no">No (Nomor Urut)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_nama" name="kolom[]" value="nama_desa" checked disabled>
                                        <label class="custom-control-label small font-weight-bold" for="col_d_nama">Nama Desa</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_kec" name="kolom[]" value="nama_kecamatan" checked disabled>
                                        <label class="custom-control-label small font-weight-bold" for="col_d_kec">Kecamatan</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_luas" name="kolom[]" value="luas_delineasi" checked disabled>
                                        <label class="custom-control-label small font-weight-bold" for="col_d_luas">Luas Delineasi (m² & Ha)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_jalan" name="kolom[]" value="total_jalan" checked disabled>
                                        <label class="custom-control-label small" for="col_d_jalan">Jalan (Ruas Jalan)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_drainase" name="kolom[]" value="total_drainase" checked disabled>
                                        <label class="custom-control-label small" for="col_d_drainase">Drainase (Saluran)</label>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input chk-col-desa" id="col_d_sarana" name="kolom[]" value="total_sarana" checked disabled>
                                        <label class="custom-control-label small font-weight-bold" for="col_d_sarana">Total PSU</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DROPDOWN JENIS / FORMAT EXPORT (EXCEL, PDF, CSV) -->
                    <div class="form-group p-0 mb-2">
                        <label class="font-weight-bold small text-dark mb-1">
                            <i class="la la-file-text-o mr-1 text-primary"></i> Jenis / Format Dokumen:
                        </label>
                        <select name="format" id="export_format_wilayah" class="form-control form-control-sm font-weight-bold">
                            <option value="xlsx">📊 Microsoft Excel (.xlsx)</option>
                            <option value="pdf">📄 Dokumen PDF (.pdf)</option>
                            <option value="csv">📁 File CSV (.csv)</option>
                        </select>
                        <small class="text-muted d-block mt-1">Pilih format file dokumen hasil export data wilayah sesuai kebutuhan Anda.</small>
                    </div>
                </div>

                <div class="modal-footer bg-light py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-round btn-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-round btn-sm font-weight-bold shadow-sm" id="btnProsesExport">
                        <i class="la la-check-circle mr-1"></i> Proses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var tableKecamatan = $('#tableKecamatan').DataTable({
        pageLength: 10,
        responsive: true,
        language: {
            search: "Cari Kecamatan:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kecamatan",
            paginate: {
                previous: '<i class="la la-chevron-left"></i>',
                next: '<i class="la la-chevron-right"></i>'
            }
        }
    });

    var tableDesa = $('#tableDesa').DataTable({
        pageLength: 10,
        responsive: true,
        language: {
            search: "Cari Desa:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ desa",
            paginate: {
                previous: '<i class="la la-chevron-left"></i>',
                next: '<i class="la la-chevron-right"></i>'
            }
        }
    });

    // Sesuaikan kolom DataTable saat berpindah tab
    $('a[data-toggle="pill"]').on('shown.bs.tab', function(e) {
        $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
    });

    // Tambahkan Button Tambah & Export di Samping Kolom Pencarian Kecamatan (1 Baris Sejajar)
    $('#tableKecamatan_filter').addClass('d-flex align-items-center justify-content-end flex-nowrap').removeClass('flex-wrap')
        <?php if (cekAkses(44, 'is_create')): ?>
        .append('<button type="button" class="btn btn-info btn-round btn-sm shadow-sm" id="btnTambahKecGeneral" data-toggle="modal" data-target="#modalTambahKecamatan"><i class="la la-plus"></i> Tambah Kecamatan</button>')
        <?php endif; ?>
        .append('<button type="button" class="btn btn-light btn-round btn-sm shadow-sm btn-open-export-modal font-weight-bold" data-target-type="kecamatan" title="Export Data Wilayah Kecamatan ke Excel"><i class="la la-download mr-1"></i> Export Data</button>');

    // Filter Dropdown Kecamatan & Tombol Tambah & Export di Samping Kolom Pencarian Desa
    var optKecHtml = '<option value="">-- Semua Kecamatan --</option>';
    <?php foreach ($kecamatan_list as $k): ?>
        optKecHtml += '<option value="<?= htmlspecialchars($k->nama_kecamatan) ?>" data-id="<?= $k->id_kec ?>"><?= htmlspecialchars($k->nama_kecamatan) ?></option>';
    <?php endforeach; ?>

    $('#tableDesa_filter').addClass('d-flex align-items-center justify-content-end flex-wrap')
        .prepend('<div class="d-flex align-items-center mr-2 my-1">' +
                 '<label class="small text-muted font-weight-bold mb-0 mr-1"><i class="la la-filter"></i> Kecamatan:</label>' +
                 '<select id="filterSelectKecamatan" class="form-control form-control-sm" style="width:170px; display:inline-block;">' +
                 optKecHtml +
                 '</select>' +
                 '</div>')
        <?php if (cekAkses(44, 'is_create')): ?>
        .append('<button type="button" class="btn btn-info btn-round btn-sm ml-2 shadow-sm my-1" id="btnTambahDesaGeneral" data-toggle="modal" data-target="#modalTambahDesa"><i class="la la-plus"></i> Tambah Desa</button>')
        <?php endif; ?>
        .append('<button type="button" class="btn btn-light btn-round btn-sm ml-2 shadow-sm my-1 btn-open-export-modal font-weight-bold" data-target-type="desa" title="Export Data Wilayah Desa ke Excel"><i class="la la-download mr-1"></i> Export Data</button>');

    // Fungsi Navigasi & Filter Desa Berdasarkan Kecamatan yang Dipilih
    function filterDesaByKecamatan(kecName) {
        // 1. Pindahkan tab aktif ke Tab Desa
        $('#pills-desa-tab').tab('show');

        // 2. Filter kolom ke-3 (Kecamatan, index 2)
        if (kecName) {
            tableDesa.column(2).search('^' + $.fn.dataTable.util.escapeRegex(kecName) + '$', true, false).draw();
            $('#filterSelectKecamatan').val(kecName);
            $('#lblActiveKec').text(kecName);
            $('#filterKecActiveAlert').removeClass('d-none').addClass('d-flex');

            // Update URL hash & query string tanpa reload halaman
            var newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?kecamatan=' + encodeURIComponent(kecName) + '#pills-desa';
            window.history.replaceState({ path: newUrl }, '', newUrl);
        } else {
            tableDesa.column(2).search('').draw();
            $('#filterSelectKecamatan').val('');
            $('#filterKecActiveAlert').addClass('d-none').removeClass('d-flex');

            var resetUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '#pills-desa';
            window.history.replaceState({ path: resetUrl }, '', resetUrl);
        }

        setTimeout(function() {
            tableDesa.columns.adjust().responsive.recalc();
        }, 150);

        // Scroll halus ke tabel desa
        $('html, body').animate({
            scrollTop: $('#pills-tabContent').offset().top - 80
        }, 200);
    }

    // Klik Baris Kecamatan -> Buka Daftar Seluruh Desa di Kecamatan Tersebut
    $('#tableKecamatan tbody').on('click', 'tr.row-kec-click', function(e) {
        if ($(e.target).closest('.btn-preview-poly, .btn-tambah-map-kec, .btn-edit-map-kec, td:last-child').length > 0) {
            return; // Jangan navigasi jika tombol aksi / peta delineasi diklik
        }
        var kecName = $(this).data('kecamatan');
        if (kecName) {
            filterDesaByKecamatan(kecName);
        }
    });

    // Klik Link Nama Kecamatan atau Badge Jumlah Desa atau Tombol Desa
    $('#tableKecamatan tbody').on('click', '.btn-filter-kec, .btn-link-kec, .btn-badge-kec', function(e) {
        e.stopPropagation();
        var kecName = $(this).data('kecamatan');
        if (kecName) {
            filterDesaByKecamatan(kecName);
        }
    });

    // Event Dropdown Filter Kecamatan di Tab Desa
    $(document).on('change', '#filterSelectKecamatan', function() {
        var kecName = $(this).val();
        filterDesaByKecamatan(kecName);
    });

    // Event Reset Filter Desa (Tampilkan Semua Desa)
    $('#btnResetFilterKec').on('click', function() {
        filterDesaByKecamatan('');
    });

    // Event Tombol Kembali ke Tab Kecamatan
    $('#btnBackToKec').on('click', function() {
        $('#pills-kec-tab').tab('show');
        setTimeout(function() {
            tableKecamatan.columns.adjust().responsive.recalc();
        }, 150);
        $('html, body').animate({
            scrollTop: $('#pills-tabContent').offset().top - 80
        }, 200);
    });

    // Klik Baris Desa -> Menuju Halaman Inventarisasi PSU Desa Tersebut
    $('#tableDesa tbody').on('click', 'tr.row-desa-click', function(e) {
        if ($(e.target).closest('button, a').length === 0) {
            window.location = $(this).data('url');
        }
    });

    // Inisialisasi awal jika ada parameter ?kecamatan=... di URL
    var urlParams = new URLSearchParams(window.location.search);
    var initialKec = urlParams.get('kecamatan');
    if (initialKec) {
        filterDesaByKecamatan(initialKec);
    }

    // Helper Area Geodesic
    function calculatePolygonArea(latLngs) {
        if (latLngs.length < 3) return 0;
        var radius = 6378137;
        var total = 0;
        for (var i = 0; i < latLngs.length; i++) {
            var j = (i + 1) % latLngs.length;
            var p1 = latLngs[i];
            var p2 = latLngs[j];
            var d1 = (p1.lat * Math.PI) / 180;
            var d2 = (p2.lat * Math.PI) / 180;
            var dLng = ((p2.lng - p1.lng) * Math.PI) / 180;
            total += dLng * (2 + Math.sin(d1) + Math.sin(d2));
        }
        return Math.abs((total * radius * radius) / 4);
    }

    // Basemaps Helper
    function createBasemaps(mapInstance) {
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' });
        var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 22, attribution: 'Tiles &copy; Esri' }).addTo(mapInstance);
        var cartoKey = <?= json_encode(defined('CARTO_API_KEY') ? CARTO_API_KEY : '') ?>;
        var cartoUrl = 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' + (cartoKey ? '?key=' + encodeURIComponent(cartoKey) + '&api_key=' + encodeURIComponent(cartoKey) : '');
        var cartoLight = L.tileLayer(cartoUrl, { subdomains: 'abcd', maxZoom: 19, attribution: '&copy; CARTO' });
        L.control.layers(PerkimBasemaps.withGoogle({ "Peta Satelit (Esri)": esriSat, "Peta Standar (OSM)": osm, "Peta Terang (Carto)": cartoLight }), null, { position: 'topright' }).addTo(mapInstance);
        return { osm: osm, esri: esriSat, carto: cartoLight };
    }

    // ==========================================
    // DRAW POLYGON KECAMATAN & TAMBAH/EDIT MAP
    // ==========================================
    var drawKecMap = null;
    var drawKecPoints = [];
    var drawKecMarkers = [];
    var drawKecPolygon = null;

    function initDrawKecMap() {
        if (!drawKecMap) {
            drawKecMap = L.map('mapDrawKecContainer').setView([0.334, 100.985], 11);
            createBasemaps(drawKecMap);
            drawKecMap.on('click', function(e) {
                drawKecPoints.push(e.latlng);
                var m = L.circleMarker(e.latlng, { radius: 5, color: '#2563eb', fillColor: '#fff', fillOpacity: 1, weight: 2 }).addTo(drawKecMap);
                drawKecMarkers.push(m);
                updateKecDraw();
            });
        } else {
            drawKecMap.invalidateSize();
        }
    }

    function loadPolygonToKecDraw(polyRaw) {
        if (!polyRaw) return;
        try {
            var coords = typeof polyRaw === 'string' ? JSON.parse(polyRaw) : polyRaw;
            if (Array.isArray(coords) && coords.length >= 3) {
                drawKecPoints = [];
                drawKecMarkers.forEach(m => drawKecMap && drawKecMap.removeLayer(m));
                drawKecMarkers = [];
                if (drawKecPolygon && drawKecMap) {
                    drawKecMap.removeLayer(drawKecPolygon);
                    drawKecPolygon = null;
                }

                var pts = coords;
                if (pts.length > 3 && pts[0][0] === pts[pts.length - 1][0] && pts[0][1] === pts[pts.length - 1][1]) {
                    pts = pts.slice(0, pts.length - 1);
                }

                pts.forEach(function(c) {
                    var latlng = L.latLng(c[1], c[0]); // [lng, lat] -> [lat, lng]
                    drawKecPoints.push(latlng);
                    var m = L.circleMarker(latlng, { radius: 5, color: '#2563eb', fillColor: '#fff', fillOpacity: 1, weight: 2 }).addTo(drawKecMap);
                    drawKecMarkers.push(m);
                });

                updateKecDraw();
                if (drawKecPolygon && drawKecMap) {
                    drawKecMap.invalidateSize();
                    drawKecMap.fitBounds(drawKecPolygon.getBounds(), { padding: [35, 35] });
                }
            }
        } catch(err) {
            console.error("Gagal load polygon kecamatan:", err);
        }
    }

    $('#modalTambahKecamatan').on('shown.bs.modal', function () {
        initDrawKecMap();
        drawKecMap.invalidateSize();
        if (drawKecPolygon) {
            drawKecMap.fitBounds(drawKecPolygon.getBounds(), { padding: [35, 35] });
        }
    });

    $('#modalTambahKecamatan').on('hidden.bs.modal', function () {
        $('#btnResetKecPoly').trigger('click');
        $('#kec_luas_m2').val('');
        $('#kec_luas_ha').text('Luas: 0 Ha');
        $('#kec_deskripsi').val('');
        $('#kec_nama_custom').val('').addClass('d-none');

        // Pastikan halaman tetap aktif di tab Data Wilayah Kecamatan saat modal ditutup / batal
        $('#pills-kec-tab').tab('show');
        setTimeout(function() {
            tableKecamatan.columns.adjust().responsive.recalc();
        }, 150);
    });

    function updateKecDraw() {
        if (drawKecPolygon) {
            drawKecMap.removeLayer(drawKecPolygon);
            drawKecPolygon = null;
        }
        if (drawKecPoints.length >= 3) {
            drawKecPolygon = L.polygon(drawKecPoints, { color: '#2563eb', weight: 3, fillColor: '#3b82f6', fillOpacity: 0.25 }).addTo(drawKecMap);
            var area = calculatePolygonArea(drawKecPoints);
            $('#kec_luas_m2').val(Math.round(area));
            $('#kec_luas_ha').text('Luas: ' + (area / 10000).toFixed(2) + ' Ha');
        }
        var coords = drawKecPoints.map(p => [p.lng, p.lat]);
        if (coords.length >= 3) {
            coords.push([coords[0][0], coords[0][1]]);
        }
        $('#kec_polygon_coords').val(coords.length >= 3 ? JSON.stringify(coords) : '');
    }

    $('#btnUndoKecPoint').on('click', function() {
        if (drawKecPoints.length > 0) {
            drawKecPoints.pop();
            var m = drawKecMarkers.pop();
            if (m) drawKecMap.removeLayer(m);
            updateKecDraw();
        }
    });

    $('#btnResetKecPoly').on('click', function() {
        drawKecPoints = [];
        drawKecMarkers.forEach(m => drawKecMap && drawKecMap.removeLayer(m));
        drawKecMarkers = [];
        if (drawKecPolygon && drawKecMap) {
            drawKecMap.removeLayer(drawKecPolygon);
            drawKecPolygon = null;
        }
        $('#kec_luas_m2').val('');
        $('#kec_luas_ha').text('Luas: 0 Ha');
        $('#kec_polygon_coords').val('');
    });

    $('#selectKecMaster').on('change', function() {
        var val = $(this).val();
        if (val === 'custom') {
            $('#kec_nama_custom').removeClass('d-none').focus();
            $('#kec_id_kec').val(Date.now().toString().slice(-6));
            $('#kec_nama_val').val('');
        } else if (val) {
            $('#kec_nama_custom').addClass('d-none');
            $('#kec_id_kec').val(val);
            $('#kec_nama_val').val($(this).find('option:selected').data('nama'));
        } else {
            $('#kec_nama_custom').addClass('d-none');
            $('#kec_id_kec').val('');
            $('#kec_nama_val').val('');
        }
    });

    $('#kec_nama_custom').on('input', function() {
        $('#kec_nama_val').val($(this).val());
    });

    // Reset tombol general Tambah Kecamatan
    $(document).on('click', '#btnTambahKecGeneral', function() {
        $('#modalKecTitle').html('<i class="la la-plus-circle mr-1"></i> Tambah Delineasi Wilayah Kecamatan');
        $('#btnSubmitKec').html('<i class="la la-save"></i> Simpan Kecamatan');
        $('#btnResetKecPoly').trigger('click');
        $('#selectKecMaster').val('');
        $('#kec_id_kec').val('');
        $('#kec_nama_val').val('');
        $('#kec_nama_custom').addClass('d-none');
        $('#kec_luas_m2').val('');
        $('#kec_deskripsi').val('');
    });

    // Klik Tombol Tambah Map Kecamatan dari baris tabel
    $(document).on('click', '.btn-tambah-map-kec', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var idKec = $(this).data('id-kec');
        var namaKec = $(this).data('nama');

        $('#modalKecTitle').html('<i class="la la-plus-circle mr-1"></i> Tambah Delineasi Map Kecamatan: <strong>' + namaKec + '</strong>');
        $('#btnSubmitKec').html('<i class="la la-save"></i> Simpan Kecamatan');

        $('#btnResetKecPoly').trigger('click');
        $('#kec_id_kec').val(idKec);
        $('#kec_nama_val').val(namaKec);
        $('#selectKecMaster').val(idKec);
        $('#kec_nama_custom').addClass('d-none');
        $('#kec_luas_m2').val('');
        $('#kec_deskripsi').val('');

        $('#modalTambahKecamatan').modal('show');
    });

    function openEditMapKec(d) {
        var idKec = d.idKec;
        var namaKec = d.nama || d.namaKec;
        var polyRaw = d.poly;
        var luas = d.luas || '';
        var deskripsi = d.deskripsi || '';

        $('#modalKecTitle').html('<i class="la la-edit mr-1"></i> Edit Delineasi Map Kecamatan: <strong>' + namaKec + '</strong>');
        $('#btnSubmitKec').html('<i class="la la-save"></i> Perbarui Kecamatan');

        $('#btnResetKecPoly').trigger('click');
        $('#kec_id_kec').val(idKec);
        $('#kec_nama_val').val(namaKec);
        $('#selectKecMaster').val(idKec);
        $('#kec_nama_custom').addClass('d-none');
        $('#kec_luas_m2').val(luas);
        $('#kec_deskripsi').val(deskripsi);

        $('#modalTambahKecamatan').modal('show');

        setTimeout(function() {
            initDrawKecMap();
            loadPolygonToKecDraw(polyRaw);
        }, 250);
    }

    // Klik Tombol Edit Map Kecamatan dari baris tabel
    $(document).on('click', '.btn-edit-map-kec', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openEditMapKec({
            idKec: $(this).data('id-kec'),
            nama: $(this).data('nama'),
            poly: $(this).data('poly'),
            luas: $(this).data('luas') || '',
            deskripsi: $(this).data('deskripsi') || ''
        });
    });

    $('#formTambahKecamatan').on('submit', function(e) {
        e.preventDefault();
        var idKec = $('#kec_id_kec').val();
        var namaKec = $('#kec_nama_val').val();
        if (!idKec || !namaKec) {
            Swal.fire('Perhatian', 'Silakan pilih atau ketik nama kecamatan!', 'warning');
            return;
        }
        var btn = $('#btnSubmitKec').prop('disabled', true).html('<i class="la la-spinner la-spin"></i> Menyimpan...');
        $.post('<?= base_url("psu/simpanKecamatan") ?>', $(this).serialize(), function(resp) {
            btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Kecamatan');
            if (resp.success) {
                Swal.fire('Berhasil', resp.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Gagal', resp.message, 'error');
            }
        }, 'json').fail(function() {
            btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Kecamatan');
            Swal.fire('Gagal', 'Terjadi kesalahan sistem saat menyimpan data', 'error');
        });
    });

    // ==========================================
    // DRAW POLYGON DESA & TAMBAH/EDIT MAP
    // ==========================================
    var drawDesaMap = null;
    var drawDesaPoints = [];
    var drawDesaMarkers = [];
    var drawDesaPolygon = null;
    var drawDesaKecBoundaryLayer = null;
    var defaultKecOptions = $('#desa_select_kec').html();

    var kecDelineasiMap = {
    <?php foreach ($kecamatan_list as $k): ?>
        <?php if (!empty($k->polygon_coordinates)): ?>
            <?= json_encode((string)$k->id_kec) ?>: {
                id_kec: <?= json_encode($k->id_kec) ?>,
                nama: <?= json_encode($k->nama_kecamatan) ?>,
                coords: <?= json_encode(json_decode($k->polygon_coordinates, true), JSON_HEX_TAG) ?>
            },
            <?= json_encode(strtolower(trim($k->nama_kecamatan))) ?>: {
                id_kec: <?= json_encode($k->id_kec) ?>,
                nama: <?= json_encode($k->nama_kecamatan) ?>,
                coords: <?= json_encode(json_decode($k->polygon_coordinates, true), JSON_HEX_TAG) ?>
            },
        <?php endif; ?>
    <?php endforeach; ?>
    };

    function renderKecBoundaryOnDesaMap(idKec, namaKec) {
        if (!drawDesaMap) return;

        // Bersihkan boundary kecamatan yang lama jika ada
        if (drawDesaKecBoundaryLayer) {
            drawDesaMap.removeLayer(drawDesaKecBoundaryLayer);
            drawDesaKecBoundaryLayer = null;
        }
        $('#infoKecBoundaryBadge').remove();

        var kecData = null;
        if (idKec && kecDelineasiMap[String(idKec)]) {
            kecData = kecDelineasiMap[String(idKec)];
        } else if (namaKec && kecDelineasiMap[String(namaKec).toLowerCase().trim()]) {
            kecData = kecDelineasiMap[String(namaKec).toLowerCase().trim()];
        }

        if (!kecData || !kecData.coords) {
            return;
        }

        try {
            var coords = kecData.coords;
            if (typeof coords === 'string') {
                coords = JSON.parse(coords);
            }
            if (Array.isArray(coords) && coords.length >= 3) {
                var latlngs = coords.map(function(c) {
                    return [c[1], c[0]]; // [lng, lat] -> [lat, lng]
                });

                drawDesaKecBoundaryLayer = L.polygon(latlngs, {
                    color: '#2563eb',       // Biru royal tegas
                    weight: 2.5,
                    dashArray: '6, 6',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.08,
                    interactive: false      // Supaya klik untuk menggambar titik desa tembus langsung ke canvas peta
                }).addTo(drawDesaMap);

                drawDesaKecBoundaryLayer.bringToBack();

                $('#mapDrawDesaContainer').after(
                    '<div id="infoKecBoundaryBadge" class="alert alert-info py-1 px-2 mt-1 mb-0 small d-flex align-items-center justify-content-between">' +
                        '<span><i class="la la-map-pin mr-1 text-primary"></i> Delineasi <strong>Kecamatan ' + kecData.nama + '</strong> ditampilkan sebagai acuan batas (garis biru putus-putus).</span>' +
                        
                    '</div>'
                );

                // Jika belum ada titik desa yang digambar, otomatis zoom (fitBounds) ke batas kecamatan
                if (drawDesaPoints.length === 0 && !drawDesaPolygon) {
                    drawDesaMap.fitBounds(drawDesaKecBoundaryLayer.getBounds(), { padding: [30, 30] });
                }
            }
        } catch (err) {
            console.error("Gagal menampilkan batas delineasi kecamatan:", err);
        }
    }

    $(document).on('click', '#btnZoomToKecBoundary', function(e) {
        e.preventDefault();
        if (drawDesaKecBoundaryLayer && drawDesaMap) {
            drawDesaMap.fitBounds(drawDesaKecBoundaryLayer.getBounds(), { padding: [30, 30] });
        }
    });

    function initDrawDesaMap() {
        if (!drawDesaMap) {
            drawDesaMap = L.map('mapDrawDesaContainer').setView([0.334, 100.985], 13);
            createBasemaps(drawDesaMap);
            drawDesaMap.on('click', function(e) {
                drawDesaPoints.push(e.latlng);
                var m = L.circleMarker(e.latlng, { radius: 5, color: '#059669', fillColor: '#fff', fillOpacity: 1, weight: 2 }).addTo(drawDesaMap);
                drawDesaMarkers.push(m);
                updateDesaDraw();
            });
        } else {
            drawDesaMap.invalidateSize();
        }
    }

    function loadPolygonToDesaDraw(polyRaw) {
        if (!polyRaw) return;
        try {
            var coords = typeof polyRaw === 'string' ? JSON.parse(polyRaw) : polyRaw;
            if (Array.isArray(coords) && coords.length >= 3) {
                drawDesaPoints = [];
                drawDesaMarkers.forEach(m => drawDesaMap && drawDesaMap.removeLayer(m));
                drawDesaMarkers = [];
                if (drawDesaPolygon && drawDesaMap) {
                    drawDesaMap.removeLayer(drawDesaPolygon);
                    drawDesaPolygon = null;
                }

                var pts = coords;
                if (pts.length > 3 && pts[0][0] === pts[pts.length - 1][0] && pts[0][1] === pts[pts.length - 1][1]) {
                    pts = pts.slice(0, pts.length - 1);
                }

                pts.forEach(function(c) {
                    var latlng = L.latLng(c[1], c[0]); // [lng, lat] -> [lat, lng]
                    drawDesaPoints.push(latlng);
                    var m = L.circleMarker(latlng, { radius: 5, color: '#059669', fillColor: '#fff', fillOpacity: 1, weight: 2 }).addTo(drawDesaMap);
                    drawDesaMarkers.push(m);
                });

                updateDesaDraw();
                if (drawDesaKecBoundaryLayer) {
                    drawDesaKecBoundaryLayer.bringToBack();
                }
                if (drawDesaPolygon && drawDesaMap) {
                    drawDesaMap.invalidateSize();
                    drawDesaMap.fitBounds(drawDesaPolygon.getBounds(), { padding: [35, 35] });
                }
            }
        } catch(err) {
            console.error("Gagal load polygon desa:", err);
        }
    }

    function updateDesaKecSelect(activeKecName) {
        var urlParams = new URLSearchParams(window.location.search);
        var targetKec = (activeKecName || $('#filterSelectKecamatan').val() || urlParams.get('kecamatan') || '').trim();

        if (targetKec) {
            // Gunakan opsi default untuk mencari id dan nama kecamatan yang cocok
            $('#desa_select_kec').html(defaultKecOptions);
            var matchedId = null;
            var matchedNama = null;

            $('#desa_select_kec option').each(function() {
                var val = $(this).val();
                var nama = ($(this).data('nama') || $(this).text() || '').trim();
                if (val && nama.toLowerCase() === targetKec.toLowerCase()) {
                    matchedId = val;
                    matchedNama = nama;
                    return false;
                }
            });

            if (matchedId) {
                // HANYA munculkan opsi kecamatan yang aktif
                $('#desa_select_kec').html('<option value="' + matchedId + '" data-nama="' + matchedNama + '" selected>' + matchedNama + '</option>');
                $('#desa_nama_kec').val(matchedNama);
                $('#desa_kec_hint').remove();
                $('#desa_select_kec').after('<small id="desa_kec_hint" class="text-warning  d-block mt-1"><i class="la la-check-circle"></i> Kecamatan disesuaikan dengan wilayah aktif: <strong>' + matchedNama + '</strong></small>');
                $('#desa_select_kec').trigger('change');
            } else {
                // Jika nama kecamatan belum terdaftar di master list
                $('#desa_select_kec').html('<option value="" data-nama="' + targetKec + '" selected>' + targetKec + '</option>');
                $('#desa_nama_kec').val(targetKec);
                $('#desa_kec_hint').remove();
                $('#desa_select_kec').after('<small id="desa_kec_hint" class="text-warning font-weight-bold d-block mt-1"><i class="la la-info-circle"></i> Kecamatan aktif: <strong>' + targetKec + '</strong></small>');
            }
        } else {
            // Jika tidak ada filter aktif, munculkan semua opsi kecamatan
            $('#desa_select_kec').html(defaultKecOptions);
            $('#desa_kec_hint').remove();
            $('#desa_nama_kec').val('');
            $('#selectDesaMaster').html('<option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>');
            $('#desa_id_desa').val('');
            $('#desa_nama_val').val('');
        }
    }

    // Reset tombol general Tambah Desa & Tombol Tambah Desa di Filter Aktif
    $(document).on('click', '#btnTambahDesaGeneral, #btnTambahDesaFilter', function() {
        $('#modalDesaTitle').html('<i class="la la-plus-circle mr-1"></i> Tambah Delineasi Wilayah Desa / Kelurahan');
        $('#btnSubmitDesa').html('<i class="la la-save"></i> Simpan Desa');
        $('#btnResetDesaPoly').trigger('click');
        $('#desa_deskripsi').val('');
        $('#desa_nama_custom').val('').addClass('d-none');
        $('#desa_id_desa').val('');
        $('#desa_nama_val').val('');
        updateDesaKecSelect();
    });

    // Klik Tombol Tambah Map Desa dari baris tabel
    $(document).on('click', '.btn-tambah-map-desa', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var idDesa = $(this).data('id-desa');
        var namaDesa = $(this).data('nama-desa');
        var idKec = $(this).data('id-kec');
        var namaKec = $(this).data('nama-kecamatan');

        $('#modalDesaTitle').html('<i class="la la-plus-circle mr-1"></i> Tambah Delineasi Map Desa: <strong>' + namaDesa + '</strong> <small class="text-white-50">(' + namaKec + ')</small>');
        $('#btnSubmitDesa').html('<i class="la la-save"></i> Simpan Desa');

        $('#btnResetDesaPoly').trigger('click');
        $('#desa_deskripsi').val('');
        $('#desa_nama_custom').addClass('d-none');

        // Set kecamatan di dropdown
        $('#desa_select_kec').html('<option value="' + idKec + '" data-nama="' + namaKec + '" selected>' + namaKec + '</option>');
        $('#desa_nama_kec').val(namaKec);
        $('#desa_id_desa').val(idDesa);
        $('#desa_nama_val').val(namaDesa);
        $('#selectDesaMaster').html('<option value="' + idDesa + '" data-nama="' + namaDesa + '" selected>' + namaDesa + '</option>');

        $('#modalTambahDesa').modal('show');
    });

    function openEditMapDesa(d) {
        var idDesa = d.idDesa || d.desaId;
        var namaDesa = d.namaDesa || d.nama;
        var idKec = d.idKec;
        var namaKec = d.namaKec;
        var polyRaw = d.poly;
        var luas = d.luas || '';
        var deskripsi = d.deskripsi || '';

        $('#modalDesaTitle').html('<i class="la la-edit mr-1"></i> Edit Delineasi Map Desa: <strong>' + namaDesa + '</strong> <small class="text-white-50">(' + namaKec + ')</small>');
        $('#btnSubmitDesa').html('<i class="la la-save"></i> Perbarui Desa');

        $('#btnResetDesaPoly').trigger('click');
        $('#desa_luas_m2').val(luas);
        $('#desa_deskripsi').val(deskripsi);
        $('#desa_nama_custom').addClass('d-none');

        // Set kecamatan & desa di dropdown
        $('#desa_select_kec').html('<option value="' + idKec + '" data-nama="' + namaKec + '" selected>' + namaKec + '</option>');
        $('#desa_nama_kec').val(namaKec);
        $('#desa_id_desa').val(idDesa);
        $('#desa_nama_val').val(namaDesa);
        $('#selectDesaMaster').html('<option value="' + idDesa + '" data-nama="' + namaDesa + '" selected>' + namaDesa + '</option>');

        $('#modalTambahDesa').modal('show');

        setTimeout(function() {
            initDrawDesaMap();
            loadPolygonToDesaDraw(polyRaw);
        }, 250);
    }

    // Klik Tombol Edit Map Desa dari baris tabel
    $(document).on('click', '.btn-edit-map-desa', function(e) {
        e.preventDefault();
        e.stopPropagation();
        openEditMapDesa({
            idDesa: $(this).data('id-desa'),
            namaDesa: $(this).data('nama-desa'),
            idKec: $(this).data('id-kec'),
            namaKec: $(this).data('nama-kecamatan'),
            poly: $(this).data('poly'),
            luas: $(this).data('luas') || '',
            deskripsi: $(this).data('deskripsi') || ''
        });
    });

    $('#modalTambahDesa').on('show.bs.modal', function () {
        if (!$('#desa_id_desa').val()) {
            updateDesaKecSelect();
        }
    });

    $('#modalTambahDesa').on('shown.bs.modal', function () {
        initDrawDesaMap();
        drawDesaMap.invalidateSize();
        var curIdKec = $('#desa_select_kec').val();
        var curNamaKec = $('#desa_select_kec').find('option:selected').data('nama') || $('#desa_nama_kec').val();
        renderKecBoundaryOnDesaMap(curIdKec, curNamaKec);

        if (drawDesaPolygon) {
            drawDesaMap.fitBounds(drawDesaPolygon.getBounds(), { padding: [35, 35] });
        } else if (drawDesaKecBoundaryLayer) {
            drawDesaMap.fitBounds(drawDesaKecBoundaryLayer.getBounds(), { padding: [25, 25] });
        }
    });

    $('#modalTambahDesa').on('hidden.bs.modal', function () {
        $('#btnResetDesaPoly').trigger('click');
        $('#desa_deskripsi').val('');
        $('#desa_nama_custom').val('').addClass('d-none');
        if (drawDesaKecBoundaryLayer && drawDesaMap) {
            drawDesaMap.removeLayer(drawDesaKecBoundaryLayer);
            drawDesaKecBoundaryLayer = null;
        }
        $('#infoKecBoundaryBadge').remove();
    });

    function updateDesaDraw() {
        if (drawDesaPolygon) {
            drawDesaMap.removeLayer(drawDesaPolygon);
            drawDesaPolygon = null;
        }
        if (drawDesaPoints.length >= 3) {
            drawDesaPolygon = L.polygon(drawDesaPoints, { color: '#059669', weight: 3, fillColor: '#10b981', fillOpacity: 0.25 }).addTo(drawDesaMap);
            var area = calculatePolygonArea(drawDesaPoints);
            $('#desa_luas_m2').val(Math.round(area));
            $('#desa_luas_ha').text('Luas: ' + (area / 10000).toFixed(2) + ' Ha');
        }
        var coords = drawDesaPoints.map(p => [p.lng, p.lat]);
        if (coords.length >= 3) {
            coords.push([coords[0][0], coords[0][1]]);
        }
        $('#desa_polygon_coords').val(coords.length >= 3 ? JSON.stringify(coords) : '');
    }

    $('#btnUndoDesaPoint').on('click', function() {
        if (drawDesaPoints.length > 0) {
            drawDesaPoints.pop();
            var m = drawDesaMarkers.pop();
            if (m) drawDesaMap.removeLayer(m);
            updateDesaDraw();
        }
    });

    $('#btnResetDesaPoly').on('click', function() {
        drawDesaPoints = [];
        drawDesaMarkers.forEach(m => drawDesaMap.removeLayer(m));
        drawDesaMarkers = [];
        if (drawDesaPolygon) {
            drawDesaMap.removeLayer(drawDesaPolygon);
            drawDesaPolygon = null;
        }
        $('#desa_luas_m2').val('');
        $('#desa_luas_ha').text('Luas: 0 Ha');
        $('#desa_polygon_coords').val('');
    });

    $('#desa_select_kec').on('change', function() {
        var idKec = $(this).val();
        var namaKec = $(this).find('option:selected').data('nama') || '';
        $('#desa_nama_kec').val(namaKec);
        $('#selectDesaMaster').html('<option value="">Memuat desa...</option>');
        $('#desa_nama_custom').addClass('d-none');
        $('#desa_id_desa').val('');
        $('#desa_nama_val').val('');

        renderKecBoundaryOnDesaMap(idKec, namaKec);

        if (idKec) {
            $.getJSON('<?= base_url("psu/getMasterDesa") ?>', { id_kec: idKec, exclude_existing: 1 }, function(resp) {
                var opts = '';
                if (resp.success && resp.data && resp.data.length > 0) {
                    opts = '<option value="">-- Pilih dari Master Desa (' + resp.data.length + ' Belum Terdaftar) --</option>';
                    resp.data.forEach(function(d) {
                        opts += '<option value="' + d.id_desa + '" data-nama="' + d.nama_desa + '">' + d.nama_desa + '</option>';
                    });
                } else {
                    opts = '<option value="">-- Semua desa master di kecamatan ini sudah terdaftar --</option>';
                }
                opts += '<option value="custom">+ Input Nama Desa Manual...</option>';
                $('#selectDesaMaster').html(opts);
            });
        } else {
            $('#selectDesaMaster').html('<option value="">-- Pilih Kecamatan Terlebih Dahulu --</option>');
        }
    });

    $('#selectDesaMaster').on('change', function() {
        var val = $(this).val();
        if (val === 'custom') {
            $('#desa_nama_custom').removeClass('d-none').focus();
            $('#desa_id_desa').val(Date.now().toString().slice(-6));
            $('#desa_nama_val').val('');
        } else if (val) {
            $('#desa_nama_custom').addClass('d-none');
            $('#desa_id_desa').val(val);
            $('#desa_nama_val').val($(this).find('option:selected').data('nama'));
        } else {
            $('#desa_nama_custom').addClass('d-none');
            $('#desa_id_desa').val('');
            $('#desa_nama_val').val('');
        }
    });

    $('#desa_nama_custom').on('input', function() {
        $('#desa_nama_val').val($(this).val());
    });

    $('#formTambahDesa').on('submit', function(e) {
        e.preventDefault();
        var idDesa = $('#desa_id_desa').val();
        var namaDesa = $('#desa_nama_val').val();
        if (!idDesa || !namaDesa) {
            Swal.fire('Perhatian', 'Silakan pilih atau ketik nama desa!', 'warning');
            return;
        }
        var btn = $('#btnSubmitDesa').prop('disabled', true).html('<i class="la la-spinner la-spin"></i> Menyimpan...');
        $.post('<?= base_url("psu/simpanDesa") ?>', $(this).serialize(), function(resp) {
            btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Desa');
            if (resp.success) {
                Swal.fire('Berhasil', resp.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Gagal', resp.message, 'error');
            }
        }, 'json').fail(function() {
            btn.prop('disabled', false).html('<i class="la la-save"></i> Simpan Desa');
            Swal.fire('Gagal', 'Terjadi kesalahan sistem saat menyimpan data', 'error');
        });
    });

    // ==========================================
    // PREVIEW DELINEASI & SARANA PSU PETA
    // ==========================================
    var previewMap = null;
    var previewLayerControl = null;
    var layerGroupDelineasi = null;
    var layerGroupJalan = null;
    var layerGroupDrainase = null;

    function initPreviewMap() {
        if (previewMap) return;

        previewMap = L.map('previewMapContainer', {
            center: [0.3400, 101.0200],
            zoom: 11
        });

        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        });

        var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 19, maxZoom: 22,
            attribution: 'Tiles &copy; Esri'
        }).addTo(previewMap);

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

        layerGroupDelineasi = L.featureGroup().addTo(previewMap);
        layerGroupJalan = L.featureGroup().addTo(previewMap);
        layerGroupDrainase = L.featureGroup().addTo(previewMap);

        var overlayMaps = {
            "<span style='color:#059669; font-weight:bold;'>&#9632;</span> Batas Delineasi": layerGroupDelineasi,
            "<span style='color:#f59e0b; font-weight:bold;'>&#9644;</span> Jalan Lingkungan": layerGroupJalan,
            "<span style='color:#06b6d4; font-weight:bold;'>&#9644;</span> Saluran Drainase": layerGroupDrainase
        };

        previewLayerControl = L.control.layers(PerkimBasemaps.withGoogle(baseMaps), overlayMaps, { collapsed: false, position: 'topright' }).addTo(previewMap);

        previewMap.on('overlayadd overlayremove', function() {
            syncPreviewFilterButtons();
        });
    }

    function syncPreviewFilterButtons() {
        if (!previewMap) return;
        var hasBatas = layerGroupDelineasi && previewMap.hasLayer(layerGroupDelineasi);
        var hasJalan = layerGroupJalan && previewMap.hasLayer(layerGroupJalan);
        var hasDrain = layerGroupDrainase && previewMap.hasLayer(layerGroupDrainase);

        setPreviewFilterBtnState($('#btnPreviewFilterBatas'), hasBatas, 'btn-success');
        setPreviewFilterBtnState($('#btnPreviewFilterJalan'), hasJalan, 'btn-warning text-white');
        setPreviewFilterBtnState($('#btnPreviewFilterDrainase'), hasDrain, 'btn-info');
    }

    function setPreviewFilterBtnState($btn, isActive, activeColorClass) {
        if (isActive) {
            $btn.addClass('active ' + activeColorClass).removeClass('btn-outline-secondary');
            $btn.find('i').removeClass('la-circle').addClass('la-check-circle');
        } else {
            $btn.removeClass('active ' + activeColorClass).addClass('btn-outline-secondary');
            $btn.find('i').removeClass('la-check-circle').addClass('la-circle');
        }
    }

    $(document).on('click', '.btn-toggle-preview-layer', function(e) {
        e.preventDefault();
        var target = $(this).data('target');
        var targetLayer = null;

        if (target === 'delineasi') targetLayer = layerGroupDelineasi;
        else if (target === 'jalan') targetLayer = layerGroupJalan;
        else if (target === 'drainase') targetLayer = layerGroupDrainase;

        if (!targetLayer || !previewMap) return;

        if (previewMap.hasLayer(targetLayer)) {
            previewMap.removeLayer(targetLayer);
        } else {
            previewMap.addLayer(targetLayer);
        }
        syncPreviewFilterButtons();
    });

    $(document).on('click', '#btnPreviewFilterAll', function(e) {
        e.preventDefault();
        if (!previewMap) return;
        if (layerGroupDelineasi && !previewMap.hasLayer(layerGroupDelineasi)) previewMap.addLayer(layerGroupDelineasi);
        if (layerGroupJalan && !previewMap.hasLayer(layerGroupJalan)) previewMap.addLayer(layerGroupJalan);
        if (layerGroupDrainase && !previewMap.hasLayer(layerGroupDrainase)) previewMap.addLayer(layerGroupDrainase);
        syncPreviewFilterButtons();
    });

    var currentPreviewData = null;

    $(document).on('click', '#btnEditMapFromPreview', function(e) {
        e.preventDefault();
        if (!currentPreviewData) return;
        var dataToEdit = Object.assign({}, currentPreviewData);

        $('#modalPreviewMap').one('hidden.bs.modal', function() {
            if (dataToEdit.type === 'Desa') {
                openEditMapDesa(dataToEdit);
            } else {
                openEditMapKec(dataToEdit);
            }
        });
        $('#modalPreviewMap').modal('hide');
    });

    var previewDesaLayers = {};
    var allDesaDelineasiData = [
        <?php if (!empty($desa_list)): foreach ($desa_list as $d): if (!empty($d->polygon_coordinates)): ?>
        {
            id_desa: <?= (int)$d->id_desa ?>,
            kecamatan_id: <?= (int)$d->id_kec ?>,
            nama_desa: <?= json_encode($d->nama_desa) ?>,
            koordinat_polygon: <?= json_encode($d->polygon_coordinates) ?>
        },
        <?php endif; endforeach; endif; ?>
    ];

    $(document).on('change', '.chk-desa-delineasi', function() {
        var dId = $(this).data('desa-id');
        var layer = previewDesaLayers[dId];
        if (layer && previewMap) {
            if ($(this).is(':checked')) {
                layer.addTo(previewMap);
            } else {
                previewMap.removeLayer(layer);
            }
        }
        var total = $('.chk-desa-delineasi').length;
        var checked = $('.chk-desa-delineasi:checked').length;
        $('#chkAllDesaDelineasi').prop('checked', total > 0 && total === checked);
    });

    $(document).on('change', '#chkAllDesaDelineasi', function() {
        var isChecked = $(this).is(':checked');
        $('.chk-desa-delineasi').prop('checked', isChecked).each(function() {
            var dId = $(this).data('desa-id');
            var layer = previewDesaLayers[dId];
            if (layer && previewMap) {
                if (isChecked) layer.addTo(previewMap);
                else previewMap.removeLayer(layer);
            }
        });
    });

    $(document).on('click', '.btn-preview-poly', function(e) {
        e.preventDefault();
        e.stopPropagation();

        var nama = $(this).data('nama');
        var namaDesa = $(this).data('nama-desa') || '';
        var namaKec = $(this).data('nama-kecamatan') || '';
        var type = $(this).data('type');
        var polyRaw = $(this).data('poly');
        var desaId = $(this).data('desa-id');
        var totalSarana = parseInt($(this).data('total-sarana') || 0);
        var totalJalan = parseInt($(this).data('total-jalan') || 0);
        var totalDrainase = parseInt($(this).data('total-drainase') || 0);
        var hasPoly = $(this).data('has-poly') == '1' || (polyRaw && String(polyRaw).length > 10);

        currentPreviewData = {
            type: type,
            hasPoly: hasPoly,
            id: $(this).data('id'),
            idDesa: $(this).data('id-desa') || desaId,
            idKec: $(this).data('id-kec'),
            nama: nama,
            namaDesa: namaDesa,
            namaKec: namaKec,
            desaId: desaId,
            poly: polyRaw,
            luas: $(this).data('luas') || '',
            deskripsi: $(this).data('deskripsi') || '',
            totalSarana: totalSarana,
            totalJalan: totalJalan,
            totalDrainase: totalDrainase
        };

        // Header Title, Badges, & Actions
        if (type === 'Desa') {
            $('#modalMapTitle').html('<i class="la la-map-marked mr-1 text-warning"></i> <span class="font-weight-bold text-dark">Peta Desa: ' + (namaDesa || nama) + ' Kecamatan ' + namaKec + '</span>');

    

            var actionHtml = '';
            if (hasPoly && <?= cekAkses(44, 'is_update') ? 'true' : 'false' ?>) {
                actionHtml += '<button type="button" class="btn btn-warning btn-sm btn-round text-white font-weight-bold mr-1 shadow-sm" id="btnEditMapFromPreview"><i class="la la-edit mr-1"></i> Edit Peta</button>';
            }
            actionHtml += '<a href="<?= base_url('psu/desa/') ?>' + desaId + '" class="btn btn-outline-primary btn-sm btn-round mr-1" target="_blank"><i class="la la-list"></i> Buka Inventarisasi Desa</a>';
            actionHtml += '<a href="<?= base_url('psu/peta?id_desa=') ?>' + desaId + '" class="btn btn-primary btn-sm btn-round" target="_blank"><i class="la la-globe"></i> Buka di WebGIS Terpadu</a>';
            $('#previewMapFooterAction').html(actionHtml);

            // Floating Filter Bar Setup
            $('#lblFilterBatasText').text('Batas Desa');
            $('#lblFilterJalanCount').text(totalJalan);
            $('#lblFilterDrainaseCount').text(totalDrainase);
            $('#btnPreviewFilterJalan').show();
            $('#btnPreviewFilterDrainase').show();
            $('#previewMapFilterBar').show();
        } else {
            $('#modalMapTitle').html('<i class="la la-map-marked mr-1 text-warning"></i> <span class="font-weight-bold text-dark"> Batas Delineasi Kecamatan ' + nama + '</span>');
            $('#modalMapBadges').html('');
            
            var actionHtml = '';
            if (hasPoly && <?= cekAkses(44, 'is_update') ? 'true' : 'false' ?>) {
                actionHtml += '<button type="button" class="btn btn-warning btn-sm btn-round text-white font-weight-bold shadow-sm" id="btnEditMapFromPreview"><i class="la la-edit mr-1"></i> Edit Peta</button>';
            }
            $('#previewMapFooterAction').html(actionHtml);

            // Floating Filter Bar Setup for Kecamatan
            $('#lblFilterBatasText').text('Batas Kecamatan');
            $('#btnPreviewFilterJalan').hide();
            $('#btnPreviewFilterDrainase').hide();
            $('#previewMapFilterBar').show();
        }

        $('#previewMapInfoBar').hide().html('');
        $('#previewMapLoader').hide();

        $('#modalPreviewMap').modal('show');

        setTimeout(function() {
            initPreviewMap();
            previewMap.invalidateSize();

            if (layerGroupDelineasi && !previewMap.hasLayer(layerGroupDelineasi)) previewMap.addLayer(layerGroupDelineasi);
            if (layerGroupJalan && !previewMap.hasLayer(layerGroupJalan)) previewMap.addLayer(layerGroupJalan);
            if (layerGroupDrainase && !previewMap.hasLayer(layerGroupDrainase)) previewMap.addLayer(layerGroupDrainase);

            layerGroupDelineasi.clearLayers();
            layerGroupJalan.clearLayers();
            layerGroupDrainase.clearLayers();
            $.each(previewDesaLayers, function(_, lyr) {
                if (previewMap && previewMap.hasLayer(lyr)) previewMap.removeLayer(lyr);
            });
            previewDesaLayers = {};
            $('#previewDesaDelineasiPanel').hide();
            $('#listDesaDelineasiCheckboxes').empty();
            syncPreviewFilterButtons();

            var bounds = L.latLngBounds([]);
            var hasValidPoly = false;

            // 1. Render Polygon Delineasi (jika ada)
            if (polyRaw) {
                try {
                    var coords = typeof polyRaw === 'string' ? JSON.parse(polyRaw) : polyRaw;
                    if (Array.isArray(coords) && coords.length >= 3) {
                        var latLngs = [];
                        for (var i = 0; i < coords.length; i++) {
                            latLngs.push([coords[i][1], coords[i][0]]);
                        }
                        var color = (type === 'Kecamatan') ? '#2563eb' : '#059669';
                        var polyLayer = L.polygon(latLngs, {
                            color: color,
                            weight: 2.5,
                            fillColor: color,
                            fillOpacity: 0.18
                        }).addTo(layerGroupDelineasi);

                        polyLayer.bindPopup('<strong>' + nama + '</strong><br><span class="badge badge-success mt-1">Batas Delineasi ' + type + '</span>');
                        bounds.extend(polyLayer.getBounds());
                        hasValidPoly = true;
                    }
                } catch (err) {
                    console.error("Gagal parse koordinat polygon:", err);
                }
            }

            // 1b. Jika tipe Kecamatan, tampilkan juga delineasi Desa yang sudah ada beserta list checkbox
            if (type === 'Kecamatan' && currentPreviewData && currentPreviewData.idKec) {
                var kecIdTarget = parseInt(currentPreviewData.idKec, 10);
                var matchingDesas = allDesaDelineasiData.filter(function(item) {
                    return parseInt(item.kecamatan_id, 10) === kecIdTarget;
                });
                if (matchingDesas.length > 0) {
                    $('#countDesaDelineasi').text(matchingDesas.length);
                    $('#chkAllDesaDelineasi').prop('checked', true);
                    var listHtml = '';
                    matchingDesas.forEach(function(dItem) {
                        try {
                            var dCoords = typeof dItem.koordinat_polygon === 'string' ? JSON.parse(dItem.koordinat_polygon) : dItem.koordinat_polygon;
                            if (Array.isArray(dCoords) && dCoords.length >= 3) {
                                var dLatLngs = dCoords.map(function(pt) { return [pt[1], pt[0]]; });
                                var dLayer = L.polygon(dLatLngs, {
                                    color: '#059669',
                                    weight: 2,
                                    dashArray: '4, 4',
                                    fillColor: '#10b981',
                                    fillOpacity: 0.16
                                }).addTo(previewMap);
                                dLayer.bindPopup('<strong>Desa ' + dItem.nama_desa + '</strong><br><span class="badge badge-success mt-1">Delineasi Desa</span>');
                                previewDesaLayers[dItem.id_desa] = dLayer;
                                bounds.extend(dLayer.getBounds());
                                hasValidPoly = true;

                                listHtml += '<div class="custom-control custom-checkbox mb-1">' +
                                    '<input type="checkbox" class="custom-control-input chk-desa-delineasi" id="chkDesaDel_' + dItem.id_desa + '" data-desa-id="' + dItem.id_desa + '" checked>' +
                                    '<label class="custom-control-label small text-dark" for="chkDesaDel_' + dItem.id_desa + '" style="cursor: pointer;">' + dItem.nama_desa + '</label>' +
                                '</div>';
                            }
                        } catch (e) {}
                    });
                    if (listHtml) {
                        $('#listDesaDelineasiCheckboxes').html(listHtml);
                        $('#previewDesaDelineasiPanel').show();
                    }
                }
            }

            // 2. Jika tipe Desa, render semua sarana PSU desa tersebut (Jalan & Drainase)
            if (type === 'Desa' && desaId) {
                $('#previewMapLoader').show();
                $.getJSON('<?= base_url("psu/getMapData") ?>', { id_desa: desaId }, function(resp) {
                    $('#previewMapLoader').hide();

                    var jalanCount = 0;
                    var drainaseCount = 0;
                    var totalLengthJalan = 0;
                    var totalLengthDrainase = 0;

                    if (resp && resp.success && resp.data && resp.data.sarana && resp.data.sarana.features && resp.data.sarana.features.length > 0) {
                        L.geoJSON(resp.data.sarana, {
                            style: function(feature) {
                                var p = feature.properties || {};
                                var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(p) : (p.jenis_jalan || p.jenis_saluran || p.tipe_saluran || '');
                                return (typeof getPsuLineStyle === 'function') ? getPsuLineStyle(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : { color: '#047857', weight: 4, opacity: 0.9 };
                            },
                            onEachFeature: function(feature, layer) {
                                var p = feature.properties || {};
                                var isJalan = (String(p.jenis_sarana || '').toUpperCase() === 'JALAN');
                                var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(p) : (p.jenis_jalan || p.jenis_saluran || p.tipe_saluran || '');
                                var lineStyle = (typeof getPsuLineStyle === 'function') ? getPsuLineStyle(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : { color: (isJalan ? '#1d4ed8' : '#047857'), weight: 4, opacity: 0.9 };
                                var badgeStyle = (typeof getPsuBadgeStyle === 'function') ? getPsuBadgeStyle(p.kondisi_eksisting, p.kondisi) : { bg: '#DCFCE7', text: '#16A34A', label: (p.kondisi || 'Baik') };
                                var colorDesc = (typeof getPsuColorDescription === 'function') ? getPsuColorDescription(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : (subJenis || p.jenis_sarana);
                                var icon = isJalan ? 'la-road' : 'la-tint';

                                if (layer.setStyle) {
                                    layer.setStyle(lineStyle);
                                }

                                var pjg = parseFloat(p.panjang_meter) || 0;
                                if (isJalan) {
                                    jalanCount++;
                                    totalLengthJalan += pjg;
                                    layerGroupJalan.addLayer(layer);
                                } else {
                                    drainaseCount++;
                                    totalLengthDrainase += pjg;
                                    layerGroupDrainase.addLayer(layer);
                                }

                                // Tooltip saat mouse hover
                                var tooltipHtml = '<strong>' + (p.nama_sarana || 'Sarana') + '</strong><br>' +
                                                  '<span class="badge ' + (isJalan ? 'badge-warning' : 'badge-info') + ' text-white mr-1">' + p.jenis_sarana + '</span>' +
                                                  '<small>' + colorDesc + '</small>';
                                layer.bindTooltip(tooltipHtml, { sticky: true });

                                // Popup saat klik garis
                                var popup = '<div style="min-width:240px; max-width:280px;">' +
                                    '<div class="d-flex justify-content-between align-items-center mb-1">' +
                                        '<span class="badge ' + (isJalan ? 'badge-warning' : 'badge-info') + ' text-white px-2 py-1"><i class="la ' + icon + '"></i> ' + p.jenis_sarana + '</span>' +
                                        '<span class="badge border" style="background:' + badgeStyle.bg + '; color:' + badgeStyle.text + '; font-weight:600;">' + badgeStyle.label + '</span>' +
                                    '</div>' +
                                    '<h6 class="font-weight-bold text-dark mb-1">' + p.nama_sarana + '</h6>' +
                                    '<small class="text-muted d-block mb-1">Desa ' + (p.nama_desa || namaDesa) + ', Kec. ' + (p.nama_kecamatan || namaKec) + '</small>' +
                                    '<hr class="my-1">' +
                                    '<div class="small">' +
                                        '<div><strong>Panjang:</strong> ' + pjg.toFixed(1) + ' m' + (p.lebar_meter > 0 ? ' | <strong>Lebar:</strong> ' + parseFloat(p.lebar_meter).toFixed(1) + ' m' : '') + '</div>' +
                                        '<div><strong>Eksisting:</strong> ' + (p.kondisi_eksisting || '-') + '</div>' +
                                        (subJenis && subJenis !== p.kondisi_eksisting ? '<div><strong>Jenis/Tipe:</strong> ' + subJenis + '</div>' : '') +
                                        '<div class="mt-1 d-flex align-items-center"><span style="display:inline-block; width:13px; height:13px; border-radius:3px; background:' + lineStyle.color + '; margin-right:6px; border:1px solid #ccc; flex-shrink:0;"></span><span class="text-muted" style="font-size:11px;">' + colorDesc + '</span></div>' +
                                        (p.sumber_dana ? '<div class="mt-1"><strong>Dana:</strong> ' + p.sumber_dana + (p.tahun_bangun ? ' (' + p.tahun_bangun + ')' : '') + '</div>' : '') +
                                    '</div>';

                                if (p.fotos && p.fotos.length > 0) {
                                    var safeNama = (p.nama_sarana || '').replace(/'/g, "\\'");
                                    popup += '<img src="' + p.fotos[0] + '" class="preview-popup-img" onclick="showPreviewMapPhoto(\'' + p.fotos[0] + '\', \'' + safeNama + '\')" title="Klik untuk memperbesar foto">';
                                    if (p.fotos.length > 1) {
                                        popup += '<small class="text-primary d-block text-right mt-1" style="cursor:pointer;" onclick="showPreviewMapPhoto(\'' + p.fotos[0] + '\', \'' + safeNama + '\')">+' + (p.fotos.length - 1) + ' foto lainnya</small>';
                                    }
                                }

                                popup += '</div>';
                                layer.bindPopup(popup);

                                if (layer.getBounds) {
                                    bounds.extend(layer.getBounds());
                                }
                            }
                        });
                    }

                    // Update Floating Filter counts
                    $('#lblFilterJalanCount').text(jalanCount);
                    $('#lblFilterDrainaseCount').text(drainaseCount);
                    syncPreviewFilterButtons();

                    // Status Bar di bawah peta
                    var infoHtml = '<div class="d-flex align-items-center flex-wrap" style="gap: 10px;">';
                    infoHtml += '<span><i class="la la-map text-success mr-1"></i> Delineasi: <strong>' + (hasValidPoly ? 'Terpetakan' : 'Belum Ada Polygon') + '</strong></span>';
                    infoHtml += '<span class="text-muted">|</span>';
                    infoHtml += '<span><i class="la la-road text-warning mr-1"></i> Jalan: <strong>' + jalanCount + ' ruas</strong> (' + totalLengthJalan.toFixed(0) + ' m)</span>';
                    infoHtml += '<span class="text-muted">|</span>';
                    infoHtml += '<span><i class="la la-tint text-info mr-1"></i> Drainase: <strong>' + drainaseCount + ' ruas</strong> (' + totalLengthDrainase.toFixed(0) + ' m)</span>';
                    infoHtml += '</div>';

                    $('#previewMapInfoBar').html(infoHtml).show();

                    // Auto-fit bounds mencakup delineasi + sarana
                    if (bounds.isValid()) {
                        previewMap.fitBounds(bounds, { padding: [35, 35] });
                    } else {
                        previewMap.setView([0.3400, 101.0200], 11);
                    }
                }).fail(function() {
                    $('#previewMapLoader').hide();
                    syncPreviewFilterButtons();
                    if (bounds.isValid()) {
                        previewMap.fitBounds(bounds, { padding: [35, 35] });
                    }
                });
            } else {
                // Untuk Kecamatan
                if (bounds.isValid()) {
                    previewMap.fitBounds(bounds, { padding: [35, 35] });
                } else {
                    previewMap.setView([0.3400, 101.0200], 11);
                }
            }
        }, 300);
    });

    $('#modalPreviewMap').on('shown.bs.modal', function () {
        if (previewMap) {
            previewMap.invalidateSize();
        }
    });

    window.showPreviewMapPhoto = function(url, title) {
        $('#previewPhotoTitle').text(title || 'Dokumentasi Sarana PSU');
        $('#previewPhotoImg').attr('src', url);
        $('#modalPreviewPhoto').modal('show');
    };

    // =========================================================================
    // MODAL EXPORT WILAYAH LOGIC
    // =========================================================================

    // Buka Modal Export dari Berbagai Tombol
    $(document).on('click', '.btn-open-export-modal', function(e) {
        e.preventDefault();
        var targetType = $(this).data('target-type');
        
        // Jika tidak ditentukan (misal tombol header), deteksi dari tab aktif
        if (!targetType) {
            targetType = $('#pills-desa-tab').hasClass('active') ? 'desa' : 'kecamatan';
        }

        if (targetType === 'desa') {
            $('#export_tipe_desa').prop('checked', true).trigger('change');
            
            // Sync filter kecamatan jika sedang ada filter aktif di tabel desa
            var curKecFilterName = $('#filterSelectKecamatan').val();
            if (curKecFilterName) {
                var curIdKec = $('#filterSelectKecamatan option:selected').data('id');
                if (curIdKec) {
                    $('#export_filter_kec').val(curIdKec);
                }
            } else {
                $('#export_filter_kec').val('');
            }
        } else {
            $('#export_tipe_kecamatan').prop('checked', true).trigger('change');
        }

        $('#modalExportWilayah').modal('show');
    });

    // Toggle Tipe Wilayah di Modal Export (Kecamatan vs Desa)
    $('input[name="tipe_wilayah"]').on('change', function() {
        var val = $('input[name="tipe_wilayah"]:checked').val();
        if (val === 'kecamatan') {
            $('#exportColsKecamatan').removeClass('d-none');
            $('#exportColsDesa').addClass('d-none');
            $('.chk-col-kec').prop('disabled', false);
            $('.chk-col-desa').prop('disabled', true);
            $('#exportWrapperFilterKec').addClass('d-none');
            $('#modalExportTitle').html('<i class="la la-download mr-1"></i> Export Data Wilayah Kecamatan');
        } else {
            $('#exportColsKecamatan').addClass('d-none');
            $('#exportColsDesa').removeClass('d-none');
            $('.chk-col-kec').prop('disabled', true);
            $('.chk-col-desa').prop('disabled', false);
            $('#exportWrapperFilterKec').removeClass('d-none');
            $('#modalExportTitle').html('<i class="la la-download mr-1"></i> Export Data Wilayah Desa / Kelurahan');
        }
    });

    // Tombol Pilih Semua Kolom
    $('#btnExportSelectAll').on('click', function() {
        var val = $('input[name="tipe_wilayah"]:checked').val();
        if (val === 'kecamatan') {
            $('.chk-col-kec').prop('checked', true);
        } else {
            $('.chk-col-desa').prop('checked', true);
        }
    });

    // Tombol Hapus Semua Centang Kolom
    $('#btnExportDeselectAll').on('click', function() {
        var val = $('input[name="tipe_wilayah"]:checked').val();
        if (val === 'kecamatan') {
            $('.chk-col-kec').prop('checked', false);
        } else {
            $('.chk-col-desa').prop('checked', false);
        }
    });

    // Validasi Submit Form Export: Minimal 1 Kolom Terpilih
    $('#formExportWilayah').on('submit', function(e) {
        var val = $('input[name="tipe_wilayah"]:checked').val();
        var checkedCount = 0;
        if (val === 'kecamatan') {
            checkedCount = $('.chk-col-kec:checked').length;
        } else {
            checkedCount = $('.chk-col-desa:checked').length;
        }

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

        // Tampilkan indikator proses dan tutup modal setelah delay singkat
        var $btn = $('#btnProsesExport');
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="la la-spinner la-spin mr-1"></i> Memproses...');
        setTimeout(function() {
            $btn.prop('disabled', false).html(origHtml);
            $('#modalExportWilayah').modal('hide');
        }, 1500);

        return true;
    });
});
</script>
