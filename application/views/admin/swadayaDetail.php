<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$detail = $rumah[0];
$canCreateAid = cekAkses(22, 'is_create');
$displayValue = static function ($value) {
    $value = trim((string) $value);
    return $value === '' ? '–' : $value;
};
$assessment = static function ($value, $positive, $negative) use ($displayValue) {
    if ((string) $value === '1') {
        return $positive;
    }
    if ((string) $value === '0') {
        return $negative;
    }
    return $displayValue($value);
};

$identity = [
    'ID Rumah' => $detail->id_rumah,
    'Nama Pemilik' => $detail->nama,
    'NIK' => $detail->nik,
    'Alamat' => $detail->alamat,
    'Kecamatan' => $detail->nama_kecamatan,
    'Desa' => $detail->nama_desa,
    'RT / RW' => $displayValue($detail->rt) . ' / ' . $displayValue($detail->rw),
    'Letak Lahan' => $detail->letak_lahan,
    'Kepemilikan' => $detail->kepemilikan,
    'Jumlah KK' => $detail->jumlah_kk,
    'Jumlah Jiwa' => $detail->jumlah_jiwa,
    'Lintang' => $detail->lat,
    'Bujur' => $detail->longi,
];
$building = [
    'No. IMB/PBG' => $detail->imb,
    'SLF' => $detail->slf,
    'Jenis Rumah' => $detail->jenis,
    'Jenis Konstruksi' => $detail->kontruksi,
    'Jenis Hunian' => $detail->hunian,
    'Perkiraan Luas' => $detail->luas === null || $detail->luas === '' ? '–' : $detail->luas . ' m²',
    'Kondisi Rumah' => $detail->kondisi,
    'Atap' => $detail->hitung_atap,
    'Lantai' => $detail->hitung_lantai,
    'Dinding' => $detail->hitung_dinding,
    'Luas per Orang' => $assessment($detail->hitung_luas, '> 7,2 m²/orang', '< 7,2 m²/orang'),
    'Sanitasi' => $assessment($detail->hitung_sanitasi, 'Memiliki tangki septik', 'Tidak memiliki tangki septik'),
    'Air Minum' => $assessment($detail->hitung_airminun, 'Memiliki sumber air layak minum', 'Tidak memiliki sumber air layak minum'),
    'Kelayakan' => 'RTLH',
];

$photos = [];
for ($index = 1; $index <= 4; $index++) {
    $file = basename((string) $detail->{'foto' . $index});
    if ($file !== '' && is_file(FCPATH . 'apigis/images/' . $file)) {
        $photos[] = ['number' => $index, 'url' => base_url('apigis/images/' . rawurlencode($file))];
    }
}
if (!$photos) {
    $photos[] = ['number' => null, 'url' => base_url('assets/img/rumah/noimage.jpeg')];
}

$this->load->view('_partials/map_assets');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">

<style>
    .rtlh-detail .carousel-inner img { cursor: default; }
    .rtlh-detail .rumah-form-title { min-width: 0; overflow-wrap: anywhere; }
    .rtlh-detail .rumah-form-button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
    .rtlh-detail .rumah-form-button:hover { text-decoration: none; }
    .rtlh-facts { margin: 0; }
    .rtlh-facts dd { margin-bottom: 0; }
    .rtlh-value {
        display: block;
        min-height: 38px;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        color: #334155;
        background: #f8fafc;
        font-size: 13px;
        overflow-wrap: anywhere;
    }
    .rtlh-aid-modal .modal-header { background: #fff7ed; border-bottom-color: #ffedd5; }
    .rtlh-aid-modal .modal-title { color: #111827; font-size: 16px; font-weight: 800; }
    .rtlh-aid-modal .modal-footer .btn { width: auto; }
    @media (max-width: 767px) {
        .rtlh-detail .register-form > .col-md-6 + .col-md-6 { margin-top: 12px; }
        .rtlh-detail .modern-card-body { padding: 14px; }
    }
</style>

<div class="main-panel">
    <div class="content rumah-form-page rtlh-detail">
        <div class="container-fluid">
            <header class="rumah-form-hero">
                <div class="rumah-form-title">
                    <span class="rumah-form-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                    <div>
                        <span class="rumah-form-eyebrow">Swadaya &middot; Kabupaten Kampar</span>
                        <h1>Detail Rumah Tidak Layak Huni</h1>
                        <p><?= html_escape($displayValue($detail->nama)) ?> &middot; <?= html_escape($displayValue($detail->nama_desa)) ?>, <?= html_escape($displayValue($detail->nama_kecamatan)) ?></p>
                    </div>
                </div>
                <div class="rumah-form-meta">
                    <span class="rumah-form-chip rumah-form-chip-bad"><i class="la la-exclamation-triangle" aria-hidden="true"></i> RTLH</span>
                    <span class="rumah-form-chip"><i class="la la-tag" aria-hidden="true"></i> <?= html_escape($displayValue($detail->id_rumah)) ?></span>
                </div>
            </header>

            <div class="row rumah-form-media">
                <div class="col-md-6">
                    <section class="modern-card">
                        <div class="modern-card-header">
                            <i class="la la-camera" aria-hidden="true"></i><h2>Foto Rumah Sebelum Bantuan</h2>
                        </div>
                        <div class="modern-card-body">
                            <div id="rtlhPhotos" class="carousel slide" data-interval="false">
                                <div class="carousel-inner">
                                    <?php foreach ($photos as $index => $photo): ?>
                                        <div class="carousel-item<?= $index === 0 ? ' active' : '' ?>">
                                            <img class="d-block w-100" src="<?= html_escape($photo['url']) ?>" width="500" height="350"
                                                 alt="<?= $photo['number'] ? 'Foto rumah ' . $photo['number'] : 'Belum ada foto rumah' ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($photos) > 1): ?>
                                    <a class="carousel-control-prev" href="#rtlhPhotos" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="sr-only">Sebelumnya</span>
                                    </a>
                                    <a class="carousel-control-next" href="#rtlhPhotos" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="sr-only">Berikutnya</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="col-md-6">
                    <section class="modern-card">
                        <div class="modern-card-header">
                            <i class="la la-map-marker" aria-hidden="true"></i><h2>Lokasi Rumah</h2>
                        </div>
                        <div class="modern-card-body">
                            <div id="map" aria-label="Peta lokasi rumah"></div>
                        </div>
                    </section>
                </div>
            </div>

            <section class="modern-card">
                <div class="modern-card-header">
                    <i class="la la-home" aria-hidden="true"></i><h2>Data Rumah</h2>
                </div>
                <div class="modern-card-body">
                    <div class="row register-form">
                        <?php foreach (['Identitas & Alamat' => $identity, 'Bangunan & Kelayakan' => $building] as $heading => $fields): ?>
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading"><?= html_escape($heading) ?></h3>
                                <dl class="rtlh-facts">
                                    <?php foreach ($fields as $label => $value): ?>
                                        <div class="form-group row">
                                            <dt class="col-sm-4 col-form-label"><?= html_escape($label) ?></dt>
                                            <dd class="col-sm-8"><span class="rtlh-value"><?= html_escape($displayValue($value)) ?></span></dd>
                                        </div>
                                    <?php endforeach; ?>
                                </dl>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <div class="modern-card rumah-form-actions">
                <a class="rumah-form-button rumah-form-button-secondary" href="<?= base_url('swadaya/rtlh') ?>">
                    <i class="la la-arrow-left" aria-hidden="true"></i> Kembali
                </a>
                <?php if ($canCreateAid): ?>
                    <button class="rumah-form-button" type="button" id="btnUpgrade" data-toggle="modal" data-target="#modalUpgradeRumah">
                        <i class="la la-plus-circle" aria-hidden="true"></i> Buat Bantuan
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($canCreateAid): ?>
            <div class="modal fade rtlh-aid-modal" id="modalUpgradeRumah" tabindex="-1" aria-labelledby="rtlh-aid-title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable">
                    <form class="modal-content" id="formUpgrade" action="<?= base_url('swadaya/postSwadaya') ?>" method="post">
                        <div class="modal-header">
                            <h2 id="rtlh-aid-title" class="modal-title">Buat Bantuan Rumah</h2>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="idRumah" value="<?= (int) $detail->id ?>">
                            <input type="hidden" name="idKategori" value="<?= html_escape($detail->kategori) ?>">
                            <p><?= html_escape($displayValue($detail->nama)) ?> &middot; <?= html_escape($displayValue($detail->id_rumah)) ?></p>
                            <div class="form-group">
                                <label for="idSumberDana">Sumber Dana</label>
                                <select class="form-control" id="idSumberDana" name="idSumberDana" required>
                                    <option value="">Pilih sumber dana</option>
                                    <option value="APBD Kab">APBD Kab</option>
                                    <option value="APBD Prov">APBD Prov</option>
                                    <option value="APBN">APBN</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="idProgram">Program</label>
                                <select class="form-control" id="idProgram" name="idProgram" required disabled>
                                    <option value="">Pilih program</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="idJenisSwadaya">Jenis Swadaya</label>
                                <select class="form-control" id="idJenisSwadaya" name="idJenisSwadaya" required disabled>
                                    <option value="">Pilih jenis swadaya</option>
                                    <option value="Peningkatan Kualitas">Peningkatan Kualitas</option>
                                    <option value="Pembangunan Baru">Pembangunan Baru</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="jumlahDana">Jumlah Dana (Rp)</label>
                                <input class="form-control" id="jumlahDana" name="jumlahDana" inputmode="numeric" required>
                            </div>
                            <div class="form-group">
                                <label for="idTahun">Tahun Dibangun</label>
                                <input class="form-control" id="idTahun" name="idTahun" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" placeholder="YYYY" required>
                            </div>
                            <p id="rtlh-aid-error" class="mb-0 text-danger" role="alert" hidden></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn rumah-form-button rumah-form-button-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn rumah-form-button" id="btnSimpan">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

<script>
$(function () {
    const coords = PerkimMap.coordinates(
        <?= json_encode($detail->lat, JSON_HEX_TAG) ?>,
        <?= json_encode($detail->longi, JSON_HEX_TAG) ?>
    );
    const map = PerkimMap.satellite('map', coords, coords ? 21 : 13);
    PerkimMap.bindLocation(map, coords, {
        photo: <?= json_encode($photos[0]['number'] ? $photos[0]['url'] : null, JSON_HEX_TAG) ?>
    });

    const form = document.getElementById('formUpgrade');
    if (!form) return;

    const funding = form.elements.idSumberDana;
    const program = form.elements.idProgram;
    const work = form.elements.idJenisSwadaya;
    const amount = form.elements.jumlahDana;
    const save = document.getElementById('btnSimpan');
    const error = document.getElementById('rtlh-aid-error');
    const programByFunding = {
        'APBD Kab': ['-'],
        'APBD Prov': ['Reguler', 'Bankeu'],
        'APBN': ['Reguler', 'DAK', 'Loan BSPS', 'Loan BPPS']
    };

    funding.addEventListener('change', function () {
        const choices = programByFunding[funding.value] || [];
        program.replaceChildren(new Option('Pilih program', ''), ...choices.map(value => new Option(value, value)));
        program.disabled = !choices.length;
        work.value = '';
        work.disabled = true;
    });

    program.addEventListener('change', function () {
        work.value = '';
        work.disabled = !program.value;
    });

    amount.addEventListener('input', function () {
        amount.value = amount.value.replace(/[^0-9]/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });

    $(form).on('submit', function (event) {
        event.preventDefault();
        if (save.disabled) return;
        save.disabled = true;
        error.hidden = true;

        $.ajax({ url: form.action, method: 'POST', data: $(form).serialize(), dataType: 'json' })
            .done(function (response) {
                if (response.success && response.redirect) {
                    window.location.href = response.redirect;
                    return;
                }
                error.textContent = response.message || 'Data bantuan gagal disimpan.';
                error.hidden = false;
            })
            .fail(function (request) {
                error.textContent = request.responseJSON?.message || 'Data bantuan gagal disimpan.';
                error.hidden = false;
            })
            .always(function () {
                save.disabled = false;
            });
    });
});
</script>
