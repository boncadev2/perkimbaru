<?php
$kelompokPrasarana = [
    'Air Bersih Layak' => [
        'sumur_gali' => 'Sumur Gali',
        'sumur_bor' => 'Sumur Bor',
        'pdam' => 'PDAM',
        'airlainya' => 'Air Bersih Lainnya',
    ],
    'Air Bersih Tidak Layak' => [
        'sungai' => 'Sungai',
        'danau' => 'Danau',
    ],
    'Air Limbah' => [
        'limbah_septiktenk' => 'Septik Tank Pribadi',
        'limbah_ipal' => 'IPAL Komunal',
        'limbah_lainnya' => 'Lainnya',
    ],
    'Persampahan' => [
        'bak_sampah' => 'Bak Sampah Umum',
        'tps3' => 'TPS3R',
        'sampah_lain' => 'Lainnya',
    ],
];
$sedangTambahPrasarana = $rumahPrasarana === null;
$bisaEditPrasarana = $sedangTambahPrasarana || cekAkses(15, 'is_update');
$disabledPrasarana = $sedangTambahPrasarana ? '' : ' disabled';
$satuanPrasarana = json_decode($rumahPrasarana->satuan_prasarana ?? '{}', true) ?: [];
?>
<div class="ff-group">
  <div class="ff-grid">
    <?php foreach ($kelompokPrasarana as $judul => $jenis): ?>
      <div class="ff-col">
        <div class="ff-fasos-layout ff-satuan-layout<?= $sedangTambahPrasarana ? ' is-editing' : '' ?>" data-fasos-picker="<?= $bisaEditPrasarana ? 'edit' : 'view' ?>">
          <div class="ff-group">
            <div class="ff-head">
              <h6><?= html_escape($judul) ?></h6>
              <span>Jumlah</span><span>Kondisi / Ket</span>
            </div>
            <?php foreach ($jenis as $field => $label): ?>
              <div class="ff-row">
                <span><?= html_escape($label) ?></span>
                <input type="number" min="0" class="woy" name="<?= $field ?>" id="<?= $field ?>"
                       aria-label="Jumlah <?= html_escape($label) ?>" value="<?= html_escape($rumahPrasarana->$field ?? '') ?>"<?= $disabledPrasarana ?>>
                <input type="text" class="woy" name="<?= $field ?>_satuan" id="<?= $field ?>_satuan" maxlength="111" placeholder="Kondisi"
                       aria-label="Kondisi atau keterangan <?= html_escape($label) ?>" value="<?= html_escape($satuanPrasarana[$field] ?? '') ?>"<?= $disabledPrasarana ?>>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
