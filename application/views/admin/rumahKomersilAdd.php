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
  .ff-head3, .ff-row3 { display: grid; grid-template-columns: minmax(0, 1fr) 64px 84px 120px; gap: 10px; align-items: center; }
  .ff-head3 { padding: 0 0 10px; color: #64748b; font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; margin-bottom: 4px; }
  .ff-head3 span:nth-child(n+2) { text-align: center; }
  .ff-row3 { padding: 7px 0; border-bottom: 1px solid #f1f5f9; }
  .ff-row3 > span { color: #334155; font-size: 13px; font-weight: 600; }
  .ff-row3 .woy { width: 100%; min-height: 36px; border: 1px solid #d1d5db; border-radius: 8px; color: #1f2937; background: #fff; font-size: 13px; padding: 7px 10px; text-align: right; transition: border-color .15s, box-shadow .15s; }
  .ff-row3 .woy:focus { border-color: #ea580c; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }
  .ff-row3 input[type="text"] { text-align: left; }
  .komersil-detail-actions .button-tambah { min-width: 130px; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 700; box-shadow: none; transition: background .15s, transform .15s; color: #fff; background: #ea580c; border: 0; }
  .komersil-detail-actions .button-tambah:hover { background: #c2410c; }
</style>

<div class="main-panel">
  <div class="content komersil-detail-page">
    <div class="page-wrap">

      <div class="kcard kd-headcard">
        <div class="komersil-detail-heading">
          <div>
            <span class="kdh-eyebrow">Inventarisasi PSU &middot; Kabupaten Kampar</span>
            <h5 class="mb-1 font-weight-bold">
              <i class="la la-building mr-2"></i>Tambah Rumah Komersil
            </h5>
            <p class="text-muted mb-0">Data rumah komersil kab. kampar</p>
          </div>
        </div>
      </div>

      <form id="idDataRumah" class="komersil-add-form" enctype="multipart/form-data">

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
                <input type="text" class="woy" name="dusun" id="dusun">
              </div>
              <div class="kfield kspan-2">
                <label for="idNamaPerumahan">Nama Perumahan</label>
                <input type="text" class="woy" name="idNamaPerumahan" id="idNamaPerumahan">
              </div>
              <div class="kfield kspan-2">
                <label for="idDeveloper">Nama Developer</label>
                <input type="text" class="woy" name="idDeveloper" id="idDeveloper">
              </div>
              <div class="kfield kspan-2">
                <label for="idAlamat">Alamat</label>
                <input type="text" class="woy" name="idAlamat" id="idAlamat">
              </div>
              <div class="kfield kspan-2">
                <label for="idKec">Kecamatan</label>
                <select class="akses form-control form-control-sm woy" id="idKec" name="idKec"></select>
              </div>
              <div class="kfield kspan-2">
                <label for="idDesa">Desa</label>
                <select class="akses form-control form-control-sm woy" id="idDesa" name="idDesa"></select>
              </div>
              <div class="kfield kspan-2">
                <label for="idJumlahJiwa">Jumlah Jiwa (KK)</label>
                <input type="number" class="woy" name="idJumlahJiwa" id="idJumlahJiwa">
              </div>
              <div class="kfield kspan-2">
                <label for="lat">Latitude</label>
                <input type="text" class="woy" name="lat" id="lat">
              </div>
              <div class="kfield kspan-2">
                <label for="lng">Longitude</label>
                <input type="text" class="woy" name="lng" id="lng">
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
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap" style="gap: 6px;">
              <div class="d-flex align-items-center" style="gap: 6px;">
                <button type="button" class="btn btn-sm btn-outline-success" id="btnToggleDelineasi">
                  <i class="la la-draw-polygon mr-1"></i> Delineasi
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnUndoDelineasi" style="display:none;">
                  <i class="la la-undo"></i> Undo
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnResetDelineasi" style="display:none;">
                  <i class="la la-trash"></i> Reset
                </button>
              </div>
              <small class="text-muted" id="lblStatusDelineasi">Klik peta untuk pin lokasi</small>
            </div>
            <input type="hidden" name="koordinat_polygon" id="koordinat_polygon_komersil">
            <div id="map" style="width:100%;height:620px;"></div>
          </div>
        </section>
          </div>
        </div>

        <!-- PERIZINAN -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-file-contract"></i></div>
            <div>
              <h6>Perizinan</h6>
              <p>Status perizinan, nomor rekomendasi, PBG, SLF, dan serah terima</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="kgrid">
              <div class="kspan-2">
                <div class="kgrid kgrid-3">
                  <div class="kfield">
                    <label for="idSerahTerima">Status Perizinan</label>
                    <select class="woy" name="idSerahTerima" id="idSerahTerima">
                      <option value="Pengajuan" selected>Pengajuan</option>
                      <option value="Disetujui">Disetujui</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapRekomRow" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield" id="wrapTglRekom">
                    <label for="idTglRekom">Tanggal Rekom</label>
                    <input type="date" class="woy" name="idTglRekom" id="idTglRekom">
                  </div>
                  <div class="kfield" id="wrapNoRekom">
                    <label for="idNoRekom">No. Rekom</label>
                    <input type="text" class="woy" name="idNoRekom" id="idNoRekom" placeholder="Masukkan nomor rekom...">
                  </div>
                  <div class="kfield" id="wrapFileRekom">
                    <label for="idFileRekom">File Rekom</label>
                    <input type="file" class="woy" name="idFileRekom" id="idFileRekom">
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapPbgRow" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield" id="wrapTglPbg">
                    <label for="idTglPbg">Tanggal PBG</label>
                    <input type="date" class="woy" name="idTglPbg" id="idTglPbg">
                  </div>
                  <div class="kfield" id="wrapNoPbg">
                    <label for="idNoPbg">No. PBG</label>
                    <input type="text" class="woy" name="idNoPbg" id="idNoPbg" placeholder="Masukkan nomor PBG...">
                  </div>
                  <div class="kfield" id="wrapFilePbg">
                    <label for="idFilePbg">File PBG</label>
                    <input type="file" class="woy" name="idFilePbg" id="idFilePbg">
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapBtnUploadDokumen" style="display: none;">
                <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalUploadDokumen" style="height: 38px; border-radius: 8px; font-weight: 600;">
                  <i class="la la-upload mr-1"></i> Upload Dokumen
                </button>
              </div>
              <div class="kspan-2" id="wrapStatusSerahTerimaPsu" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield">
                    <label for="idStatusSerahTerimaPsu">Status Serah Terima PSU</label>
                    <select class="woy" name="idStatusSerahTerimaPsu" id="idStatusSerahTerimaPsu">
                      <option value="Belum Serah Terima" selected>Belum Serah Terima</option>
                      <option value="Sudah Serah Terima">Sudah Serah Terima</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapSerahTerimaRow" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield" id="wrapTglSerahTerima">
                    <label for="idTglSerahTerima">Tanggal Serah Terima</label>
                    <input type="date" class="woy" name="idTglSerahTerima" id="idTglSerahTerima">
                  </div>
                  <div class="kfield" id="wrapNoSerahTerima">
                    <label for="idNoSerahTerima">No. Serah Terima</label>
                    <input type="text" class="woy" name="idNoSerahTerima" id="idNoSerahTerima" placeholder="Masukkan nomor serah terima...">
                  </div>
                  <div class="kfield" id="wrapFileSerahTerima">
                    <label for="idFileSerahTerima">File Serah Terima</label>
                    <input type="file" class="woy" name="idFileSerahTerima" id="idFileSerahTerima">
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapSlfRow" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield" id="wrapTglSlf">
                    <label for="idTglSlf">Tanggal SLF</label>
                    <input type="date" class="woy" name="idTglSlf" id="idTglSlf">
                  </div>
                  <div class="kfield" id="wrapNoSlf">
                    <label for="idNoSlf">No. SLF</label>
                    <input type="text" class="woy" name="idNoSlf" id="idNoSlf" placeholder="Masukkan nomor SLF...">
                  </div>
                  <div class="kfield" id="wrapFileSlf">
                    <label for="idFileSlf">File SLF</label>
                    <input type="file" class="woy" name="idFileSlf" id="idFileSlf">
                  </div>
                </div>
              </div>
              <div class="kspan-2" id="wrapBastRow" style="display: none;">
                <div class="kgrid kgrid-3">
                  <div class="kfield" id="wrapTglBast">
                    <label for="idTglBast">Tanggal BAST</label>
                    <input type="date" class="woy" name="idTglBast" id="idTglBast">
                  </div>
                  <div class="kfield" id="wrapNoBast">
                    <label for="idNoBast">No. BAST</label>
                    <input type="text" class="woy" name="idNoBast" id="idNoBast" placeholder="Masukkan nomor BAST...">
                  </div>
                  <div class="kfield" id="wrapFileBast">
                    <label for="idFileBast">File BAST</label>
                    <input type="file" class="woy" name="idFileBast" id="idFileBast">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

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
                  <input type="text" class="woy form-control input-yearpicker bg-white" name="idTahun" id="idTahun" placeholder="Pilih tahun..." maxlength="4" autocomplete="off" style="flex: 1 1 auto; width: 1%; min-width: 0; cursor: pointer;">
                  <div class="input-group-append">
                    <span class="input-group-text bg-light text-primary btn-trigger-yearpicker" style="cursor: pointer;" title="Buka Kalender Tahun"><i class="la la-calendar font-weight-bold" style="font-size: 15px;"></i></span>
                  </div>
                </div>
              </div>
              <div class="kfield">
                <label for="idLuasLahan">Luas Lahan (M&sup2;)</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" size="10" class="woy" name="idLuasLahan" id="idLuasLahan"></div>
                  <span class="ksuffix">m&sup2;</span>
                </div>
              </div>
              <div class="kfield">
                <label for="idJumlahKavling">Jumlah Kavling Keseluruhan</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" class="woy" name="idJumlahKavling" id="idJumlahKavling"></div>
                  <span class="ksuffix">Unit</span>
                </div>
              </div>
              <div class="kfield">
                <label for="idJumlahRumah">Jumlah Rumah Keseluruhan</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" class="woy" placeholder="Otomatis" value="0" readonly name="idJumlahRumah" id="idJumlahRumah"></div>
                  <span class="ksuffix">Unit</span>
                </div>
              </div>
            </div>
            <div class="ksub" style="margin-top:16px;">
              <h6>Rincian Topologi (Unit)</h6>
              <div class="kgrid kgrid-3">
                <div class="kfield">
                  <label for="type36">Type 36</label>
                  <input type="number" class="woy" name="type36" id="type36" size="4">
                </div>
                <div class="kfield">
                  <label for="type45">Type 45</label>
                  <input type="number" class="woy" name="type45" id="type45" size="4">
                </div>
                <div class="kfield">
                  <label for="type54">Type 54</label>
                  <input type="number" class="woy" name="type54" id="type54" size="4">
                </div>
                <div class="kfield">
                  <label for="type48">Type 48</label>
                  <input type="number" class="woy" name="type48" id="type48" size="4">
                </div>
                <div class="kfield">
                  <label for="type38">Type 38</label>
                  <input type="number" class="woy" name="type38" id="type38" size="4">
                </div>
                <div class="kfield">
                  <label for="typelain">Type Lainnya</label>
                  <input type="number" class="woy" name="typelain" id="typelain" size="4">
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
                  <div class="ff-row"><span>Masjid</span><input type="number" class="woy" name="masjid" id="masjid" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_masjid" id="luas_masjid" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>Mushollah</span><input type="number" class="woy" name="musholla" id="musholla" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_musholla" id="luas_musholla" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>Gereja</span><input type="number" class="woy" name="gareja" id="gareja" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_gareja" id="luas_gareja" step="0.01" min="0" placeholder="m&sup2;"></div>
                </div>
                <div class="ff-group">
                  <h6>2. Sekolah</h6>
                  <div class="ff-row"><span>Paud</span><input type="number" class="woy" name="paud" id="paud" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_paud" id="luas_paud" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>TK</span><input type="number" class="woy" name="tk" id="tk" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_tk" id="luas_tk" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>SD</span><input type="number" class="woy" name="sd" id="sd" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_sd" id="luas_sd" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>SMU/K</span><input type="number" class="woy" name="smu" id="smu" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_smu" id="luas_smu" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>TPA</span><input type="number" class="woy" name="tpa" id="tpa" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_tpa" id="luas_tpa" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>MDA</span><input type="number" class="woy" name="mda" id="mda" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_mda" id="luas_mda" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>SMP</span><input type="number" class="woy" name="smp" id="smp" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_smp" id="luas_smp" step="0.01" min="0" placeholder="m&sup2;"></div>
                  <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" name="sekolah_lain" id="sekolah_lain" size="3"><input type="number" class="woy luas-fasos" value="" name="luas_sekolah_lain" id="luas_sekolah_lain" step="0.01" min="0" placeholder="m&sup2;"></div>
                </div>
                <div class="ff-total"><span>Total Luas Seluruhnya</span><input type="number" class="woy" id="total_luas_fasos" name="total_luas_fasos" value="0" readonly></div>
              </div>
              <div class="ff-col">
                <div class="ff-head3"><span>Fasum</span><span style="white-space: nowrap;">Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Keterangan</span></div>
                <div class="ff-row3"><span>Taman</span><input type="number" class="woy" name="taman" id="taman" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_taman" id="luas_taman" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="tamanket" id="tamanket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Sanggar</span><input type="number" class="woy" name="sanggar" id="sanggar" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_sanggar" id="luas_sanggar" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="sanggarket" id="sanggarket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Balai / Gedung Pertemuan</span><input type="number" class="woy" name="balai" id="balai" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_balai" id="luas_balai" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="balaiket" id="balaiket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Lapangan Olahraga</span><input type="number" class="woy" name="lapangan" id="lapangan" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_lapangan" id="luas_lapangan" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="lapanganket" id="lapanganket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Ruko</span><input type="number" class="woy" name="ruko" id="ruko" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_ruko" id="luas_ruko" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="rukoket" id="rukoket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Toko</span><input type="number" class="woy" name="toko" id="toko" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_toko" id="luas_toko" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="tokoket" id="tokoket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Pos Kamling</span><input type="number" class="woy" name="poskamling" id="poskamling" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_poskamling" id="luas_poskamling" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="poskamlingket" id="poskamlingket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Posyandu</span><input type="number" class="woy" name="posyandu" id="posyandu" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_posyandu" id="luas_posyandu" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="posyanduket" id="posyanduket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Lainnya</span><input type="number" class="woy" name="fasumlain" id="fasumlain" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_fasumlain" id="luas_fasumlain" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="fasumlainket" id="fasumlainket" size="5" placeholder="Keterangan"></div>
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
                <div class="ff-row ff-4col"><span>Aspal</span><input type="number" step="any" class="woy" name="aspal" id="aspal" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="aspal_luas" id="aspal_luas" placeholder="0"><input type="text" class="woy" name="aspalkondisi" id="aspalkondisi" placeholder="Kondisi"></div>
                <div class="ff-row ff-4col"><span>Beton</span><input type="number" step="any" class="woy" name="beton" id="beton" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="beton_luas" id="beton_luas" placeholder="0"><input type="text" class="woy" name="betonkondisi" id="betonkondisi" placeholder="Kondisi"></div>
                <div class="ff-row ff-4col"><span>Paving Block</span><input type="number" step="any" class="woy" name="paving_blok" id="paving_blok" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="paving_blok_luas" id="paving_blok_luas" placeholder="0"><input type="text" class="woy" name="paving_blok_kondisi" id="paving_blok_kondisi" placeholder="Kondisi"></div>
                <div class="ff-row ff-4col"><span>Tanah</span><input type="number" step="any" class="woy" name="tanah" id="tanah" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="tanah_luas" id="tanah_luas" placeholder="0"><input type="text" class="woy" name="tanahkondisi" id="tanahkondisi" placeholder="Kondisi"></div>
              </div>
              <div class="ff-col">
                <div class="ff-head ff-4col"><span>Drainase Lingkungan</span><span>Panjang (m)</span><span>Luas (m²)</span><span>Kondisi</span></div>
                <div class="ff-row ff-4col"><span>Drainase Beton</span><input type="number" step="any" class="woy" name="drainase_beton" id="drainase_beton" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="drainase_beton_luas" id="drainase_beton_luas" placeholder="0"><input type="text" class="woy" name="drainase_beton_kondisi" id="drainase_beton_kondisi" placeholder="Kondisi"></div>
                <div class="ff-row ff-4col"><span>Drainase Alami</span><input type="number" step="any" class="woy" name="drainase_alami" id="drainase_alami" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="drainase_alami_luas" id="drainase_alami_luas" placeholder="0"><input type="text" class="woy" name="drainase_alami_kondisi" id="drainase_alami_kondisi" placeholder="Kondisi"></div>
                <div class="ff-row ff-4col"><span>Wilayah Tergenang</span><input type="number" step="any" class="woy" name="wilayah_tergenang" id="wilayah_tergenang" placeholder="0"><input type="number" step="any" class="woy luas-psu" name="wilayah_tergenang_luas" id="wilayah_tergenang_luas" placeholder="0"><input type="text" class="woy" name="wilayah_tergenang_kondisi" id="wilayah_tergenang_kondisi" placeholder="Kondisi"></div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
                <div class="ff-col">
                  <div class="ff-head"><span>Air Bersih Layak</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                  <div class="ff-row"><span>Sumur Gali</span><input type="number" class="woy" name="sumur_gali" id="sumur_gali" size="3"><input type="text" class="woy" value="" name="sumur_gali_satuan" id="sumur_gali_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>Sumur Bor</span><input type="number" class="woy" name="sumur_bor" id="sumur_bor" size="3"><input type="text" class="woy" value="" name="sumur_bor_satuan" id="sumur_bor_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>PDAM</span><input type="number" class="woy" name="pdam" id="pdam" size="3"><input type="text" class="woy" value="" name="pdam_satuan" id="pdam_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>Air Bersih Lainnya</span><input type="number" class="woy" name="airlainya" id="airlainya" size="3"><input type="text" class="woy" value="" name="airlainya_satuan" id="airlainya_satuan" size="3" placeholder="Unit"></div>
                </div>
                <div class="ff-col">
                  <div class="ff-head"><span>Air Bersih Tidak Layak</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                  <div class="ff-row"><span>Sungai</span><input type="number" class="woy" name="sungai" id="sungai" size="3"><input type="text" class="woy" value="" name="sungai_satuan" id="sungai_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>Danau</span><input type="number" class="woy" name="danau" id="danau" size="3"><input type="text" class="woy" value="" name="danau_satuan" id="danau_satuan" size="3" placeholder="Unit"></div>
                </div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head"><span>Air Limbah</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                <div class="ff-group">
                  <h6>Sanitasi Layak</h6>
                  <div class="ff-row"><span>Septik Tank Pribadi</span><input type="number" class="woy" name="limbah_septiktenk" id="limbah_septiktenk" size="3"><input type="text" class="woy" value="" name="limbah_septiktenk_satuan" id="limbah_septiktenk_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>IPAL Komunal</span><input type="number" class="woy" name="limbah_ipal" id="limbah_ipal" size="3"><input type="text" class="woy" value="" name="limbah_ipal_satuan" id="limbah_ipal_satuan" size="3" placeholder="Unit"></div>
                  <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" name="limbah_lainnya" id="limbah_lainnya" size="3"><input type="text" class="woy" value="" name="limbah_lainnya_satuan" id="limbah_lainnya_satuan" size="3" placeholder="Unit"></div>
                </div>
              </div>
              <div class="ff-col">
                <div class="ff-head"><span>Persampahan</span><span>Jumlah</span><span>Satuan (unit)</span></div>
                <div class="ff-row"><span>Bak Sampah Umum</span><input type="number" class="woy" name="bak_sampah" id="bak_sampah" size="3"><input type="text" class="woy" value="" name="bak_sampah_satuan" id="bak_sampah_satuan" size="3" placeholder="Unit"></div>
                <div class="ff-row"><span>TPS3R</span><input type="number" class="woy" name="tps3" id="tps3" size="3"><input type="text" class="woy" value="" name="tps3_satuan" id="tps3_satuan" size="3" placeholder="Unit"></div>
                <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" name="sampah_lain" id="sampah_lain" size="3"><input type="text" class="woy" value="" name="sampah_lain_satuan" id="sampah_lain_satuan" size="3" placeholder="Unit"></div>
              </div>
              </div>
            </div>
            <div class="ff-group">
              <div class="ff-grid">
              <div class="ff-col">
                <div class="ff-head"><span>Proteksi Kebakaran</span><span>Jumlah</span><span>Kondisi</span></div>
                <div class="ff-row"><span>Hydrant / APAR</span><input type="number" class="woy" name="hidrant_apar" id="hidrant_apar" size="3"><input type="text" class="woy" name="hidrant_apar_kondisi" id="hidrant_apar_kondisi" size="3" placeholder="Kondisi"></div>
              </div>
              <div class="ff-col">
                <div class="ff-head"><span>Penerangan Jalan Umum</span><span>Jumlah</span><span>Kondisi</span></div>
                <div class="ff-row"><span>Lampu Jalan</span><input type="number" class="woy" name="lampu_jalan" id="lampu_jalan" size="3"><input type="text" class="woy" name="lampu_jalan_kondisi" id="lampu_jalan_kondisi" size="3" placeholder="Kondisi"></div>
              </div>
              </div>
            </div>
            <div class="ff-total" style="margin-top: 10px;"><span>Total Luas Infrastruktur Keseluruhan (m²)</span><input type="number" class="woy" id="total_luas_psu" name="total_luas_psu" value="0" readonly></div>
          </div>
        </section>

        <!-- FOTO KONDISI EKSISTING -->
        <section class="kcard">
          <div class="kcard-head">
            <div class="kcard-icon"><i class="la la-camera"></i></div>
            <div>
              <h6>Foto Kondisi Eksisting</h6>
              <p>8 foto dokumentasi perumahan &mdash; klik foto untuk memilih gambar</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="kgrid kgrid-4">
                            <figure class="kphoto">
                <label for="foto1"><img class="w-100" id="outputgambar" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 1</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto2"><img class="w-100" id="outputgambar2" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 2</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto3"><img class="w-100" id="outputgambar3" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto3" name="foto3" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 3</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto4"><img class="w-100" id="outputgambar4" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto4" name="foto4" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 4</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto5"><img class="w-100" id="outputgambar5" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto5" name="foto5" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 5</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto6"><img class="w-100" id="outputgambar6" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto6" name="foto6" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 6</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto7"><img class="w-100" id="outputgambar7" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto7" name="foto7" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 7</figcaption>
              </figure>
                            <figure class="kphoto">
                <label for="foto8"><img class="w-100" id="outputgambar8" width="100" height="300" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>"/></label>
                <input type="file" style="display:none" class="form-control form-control-sm" id="foto8" name="foto8" onchange="encodeImageFileAsURL(this)">
                <figcaption>Foto 8</figcaption>
              </figure>
            </div>
          </div>
        </section>

        <div class="text-right mt-4 komersil-detail-actions mb-4 mr-4">
        </div>
        <section class="kcard" style="width: 100%; box-sizing: border-box; border-bottom: 3px solid #f59e0b; margin-top: -18px;">
          <div class="kcard-body d-flex justify-content-end align-items-center py-3" style="gap: 10px;">
              <button type="button" class=" btn btn-sm btn-danger pull-right  " id="btnTambah" value="0" > <i class="fas fa-database"></i>  Simpan</button>  
          </div>
        </section>
        <!-- MODAL UPLOAD DOKUMEN -->
        <div class="modal fade" id="modalUploadDokumen" tabindex="-1" role="dialog" aria-labelledby="modalUploadDokumenLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
              <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title font-weight-bold" id="modalUploadDokumenLabel">
                  <i class="la la-folder-open mr-1 text-primary"></i> Upload Dokumen Perizinan
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body" style="padding: 20px;">
                <div class="kgrid">
                  <div class="kfield">
                    <label for="dok_surat_tanah">Surat Tanah</label>
                    <input type="file" class="woy" name="dok_surat_tanah" id="dok_surat_tanah">
                  </div>
                  <div class="kfield">
                    <label for="dok_ktp">KTP Pemohon / Pengembang</label>
                    <input type="file" class="woy" name="dok_ktp" id="dok_ktp">
                  </div>
                  <div class="kfield">
                    <label for="dok_legalitas_perusahaan">Legalitas Perusahaan (Akta)</label>
                    <input type="file" class="woy" name="dok_legalitas_perusahaan" id="dok_legalitas_perusahaan">
                  </div>
                  <div class="kfield">
                    <label for="dok_nib">NIB (Nomor Induk Berusaha)</label>
                    <input type="file" class="woy" name="dok_nib" id="dok_nib">
                  </div>
                  <div class="kfield">
                    <label for="dok_suket_sempadan">Suket Sempadan</label>
                    <input type="file" class="woy" name="dok_suket_sempadan" id="dok_suket_sempadan">
                  </div>
                  <div class="kfield">
                    <label for="dok_status_sengketa">Status Sengketa</label>
                    <input type="file" class="woy" name="dok_status_sengketa" id="dok_status_sengketa">
                  </div>
                  <div class="kfield">
                    <label for="dok_rekom_desa">Rekom Desa</label>
                    <input type="file" class="woy" name="dok_rekom_desa" id="dok_rekom_desa">
                  </div>
                  <div class="kfield">
                    <label for="dok_rekom_camat">Rekom Camat</label>
                    <input type="file" class="woy" name="dok_rekom_camat" id="dok_rekom_camat">
                  </div>
                  <div class="kfield">
                    <label for="dok_pbb">PBB (Pajak Bumi &amp; Bangunan)</label>
                    <input type="file" class="woy" name="dok_pbb" id="dok_pbb">
                  </div>
                  <div class="kfield">
                    <label for="dok_siteplan">Siteplan</label>
                    <input type="file" class="woy" name="dok_siteplan" id="dok_siteplan">
                  </div>
                  <div class="kfield">
                    <label for="dok_krk">KRK (Keterangan Rencana Kota)</label>
                    <input type="file" class="woy" name="dok_krk" id="dok_krk">
                  </div>
                  <div class="kfield">
                    <label for="dok_npwp">NPWP Perusahaan</label>
                    <input type="file" class="woy" name="dok_npwp" id="dok_npwp">
                  </div>
                  <div class="kfield">
                    <label for="dok_sppl">SPPL / UKL-UPL (Lingkungan)</label>
                    <input type="file" class="woy" name="dok_sppl" id="dok_sppl">
                  </div>
                  <div class="kfield">
                    <label for="dok_peil_banjir">Rekomendasi Peil Banjir / Drainase</label>
                    <input type="file" class="woy" name="dok_peil_banjir" id="dok_peil_banjir">
                  </div>
                  <div class="kfield">
                    <label for="dok_sertifikat_psu">Bukti / Sertifikat Lahan PSU</label>
                    <input type="file" class="woy" name="dok_sertifikat_psu" id="dok_sertifikat_psu">
                  </div>
                </div>
              </div>
              <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Selesai</button>
              </div>
            </div>
          </div>
        </div>
      </form>

    </div>
  </div>


<script>
    var marker;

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

        initMap();
    });

    function initMap() {
        const map = PerkimMap.satellite('map');
        bindCommercialBoundary(map, null, { editable: true });
    }

    function showError(text) {
        Swal.fire({
            icon: "error",
            text: text,
        });
    }

    function toggleSerahTerimaFields() {
        var val = ($('#idSerahTerima').val() || '').trim().toLowerCase();
        var psuVal = ($('#idStatusSerahTerimaPsu').val() || '').trim().toLowerCase();
        if (val === 'pengajuan') {
            $('#wrapRekomRow').show();
            $('#wrapPbgRow, #wrapBtnUploadDokumen, #wrapStatusSerahTerimaPsu').hide();
            $('#wrapSerahTerimaRow, #wrapSlfRow, #wrapBastRow').hide();
        } else if (val === 'disetujui') {
            $('#wrapRekomRow').show();
            $('#wrapPbgRow, #wrapBtnUploadDokumen, #wrapStatusSerahTerimaPsu').show();
            if (psuVal === 'sudah serah terima') {
                $('#wrapSerahTerimaRow, #wrapSlfRow, #wrapBastRow').show();
            } else {
                $('#wrapSerahTerimaRow, #wrapSlfRow, #wrapBastRow').hide();
            }
        } else {
            $('#wrapRekomRow').hide();
            $('#wrapPbgRow, #wrapBtnUploadDokumen, #wrapStatusSerahTerimaPsu').hide();
            $('#wrapSerahTerimaRow, #wrapSlfRow, #wrapBastRow').hide();
        }
    }
    $('#idSerahTerima, #idStatusSerahTerimaPsu').on('change', toggleSerahTerimaFields);
    toggleSerahTerimaFields();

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

    $(document).on("click","#btnTambah",function(event){
        event.preventDefault();

        var dusun= $('#dusun').val().length;
        var idNamaPerumahan= $('#idNamaPerumahan').val().length;
        var idDeveloper= $('#idDeveloper').val().length;
        var idTahun= $('#idTahun').val().length;
        var idAlamat= $('#idAlamat').val().length;
        var idKec= $('#idKec').val();
        var idDesa= $('#idDesa').val();
        var lat= $('#lat').val().length;
        var lng= $('#lng').val().length;
        var idSerahTerima= $('#idSerahTerima').val().length;
        var idLuasLahan= $('#idLuasLahan').val().length;
        var idJumlahKavling= $('#idJumlahKavling').val().length;
        var idJumlahRumah= $('#idJumlahRumah').val().length;
        var type36= $('#type36').val().length;
        var type45= $('#type45').val().length;
        var type54= $('#type54').val().length;
        var type48= $('#type48').val().length;
        var type38= $('#type38').val().length;
        var typelain= $('#typelain').val().length;
        var idJumlahJiwa= $('#idJumlahJiwa').val().length;
        var taman= $('#taman').val().length;
        var tamanket= $('#tamanket').val().length;
        var masjid= $('#masjid').val().length;
        var sanggar= $('#sanggar').val().length;
        var sanggarket= $('#sanggarket').val().length;
        var musholla= $('#musholla').val().length;
        var balai= $('#balai').val().length;
        var balaiket= $('#balaiket').val().length;
        var gareja= $('#gareja').val().length;
        var lapangan= $('#lapangan').val().length;
        var lapanganket= $('#lapanganket').val().length;
        var ruko= $('#ruko').val().length;
        var rukoket= $('#rukoket').val().length;
        var toko= $('#toko').val().length;
        var tokoket= $('#tokoket').val().length;
        var paud= $('#paud').val().length;
        var tpa= $('#tpa').val().length;
        var poskamling= $('#poskamling').val().length;
        var poskamlingket= $('#poskamlingket').val().length;
        var tk= $('#tk').val().length;
        var mda= $('#mda').val().length;
        var posyandu= $('#posyandu').val().length;
        var posyanduket= $('#posyanduket').val().length;
        var sd= $('#sd').val().length;
        var smp= $('#smp').val().length;
        var fasumlain= $('#fasumlain').val().length;
        var fasumlainket= $('#fasumlainket').val().length;
        var smu= $('#smu').val().length;
        var sekolah_lain= $('#sekolah_lain').val().length;
        var sumur_gali= $('#sumur_gali').val().length;
        var aspal= $('#aspal').val().length;
        var aspalkondisi= $('#aspalkondisi').val().length;
        var sumur_bor= $('#sumur_bor').val().length;
        var beton= $('#beton').val().length;
        var betonkondisi= $('#betonkondisi').val().length;
        var pdam= $('#pdam').val().length;
        var paving_blok= $('#paving_blok').val().length;
        var paving_blok_kondisi= $('#paving_blok_kondisi').val().length;
        var airlainya= $('#airlainya').val().length;
        var tanah= $('#tanah').val().length;
        var tanahkondisi= $('#tanahkondisi').val().length;
        var sungai= $('#sungai').val().length;
        var danau= $('#danau').val().length;
        var limbah_septiktenk= $('#limbah_septiktenk').val().length;
        var drainase_beton= $('#drainase_beton').val().length;
        var drainase_beton_kondisi= $('#drainase_beton_kondisi').val().length;
        var limbah_ipal= $('#limbah_ipal').val().length;
        var drainase_alami= $('#drainase_alami').val().length;
        var drainase_alami_kondisi= $('#drainase_alami_kondisi').val().length;
        var limbah_lainnya= $('#limbah_lainnya').val().length;
        var wilayah_tergenang= $('#wilayah_tergenang').val().length;
        var wilayah_tergenang_kondisi= $('#wilayah_tergenang_kondisi').val().length;
        var bak_sampah= $('#bak_sampah').val().length;
        var hidrant_apar= $('#hidrant_apar').val().length;
        var hidrant_apar_kondisi= $('#hidrant_apar_kondisi').val().length;
        var tps3= $('#tps3').val().length;
        var sampah_lain= $('#sampah_lain').val().length;
        var lampu_jalan= $('#lampu_jalan').val().length;
        var lampu_jalan_kondisi= $('#lampu_jalan_kondisi').val().length;

        if ( idNamaPerumahan == 0 ) {
            showError("isi Nama Perumahan")
            return false;
        }
        if ( idDeveloper == 0 ) {
            showError("Isi Nama Developer")
            return false;
        }
        if ( idTahun == 0 ) {
            showError("Isi Tahun di Bangun")
            return false;
        }
        if ( idAlamat == 0 ) {
            showError("Isi Alamat")
            return false;
        }
        if ( idKec == null ) {
            showError("Kecamatan masih kosong")
            return false;
        }
        if ( idDesa == null ) {
            showError("Desa masih kosong")
            return false;
        }
        if ( lat == 0 || lng == 0 ) {
            showError("Koordinat masih kosong")
            return false;
        }
        if ( $("#koordinat_polygon_komersil").val().length == 0 ) {
            showError("Delineasi masih kosong (minimal 3 titik polygon)")
            return false;
        }

        let formData = new FormData($("#idDataRumah")[0]);

        $.ajax({
            url: '<?= base_url('rumahKomersil/postRumahKomersil') ?>',
            type: 'POST',
            data: formData,
            processData:false,
            contentType:false,
            dataType:'json',
            beforeSend:function(){
                $("#btnTambah")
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
                location.href = '<?=base_url('rumahKomersil')?>';
            }else{
                Swal.fire({
                    icon:'error',
                    title:'Gagal',
                    text:resp.message
                });
                $("#btnTambah").prop('disabled', false)
            }
        })
        .fail(function(xhr){
            Swal.fire({
                icon:'error',
                title:'Server Error',
                text: xhr.responseText
            });
            $("#btnTambah").prop('disabled', false);
        })
        .always(function(){
            $("#btnTambah").prop("disabled", false);
        });
    });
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
document.getElementById('idDataRumah').addEventListener('input', function(e) {
    if (e.target.classList.contains('luas-fasos') || e.target.classList.contains('luas-fasum')) hitungTotalLuas();
});

function hitungTotalRumah() {
    var ids = ['type36', 'type45', 'type54', 'type48', 'type38', 'typelain'];
    var total = 0;
    ids.forEach(function(id) {
        var el = document.getElementById(id);
        var v = el ? parseInt(el.value, 10) : 0;
        if (!isNaN(v)) total += v;
    });
    var target = document.getElementById('idJumlahRumah');
    if (target) target.value = total;
}
document.addEventListener('DOMContentLoaded', hitungTotalRumah);
['type36', 'type45', 'type54', 'type48', 'type38', 'typelain'].forEach(function(id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', hitungTotalRumah);
});
</script>
