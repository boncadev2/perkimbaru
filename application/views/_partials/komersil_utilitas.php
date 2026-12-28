<?php
$cardPrasarana = [
    [
        'judul' => 'Utilitas',
        'kelas' => 'ff-utilitas-layout',
        'kelompok' => [
            [
                'judul' => '1. Proteksi Kebakaran',
                'jenis' => [
                    'proteksi_hydrant' => 'Hydrant',
                    'proteksi_apar' => 'APAR',
                    'proteksi_siamese' => 'Siamese',
                ],
                'kolom' => ['jumlah', 'kondisi'],
                'nama_lama' => 'Hydrant / APAR',
                'jumlah_lama' => 'hidrant_apar',
                'kondisi_lama' => 'hidrant_apar_kondisi',
            ],
            [
                'judul' => '2. Penerangan Jalan Umum',
                'jenis' => [
                    'lampu_pln' => 'Lampu Jalan PLN',
                    'lampu_solar_cell' => 'Lampu Jalan Solar Cell',
                ],
                'kolom' => ['jumlah', 'kondisi'],
            ],
        ],
    ],
    [
        'judul' => 'Ruang Terbuka',
        'kelas' => 'ff-ruang-terbuka-layout',
        'kelompok' => [
            [
                'judul' => '1. RTH/RTP',
                'jenis' => [
                    'taman_ekologis' => 'Taman Ekologis',
                    'taman_bermain' => 'Taman Bermain',
                ],
                'kolom' => ['jumlah', 'luas', 'kondisi'],
            ],
            [
                'judul' => '2. Lapangan Terbuka',
                'jenis' => [
                    'lap_olahraga' => 'Lapangan Olahraga',
                    'lap_multifungsi' => 'Lapangan Multifungsi',
                ],
                'kolom' => ['jumlah', 'luas', 'kondisi'],
            ],
        ],
    ],
];
$labelKolom = ['jumlah' => 'Jumlah', 'luas' => 'Luas (m²)', 'kondisi' => 'Kondisi'];
$sedangTambah = $utilitasRumah === null;
$bisaTambahPrasarana = $sedangTambah || cekAkses(15, 'is_update');
?>
<div class="komersil-card-prasarana">
  <?php foreach ($cardPrasarana as $card): ?>
    <section class="kcard">
      <div class="kcard-head bg-transparent border-bottom">
        <h6><?= html_escape($card['judul']) ?></h6>
      </div>
      <div class="kcard-body">
        <div class="ff-fasos-layout <?= $card['kelas'] ?><?= $sedangTambah ? ' is-editing' : '' ?>" data-fasos-picker="<?= $bisaTambahPrasarana ? 'edit' : 'view' ?>">
          <?php foreach ($card['kelompok'] as $kelompok): ?>
            <div class="ff-group">
              <div class="ff-head">
                <h6><?= html_escape($kelompok['judul']) ?></h6>
                <span></span>
                <?php foreach ($kelompok['kolom'] as $kolom): ?>
                  <span><?= $labelKolom[$kolom] ?></span>
                <?php endforeach; ?>
              </div>
              <?php foreach ($kelompok['jenis'] as $field => $jenis): ?>
                <div class="ff-row">
                  <span class="ff-prasarana-jenis"><?= html_escape($jenis) ?></span>
                  <?php foreach ($kelompok['kolom'] as $kolom): ?>
                    <?php
                    $name = $field . '_' . $kolom;
                    $value = $utilitasRumah->$name ?? '';
                    $label = html_escape($labelKolom[$kolom] . ' ' . $jenis);
                    ?>
                    <?php if ($kolom === 'kondisi'): ?>
                      <input type="text" class="woy ff-kondisi" name="<?= $name ?>" id="<?= $name ?>" maxlength="111"
                             aria-label="<?= $label ?>" placeholder="Kondisi" value="<?= html_escape($value) ?>"<?= $sedangTambah ? '' : ' disabled' ?>>
                    <?php else: ?>
                      <input <?= $kolom === 'luas' ? 'type="text" inputmode="decimal" data-komersil-area data-picker-area class="woy luas-psu"' : 'type="number" min="0" class="woy"' ?>
                             name="<?= $name ?>" id="<?= $name ?>"
                             aria-label="<?= $label ?>" value="<?= html_escape($value) ?>"<?= $sedangTambah ? '' : ' disabled' ?>>
                    <?php endif; ?>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
            <?php if (isset($kelompok['jumlah_lama'])): ?>
              <?php
              $jumlahLama = (int) ($utilitasRumah->{$kelompok['jumlah_lama']} ?? 0);
              $kondisiLama = (string) ($utilitasRumah->{$kelompok['kondisi_lama']} ?? '');
              ?>
              <?php if ($jumlahLama !== 0 || trim($kondisiLama) !== ''): ?>
                <div class="ff-row">
                  <span class="ff-prasarana-jenis"><?= html_escape($kelompok['nama_lama']) ?> (data lama)</span>
                  <span class="text-center"><?= $jumlahLama ?></span>
                  <span class="ff-kondisi"><?= html_escape($kondisiLama) ?></span>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endforeach; ?>
</div>
