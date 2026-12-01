<?php
if ($this->session->userdata('isLogin') != TRUE) {
    redirect('web');
}

$document = $bank[0];
$fileName = $document->file;
$fileUrl = base_url('apigis/images/') . rawurlencode($fileName);
$isDownloadOnly = (bool) preg_match('/\.(doc|docx|xls|xlsx)$/i', $fileName);
?>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<style>
    .bankdocument-page { color: #18212f; }
    .bankdocument-hero, .bankdocument-card { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .bankdocument-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .bankdocument-title { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .bankdocument-icon { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; width: 44px; height: 44px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 23px; }
    .bankdocument-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .bankdocument-title p { margin: 0; color: #64748b; font-size: 13px; }
    .bankdocument-back { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 12px; color: #475569; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; font-size: 13px; text-decoration: none !important; }
    .bankdocument-back:hover { color: #0f766e; border-color: #5eead4; }
    .bankdocument-layout { display: grid; grid-template-columns: minmax(0, 1fr); gap: 18px; align-items: start; }
    .bankdocument-attachment { grid-column: 1 / -1; }
    .bankdocument-card-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 17px 20px; border-bottom: 1px solid #e7edf3; }
    .bankdocument-card-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .bankdocument-card-header span { color: #64748b; font-size: 12px; }
    .bankdocument-meta { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; padding: 4px 20px 18px; }
    .bankdocument-field { padding: 14px 0; border-right: 1px solid #eef2f6; }
    .bankdocument-field:last-child { border-right: 0; }
    .bankdocument-label { display: block; margin-bottom: 6px; color: #64748b; font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .bankdocument-value { color: #243447; font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
    .bankdocument-value .form-control { min-height: 38px; color: #243447; border-color: #cbd5e1; font-size: 14px; }
    .bankdocument-description { padding: 14px 20px 20px; color: #475569; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; }
    .bankdocument-description p { margin-bottom: 12px; }
    .bankdocument-editor { display: none; padding: 14px 20px 20px; }
    .bankdocument-file { display: flex; align-items: center; gap: 12px; padding: 15px 20px; }
    .bankdocument-file-icon { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; width: 38px; height: 38px; color: #0f766e; background: #f0fdfa; border-radius: 7px; font-size: 20px; }
    .bankdocument-file a { color: #0f766e; font-size: 13px; font-weight: 600; overflow-wrap: anywhere; }
    .bankdocument-viewer { padding: 0 20px 20px; }
    .bankdocument-viewer iframe { display: block; width: 100%; height: min(68vh, 720px); min-height: 430px; border: 1px solid #e2e8f0; border-radius: 6px; background: #f8fafc; }
    .bankdocument-upload { display: none; padding: 0 20px 18px; }
    .bankdocument-actions { display: flex; justify-content: flex-end; gap: 8px; padding: 18px 20px; border-top: 1px solid #e7edf3; }
    .bankdocument-actions .btn { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; border-radius: 6px; font-size: 13px; }
    .bankdocument-actions .button-edit { background: #0f766e; border-color: #0f766e; }
    .bankdocument-actions .button-delete { color: #b91c1c; background: #fff; border-color: #fecaca; }
    @media (max-width: 767px) { .bankdocument-meta { grid-template-columns: 1fr; gap: 0; } .bankdocument-field { border-right: 0; border-bottom: 1px solid #eef2f6; } .bankdocument-field:last-child { border-bottom: 0; } }
    @media (max-width: 767px) { .bankdocument-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .bankdocument-viewer iframe { height: 56vh; min-height: 320px; } }
</style>

<div class="main-panel">
    <div class="content bankdocument-page">
        <div class="container-fluid">
            <section class="bankdocument-hero">
                <div class="bankdocument-title">
                    <span class="bankdocument-icon"><i class="la la-file-text"></i></span>
                    <div><h5>Detail Bank Data</h5><p>Tinjau informasi dan lampiran dokumen.</p></div>
                </div>
                <a class="bankdocument-back" href="<?= base_url('bankData') ?>"><i class="la la-arrow-left"></i> Kembali</a>
            </section>

            <form id="formbank" enctype="multipart/form-data">
                <input type="hidden" value="<?= html_escape($document->id_bank) ?>" name="id_bank" id="id_bank">
                <input type="hidden" value="<?= html_escape($fileName) ?>" name="filelama" id="filelama">
                <div class="bankdocument-layout">
                    <section class="bankdocument-card">
                        <div class="bankdocument-card-header"><strong>Informasi Dokumen</strong><span>Metadata</span></div>
                        <div class="bankdocument-meta">
                            <div class="bankdocument-field">
                                <label class="bankdocument-label" for="nama">Nama Data</label>
                                <div class="bankdocument-value"><input type="text" class="form-control" value="<?= html_escape($document->nama) ?>" name="nama" id="nama" disabled></div>
                            </div>
                            <div class="bankdocument-field">
                                <label class="bankdocument-label" for="sumber">Sumber</label>
                                <div class="bankdocument-value"><input type="text" class="form-control" value="<?= html_escape($document->sumber) ?>" name="sumber" id="sumber" disabled></div>
                            </div>
                            <div class="bankdocument-field">
                                <label class="bankdocument-label" for="tahun">Tahun</label>
                                <div class="bankdocument-value"><input type="text" class="form-control" value="<?= html_escape($document->tahun) ?>" name="tahun" id="tahun" disabled></div>
                            </div>
                        </div>
                    </section>

                    <section class="bankdocument-card">
                        <div class="bankdocument-card-header"><strong>Dokumen dan Deskripsi</strong><span><?= html_escape($fileName) ?></span></div>
                        <div id="des" class="bankdocument-description"><?= nl2br(html_escape(strip_tags($document->deskripsi))) ?></div>
                        <div id="editor-wrap" class="bankdocument-editor"><textarea id="deskripsi" name="deskripsi" class="form-control"><?= html_escape($document->deskripsi) ?></textarea></div>
                        <div id="collampiran" class="bankdocument-upload"><label class="bankdocument-label" for="lampiran">Ganti Lampiran</label><input type="file" name="lampiran" id="lampiran" class="form-control"></div>
                    </section>

                    <section class="bankdocument-card bankdocument-attachment" id="lampiran-card">
                        <div class="bankdocument-card-header"><strong>Lampiran Dokumen</strong><span><?= html_escape($fileName) ?></span></div>
                        <?php if ($isDownloadOnly): ?>
                            <div class="bankdocument-file"><span class="bankdocument-file-icon"><i class="la la-download"></i></span><a href="<?= html_escape($fileUrl) ?>" target="_blank" rel="noopener">Unduh <?= html_escape($fileName) ?></a></div>
                        <?php else: ?>
                            <div class="bankdocument-viewer"><iframe src="<?= html_escape($fileUrl) ?>" title="Pratinjau <?= html_escape($document->nama) ?>" allowfullscreen></iframe></div>
                        <?php endif; ?>
                    </section>
                    <?php if (cekAkses(41, 'is_update')): ?>
                        <div class="bankdocument-actions">
                            <button type="button" class="button-delete btn" id="btnHapus" value="<?= html_escape($document->id_bank) ?>" data-mode="delete"><i class="la la-trash"></i> Hapus</button>
                            <button type="button" class="button-edit btn btn-danger" id="btnEdit" value="0"><i class="la la-edit"></i> Edit Data</button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

<script>
$(document).ready(function () {
    $('#tahun').datepicker({ dateFormat: 'yy' });
});

$(document).on('click', '#btnEdit', function (event) {
    event.preventDefault();
    var button = $(this);
    var isEditing = button.val() === '1';

    if (!isEditing) {
        button.html('<i class="la la-save"></i> Simpan').val('1').removeClass('btn-danger').addClass('btn-primary');
        $('#formbank :input').prop('disabled', false);
        $('#id_bank, #filelama').prop('disabled', false);
        $('#des').hide();
        $('#editor-wrap, #collampiran').show();
        $('#lampiran-card').hide();
        $('#btnHapus').html('<i class="la la-times"></i> Batal').attr('data-mode', 'cancel').removeClass('button-delete').addClass('btn-light');
        initialiseEditor();
        return;
    }

    if (!$('#nama').val().trim()) return showError('Isi nama data.');
    if (!$('#deskripsi').val().trim()) return showError('Isi deskripsi.');
    if (!$('#sumber').val().trim()) return showError('Isi sumber.');
    if (!$('#tahun').val().trim()) return showError('Pilih tahun.');

    $.ajax({
        url: '<?= base_url('bankData/updatebankdata') ?>',
        method: 'POST',
        data: new FormData(document.getElementById('formbank')),
        processData: false,
        contentType: false
    }).done(function () { location.reload(); });
});

$('#btnHapus').on('click', function (event) {
    event.preventDefault();
    if ($(this).attr('data-mode') === 'cancel') {
        location.reload();
        return;
    }

    var id = this.value;
    Swal.fire({ text: 'Hapus data?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#0f766e', cancelButtonColor: '#b91c1c', confirmButtonText: 'Ya, hapus sekarang!' }).then(function (result) {
        if (!result.value) return;
        $.post('<?= base_url('bankData/hapusbankdata') ?>', { id: id }, function (data) {
            var response = JSON.parse(data);
            location.href = response.redirect;
        });
    });
});

function showError(text) { Swal.fire({ icon: 'error', text: text }); }

function initialiseEditor() {
    if (tinymce.get('deskripsi')) return;
    tinymce.init({
        selector: '#deskripsi',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline | link image media table | align | numlist bullist | removeformat',
        setup: function (editor) { editor.on('change', function () { editor.save(); }); }
    });
}
</script>
