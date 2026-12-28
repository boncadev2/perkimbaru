<?php
$jenisInfrastruktur = [
    'Jalan Lingkungan' => [
        'aspal' => ['Aspal', 'aspalkondisi', 'aspal_kondisi'],
        'beton' => ['Beton', 'betonkondisi', 'beton_kondisi'],
        'paving_blok' => ['Paving Block', 'paving_blok_kondisi', 'paving_blok_kondisi'],
        'tanah' => ['Tanah', 'tanahkondisi', 'tanah_kondisi'],
    ],
    'Drainase Lingkungan' => [
        'drainase_beton' => ['Drainase Beton', 'drainase_beton_kondisi', 'drainase_beton_kondisi'],
        'drainase_alami' => ['Drainase Alami', 'drainase_alami_kondisi', 'drainase_alami_kondisi'],
        'wilayah_tergenang' => ['Wilayah Tergenang', 'wilayah_tergenang_kondisi', 'wilayah_tergenang_kondisi'],
    ],
];
$sedangTambahInfrastruktur = $rumahInfrastruktur === null;
$bisaEditInfrastruktur = $sedangTambahInfrastruktur || cekAkses(15, 'is_update');
$disabledInfrastruktur = $sedangTambahInfrastruktur ? '' : ' disabled';
?>
<div class="ff-grid">
  <?php foreach ($jenisInfrastruktur as $judul => $jenisPerKelompok): ?>
    <div class="ff-col">
      <div class="ff-fasos-layout ff-jalan-drainase-layout<?= $sedangTambahInfrastruktur ? ' is-editing' : '' ?>" data-fasos-picker="<?= $bisaEditInfrastruktur ? 'edit' : 'view' ?>">
        <div class="ff-group">
          <div class="ff-head">
            <h6><?= html_escape($judul) ?></h6>
            <span>Panjang (m)</span><span>Luas (m²)</span><span>Kondisi</span>
          </div>
          <?php foreach ($jenisPerKelompok as $field => [$label, $inputKondisi, $kolomKondisi]): ?>
            <?php $kolomLuas = $field . '_luas'; ?>
            <div class="ff-row">
              <span><?= html_escape($label) ?></span>
              <input type="number" step="any" class="woy" name="<?= $field ?>" id="<?= $field ?>" placeholder="0"
                     aria-label="Panjang <?= html_escape($label) ?>" value="<?= html_escape($rumahInfrastruktur->$field ?? '') ?>"<?= $disabledInfrastruktur ?>>
              <input type="text" inputmode="decimal" data-komersil-area class="woy luas-psu" data-picker-area name="<?= $kolomLuas ?>" id="<?= $kolomLuas ?>" placeholder="0"
                     aria-label="Luas <?= html_escape($label) ?>" value="<?= html_escape($rumahInfrastruktur->$kolomLuas ?? '') ?>"<?= $disabledInfrastruktur ?>>
              <input type="text" class="woy ff-kondisi" name="<?= $inputKondisi ?>" id="<?= $inputKondisi ?>" placeholder="Kondisi"
                     aria-label="Kondisi <?= html_escape($label) ?>" value="<?= html_escape($rumahInfrastruktur->$kolomKondisi ?? '') ?>"<?= $disabledInfrastruktur ?>>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
