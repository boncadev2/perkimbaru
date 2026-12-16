<?php
$perizinan = $this->config->item('komersil_perizinan');
$dokumen = $this->config->item('komersil_dokumen');
$sedangTambah = $rumahPerizinan === null;
$disabled = $sedangTambah ? '' : ' disabled';
$bisaLihatBerkas = !$sedangTambah && cekAkses(15, 'is_update');
$urlBerkas = $bisaLihatBerkas ? site_url('rumahKomersil/unduhDokumen/' . (int) $rumahPerizinan->id) . '/' : '';
$statusPerizinan = $rumahPerizinan->status_serah_terima ?? ($sedangTambah ? 'Pengajuan' : '');
$statusPsu = $rumahPerizinan->status_serah_terima_psu ?? ($sedangTambah ? 'Belum Serah Terima' : '');
$opsiPerizinan = array_unique(array_filter(['Pengajuan', 'Disetujui', $statusPerizinan], 'strlen'));
$opsiPsu = array_unique(array_filter(['Belum Serah Terima', 'Sudah Serah Terima', $statusPsu], 'strlen'));
$adaDokumen = false;
foreach ($dokumen as $kolom => $label) {
    if (!empty($rumahPerizinan->$kolom)) {
        $adaDokumen = true;
        break;
    }
}
?>
<section class="kcard" id="komersilPerizinan">
  <div class="kcard-head">
    <div class="kcard-icon"><i class="la la-file-contract"></i></div>
    <div>
      <h6>Perizinan</h6>
      <p>Status perizinan, nomor rekomendasi, PBG, SLF, dan serah terima</p>
    </div>
  </div>
  <div class="kcard-body">
    <div class="kgrid kgrid-3">
      <div class="kfield">
        <label for="idSerahTerima">Status Perizinan</label>
        <select class="woy" name="idSerahTerima" id="idSerahTerima"<?= $disabled ?>>
          <?php if ($statusPerizinan === ''): ?><option value="">Pilih status</option><?php endif; ?>
          <?php foreach ($opsiPerizinan as $opsi): ?>
            <option value="<?= html_escape($opsi) ?>"<?= $opsi === $statusPerizinan ? ' selected' : '' ?>><?= html_escape($opsi) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <?php foreach ($perizinan as $key => [$label, $suffix]): ?>
      <?php if ($key === 'serah_terima'): ?>
        <div class="mt-3" data-perizinan-kelompok="dokumen" data-tersimpan="<?= $adaDokumen ? '1' : '0' ?>" hidden>
          <button type="button" class="btn btn-outline-primary btn-sm komersil-perizinan-dokumen" data-toggle="modal" data-target="#modalUploadDokumen">
            <i class="la la-folder-open mr-1"></i> Dokumen Pendukung
          </button>
        </div>
        <div class="kgrid kgrid-3 mt-3" data-perizinan-kelompok="status_psu" hidden>
          <div class="kfield">
            <label for="idStatusSerahTerimaPsu">Status Serah Terima PSU</label>
            <select class="woy" name="idStatusSerahTerimaPsu" id="idStatusSerahTerimaPsu"<?= $disabled ?>>
              <?php if ($statusPsu === ''): ?><option value="">Pilih status</option><?php endif; ?>
              <?php foreach ($opsiPsu as $opsi): ?>
                <option value="<?= html_escape($opsi) ?>"<?= $opsi === $statusPsu ? ' selected' : '' ?>><?= html_escape($opsi) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      <?php endif; ?>

      <?php
      $tgl = 'tgl_' . $key;
      $no = 'no_' . $key;
      $file = 'file_' . $key;
      $adaData = !empty($rumahPerizinan->$tgl) || !empty($rumahPerizinan->$no) || !empty($rumahPerizinan->$file);
      ?>
      <div class="kgrid kgrid-3 mt-3" data-perizinan-kelompok="<?= $key ?>" data-tersimpan="<?= $adaData ? '1' : '0' ?>" hidden>
        <div class="kfield">
          <label for="idTgl<?= $suffix ?>">Tanggal <?= html_escape($label) ?></label>
          <input type="date" class="woy" id="idTgl<?= $suffix ?>" name="idTgl<?= $suffix ?>"
                 value="<?= html_escape($rumahPerizinan->$tgl ?? '') ?>"<?= $disabled ?>>
        </div>
        <div class="kfield">
          <label for="idNo<?= $suffix ?>">No. <?= html_escape($label) ?></label>
          <input type="text" class="woy" id="idNo<?= $suffix ?>" name="idNo<?= $suffix ?>" maxlength="255"
                 value="<?= html_escape($rumahPerizinan->$no ?? '') ?>"<?= $disabled ?>>
        </div>
        <div class="kfield">
          <label for="idFile<?= $suffix ?>">File <?= html_escape($label) ?></label>
          <div class="komersil-berkas-input">
            <input type="file" class="woy" id="idFile<?= $suffix ?>" name="idFile<?= $suffix ?>" accept=".pdf,.jpg,.jpeg,.png,.webp"<?= $disabled ?>>
            <a class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer"
               <?= $bisaLihatBerkas && !empty($rumahPerizinan->$file) ? 'href="' . html_escape($urlBerkas . $file . '/lihat') . '"' : 'hidden' ?>>Lihat File</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="modal fade" id="modalUploadDokumen" tabindex="-1" role="dialog" aria-labelledby="modalUploadDokumenLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold" id="modalUploadDokumenLabel">
          <i class="la la-folder-open mr-1 text-primary"></i> Dokumen Perizinan
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="kgrid">
          <?php foreach ($dokumen as $key => $label): ?>
            <div class="kfield">
              <label for="<?= $key ?>"><?= html_escape($label) ?></label>
              <div class="komersil-berkas-input">
                <input type="file" class="woy" id="<?= $key ?>" name="<?= $key ?>" accept=".pdf,.jpg,.jpeg,.png,.webp"<?= $disabled ?>>
                <a class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener noreferrer"
                   <?= $bisaLihatBerkas && !empty($rumahPerizinan->$key) ? 'href="' . html_escape($urlBerkas . $key . '/lihat') . '"' : 'hidden' ?>>Lihat File</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-sm" data-dismiss="modal">Selesai</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
    const card = document.getElementById('komersilPerizinan');
    const status = card.querySelector('#idSerahTerima');
    const psu = card.querySelector('#idStatusSerahTerimaPsu');
    const kelompok = card.querySelectorAll('[data-perizinan-kelompok]');

    function tampilkanPerizinan() {
        const disetujui = ['Disetujui', 'Sudah'].includes(status.value);
        const serahTerima = disetujui && (psu.value === 'Sudah Serah Terima' || status.value === 'Sudah');
        const tampil = {
            rekom: status.value !== '',
            pbg: disetujui,
            dokumen: disetujui,
            status_psu: status.value === 'Disetujui',
            serah_terima: serahTerima,
            slf: serahTerima,
            bast: serahTerima
        };
        kelompok.forEach(function (bagian) {
            bagian.hidden = bagian.dataset.tersimpan !== '1' && !tampil[bagian.dataset.perizinanKelompok];
        });
    }

    status.addEventListener('change', tampilkanPerizinan);
    psu.addEventListener('change', tampilkanPerizinan);
    tampilkanPerizinan();

    const formatPratinjau = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
    document.querySelectorAll('.komersil-berkas-input').forEach(function (kolom) {
        const input = kolom.querySelector('input');
        const lihat = kolom.querySelector('a');
        const urlTersimpan = lihat.getAttribute('href');
        let urlPratinjau;

        input.addEventListener('change', function () {
            if (urlPratinjau) URL.revokeObjectURL(urlPratinjau);
            const pilihan = input.files[0];
            urlPratinjau = pilihan && formatPratinjau.includes(pilihan.type) ? URL.createObjectURL(pilihan) : '';
            const href = pilihan ? urlPratinjau : urlTersimpan;
            if (href) lihat.href = href;
            else lihat.removeAttribute('href');
            lihat.hidden = !href;
        });
    });
})();
</script>
