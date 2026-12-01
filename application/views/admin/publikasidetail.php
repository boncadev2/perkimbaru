<?php
$item = $publikasi[0];
$fileName = $item->file;
$fileUrl = base_url('apigis/images/') . rawurlencode($fileName);
$isDownloadOnly = (bool) preg_match('/\.(doc|docx|xls|xlsx)$/i', $fileName);
?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>
    .publikasi-detail-page { color: #18212f; }
    .publikasi-detail-hero, .publikasi-detail-card, .publikasi-detail-actions { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .publikasi-detail-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .publikasi-detail-title { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .publikasi-detail-icon { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; width: 44px; height: 44px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 23px; }
    .publikasi-detail-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .publikasi-detail-title p { margin: 0; color: #64748b; font-size: 13px; }
    .publikasi-detail-back { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 12px; color: #475569; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-decoration: none !important; }
    .publikasi-detail-back:hover { color: #0f766e; border-color: #5eead4; }
    .publikasi-detail-layout { display: grid; grid-template-columns: minmax(0, 1fr); gap: 18px; }
    .publikasi-detail-card-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 17px 20px; border-bottom: 1px solid #e7edf3; }
    .publikasi-detail-card-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .publikasi-detail-card-header span { color: #64748b; font-size: 12px; overflow-wrap: anywhere; }
    .publikasi-detail-meta { display: grid; grid-template-columns: 1.6fr 1fr .65fr; gap: 20px; padding: 4px 20px 18px; }
    .publikasi-detail-field { padding: 14px 0; border-right: 1px solid #eef2f6; }
    .publikasi-detail-field:last-child { border-right: 0; }
    .publikasi-detail-label { display: block; margin-bottom: 6px; color: #64748b; font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .publikasi-detail-field .form-control { min-height: 38px; color: #243447; border-color: #cbd5e1; font-size: 14px; }
    .publikasi-detail-description { padding: 16px 20px 20px; color: #475569; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; }
    .publikasi-detail-editor { display: none; padding: 16px 20px 20px; }
    .publikasi-detail-upload { display: none; padding: 0 20px 18px; }
    .publikasi-detail-file { display: flex; align-items: center; gap: 12px; padding: 15px 20px; }
    .publikasi-detail-file-icon { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; width: 38px; height: 38px; color: #0f766e; background: #f0fdfa; border-radius: 7px; font-size: 20px; }
    .publikasi-detail-file a { color: #0f766e; font-size: 13px; font-weight: 600; overflow-wrap: anywhere; }
    .publikasi-detail-viewer { padding: 0 20px 20px; }
    .publikasi-detail-viewer iframe { display: block; width: 100%; height: min(68vh, 720px); min-height: 430px; border: 1px solid #e2e8f0; border-radius: 6px; background: #f8fafc; }
    .publikasi-detail-actions { display: flex; justify-content: flex-end; gap: 8px; padding: 12px 20px; }
    .publikasi-detail-actions .btn { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; border-radius: 6px; font-size: 13px; }
    .publikasi-detail-actions .button-edit { color: #fff; background: #0f766e; border-color: #0f766e; }
    .publikasi-detail-actions .button-delete { color: #b91c1c; background: #fff; border-color: #fecaca; }
    @media (max-width: 767px) { .publikasi-detail-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .publikasi-detail-meta { grid-template-columns: 1fr; gap: 0; } .publikasi-detail-field { border-right: 0; border-bottom: 1px solid #eef2f6; } .publikasi-detail-field:last-child { border-bottom: 0; } .publikasi-detail-viewer iframe { height: 56vh; min-height: 320px; } .publikasi-detail-actions { justify-content: stretch; } .publikasi-detail-actions .btn { flex: 1; justify-content: center; } }
</style>

<div class="main-panel">
    <div class="content publikasi-detail-page">
        <div class="container-fluid">
            <section class="publikasi-detail-hero">
                <div class="publikasi-detail-title"><span class="publikasi-detail-icon"><i class="la la-book"></i></span><div><h5>Detail Publikasi</h5><p>Tinjau dan kelola informasi publikasi.</p></div></div>
                <a class="publikasi-detail-back" href="<?= base_url('Publikasi') ?>"><i class="la la-arrow-left"></i> Kembali</a>
            </section>

            <form id="formpublikasi" enctype="multipart/form-data">
                <input type="hidden" name="id_publikasi" id="id_publikasi" value="<?= html_escape($item->id_publikasi) ?>">
                <input type="hidden" name="filelama" id="filelama" value="<?= html_escape($fileName) ?>">
                <div class="publikasi-detail-layout">
                    <section class="publikasi-detail-card">
                        <div class="publikasi-detail-card-header"><strong>Informasi Publikasi</strong><span>Metadata</span></div>
                        <div class="publikasi-detail-meta">
                            <div class="publikasi-detail-field"><label class="publikasi-detail-label" for="judul">Judul Publikasi</label><input type="text" class="form-control" name="judul" id="judul" value="<?= html_escape($item->judul) ?>" disabled></div>
                            <div class="publikasi-detail-field"><label class="publikasi-detail-label" for="penulis">Penulis</label><input type="text" class="form-control" name="penulis" id="penulis" value="<?= html_escape($item->penulis) ?>" disabled></div>
                            <div class="publikasi-detail-field"><label class="publikasi-detail-label" for="tahun">Tahun</label><input type="text" class="form-control" name="tahun" id="tahun" value="<?= html_escape($item->tahun) ?>" disabled></div>
                        </div>
                    </section>

                    <section class="publikasi-detail-card">
                        <div class="publikasi-detail-card-header"><strong>Deskripsi Publikasi</strong><span>Ringkasan</span></div>
                        <div id="des" class="publikasi-detail-description"><?= nl2br(html_escape(strip_tags($item->deskripsi))) ?></div>
                        <div id="editor-wrap" class="publikasi-detail-editor"><textarea id="deskripsi" name="deskripsi" class="form-control"><?= html_escape($item->deskripsi) ?></textarea></div>
                        <div id="collampiran" class="publikasi-detail-upload"><label class="publikasi-detail-label" for="lampiran">Ganti Lampiran</label><input type="file" class="form-control" name="lampiran" id="lampiran"></div>
                    </section>

                    <section class="publikasi-detail-card" id="lampiran-card">
                        <div class="publikasi-detail-card-header"><strong>Lampiran Publikasi</strong><span><?= html_escape($fileName) ?></span></div>
                        <?php if ($isDownloadOnly): ?>
                            <div class="publikasi-detail-file"><span class="publikasi-detail-file-icon"><i class="la la-download"></i></span><a href="<?= html_escape($fileUrl) ?>" target="_blank" rel="noopener">Unduh <?= html_escape($fileName) ?></a></div>
                        <?php else: ?>
                            <div class="publikasi-detail-viewer"><iframe src="<?= html_escape($fileUrl) ?>" title="Pratinjau <?= html_escape($item->judul) ?>" allowfullscreen></iframe></div>
                        <?php endif; ?>
                    </section>

                    <?php if (cekAkses(39, 'is_update')): ?>
                        <div class="publikasi-detail-actions">
                            <button type="button" class="button-delete btn" id="btnHapus" value="<?= html_escape($item->id_publikasi) ?>"><i class="la la-trash"></i> Hapus</button>
                            <button type="button" class="btn btn-light" id="btnBatal" style="display:none;"><i class="la la-times"></i> Batal</button>
                            <button type="button" class="button-edit btn" id="btnEdit" value="0"><i class="la la-edit"></i> Edit Data</button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

<script>
$(document).ready(function () { $('#tahun').datepicker({ dateFormat: 'yy' }); });

$('#btnEdit').on('click', function (event) {
    event.preventDefault();
    var button = $(this);
    if (button.val() === '0') {
        button.html('<i class="la la-save"></i> Simpan').val('1');
        $('#formpublikasi :input').prop('disabled', false);
        $('#des').hide();
        $('#editor-wrap, #collampiran, #btnBatal').show();
        $('#btnHapus, #lampiran-card').hide();
        initialiseEditor();
        return;
    }

    if (!$('#judul').val().trim()) return showError('Isi judul publikasi.');
    if (!$('#deskripsi').val().trim()) return showError('Isi deskripsi.');
    if (!$('#penulis').val().trim()) return showError('Isi penulis.');
    if (!$('#tahun').val().trim()) return showError('Pilih tahun.');
    $.ajax({ url: '<?= base_url('publikasi/updatepublikasi') ?>', type: 'POST', data: new FormData(document.getElementById('formpublikasi')), processData: false, contentType: false })
        .done(function (response) { var data = typeof response === 'string' ? JSON.parse(response) : response; if (data.success) location.reload(); else showError(data.message || 'Gagal menyimpan data.'); });
});

$('#btnBatal').on('click', function () { location.reload(); });
$('#btnHapus').on('click', function (event) {
    event.preventDefault();
    var id = this.value;
    Swal.fire({ text: 'Hapus data?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#0f766e', cancelButtonColor: '#b91c1c', confirmButtonText: 'Ya, hapus sekarang!' }).then(function (result) {
        if (!result.value) return;
        $.post('<?= base_url('publikasi/hapuspublikasidata') ?>', { id: id }, function (response) { location.href = JSON.parse(response).redirect; });
    });
});
function showError(text) { Swal.fire({ icon: 'error', text: text }); }
function initialiseEditor() { if (tinymce.get('deskripsi')) return; tinymce.init({ selector: '#deskripsi', plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount', toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline | link image media table | align | numlist bullist | removeformat', setup: function (editor) { editor.on('change', function () { editor.save(); }); } }); }
</script>
