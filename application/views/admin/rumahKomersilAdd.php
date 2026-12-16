<?php $this->load->view('_partials/map_assets'); ?>
<script src="<?= base_url('assets/js/perkim-commercial-boundary.js?v=2') ?>"></script>
<script src="<?= base_url('assets/js/perkim-fasos-picker.js?v=4') ?>" defer></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-komersil-form.css?v=2') ?>">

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

        <?php $this->load->view('_partials/komersil_perizinan_detail', ['rumahPerizinan' => null]); ?>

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
                <div class="kfield">
                  <label for="toko">Toko</label>
                  <input type="number" class="woy" name="toko" id="toko" size="4">
                </div>
                <div class="kfield">
                  <label for="ruko">Ruko</label>
                  <input type="number" class="woy" name="ruko" id="ruko" size="4">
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
              <h6>FASOS</h6>
              <p>Rincian fasilitas ibadah, sekolah, kesehatan, dan fasilitas lainnya.</p>
            </div>
          </div>
          <div class="kcard-body">
            <div class="d-block">
              <div class="ff-fasos-panel">
                <div class="ff-fasos-layout is-editing" data-fasos-picker="edit">
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Ibadah</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Masjid</span>
                      <input type="number" class="woy" name="masjid" id="masjid" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_masjid" id="luas_masjid" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[masjid]" id="kondisi_masjid" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Masjid">
                    </div>
                    <div class="ff-row">
                      <span>Mushollah</span>
                      <input type="number" class="woy" name="musholla" id="musholla" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_musholla" id="luas_musholla" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[musholla]" id="kondisi_musholla" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Mushollah">
                    </div>
                    <div class="ff-row">
                      <span>Gereja</span>
                      <input type="number" class="woy" name="gareja" id="gareja" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_gareja" id="luas_gareja" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[gareja]" id="kondisi_gareja" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Gereja">
                    </div>
                  </div>
                  <div class="ff-col ff-group ff-fasos-school">
                    <div class="ff-head">
                      <h6>Sekolah</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Paud</span>
                      <input type="number" class="woy" name="paud" id="paud" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_paud" id="luas_paud" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[paud]" id="kondisi_paud" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Paud">
                    </div>
                    <div class="ff-row">
                      <span>TK</span>
                      <input type="number" class="woy" name="tk" id="tk" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_tk" id="luas_tk" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[tk]" id="kondisi_tk" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi TK">
                    </div>
                    <div class="ff-row">
                      <span>SD</span>
                      <input type="number" class="woy" name="sd" id="sd" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_sd" id="luas_sd" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[sd]" id="kondisi_sd" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SD">
                    </div>
                    <div class="ff-row">
                      <span>SMU/K</span>
                      <input type="number" class="woy" name="smu" id="smu" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_smu" id="luas_smu" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[smu]" id="kondisi_smu" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SMU/K">
                    </div>
                    <div class="ff-row">
                      <span>TPA</span>
                      <input type="number" class="woy" name="tpa" id="tpa" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_tpa" id="luas_tpa" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[tpa]" id="kondisi_tpa" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi TPA">
                    </div>
                    <div class="ff-row">
                      <span>MDA</span>
                      <input type="number" class="woy" name="mda" id="mda" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_mda" id="luas_mda" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[mda]" id="kondisi_mda" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi MDA">
                    </div>
                    <div class="ff-row">
                      <span>SMP</span>
                      <input type="number" class="woy" name="smp" id="smp" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_smp" id="luas_smp" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[smp]" id="kondisi_smp" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SMP">
                    </div>
                    <div class="ff-row">
                      <span>Lainnya</span>
                      <input type="number" class="woy" name="sekolah_lain" id="sekolah_lain" size="3">
                      <input type="number" class="woy luas-fasos" value="" name="luas_sekolah_lain" id="luas_sekolah_lain" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[sekolah_lain]" id="kondisi_sekolah_lain" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Lainnya">
                    </div>
                  </div>
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Kesehatan</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Posyandu</span>
                      <input type="number" class="woy" name="posyandu" id="posyandu" min="0" aria-label="Jumlah Posyandu">
                      <input type="number" class="woy luas-fasos" name="luas_posyandu" id="luas_posyandu" step="0.01" min="0" placeholder="m&sup2;" aria-label="Luas Posyandu">
                      <input type="text" class="woy ff-kondisi" name="posyanduket" id="posyanduket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Posyandu">
                    </div>
                    <div class="ff-row">
                      <span>Klinik</span>
                      <input type="number" class="woy" name="klinik" id="klinik" min="0" aria-label="Jumlah Klinik">
                      <input type="number" class="woy luas-fasos" name="luas_klinik" id="luas_klinik" step="0.01" min="0" placeholder="m&sup2;" aria-label="Luas Klinik">
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[klinik]" id="kondisi_klinik" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Klinik">
                    </div>
                  </div>
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Lainnya</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Balai/Pertemuan</span>
                      <input type="number" class="woy" name="balai" id="balai" size="3" aria-label="Jumlah Balai/Pertemuan">
                      <input type="number" class="woy luas-fasos" value="" name="luas_balai" id="luas_balai" aria-label="Luas Balai/Pertemuan" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="balaiket" id="balaiket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Balai/Pertemuan">
                    </div>
                    <div class="ff-row">
                      <span>Pos Kamling</span>
                      <input type="number" class="woy" name="poskamling" id="poskamling" size="3" aria-label="Jumlah Pos Kamling">
                      <input type="number" class="woy luas-fasos" value="" name="luas_poskamling" id="luas_poskamling" aria-label="Luas Pos Kamling" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="poskamlingket" id="poskamlingket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Pos Kamling">
                    </div>
                    <div class="ff-row">
                      <span>Sanggar</span>
                      <input type="number" class="woy" name="sanggar" id="sanggar" size="3" aria-label="Jumlah Sanggar">
                      <input type="number" class="woy luas-fasos" value="" name="luas_sanggar" id="luas_sanggar" aria-label="Luas Sanggar" step="0.01" min="0" placeholder="m&sup2;">
                      <input type="text" class="woy ff-kondisi" name="sanggarket" id="sanggarket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Sanggar">
                    </div>
                  </div>
                </div>
                <div class="ff-total"><span>Total Luas Seluruhnya</span><input type="number" class="woy" id="total_luas_fasos" name="total_luas_fasos" value="0" readonly></div>
              </div>
              <div class="ff-col" hidden>
                <div class="ff-head3"><span>Fasum</span><span style="white-space: nowrap;">Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Keterangan</span></div>
                <div class="ff-row3"><span>Taman</span><input type="number" class="woy" name="taman" id="taman" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_taman" id="luas_taman" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="tamanket" id="tamanket" size="5" placeholder="Keterangan"></div>
                <div class="ff-row3"><span>Lapangan Olahraga</span><input type="number" class="woy" name="lapangan" id="lapangan" size="3"><input type="number" class="woy luas-fasum" value="" name="luas_lapangan" id="luas_lapangan" step="0.01" min="0" placeholder="m&sup2;"><input type="text" class="woy" name="lapanganket" id="lapanganket" size="5" placeholder="Keterangan"></div>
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
              <h6>Fasum/Prasarana Sarana Utilitas</h6>
              <p>Air minum, air limbah, jalan, drainase, persampahan, dan penerangan</p>
            </div>
          </div>
          <div class="kcard-body">
            <?php $this->load->view('_partials/komersil_jalan_drainase', ['rumahInfrastruktur' => null]); ?>
            <?php $this->load->view('_partials/komersil_air_sampah', ['rumahPrasarana' => null]); ?>
            <?php $this->load->view('_partials/komersil_utilitas', ['utilitasRumah' => null]); ?>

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

        <section class="kcard komersil-form-footer">
          <div class="kcard-body komersil-detail-actions">
            <button type="button" class="button-edit btn" id="btnTambah"><i class="fas fa-save"></i> Simpan</button>
          </div>
        </section>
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
        var musholla= $('#musholla').val().length;
        var balai= $('#balai').val().length;
        var gareja= $('#gareja').val().length;
        var lapangan= $('#lapangan').val().length;
        var lapanganket= $('#lapanganket').val().length;
        var paud= $('#paud').val().length;
        var tpa= $('#tpa').val().length;
        var poskamling= $('#poskamling').val().length;
        var tk= $('#tk').val().length;
        var mda= $('#mda').val().length;
        var posyandu= $('#posyandu').val().length;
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
        var tps3= $('#tps3').val().length;
        var sampah_lain= $('#sampah_lain').val().length;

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
    if (e.target.matches('.luas-fasos, .luas-fasum, .luas-psu')) hitungTotalLuas();
});

var unitRumahIds = ['type36', 'type45', 'type54', 'type48', 'type38', 'typelain', 'toko', 'ruko'];

function hitungTotalRumah() {
    var total = 0;
    unitRumahIds.forEach(function(id) {
        var el = document.getElementById(id);
        var v = el ? parseInt(el.value, 10) : 0;
        if (!isNaN(v)) total += v;
    });
    var target = document.getElementById('idJumlahRumah');
    if (target) target.value = total;
}
document.addEventListener('DOMContentLoaded', hitungTotalRumah);
unitRumahIds.forEach(function(id) {
    var el = document.getElementById(id);
    if (el) el.addEventListener('input', hitungTotalRumah);
});
</script>
