<?php $this->load->view('_partials/map_assets'); ?>
<script src="<?= base_url('assets/js/perkim-commercial-boundary.js') ?>"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>
  /* ==========================================================
     DETAIL RUMAH KOMERSIL - versi card (2026-12-08)
     Tabel diganti card; semua id, name, variabel PHP, dan
     JavaScript di bawah tidak diubah. Tema tetap oranye PSU.
     ========================================================== */
  .komersil-detail-page {
    min-height: calc(100vh - var(--header-height));
    padding: 28px !important;
    background: #f3f4f6 !important;
    color: #1f2937;
    font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
  }
  .komersil-detail-page .page-wrap { max-width: 1280px; margin: 0 auto; }
  .kcard {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .05), 0 12px 32px rgba(15, 23, 42, .04);
    margin-bottom: 20px;
    overflow: hidden;
  }
  .kcard.kd-headcard { border-top: 4px solid #ea580c; }
  .komersil-detail-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 22px 26px;
  }
  .kdh-eyebrow {
    display: block;
    margin-bottom: 4px;
    color: #c2410c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
  }
  .komersil-detail-heading h5 { margin: 0 0 4px; color: #111827; font-size: 21px; font-weight: 800; }
  .komersil-detail-heading h5 .la { color: #ea580c; }
  .komersil-detail-heading p { margin: 0; color: #64748b; font-size: 13px; }
  .kcard-head {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 24px;
    background: #fff7ed;
    border-bottom: 1px solid #ffedd5;
  }
  .kcard-icon {
    flex: none;
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: #ffedd5;
    color: #c2410c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
  }
  .kcard-head h6 { margin: 0; color: #111827; font-size: 15px; font-weight: 800; }
  .kcard-head p { margin: 3px 0 0; color: #64748b; font-size: 12.5px; }
  .kcard-body { padding: 20px 24px 24px; }
  .krow3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; align-items: stretch; margin-bottom: 20px; }
  .krow3 .kcard { margin-bottom: 0; }
  .krow3 .kcard { display: flex; flex-direction: column; }
  .krow3 .kcard-body { flex: 1; display: flex; flex-direction: column; }
  .krow3 .kcard-body > .kgrid { flex: 1; }
  .krow3 .kgrid-4 { grid-auto-rows: 1fr; }
  .krow3 .kphoto { display: flex; flex-direction: column; }
  .krow3 .kphoto img { flex: 1; height: auto; min-height: 170px; }
  .krow3 .kgrid { grid-template-columns: minmax(0, 1fr); }
  .krow3 .kgrid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .krow3 .kgrid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .krow3 .kspan-2 { grid-column: span 1; }
  .komersil-detail-page .krow3 #map { flex: 1; height: auto !important; min-height: 460px; }

  .kgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
  .kgrid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .kgrid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
  .kgrid-align-end > .kfield { display: flex; flex-direction: column; justify-content: space-between; }
  .kspan-2 { grid-column: span 2; }
  .kfield label {
    display: block;
    margin-bottom: 6px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
  }
  .kfield .woy,
  .kfield .form-control {
    width: 100%;
    min-height: 40px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    color: #1f2937;
    background: #fff;
    font-size: 13px;
    transition: border-color .15s, box-shadow .15s;
  }
  .kfield .woy { padding: 9px 12px; }
  .kfield .woy:focus,
  .kfield .form-control:focus { border-color: #ea580c; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }
  .komersil-detail-page input:disabled,
  .komersil-detail-page select:disabled { color: #475569; background: #f8fafc !important; }
  .kfield-row { display: flex; gap: 10px; align-items: flex-end; }
  .kfield-row .grow { flex: 1; min-width: 0; }
  .ksuffix { padding-bottom: 11px; color: #64748b; font-size: 13px; white-space: nowrap; }
  .ksub { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; }
  .ksub > h6 { margin: 0 0 14px; color: #9a3412; font-size: 12px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
  .ksub .kgrid { gap: 12px; }
  .ff-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; align-items: start; }
  .ff-col { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; }
  .ff-head, .ff-row { display: grid; grid-template-columns: minmax(0, 1fr) 84px 104px; gap: 10px; align-items: center; }
  .ff-head { padding: 0 0 10px; color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; margin-bottom: 4px; }
  .ff-head span:nth-child(2), .ff-head span:nth-child(3) { text-align: center; }
  .ff-row { padding: 7px 0; border-bottom: 1px solid #f1f5f9; }
  .ff-row > span { color: #334155; font-size: 13px; font-weight: 600; }
  .ff-row .woy, .ff-total .woy { width: 100%; min-height: 36px; border: 1px solid #d1d5db; border-radius: 8px; color: #1f2937; background: #fff; font-size: 13px; padding: 7px 10px; text-align: right; transition: border-color .15s, box-shadow .15s; }
  .ff-row .woy:focus, .ff-total .woy:focus { border-color: #ea580c; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }
  .ff-row input[type="text"] { text-align: left; }
  .ff-group { margin-top: 14px; }
  .ff-group > h6 { margin: 0 0 6px; color: #9a3412; font-size: 12px; font-weight: 800; }
  .ff-total { display: grid; grid-template-columns: minmax(0, 1fr) 104px; gap: 10px; align-items: center; margin-top: 14px; padding-top: 12px; border-top: 2px solid #e2e8f0; }
  .ff-total > span { color: #7c2d12; font-size: 13px; font-weight: 800; }
  .ff-total .woy { font-weight: 800; color: #7c2d12; background: #fff !important; }

  .kduo { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .kgroup { display: flex; flex-direction: column; gap: 6px; }
  .kgroup > span { color: #334155; font-size: 12.5px; font-weight: 700; }
  .komersil-detail-page #map { width: 100% !important; height: 620px !important; border: 1px solid #d1d5db; border-radius: 12px; box-shadow: none; }
  #toolbarDelineasiDetail { margin-bottom: 10px; }
  #toolbarDelineasiDetail .btn { border-radius: 6px; font-size: 12px; font-weight: 700; }
  #toolbarDelineasiDetail .btn-outline-success { color: #047857; border-color: #a7f3d0; background: #ecfdf5; }
  #toolbarDelineasiDetail .btn-outline-danger { color: #b91c1c; border-color: #fecaca; background: #fef2f2; }
  #lblStatusDelineasiEdit { font-size: 12px; }
  .kphoto { margin: 0; }
  .kphoto label { display: block; cursor: pointer; }
  .kphoto img { width: 100%; height: 170px; border: 1px solid #e5e7eb; border-radius: 10px; object-fit: cover; box-shadow: none; }
  .kphoto figcaption { margin-top: 8px; color: #374151; font-size: 12.5px; font-weight: 700; }
  .komersil-detail-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 4px; }
  .komersil-detail-actions .button-cetak,
  .komersil-detail-actions .button-edit { min-width: 110px; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; box-shadow: none; transition: background .15s, transform .15s; }
  .komersil-detail-actions .button-cetak { color: #374151; background: #fff; border: 1px solid #d1d5db; }
  .komersil-detail-actions .button-cetak:hover { background: #f9fafb; }
  .komersil-detail-actions .button-edit { color: #fff; background: #ea580c; border: 0; }
  .komersil-detail-actions .button-edit:hover { background: #c2410c; }
  .komersil-detail-actions button:hover { transform: translateY(-1px); }
  .komersil-detail-actions button:disabled { opacity: .65; transform: none; }
  @media (max-width: 1100px) {
    .krow3 { grid-template-columns: minmax(0, 1fr); }
    .komersil-detail-page .krow3 #map { flex: none; height: 420px !important; min-height: 0; }
  }
  @media (max-width: 900px) {
    .kgrid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .kgrid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 768px) {
    .komersil-detail-page { padding: 16px 10px !important; }
    .komersil-detail-heading { align-items: flex-start; flex-direction: column; padding: 20px; }
    .kgrid, .kgrid-3, .kgrid-4 { grid-template-columns: minmax(0, 1fr); }
    .krow3 .kgrid, .krow3 .kgrid-3, .krow3 .kgrid-4 { grid-template-columns: minmax(0, 1fr); }
    .ff-grid { grid-template-columns: minmax(0, 1fr); }
    .kspan-2 { grid-column: span 1; }
    .komersil-detail-page #map { height: 420px !important; }
    .komersil-detail-actions { justify-content: stretch; }
    .komersil-detail-actions button { flex: 1; }
  }
</style>

<div class="main-panel">
  <div class="content komersil-detail-page">
    <div class="page-wrap">

      <div class="kcard kd-headcard">
        <div class="komersil-detail-heading">
          <div>
            <span class="kdh-eyebrow">Inventarisasi PSU &middot; Kabupaten Kampar</span>
            <h5 class="mb-1 font-weight-bold">
              <i class="la la-building mr-2"></i>Detail Rumah Komersil
            </h5>
            <p class="text-muted mb-0">Data rumah komersil kab. kampar</p>
          </div>
        </div>
      </div>

      <form id="formkomersil" enctype="multipart/form-data">
        <input type="hidden" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori">
        <input type="hidden" id="idData" value="<?=$rumah[0]->id ?>" name="idData">

        <div class="row mb-3">
          <div class="col-lg-5 d-flex">
        <!-- INFORMASI PERUMAHAN -->
        <section class="kcard w-100">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-building"></i></div>
            <div>
              <h6>Informasi Perumahan</h6>
              <p>Identitas perumahan, developer, dan lokasi</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="kgrid">
              <div class="kfield kspan-2">
                <label for="dusun">Kode / Dusun</label>
                <input type="text" class="woy" value="<?=$rumah[0]->dusun ?>" name="dusun" id="dusun" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="idNamaPerumahan">Nama Perumahan</label>
                <input type="text" class="woy" value="<?=$rumah[0]->nama_perumahan ?>" name="idNamaPerumahan" id="idNamaPerumahan" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="idDeveloper">Nama Developer</label>
                <input type="text" class="woy" value="<?=$rumah[0]->nama_develover ?>" name="idDeveloper" id="idDeveloper" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="idAlamat">Alamat</label>
                <input type="text" class="woy" value="<?=$rumah[0]->alamat ?>" name="idAlamat" id="idAlamat" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="idKec">Kecamatan</label>
                <select class="akses form-control form-control-sm woy" id="idKec" name="idKec" disabled>
                  <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option>
                </select>
              </div>
              <div class="kfield kspan-2">
                <label for="idDesa">Desa</label>
                <select class="akses form-control form-control-sm woy" id="idDesa" name="idDesa" disabled>
                  <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option>
                </select>
              </div>
              <div class="kfield kspan-2">
                <label for="idJumlahJiwa">Jumlah Jiwa (KK)</label>
                <input type="number" class="woy" value="<?=$rumah[0]->jumlah_jiwa ?>" name="idJumlahJiwa" id="idJumlahJiwa" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="lat">Latitude</label>
                <input type="text" class="woy" value="<?=$rumah[0]->lat ?>" name="lat" id="lat" disabled>
              </div>
              <div class="kfield kspan-2">
                <label for="lng">Longitude</label>
                <input type="text" class="woy" value="<?=$rumah[0]->longi ?>" name="lng" id="lng" disabled>
              </div>
              <?php $isSudahSerahTerima = (strtolower(trim((string)($rumah[0]->status_serah_terima ?? ''))) === 'sudah'); ?>
              <div class="kfield">
                <label for="idSerahTerima">Serah Terima</label>
                <select class="woy" name="idSerahTerima" id="idSerahTerima" disabled>
                  <option value="Belum" <?= !$isSudahSerahTerima ? 'selected' : '' ?>>Belum</option>
                  <option value="Sudah" <?= $isSudahSerahTerima ? 'selected' : '' ?>>Sudah</option>
                </select>
              </div>
              <div class="kfield" id="wrapTglSerahTerima" style="<?= $isSudahSerahTerima ? '' : 'display: none;' ?>">
                <label for="idTglSerahTerima">Tanggal Serah Terima</label>
                <input type="date" class="woy" value="<?= htmlspecialchars((string)($rumah[0]->tgl_serah_terima ?? ''), ENT_QUOTES, 'UTF-8') ?>" name="idTglSerahTerima" id="idTglSerahTerima" disabled>
              </div>
              <div class="kfield kspan-2" id="wrapNoSerahTerima" style="<?= $isSudahSerahTerima ? '' : 'display: none;' ?>">
                <label for="idNoSerahTerima">No. Serah Terima</label>
                <input type="text" class="woy" value="<?= htmlspecialchars((string)($rumah[0]->no_serah_terima ?? ''), ENT_QUOTES, 'UTF-8') ?>" name="idNoSerahTerima" id="idNoSerahTerima" placeholder="Masukkan nomor serah terima..." disabled>
              </div>
            </div>
          </div>
        </section>
          </div>

          <div class="col-lg-7 d-flex">
        <!-- LOKASI & DELINEASI -->
        <section class="kcard w-100">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-map-marked-alt"></i></div>
            <div>
              <h6>Lokasi &amp; Delineasi</h6>
              <p>Peta satelit dan batas poligon perumahan</p>
            </div>
          </div>
          <div class="kcard-body">
            <div id="toolbarDelineasiDetail" class="d-flex align-items-center justify-content-between mb-2 flex-wrap" style="gap: 6px; display: none !important;">
              <div class="d-flex align-items-center" style="gap: 6px;">
                <?php if (cekAkses(15, 'is_update')): ?><button type="button" class="btn btn-sm btn-outline-success" id="btnToggleDelineasiEdit">
                  <i class="la la-draw-polygon mr-1"></i> Gambar / Edit Delineasi
                </button><?php endif; ?>
                <?php if (cekAkses(15, 'is_update')): ?><button type="button" class="btn btn-sm btn-outline-danger" id="btnResetDelineasiEdit">
                  <i class="la la-trash"></i> Reset Delineasi
                </button><?php endif; ?>
              </div>
              <small class="text-muted" id="lblStatusDelineasiEdit">Geser titik polygon atau klik tombol untuk menggambar ulang</small>
            </div>
            <input type="hidden" name="koordinat_polygon" id="koordinat_polygon_komersil" value="<?= htmlspecialchars($rumah[0]->delineasi ?? '') ?>">
            <div id="map" style="width:100%;height:620px;"></div>
          </div>
        </section>
          </div>
        </div>

        <!-- FOTO KONDISI EKSISTING -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-camera"></i></div>
            <div>
              <h6>Foto Kondisi Eksisting</h6>
              <p>8 foto dokumentasi perumahan &mdash; klik foto untuk mengganti saat mode edit</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="kgrid kgrid-4">
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto1;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto1)) {
                    $imgSrc = base_url($fotoPath);
                  } else {
                    $imgSrc = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto1"><img class="w-100" id="outputgambar" width="100" height="300" src="<?=$imgSrc?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 1</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto2;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto2)) {
                    $imgSrc2 = base_url($fotoPath);
                  } else {
                    $imgSrc2 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto2"><img class="w-100" id="outputgambar2" width="100" height="300" src="<?=$imgSrc2?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 2</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto3;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto3)) {
                    $imgSrc3 = base_url($fotoPath);
                  } else {
                    $imgSrc3 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto3"><img class="w-100" id="outputgambar3" width="100" height="300" src="<?=$imgSrc3?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto3" name="foto3" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 3</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto4;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto4)) {
                    $imgSrc4 = base_url($fotoPath);
                  } else {
                    $imgSrc4 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto4"><img class="w-100" id="outputgambar4" width="100" height="300" src="<?=$imgSrc4?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto4" name="foto4" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 4</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto5;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto5)) {
                    $imgSrc5 = base_url($fotoPath);
                  } else {
                    $imgSrc5 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto5"><img class="w-100" id="outputgambar5" width="100" height="300" src="<?=$imgSrc5?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto5" name="foto5" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 5</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto6;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto6)) {
                    $imgSrc6 = base_url($fotoPath);
                  } else {
                    $imgSrc6 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto6"><img class="w-100" id="outputgambar6" width="100" height="300" src="<?=$imgSrc6?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto6" name="foto6" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 6</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto7;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto7)) {
                    $imgSrc7 = base_url($fotoPath);
                  } else {
                    $imgSrc7 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto7"><img class="w-100" id="outputgambar7" width="100" height="300" src="<?=$imgSrc7?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto7" name="foto7" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 7</figcaption>
              </figure>
              <figure class="kphoto">
                <?php
                  $fotoPath = 'apigis/images/' . $rumah[0]->foto8;
                  $fullPath = FCPATH . $fotoPath;
                  if (file_exists($fullPath) && !empty($rumah[0]->foto8)) {
                    $imgSrc8 = base_url($fotoPath);
                  } else {
                    $imgSrc8 = base_url('assets/img/rumah/noimage.jpeg');
                  }
                ?>
                <label for="foto8"><img class="w-100" id="outputgambar8" width="100" height="300" src="<?=$imgSrc8?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto8" name="foto8" onchange="encodeImageFileAsURL(this)" disabled>
                <figcaption>Foto 8</figcaption>
              </figure>
            </div>
          </div>
        </section>

        </div>

        <!-- RUMAH -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-home"></i></div>
            <div>
              <h6>Rumah</h6>
              <p>Luas lahan, jumlah kavling, dan rincian tipe rumah</p>
            </div>
          </div>
          <div class="kcard-body">
<div class="kgrid kgrid-4 kgrid-align-end" style="max-width: 720px; margin-right: auto;">
              <div class="kfield">
                <label for="idTahun">Tahun di Bangun</label>
                <div class="input-group input-group-sm position-relative" style="display: flex; flex-wrap: nowrap; align-items: stretch;">
                  <input type="text" class="woy form-control input-yearpicker bg-white" value="<?=$rumah[0]->tahun_dibangaun ?>" name="idTahun" id="idTahun" placeholder="Pilih tahun..." maxlength="4" autocomplete="off" style="flex: 1 1 auto; width: 1%; min-width: 0; cursor: pointer;" disabled>
                  <div class="input-group-append">
                    <span class="input-group-text bg-light text-primary btn-trigger-yearpicker" style="cursor: pointer;" title="Buka Kalender Tahun"><i class="la la-calendar font-weight-bold" style="font-size: 15px;"></i></span>
                  </div>
                </div>
              </div>
              <div class="kfield">
                <label for="idLuasLahan">Luas Lahan (M&sup2;)</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" size="10" class="woy" value="<?=$rumah[0]->luas_lahan ?>" name="idLuasLahan" id="idLuasLahan" disabled></div>
                  <input type="text" size="10" class="woy" value="<?= round((float)$rumah[0]->luas_lahan / 10000, 4) ?> Ha" readonly style="max-width:110px;">
                </div>
              </div>
              <div class="kfield">
                <label for="idJumlahKavling">Jumlah Kavling Keseluruhan</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" class="woy" value="<?=$rumah[0]->jumlah_kavling_keseluruhan ?>" name="idJumlahKavling" id="idJumlahKavling" disabled></div>
                  <span class="ksuffix">Unit</span>
                </div>
              </div>
              <div class="kfield">
                <label for="idJumlahRumah">Luas Rumah Keseluruhan</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" class="woy" value="<?=$rumah[0]->jumlah_rumah_keseluruhan ?>" name="idJumlahRumah" id="idJumlahRumah" disabled></div>
                  <span class="ksuffix">Unit</span>
                </div>
              </div>
            </div>
            <div class="ksub" style="margin-top:16px;">
              <h6>Rincian Topologi (Unit)</h6>
              <div class="kgrid kgrid-3">
                <div class="kfield">
                  <label for="type36">Type 36</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type36 ?>" name="type36" id="type36" size="4" disabled>
                </div>
                <div class="kfield">
                  <label for="type45">Type 45</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type45 ?>" name="type45" id="type45" size="4" disabled>
                </div>
                <div class="kfield">
                  <label for="type54">Type 54</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type54 ?>" name="type54" id="type54" size="4" disabled>
                </div>
                <div class="kfield">
                  <label for="type48">Type 48</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type48 ?>" name="type48" id="type48" size="4" disabled>
                </div>
                <div class="kfield">
                  <label for="type38">Type 38</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type38 ?>" name="type38" id="type38" size="4" disabled>
                </div>
                <div class="kfield">
                  <label for="typelain">Type Lainnya</label>
                  <input type="number" class="woy" value="<?=$rumah[0]->type_lain ?>" name="typelain" id="typelain" size="4" disabled>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- FASOS & FASUM -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-users"></i></div>
            <div>
              <h6>Fasilitas Sosial (FASOS) &amp; Fasilitas Umum (FASUM)</h6>
              <p>Fasilitas ibadah, sekolah, dan fasilitas umum perumahan</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head"><span>Fasos</span><span style="white-space: nowrap;">Jumlah (Unit)</span><span>Luas (m&sup2;)</span></div>
                <div class="ff-group">
                  <h6>1. Fasilitas Ibadah</h6>
                  <div class="ff-row"><span>Masjid</span><input type="number" class="woy" value="<?=$rumah[0]->masjid ?>" name="masjid" id="masjid" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_masjid" id="luas_masjid" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>Mushollah</span><input type="number" class="woy" value="<?=$rumah[0]->mushalla ?>" name="musholla" id="musholla" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_musholla" id="luas_musholla" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>Gereja</span><input type="number" class="woy" value="<?=$rumah[0]->gareja ?>" name="gareja" id="gareja" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_gareja" id="luas_gareja" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                </div>
                <div class="ff-group">
                  <h6>2. Sekolah</h6>
                  <div class="ff-row"><span>Paud</span><input type="number" class="woy" value="<?=$rumah[0]->paud ?>" name="paud" id="paud" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_paud" id="luas_paud" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>TK</span><input type="number" class="woy" value="<?=$rumah[0]->tk ?>" name="tk" id="tk" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_tk" id="luas_tk" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>SD</span><input type="number" class="woy" value="<?=$rumah[0]->sd ?>" name="sd" id="sd" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_sd" id="luas_sd" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>SMU/K</span><input type="number" class="woy" value="<?=$rumah[0]->smu ?>" name="smu" id="smu" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_smu" id="luas_smu" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>TPA</span><input type="number" class="woy" value="<?=$rumah[0]->tpa ?>" name="tpa" id="tpa" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_tpa" id="luas_tpa" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>MDA</span><input type="number" class="woy" value="<?=$rumah[0]->mda ?>" name="mda" id="mda" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_mda" id="luas_mda" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>SMP</span><input type="number" class="woy" value="<?=$rumah[0]->smp ?>" name="smp" id="smp" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_smp" id="luas_smp" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                  <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->sekolah_lain ?>" name="sekolah_lain" id="sekolah_lain" size="3" disabled><input type="number" class="woy luas-fasos" value="" name="luas_sekolah_lain" id="luas_sekolah_lain" step="0.01" min="0" placeholder="m&sup2;" disabled></div>
                </div>
                <div class="ff-total"><span>Total Luas Seluruhnya</span><input type="number" class="woy" id="total_luas_fasos" name="total_luas_fasos" value="0" readonly></div>
              </div>
              <div class="ff-col">
                <div class="ff-head"><span>Fasum</span><span style="white-space: nowrap;">Jumlah (Unit)</span><span>Luas (m&sup2;)</span></div>
                <div class="ff-row"><span>Taman</span><input type="number" class="woy" value="<?=$rumah[0]->taman ?>" name="taman" id="taman" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_taman" id="luas_taman" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="tamanket" id="tamanket" value="<?=$rumah[0]->taman_kondisi ?>"></div>
                <div class="ff-row"><span>Sanggar</span><input type="number" class="woy" value="<?=$rumah[0]->sanggar ?>" name="sanggar" id="sanggar" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_sanggar" id="luas_sanggar" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="sanggarket" id="sanggarket" value="<?=$rumah[0]->sanggar_ket ?>"></div>
                <div class="ff-row"><span>Balai / Gedung Pertemuan</span><input type="number" class="woy" value="<?=$rumah[0]->balai_gedung ?>" name="balai" id="balai" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_balai" id="luas_balai" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="balaiket" id="balaiket" value="<?=$rumah[0]->balai_gedung_ket ?>"></div>
                <div class="ff-row"><span>Lapangan Olahraga</span><input type="number" class="woy" value="<?=$rumah[0]->lap_olah_raga ?>" name="lapangan" id="lapangan" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_lapangan" id="luas_lapangan" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="lapanganket" id="lapanganket" value="<?=$rumah[0]->lap_olah_raga_ket ?>"></div>
                <div class="ff-row"><span>Ruko</span><input type="number" class="woy" value="<?=$rumah[0]->ruko ?>" name="ruko" id="ruko" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_ruko" id="luas_ruko" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="rukoket" id="rukoket" value="<?=$rumah[0]->ruko_ket ?>"></div>
                <div class="ff-row"><span>Toko</span><input type="number" class="woy" value="<?=$rumah[0]->toko ?>" name="toko" id="toko" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_toko" id="luas_toko" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="tokoket" id="tokoket" value="<?=$rumah[0]->toko_ket ?>"></div>
                <div class="ff-row"><span>Pos Kamling</span><input type="number" class="woy" value="<?=$rumah[0]->pos_kamling ?>" name="poskamling" id="poskamling" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_poskamling" id="luas_poskamling" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="poskamlingket" id="poskamlingket" value="<?=$rumah[0]->pos_kamling_ket ?>"></div>
                <div class="ff-row"><span>Posyandu</span><input type="number" class="woy" value="<?=$rumah[0]->posyandu ?>" name="posyandu" id="posyandu" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_posyandu" id="luas_posyandu" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="posyanduket" id="posyanduket" value="<?=$rumah[0]->posyandu_ket ?>"></div>
                <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->fasum_lain ?>" name="fasumlain" id="fasumlain" size="3" disabled><input type="number" class="woy luas-fasum" value="" name="luas_fasumlain" id="luas_fasumlain" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="fasumlainket" id="fasumlainket" value="<?=$rumah[0]->fasum_lain_ket ?>"></div>
                <div class="ff-total"><span>Total Luas Seluruhnya</span><input type="number" class="woy" id="total_luas_fasum" name="total_luas_fasum" value="0" readonly></div>
              </div>
            </div>
          </div>
        </section>

        <!-- INFRASTRUKTUR / PSU -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-tools"></i></div>
            <div>
              <h6>Infrastruktur / Sarana Prasarana (PSU)</h6>
              <p>Air minum, air limbah, jalan, drainase, persampahan, dan penerangan</p>
            </div>
          </div>
          <div class="kcard-body">
            <style>
              .ff-head.ff-4col, .ff-row.ff-4col {
                display: grid !important;
                grid-template-columns: 1fr 85px 85px 115px !important;
                gap: 6px;
                align-items: center;
              }
            </style>
            <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head ff-4col"><span>Jalan Lingkungan</span><span>Panjang (m)</span><span>Luas (m²)</span><span>Kondisi</span></div>
                <div class="ff-row ff-4col"><span>Aspal</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->aspal ?>" name="aspal" id="aspal" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->aspal_luas ?? '' ?>" name="aspal_luas" id="aspal_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->aspal_kondisi ?>" name="aspalkondisi" id="aspalkondisi" placeholder="Kondisi" disabled></div>
                <div class="ff-row ff-4col"><span>Beton</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->beton ?>" name="beton" id="beton" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->beton_luas ?? '' ?>" name="beton_luas" id="beton_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->beton_kondisi ?>" name="betonkondisi" id="betonkondisi" placeholder="Kondisi" disabled></div>
                <div class="ff-row ff-4col"><span>Paving Block</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->paving_blok ?>" name="paving_blok" id="paving_blok" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->paving_blok_luas ?? '' ?>" name="paving_blok_luas" id="paving_blok_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->paving_blok_kondisi ?>" name="paving_blok_kondisi" id="paving_blok_kondisi" placeholder="Kondisi" disabled></div>
                <div class="ff-row ff-4col"><span>Tanah</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->tanah ?>" name="tanah" id="tanah" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->tanah_luas ?? '' ?>" name="tanah_luas" id="tanah_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->tanah_kondisi ?>" name="tanahkondisi" id="tanahkondisi" placeholder="Kondisi" disabled></div>
              </div>
              <div class="ff-col">
                <div class="ff-head ff-4col"><span>Drainase Lingkungan</span><span>Panjang (m)</span><span>Luas (m²)</span><span>Kondisi</span></div>
                <div class="ff-row ff-4col"><span>Drainase Beton</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->drainase_beton ?>" name="drainase_beton" id="drainase_beton" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->drainase_beton_luas ?? '' ?>" name="drainase_beton_luas" id="drainase_beton_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->drainase_beton_kondisi ?>" name="drainase_beton_kondisi" id="drainase_beton_kondisi" placeholder="Kondisi" disabled></div>
                <div class="ff-row ff-4col"><span>Drainase Alami</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->drainase_alami ?>" name="drainase_alami" id="drainase_alami" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->drainase_alami_luas ?? '' ?>" name="drainase_alami_luas" id="drainase_alami_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->drainase_alami_kondisi ?>" name="drainase_alami_kondisi" id="drainase_alami_kondisi" placeholder="Kondisi" disabled></div>
                <div class="ff-row ff-4col"><span>Wilayah Tergenang</span><input type="number" step="any" class="woy" value="<?=$rumah[0]->wilayah_tergenang ?>" name="wilayah_tergenang" id="wilayah_tergenang" disabled><input type="number" step="any" class="woy luas-psu" value="<?=$rumah[0]->wilayah_tergenang_luas ?? '' ?>" name="wilayah_tergenang_luas" id="wilayah_tergenang_luas" disabled><input type="text" class="woy" value="<?=$rumah[0]->wilayah_tergenang_kondisi ?>" name="wilayah_tergenang_kondisi" id="wilayah_tergenang_kondisi" placeholder="Kondisi" disabled></div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
                <div class="ff-col">
                  <div class="ff-head"><span>Air Bersih Layak</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                  <div class="ff-row"><span>Sumur Gali</span><input type="number" class="woy" value="<?=$rumah[0]->sumur_gali ?>" name="sumur_gali" id="sumur_gali" size="3" disabled><input type="text" class="woy" value="" name="sumur_gali_satuan" id="sumur_gali_satuan" size="3" placeholder="Unit" disabled></div>
                  <div class="ff-row"><span>Sumur Bor</span><input type="number" class="woy" value="<?=$rumah[0]->sumur_bor ?>" name="sumur_bor" id="sumur_bor" size="3" disabled><input type="text" class="woy" value="" name="sumur_bor_satuan" id="sumur_bor_satuan" size="3" placeholder="Unit" disabled></div>
                  <div class="ff-row"><span>PDAM</span><input type="number" class="woy" value="<?=$rumah[0]->pdam ?>" name="pdam" id="pdam" size="3" disabled><input type="text" class="woy" value="" name="pdam_satuan" id="pdam_satuan" size="3" placeholder="Unit" disabled></div>
                  <div class="ff-row"><span>Air Bersih Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->airlainya ?>" name="airlainya" id="airlainya" size="3" disabled><input type="text" class="woy" value="" name="airlainya_satuan" id="airlainya_satuan" size="3" placeholder="Unit" disabled></div>
                </div>
                <div class="ff-col">
                  <div class="ff-head"><span>Air Bersih Tidak Layak</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                  <div class="ff-row"><span>Sungai</span><input type="number" class="woy" value="<?=$rumah[0]->sungai ?>" name="sungai" id="sungai" size="3" disabled><input type="text" class="woy" value="" name="sungai_satuan" id="sungai_satuan" size="3" placeholder="Unit" disabled></div>
                  <div class="ff-row"><span>Danau</span><input type="number" class="woy" value="<?=$rumah[0]->danau ?>" name="danau" id="danau" size="3" disabled><input type="text" class="woy" value="" name="danau_satuan" id="danau_satuan" size="3" placeholder="Unit" disabled></div>
                </div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head"><span>Air Limbah</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                <div class="ff-row"><span>Septik Tank Pribadi</span><input type="number" class="woy" value="<?=$rumah[0]->limbah_septiktenk ?>" name="limbah_septiktenk" id="limbah_septiktenk" size="3" disabled><input type="text" class="woy" value="" name="limbah_septiktenk_satuan" id="limbah_septiktenk_satuan" size="3" placeholder="Unit" disabled></div>
                <div class="ff-row"><span>IPAL Komunal</span><input type="number" class="woy" value="<?=$rumah[0]->limbah_ipal ?>" name="limbah_ipal" id="limbah_ipal" size="3" disabled><input type="text" class="woy" value="" name="limbah_ipal_satuan" id="limbah_ipal_satuan" size="3" placeholder="Unit" disabled></div>
                <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->limbah_lainnya ?>" name="limbah_lainnya" id="limbah_lainnya" size="3" disabled><input type="text" class="woy" value="" name="limbah_lainnya_satuan" id="limbah_lainnya_satuan" size="3" placeholder="Unit" disabled></div>
              </div>
              <div class="ff-col">
                <div class="ff-head"><span>Persampahan</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                <div class="ff-row"><span>Bak Sampah Umum</span><input type="number" class="woy" value="<?=$rumah[0]->bak_sampah ?>" name="bak_sampah" id="bak_sampah" size="3" disabled><input type="text" class="woy" value="" name="bak_sampah_satuan" id="bak_sampah_satuan" size="3" placeholder="Unit" disabled></div>
                <div class="ff-row"><span>TPS3R</span><input type="number" class="woy" value="<?=$rumah[0]->tps3 ?>" name="tps3" id="tps3" size="3" disabled><input type="text" class="woy" value="" name="tps3_satuan" id="tps3_satuan" size="3" placeholder="Unit" disabled></div>
                <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->sampah_lain ?>" name="sampah_lain" id="sampah_lain" size="3" disabled><input type="text" class="woy" value="" name="sampah_lain_satuan" id="sampah_lain_satuan" size="3" placeholder="Unit" disabled></div>
              </div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head"><span>Proteksi Kebakaran</span><span>Jumlah</span><span>Kondisi</span></div>
                <div class="ff-row"><span>Hydrant / APAR</span><input type="number" class="woy" value="<?=$rumah[0]->hidrant_apar ?>" name="hidrant_apar" id="hidrant_apar" size="3" disabled><input type="text" class="woy" value="<?=$rumah[0]->hidrant_apar_kondisi ?>" name="hidrant_apar_kondisi" id="hidrant_apar_kondisi" size="3" placeholder="Kondisi" disabled></div>
              </div>
              <div class="ff-col">
                <div class="ff-head"><span>Penerangan Jalan Umum</span><span>Jumlah</span><span>Kondisi</span></div>
                <div class="ff-row"><span>Lampu Jalan</span><input type="number" class="woy" value="<?=$rumah[0]->lampu_jalan ?>" name="lampu_jalan" id="lampu_jalan" size="3" disabled><input type="text" class="woy" value="<?=$rumah[0]->lampu_jalan_kondisi ?>" name="lampu_jalan_kondisi" id="lampu_jalan_kondisi" size="3" placeholder="Kondisi" disabled></div>
              </div>
              </div>
            </div>
            <div class="ff-total" style="margin-top: 10px;"><span>Total Luas Infrastruktur Keseluruhan (m²)</span><input type="number" class="woy" id="total_luas_psu" name="total_luas_psu" value="0" readonly></div>
          </div>
        </section>

        <?php if (cekAkses(15, 'is_update')) : ?>
        <div class="text-right mt-4 komersil-detail-actions mb-4 mr-4">
        </div>
        <?php endif?>
        <section class="kcard" style="width: 100%; box-sizing: border-box; border-bottom: 3px solid #f59e0b; margin-top: -18px;">
          <div class="kcard-body d-flex justify-content-end align-items-center py-3" style="gap: 10px;">
            <button type="button" class="button-cetak btn" id="btnCetak">
              <i class="fas fa-print"></i> Cetak</button>
            <button type="button" class="button-edit btn" data-id="0" id="btnEdit">
              <i class="fas fa-pencil"></i> Edit</button>
          </div>
        </section>
      </form>

    </div>
  </div>

<script>

$(document).ready(()=>{

        setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);


        $('#idKec').select2({
            placeholder: "Pilih Kecamatan",

            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
                data: function(params) {
                    return {
                        searchTerm: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(obj) {
                            return {
                                id: obj.id_kec,
                                text: obj.nama_kecamatan,

                            };
                        })
                    };


                }
            }

        });

        $(document).on('change','#idKec',function(){
            $("#idDesa").val(null).trigger("change");
            var idKec= $('#idKec').val();

            $('#idDesa').select2({
                        placeholder: "Pilih Desa",
                        ajax: {
                            dataType: 'json',
                            delay: 250,
                            method:'post',
                            url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                            data: function(params) {
                                return {
                                    searchTerm: params.term,
                                }
                            },
                            processResults: function(data) {
                                return {

                                    results: $.map(data, function(obj) {
                                        return {
                                            id: obj.id_desa,
                                            text: obj.nama_desa,

                                        };
                                    })
                                };
                            }
                        }
                    });
        });


            var kategori = document.getElementById("idKategori").value;
            var alamat = document.getElementById("idAlamat").value;
            var foto = document.getElementById("foto1").value;
            var desa = $("#idDesa option:selected").text();
            var kec = $("#idKec option:selected").text();
            var lat = document.getElementById("lat").value;
            var lng = document.getElementById("lng").value;


        loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");

    });



$(document).on("click","#btnEdit",function(event){
        event.preventDefault();

        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
        var foto = document.getElementById("foto1").value;
        var desa = $("#idDesa option:selected").text();
        var kec = $("#idKec option:selected").text();
        var lat = document.getElementById("lat").value;
        var lng = document.getElementById("lng").value;


        id = $(this).data('id');

        if(id==0) {

                $(this)
                    .data('id',1)
                    .removeClass('btn-warning')
                    .addClass('btn-primary')
                    .html('<i class="fas fa-save"></i> Simpan');


                    $("#btnCetak")
                        .removeClass('btn-danger')
                        .addClass('btn-light')
                        .html('<i class="fas fa-cancel"></i> Batal')
                        .off('click')
                        .on('click',function(){
                                location.reload();
                            });



                    // buka semua input
                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",false);



            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"1");

          return;
        }



        $(this)
            .data('id',0)
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .html('<i class="fas fa-pencil"></i> edit');


            let formData = new FormData($("#formkomersil")[0]);

            var url = '<?= base_url('rumahKomersil/updateRumahKomersil') ?>';


            // formData.forEach((value, key) => {
            //     console.log(key, value);
            // });


            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData:false,
                contentType:false,
                dataType:'json',
                beforeSend:function(){
                    $("#btnEdit")
                        .prop('disabled',true)
                        .html(`
                            <span class="spinner-border spinner-border-sm"></span>
                            Menyimpan...
                        `);
                }
            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        icon:'success',
                        title:'Berhasil',
                        text:resp.message,
                        timer:1500,
                        showConfirmButton:false
                    });


                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",true);

                     location.reload();

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Gagal',
                        text:resp.message
                    });

                    $("#btnEdit").prop('disabled', false);

                    // buka semua input
                    $("#formkomersil")
                        .find("input,select")
                        .prop("disabled",false);

                    }

            })
            .fail(function(xhr){

                Swal.fire({
                    icon:'error',
                    title:'Server Error',
                    text: xhr.responseText
                });

                $("#btnEdit").prop('disabled', false);
            })
            .always(function(){
                $(".button-cetak").prop("disabled", false);
            });




    });


$("#btnCetak").click(function () {

        window.open('<?=base_url('RumahKomersil/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')

    });


function toggleSerahTerimaFields() {
    var val = ($('#idSerahTerima').val() || '').toLowerCase();
    if (val === 'sudah') {
        $('#wrapTglSerahTerima, #wrapNoSerahTerima').show();
    } else {
        $('#wrapTglSerahTerima, #wrapNoSerahTerima').hide();
    }
}
$('#idSerahTerima').on('change', toggleSerahTerimaFields);

function encodeImageFileAsURL(element) {
        var id = element.id;

        if(id=='foto1') {
            outputgambar.src=URL.createObjectURL(event.target.files[0]);
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(event.target.files[0]);
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(event.target.files[0]);
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(event.target.files[0]);

        } else if (id=='foto5') {
            outputgambar5.src=URL.createObjectURL(event.target.files[0]);

        } else if (id=='foto6') {
            outputgambar6.src=URL.createObjectURL(event.target.files[0]);

        } else if (id=='foto7') {
            outputgambar7.src=URL.createObjectURL(event.target.files[0]);

        } else if (id=='foto8') {
            outputgambar8.src=URL.createObjectURL(event.target.files[0]);
        }


}

function loadMap(lat, lng, kategori, alamat, foto, desa, kec, editmap) {
    const point = PerkimMap.coordinates(lat, lng);
    const map = PerkimMap.satellite('map', point, point ? 21 : 13);
    if (Number(editmap) === 1) {
        $('#toolbarDelineasiDetail').attr('style', 'gap: 6px; display: flex !important;');
    }
    bindCommercialBoundary(map, point, {
        boundary: document.getElementById('koordinat_polygon_komersil').value,
        editable: Number(editmap) === 1,
        detail: true,
        photo: foto ? <?= json_encode(base_url('apigis/images/')) ?> + encodeURIComponent(foto) : null,
        labels: [kategori, alamat, [desa, kec].filter(Boolean).join(', ')]
    });

    try {
        var psuSaranaList = <?= json_encode($psu_sarana_list ?? []) ?>;
        if (Array.isArray(psuSaranaList) && psuSaranaList.length > 0 && typeof L !== 'undefined') {
            psuSaranaList.forEach(function(item) {
                if (!item.koordinat_polyline) return;
                var rawCoords = typeof item.koordinat_polyline === 'string' ? JSON.parse(item.koordinat_polyline) : item.koordinat_polyline;
                if (!Array.isArray(rawCoords) || rawCoords.length === 0) return;
                var isMulti = Array.isArray(rawCoords[0]) && Array.isArray(rawCoords[0][0]);
                var segments = isMulti ? rawCoords : [rawCoords];
                var isJalan = (String(item.jenis_sarana || '').toUpperCase() === 'JALAN');
                var subJenis = isJalan ? (item.jenis_jalan || '') : (item.jenis_saluran || item.tipe_saluran || '');
                var lineStyle = (typeof getPsuLineStyle === 'function')
                    ? getPsuLineStyle(item.jenis_sarana, item.kondisi_eksisting, subJenis, item.kondisi, item.status_asset)
                    : { color: (isJalan ? '#2563eb' : '#0891b2'), weight: (isJalan ? 4 : 3.5), opacity: 0.95, dashArray: null };
                segments.forEach(function(seg) {
                    if (!Array.isArray(seg) || seg.length < 2) return;
                    var latLngs = seg.map(function(pt) { return [parseFloat(pt[1]), parseFloat(pt[0])]; });
                    var pl = L.polyline(latLngs, {
                        color: lineStyle.color,
                        weight: lineStyle.weight || (isJalan ? 4 : 3.5),
                        opacity: lineStyle.opacity || 0.95,
                        dashArray: lineStyle.dashArray || null
                    }).addTo(map);
                    var pjg = parseFloat(item.panjang_meter || 0).toFixed(1);
                    pl.bindPopup(
                        '<div style="font-size:12px;line-height:1.4;">' +
                        '<strong>' + (isJalan ? 'Jalan' : 'Drainase') + ': ' + (item.nama_sarana || '-') + '</strong><br>' +
                        'Panjang: ' + pjg + ' m<br>' +
                        'Eksisting: ' + (item.kondisi_eksisting || '-') + ' (' + (item.kondisi || '-') + ')' +
                        '</div>'
                    );
                });
            });
        }
    } catch (e) { console.error("Gagal render PSU sarana:", e); }
}



</script>
<script>
function hitungTotalLuas() {
    function sumOf(cls) {
        var total = 0;
        document.querySelectorAll('.' + cls).forEach(function(el) {
            var v = parseFloat(el.value);
            if (!isNaN(v)) total += v;
        });
        return Math.round(total * 100) / 100;
    }
    var tFasos = document.getElementById('total_luas_fasos');
    var tFasum = document.getElementById('total_luas_fasum');
    var tPsu = document.getElementById('total_luas_psu');
    if (tFasos) tFasos.value = sumOf('luas-fasos');
    if (tFasum) tFasum.value = sumOf('luas-fasum');
    if (tPsu) tPsu.value = sumOf('luas-psu');
}
document.addEventListener('DOMContentLoaded', hitungTotalLuas);
document.getElementById('formkomersil').addEventListener('input', function(e) {
    if (e.target.classList.contains('luas-fasos') || e.target.classList.contains('luas-fasum')) hitungTotalLuas();
});
</script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=2.2') ?>"></script>
