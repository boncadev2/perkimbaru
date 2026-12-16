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

        <?php $this->load->view('_partials/komersil_perizinan_detail', ['rumahPerizinan' => $rumah[0]]); ?>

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
                  <span class="ksuffix">m&sup2;</span>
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
                <label for="idJumlahRumah">Jumlah Rumah Keseluruhan</label>
                <div class="kfield-row">
                  <div class="grow"><input type="number" class="woy" value="<?=$rumah[0]->jumlah_rumah_keseluruhan ?>" name="idJumlahRumah" id="idJumlahRumah" readonly disabled></div>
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
                <div class="kfield">
                  <label for="toko">Toko</label>
                  <input type="number" class="woy" name="toko" id="toko" value="<?= (int) $rumah[0]->toko ?>" disabled>
                  <input type="hidden" name="tokoket" id="tokoket" value="<?= html_escape($rumah[0]->toko_ket ?? '') ?>">
                </div>
                <div class="kfield">
                  <label for="ruko">Ruko</label>
                  <input type="number" class="woy" name="ruko" id="ruko" value="<?= (int) $rumah[0]->ruko ?>" disabled>
                  <input type="hidden" name="rukoket" id="rukoket" value="<?= html_escape($rumah[0]->ruko_ket ?? '') ?>">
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
                <?php $kondisiFasos = json_decode($rumah[0]->kondisi_fasos ?? '{}', true) ?: []; ?>
                <div class="ff-fasos-layout" data-fasos-picker="<?= cekAkses(15, 'is_update') ? 'edit' : 'view' ?>">
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Ibadah</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Masjid</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->masjid ?>" name="masjid" id="masjid" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_masjid ?? '') ?>" name="luas_masjid" id="luas_masjid" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[masjid]" id="kondisi_masjid" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Masjid" value="<?= html_escape($kondisiFasos['masjid'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Mushollah</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->mushalla ?>" name="musholla" id="musholla" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_musholla ?? '') ?>" name="luas_musholla" id="luas_musholla" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[musholla]" id="kondisi_musholla" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Mushollah" value="<?= html_escape($kondisiFasos['musholla'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Gereja</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->gareja ?>" name="gareja" id="gareja" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_gareja ?? '') ?>" name="luas_gareja" id="luas_gareja" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[gareja]" id="kondisi_gareja" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Gereja" value="<?= html_escape($kondisiFasos['gareja'] ?? '') ?>" disabled>
                    </div>
                  </div>
                  <div class="ff-col ff-group ff-fasos-school">
                    <div class="ff-head">
                      <h6>Sekolah</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Paud</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->paud ?>" name="paud" id="paud" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_paud ?? '') ?>" name="luas_paud" id="luas_paud" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[paud]" id="kondisi_paud" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Paud" value="<?= html_escape($kondisiFasos['paud'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>TK</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->tk ?>" name="tk" id="tk" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_tk ?? '') ?>" name="luas_tk" id="luas_tk" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[tk]" id="kondisi_tk" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi TK" value="<?= html_escape($kondisiFasos['tk'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>SD</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->sd ?>" name="sd" id="sd" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_sd ?? '') ?>" name="luas_sd" id="luas_sd" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[sd]" id="kondisi_sd" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SD" value="<?= html_escape($kondisiFasos['sd'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>SMU/K</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->smu ?>" name="smu" id="smu" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_smu ?? '') ?>" name="luas_smu" id="luas_smu" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[smu]" id="kondisi_smu" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SMU/K" value="<?= html_escape($kondisiFasos['smu'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>TPA</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->tpa ?>" name="tpa" id="tpa" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_tpa ?? '') ?>" name="luas_tpa" id="luas_tpa" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[tpa]" id="kondisi_tpa" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi TPA" value="<?= html_escape($kondisiFasos['tpa'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>MDA</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->mda ?>" name="mda" id="mda" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_mda ?? '') ?>" name="luas_mda" id="luas_mda" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[mda]" id="kondisi_mda" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi MDA" value="<?= html_escape($kondisiFasos['mda'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>SMP</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->smp ?>" name="smp" id="smp" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_smp ?? '') ?>" name="luas_smp" id="luas_smp" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[smp]" id="kondisi_smp" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi SMP" value="<?= html_escape($kondisiFasos['smp'] ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Lainnya</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->sekolah_lain ?>" name="sekolah_lain" id="sekolah_lain" size="3" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_sekolah_lain ?? '') ?>" name="luas_sekolah_lain" id="luas_sekolah_lain" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[sekolah_lain]" id="kondisi_sekolah_lain" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Lainnya" value="<?= html_escape($kondisiFasos['sekolah_lain'] ?? '') ?>" disabled>
                    </div>
                  </div>
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Kesehatan</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Posyandu</span>
                      <input type="number" class="woy" name="posyandu" id="posyandu" min="0" aria-label="Jumlah Posyandu" value="<?= (int) ($rumah[0]->posyandu ?? 0) ?>" disabled>
                      <input type="number" class="woy luas-fasos" name="luas_posyandu" id="luas_posyandu" step="0.01" min="0" placeholder="m&sup2;" aria-label="Luas Posyandu" value="<?= html_escape($rumah[0]->luas_posyandu ?? '') ?>" disabled>
                      <input type="text" class="woy ff-kondisi" name="posyanduket" id="posyanduket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Posyandu" value="<?= html_escape($rumah[0]->posyandu_ket ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Klinik</span>
                      <input type="number" class="woy" name="klinik" id="klinik" min="0" aria-label="Jumlah Klinik" value="<?= (int) ($rumah[0]->klinik ?? 0) ?>" disabled>
                      <input type="number" class="woy luas-fasos" name="luas_klinik" id="luas_klinik" step="0.01" min="0" placeholder="m&sup2;" aria-label="Luas Klinik" value="<?= html_escape($rumah[0]->luas_klinik ?? '') ?>" disabled>
                      <input type="text" class="woy ff-kondisi" name="kondisi_fasos[klinik]" id="kondisi_klinik" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Klinik" value="<?= html_escape($kondisiFasos['klinik'] ?? '') ?>" disabled>
                    </div>
                  </div>
                  <div class="ff-col ff-group">
                    <div class="ff-head">
                      <h6>Fasilitas Lainnya</h6>
                      <span>Jumlah (Unit)</span><span>Luas (m&sup2;)</span><span>Kondisi / Ket</span>
                    </div>
                    <div class="ff-row">
                      <span>Balai/Pertemuan</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->balai_gedung ?>" name="balai" id="balai" size="3" aria-label="Jumlah Balai/Pertemuan" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_balai ?? '') ?>" name="luas_balai" id="luas_balai" aria-label="Luas Balai/Pertemuan" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="balaiket" id="balaiket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Balai/Pertemuan" value="<?= html_escape($rumah[0]->balai_gedung_ket ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Pos Kamling</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->pos_kamling ?>" name="poskamling" id="poskamling" size="3" aria-label="Jumlah Pos Kamling" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_poskamling ?? '') ?>" name="luas_poskamling" id="luas_poskamling" aria-label="Luas Pos Kamling" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="poskamlingket" id="poskamlingket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Pos Kamling" value="<?= html_escape($rumah[0]->pos_kamling_ket ?? '') ?>" disabled>
                    </div>
                    <div class="ff-row">
                      <span>Sanggar</span>
                      <input type="number" class="woy" value="<?=$rumah[0]->sanggar ?>" name="sanggar" id="sanggar" size="3" aria-label="Jumlah Sanggar" disabled>
                      <input type="number" class="woy luas-fasos" value="<?= html_escape($rumah[0]->luas_sanggar ?? '') ?>" name="luas_sanggar" id="luas_sanggar" aria-label="Luas Sanggar" step="0.01" min="0" placeholder="m&sup2;" disabled>
                      <input type="text" class="woy ff-kondisi" name="sanggarket" id="sanggarket" maxlength="111" placeholder="Kondisi / Ket" aria-label="Kondisi Sanggar" value="<?= html_escape($rumah[0]->sanggar_ket ?? '') ?>" disabled>
                    </div>
                  </div>
                </div>
                <div class="ff-total"><span>Total Luas Seluruhnya</span><input type="number" class="woy" id="total_luas_fasos" name="total_luas_fasos" value="0" readonly></div>
              </div>
              <div class="ff-col" hidden>
                <div class="ff-head"><span>Fasum</span><span style="white-space: nowrap;">Jumlah (Unit)</span><span>Luas (m&sup2;)</span></div>
                <div class="ff-row"><span>Taman</span><input type="number" class="woy" value="<?=$rumah[0]->taman ?>" name="taman" id="taman" size="3" disabled><input type="number" class="woy luas-fasum" value="<?= html_escape($rumah[0]->luas_taman ?? '') ?>" name="luas_taman" id="luas_taman" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="tamanket" id="tamanket" value="<?=$rumah[0]->taman_kondisi ?>"></div>
                <div class="ff-row"><span>Lapangan Olahraga</span><input type="number" class="woy" value="<?=$rumah[0]->lap_olah_raga ?>" name="lapangan" id="lapangan" size="3" disabled><input type="number" class="woy luas-fasum" value="<?= html_escape($rumah[0]->luas_lapangan ?? '') ?>" name="luas_lapangan" id="luas_lapangan" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="lapanganket" id="lapanganket" value="<?=$rumah[0]->lap_olah_raga_ket ?>"></div>
                <div class="ff-row"><span>Lainnya</span><input type="number" class="woy" value="<?=$rumah[0]->fasum_lain ?>" name="fasumlain" id="fasumlain" size="3" disabled><input type="number" class="woy luas-fasum" value="<?= html_escape($rumah[0]->luas_fasumlain ?? '') ?>" name="luas_fasumlain" id="luas_fasumlain" step="0.01" min="0" placeholder="m&sup2;" disabled><input type="hidden" name="fasumlainket" id="fasumlainket" value="<?=$rumah[0]->fasum_lain_ket ?>"></div>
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
            <?php $this->load->view('_partials/komersil_jalan_drainase', ['rumahInfrastruktur' => $rumah[0]]); ?>
            <?php $this->load->view('_partials/komersil_air_sampah', ['rumahPrasarana' => $rumah[0]]); ?>
            <?php $this->load->view('_partials/komersil_utilitas', ['utilitasRumah' => $rumah[0]]); ?>

            <div class="ff-total" style="margin-top: 10px;"><span>Total Luas Infrastruktur Keseluruhan (m²)</span><input type="number" class="woy" id="total_luas_psu" name="total_luas_psu" value="0" readonly></div>
          </div>
        </section>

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

        <section class="kcard komersil-form-footer">
          <div class="kcard-body komersil-detail-actions">
            <button type="button" class="button-cetak btn" id="btnCetak">
              <i class="fas fa-print"></i> Cetak
            </button>
            <?php if (cekAkses(15, 'is_update')): ?>
              <button type="button" class="button-edit btn" data-id="0" id="btnEdit">
                <i class="fas fa-pencil"></i> Edit
              </button>
            <?php endif; ?>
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
                    $('#formkomersil [data-fasos-picker="edit"]').addClass('is-editing');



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
const isianJumlahRumah = ['type36', 'type45', 'type54', 'type48', 'type38', 'typelain', 'toko', 'ruko'];
document.getElementById('formkomersil').addEventListener('input', function(e) {
    if (isianJumlahRumah.includes(e.target.id)) {
        document.getElementById('idJumlahRumah').value = isianJumlahRumah.reduce(function(total, id) {
            return total + (parseInt(document.getElementById(id).value, 10) || 0);
        }, 0);
    }
    if (e.target.matches('.luas-fasos, .luas-fasum, .luas-psu')) hitungTotalLuas();
});
</script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=2.2') ?>"></script>
