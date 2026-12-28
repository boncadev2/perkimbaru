<?php
if ($this->session->userdata('isLogin') != TRUE) {
    redirect('web');
}

$detail = $rumah[0];
$isServed = $detail->status_pelayanan === 'Terlayani';
$canEdit = cekAkses($isServed ? 28 : 27, 'is_update');
$gallery = [
    ['id' => 'fotoSebelum', 'title' => 'Foto Sebelum Penanganan', 'field' => 'photo_bencana', 'image' => 'outputgambar', 'input' => 'foto', 'post' => 'foto64'],
    ['id' => 'fotoSesudah', 'title' => 'Foto Sesudah Penanganan', 'field' => 'photo_selesai', 'image' => 'outputgambarselesai', 'input' => 'fotoselesai', 'post' => 'fotobaru64'],
];
$photoUploads = [];
$fundingSources = ['APBD KAB', 'APBD PROV', 'APBN', 'DAK', 'CSR'];
$treatments = [
    'Rehabilitas' => 'Rehabilitas',
    'Pembangunan kembali' => 'Pembangunan Kembali',
    'Subisidi Uang Sewa' => 'Subsidi Uang Sewa',
    'Relokasi/Pembangunan' => 'Relokasi/Pembangunan',
];
?>
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css?v=2') ?>">
<link rel="stylesheet" href="<?= base_url('assets/jquery/jquery-ui.css') ?>">
<script src="<?= base_url('assets/jquery/jquery-ui.js') ?>"></script>

<div class="main-panel">
    <div class="content rumah-form-page">
        <div class="container-fluid">
            <section class="rumah-form-hero">
                <div class="rumah-form-title">
                    <span class="rumah-form-title-icon"><i class="la la-exclamation-triangle" aria-hidden="true"></i></span>
                    <div>
                        <h1>Detail Rumah Terdampak Bencana</h1>
                        <p><?= html_escape($detail->nama ?? '') ?> &middot; <?= html_escape($detail->nama_desa ?? '') ?>, <?= html_escape($detail->nama_kecamatan ?? '') ?></p>
                    </div>
                </div>
                <div class="rumah-form-meta">
                    <span id="statusPelayananBadge" class="rumah-form-chip <?= $isServed ? 'rumah-form-chip-ok' : '' ?>"><?= html_escape($detail->status_pelayanan ?? '') ?></span>
                    <a class="rumah-form-chip" href="<?= base_url($isServed ? 'RumahTerdampakBencana/tangani' : 'RumahTerdampakBencana') ?>">
                        <i class="la la-arrow-left" aria-hidden="true"></i> <?= $isServed ? 'Daftar Sudah Ditangani' : 'Inventarisasi Rutena' ?>
                    </a>
                </div>
            </section>

            <div class="row rumah-form-media">
                <?php foreach ($gallery as $group): ?>
                    <?php
                    $files = $imageIds = $inputIds = [];
                    for ($index = 1; $index <= 4; $index++) {
                        $files[] = $detail->{$group['field'] . $index} ?? '';
                        $imageIds[] = $group['image'] . $index;
                        $inputIds[] = $group['input'] . $index;
                        $photoUploads[$group['post'] . $index] = ['image' => $group['image'] . $index, 'input' => $group['input'] . $index];
                    }
                    $this->load->view('_partials/housing_photo_card', [
                        'carouselId' => $group['id'],
                        'photoTitle' => $group['title'],
                        'photoIds' => $imageIds,
                        'photoFiles' => $files,
                        'photoInputs' => $canEdit ? $inputIds : [],
                    ]);
                    ?>
                <?php endforeach; ?>
            </div>

            <form id="idDataRumah">
                <section class="modern-card">
                    <div class="modern-card-header"><i class="la la-home" aria-hidden="true"></i><h2>Data Rumah</h2></div>
                    <div class="modern-card-body">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading">Identitas &amp; Data Rumah</h3>
                                <div class="form-group row">
                                    <input type="hidden" class="form-control form-control-sm" id="idData" value="<?= html_escape($detail->id_bencana ?? '') ?>" name="idData" >
                                    <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idRumah" value="<?= html_escape($detail->id_rumah ?? '') ?>" readonly name="idRumah">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idNamaPemilik" value="<?= html_escape($detail->nama ?? '') ?>" readonly name="idNamaPemilik" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idNik" value="<?= html_escape($detail->nik ?? '') ?>" readonly name="idNik">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idAlamat" value="<?= html_escape($detail->alamat ?? '') ?>" readonly name="idAlamat">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec" readonly>
                                            <option value="<?= html_escape($detail->id_kec ?? '') ?>" selected><?= html_escape($detail->nama_kecamatan ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" readonly >
                                            <option value="<?= html_escape($detail->id_desa ?? '') ?>" selected><?= html_escape($detail->nama_desa ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idRt" class="col-sm-4 col-form-label">RT</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idRt" value="<?= html_escape($detail->rt ?? '') ?>" readonly name="idRt" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idRw" class="col-sm-4 col-form-label">RW</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idRw" value="<?= html_escape($detail->rw ?? '') ?>" readonly name="idRw" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idImb" value="<?= html_escape($detail->imb ?? '') ?>" disabled name="idImb" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idSlf" value="<?= html_escape($detail->slf ?? '') ?>" disabled name="idSlf" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" readonly>
                                            <option value="<?= html_escape($detail->jenis ?? '') ?>" selected ><?= html_escape($detail->jenis ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Konstruksi</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi" readonly >
                                            <option value="<?= html_escape($detail->kontruksi ?? '') ?>" selected><?= html_escape($detail->kontruksi ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idHunian" name="idHunian" readonly >
                                            <option value="<?= html_escape($detail->hunian ?? '') ?>" selected><?= html_escape($detail->hunian ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idLuas" value="<?= html_escape($detail->luas ?? '') ?>" disabled  name="idLuas" readonly >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  readonly>
                                            <option value="<?= html_escape($detail->kondisi ?? '') ?>" selected><?= html_escape($detail->kondisi ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  readonly>
                                            <option value="<?= html_escape($detail->letak_lahan ?? '') ?>" selected><?= html_escape($detail->letak_lahan ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKepemilikan" class="col-sm-4 col-form-label">Kepemilikan </label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan" readonly >
                                            <option value="<?= html_escape($detail->kepemilikan ?? '') ?>" selected><?= html_escape($detail->kepemilikan ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJumlahKK" class="col-sm-4 col-form-label">Jumlah KK</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idJumlahKK" value="<?= html_escape($detail->jumlah_kk ?? '') ?>" readonly name="idJumlahKK">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJumlahJiwa" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idJumlahJiwa" value="<?= html_escape($detail->jumlah_jiwa ?? '') ?>" readonly name="idJumlahJiwa">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading">Kondisi Rumah</h3>
                                <div class="form-group row">
                                    <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="lat" value="<?= html_escape($detail->lat ?? '') ?>" readonly name="lat">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control"  id="lng" value="<?= html_escape($detail->longi ?? '') ?>" readonly name="lng">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idAtap" class="col-sm-4 col-form-label">Atap </label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class=" form-control form-control-sm" id="idAtap" name="idAtap" readonly>
                                            <!-- <option value="" disabled selected>Pilih Atap</option> -->
                                            <option value="<?= html_escape($detail->hitung_atap ?? '') ?>" selected><?= html_escape($detail->hitung_atap ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idLantai" class="col-sm-4 col-form-label">Lantai</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" readonly >
                                            <option value="<?= html_escape($detail->hitung_lantai ?? '') ?>" selected><?= html_escape($detail->hitung_lantai ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idDinding" class="col-sm-4 col-form-label">Dinding</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" readonly>
                                            <option value="<?= html_escape($detail->hitung_dinding ?? '') ?>" selected><?= html_escape($detail->hitung_dinding ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idHitungLuas" class="col-sm-4 col-form-label">Luas Bangunan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" readonly>
                                            <option value="<?= html_escape($detail->hitung_luas ?? '') ?>" selected><?=$rumah[0]->hitung_luas==1?'> 7.2 M2/Orang':'< 7.2 M2/Orang' ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idHitungSinitasi" class="col-sm-4 col-form-label">Sanitasi</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" readonly>
                                            <option value="<?= html_escape($detail->hitung_sanitasi ?? '') ?>" selected><?=$rumah[0]->hitung_sanitasi==1?'Memiliki Septik Tank':'Tidak Memiliki Septik Tank' ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idAirMinum" class="col-sm-4 col-form-label">Air Minum</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" readonly>
                                            <option value="<?= html_escape($detail->hitung_airminun ?? '') ?>" selected><?=$rumah[0]->hitung_airminun==1?'Memiliki Sumber Air Layak Minum':'Tidak Memiliki Sumber Air Layak Minum' ?></option>
                                        </select>
                                    </div>
                                </div>
                                <h3 class="rumah-form-subheading mt-4">Kejadian &amp; Penanganan</h3>
                                <div class="form-group row">
                                    <label for="idTahunKejadian" class="col-sm-4 col-form-label">Tanggal Kejadian</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idTahunKejadian" value="<?= html_escape($detail->tahun_kejadian ?? '') ?>" disabled name="idTahunKejadian">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJenisBencana" class="col-sm-4 col-form-label">Jenis Bencana</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idJenisBencana" name="idJenisBencana" disabled >
                                            <option value="<?= html_escape($detail->jenis_bencana ?? '') ?>" selected ><?= html_escape($detail->jenis_bencana ?? '') ?></option>
                                            <option value="Banjir">Banjir</option>
                                            <option value="Kebakaran">Kebakaran</option>
                                            <option value="Tanah Longsor">Tanah Longsor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKondisiEkonomi" class="col-sm-4 col-form-label">Kondisi Ekonomi</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKondisiEkonomi" name="idKondisiEkonomi" disabled >
                                            <option value="<?= html_escape($detail->kondisi_ekonomi ?? '') ?>" selected ><?= html_escape($detail->kondisi_ekonomi ?? '') ?></option>
                                            <option value="MBR">MBR</option>
                                            <option value="Non MBR">Non MBR</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idTingkatKerusakan" class="col-sm-4 col-form-label">Tingkat Kerusakan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idTingkatKerusakan" name="idTingkatKerusakan" disabled >
                                            <option value="<?= html_escape($detail->tingkat_kerusakan ?? '') ?>" selected ><?= html_escape($detail->tingkat_kerusakan ?? '') ?></option>
                                            <option value="Rusak Ringan">Rusak Ringan</option>
                                            <option value="Rusak Sedang">Rusak Sedang</option>
                                            <option value="Rusak Berat">Rusak Berat</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idPelayanan" class="col-sm-4 col-form-label">Rencana Penanganan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idPelayanan" name="idPelayanan" disabled >
                                            <option value="<?= html_escape($detail->pelayanan_diberikan ?? '') ?>" selected ><?= html_escape($detail->pelayanan_diberikan ?? '') ?></option>
                                            <option value="Rehabilitas">Rehabilitas</option>
                                            <option value="Pembangunan kembali">Pembangunan Kembali</option>
                                            <option value="Subisidi Uang Sewa">Subsidi Uang Sewa</option>
                                            <option value="Relokasi/Pembangunan">Relokasi/Pembangunan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idRencanTahunSpm" class="col-sm-4 col-form-label">Rencana Tahun SPM</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idRencanTahunSpm" value="<?= html_escape($detail->rencana_tahun_spm ?? '') ?>" disabled name="idRencanTahunSpm">
                                    </div>
                                </div>
                                <div class="form-group row ">
                                    <label for="idStatus" class="col-sm-4 col-form-label">Status Pelayanan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idStatus" name="idStatus" disabled>
                                            <option value="<?= html_escape($detail->status_pelayanan ?? '') ?>" selected ><?= html_escape($detail->status_pelayanan ?? '') ?></option>
                                            <option value="Terlayani">Terlayani</option>
                                            <option value="Belum Terlayani">Belum Terlayani</option>
                                        </select>
                                    </div>
                                </div>
                                <fieldset id="detailPenanganan"<?= $isServed ? '' : ' hidden' ?> disabled>
                                    <div class="form-group row">
                                        <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                        <div class="col-sm-8">
                                            <?php $funding = (string) ($detail->sumber_dana ?? ''); ?>
                                            <select class="form-control" id="idSumberDana" name="idSumberDana">
                                                <option value="">Pilih sumber dana</option>
                                                <?php if ($funding !== '' && !in_array($funding, $fundingSources, true)): ?>
                                                    <option selected><?= html_escape($funding) ?></option>
                                                <?php endif; ?>
                                                <?php foreach ($fundingSources as $source): ?>
                                                    <option<?= $funding === $source ? ' selected' : '' ?>><?= html_escape($source) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="idJumlahDana" class="col-sm-4 col-form-label">Jumlah Dana</label>
                                        <div class="col-sm-8">
                                            <input class="form-control" id="idJumlahDana" name="idJumlahDana" inputmode="numeric"
                                                   value="<?= $isServed && isset($detail->jumlah_dana) ? number_format((float) $detail->jumlah_dana, 0, ',', '.') : '' ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="idTahunTerlayani" class="col-sm-4 col-form-label">Tahun Terlayani</label>
                                        <div class="col-sm-8">
                                            <input class="form-control" id="idTahunTerlayani" name="idTahunTerlayani" value="<?= html_escape($detail->tahun_terlayani ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="idJenisPenanganan" class="col-sm-4 col-form-label">Jenis Penanganan</label>
                                        <div class="col-sm-8">
                                            <?php $treatment = (string) ($detail->jenis_penanganan ?? ''); ?>
                                            <select class="form-control" id="idJenisPenanganan" name="idJenisPenanganan">
                                                <option value="">Pilih jenis penanganan</option>
                                                <?php if ($treatment !== '' && !isset($treatments[$treatment])): ?>
                                                    <option selected><?= html_escape($treatment) ?></option>
                                                <?php endif; ?>
                                                <?php foreach ($treatments as $value => $label): ?>
                                                    <option value="<?= html_escape($value) ?>"<?= $treatment === $value ? ' selected' : '' ?>><?= html_escape($label) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                </section>
                <?php if ($canEdit): ?>
                    <section class="modern-card rumah-form-actions" aria-label="Aksi detail rumah">
                        <button type="button" class="btn rumah-form-button rumah-form-button-secondary" id="btnBatalBencana" hidden>Batal</button>
                        <button type="button" class="btn rumah-form-button" id="btnEdit"><i class="la la-edit" aria-hidden="true"></i> Edit</button>
                    </section>
                <?php endif; ?>
            </form>
        </div>
    </div>

<?php if ($canEdit): ?>
<script>
function encodeImageFileAsURL(input) {
    if (input.files.length) {
        input.closest('.carousel-item').querySelector('img').src = URL.createObjectURL(input.files[0]);
    }
}

$(function () {
    const form = document.getElementById('idDataRumah');
    const edit = $('#btnEdit');
    const status = $('#idStatus');
    const funding = $('#detailPenanganan');
    const cancel = $('#btnBatalBencana');
    const photoButtons = $('[data-change-photo]');
    const uploads = <?= json_encode($photoUploads, JSON_HEX_TAG) ?>;
    const editFields = $('#idJenisBencana, #idKondisiEkonomi, #idPelayanan, #idTingkatKerusakan, #idRencanTahunSpm, #idTahunKejadian, #idStatus');
    let editing = false;

    function updateFunding() {
        const served = status.val() === 'Terlayani';
        funding.prop({hidden: !served, disabled: !editing || !served});
    }

    function readPhoto(photo) {
        const input = document.getElementById(photo.input);
        const file = input.files[0];
        const source = file ? Promise.resolve(file) : fetch(document.getElementById(photo.image).src).then(function (response) {
            if (!response.ok) throw new Error('Foto gagal dimuat.');
            return response.blob();
        });
        return source.then(function (blob) {
            return new Promise(function (resolve, reject) {
                const reader = new FileReader();
                reader.onload = function () { resolve(reader.result); };
                reader.onerror = reject;
                reader.readAsDataURL(blob);
            });
        });
    }

    status.on('change', updateFunding);
    $('#idTahunKejadian').datepicker({dateFormat: 'yy-mm-dd'});
    $('#idRencanTahunSpm, #idTahunTerlayani').datepicker({dateFormat: 'yy'});
    $('#idJumlahDana').on('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });
    cancel.on('click', function () { window.location.reload(); });
    photoButtons.on('click', function () {
        $($(this).data('changePhoto')).find('.carousel-item.active input[type="file"]').trigger('click');
    });
    form.addEventListener('submit', event => event.preventDefault());

    edit.on('click', async function () {
        if (!editing) {
            editing = true;
            editFields.prop({disabled: false, required: true});
            funding.find(':input').prop('required', true);
            updateFunding();
            photoButtons.add(cancel).prop('hidden', false);
            edit.html('<i class="la la-save" aria-hidden="true"></i> Simpan');
            document.getElementById('idTahunKejadian').focus();
            return;
        }
        if (!form.reportValidity()) return;

        edit.prop('disabled', true).text('Menyimpan...');
        cancel.prop('disabled', true);
        photoButtons.prop('disabled', true);
        try {
            const data = new URLSearchParams(new FormData(form));
            if (funding.prop('disabled')) data.set('idJumlahDana', '');
            const photos = await Promise.all(Object.entries(uploads).map(async function ([key, photo]) {
                return [key, await readPhoto(photo)];
            }));
            photos.forEach(function ([key, value]) { data.set(key, value); });
            const response = await $.ajax({
                url: <?= json_encode(base_url('RumahTerdampakBencana/updateterdampakbencana'), JSON_HEX_TAG) ?>,
                method: 'POST',
                data: data.toString(),
                dataType: 'json'
            });
            if (!response.success) throw new Error('Penyimpanan gagal.');
            window.location.reload();
        } catch (error) {
            Swal.fire({icon: 'error', text: 'Data gagal disimpan. Periksa foto dan coba lagi.'});
        } finally {
            edit.prop('disabled', false).html('<i class="la la-save" aria-hidden="true"></i> Simpan');
            cancel.prop('disabled', false);
            photoButtons.prop('disabled', false);
        }
    });
});
</script>
<?php endif; ?>
