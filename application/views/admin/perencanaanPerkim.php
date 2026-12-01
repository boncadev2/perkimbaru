<?php
if ($this->session->userdata('isLogin') != TRUE) {
    redirect('web');
}
?>

<style>
    .perkim-page { color: #18212f; }
    .perkim-hero, .perkim-panel { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .perkim-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .perkim-title { display: flex; align-items: center; gap: 14px; }
    .perkim-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 22px; }
    .perkim-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .perkim-title p { margin: 0; color: #64748b; font-size: 13px; }
    .perkim-chip { padding: 8px 12px; color: #0f766e; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 999px; font-size: 12px; }
    .perkim-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 20px; border-bottom: 1px solid #e7edf3; }
    .perkim-panel-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .perkim-panel-header span { color: #64748b; font-size: 12px; }
    .perkim-table-wrap { padding: 0 20px 8px; overflow: hidden; }
    .perkim-page #perencanaan { width: 100% !important; table-layout: fixed; border: 0 !important; border-spacing: 0 8px !important; }
    .perkim-page #perencanaan th, .perkim-page #perencanaan td { box-sizing: border-box; min-width: 0; overflow: hidden; white-space: normal; overflow-wrap: anywhere; }
    .perkim-page #perencanaan th:nth-child(1), .perkim-page #perencanaan td:nth-child(1) { width: 26% !important; }
    .perkim-page #perencanaan th:nth-child(3), .perkim-page #perencanaan td:nth-child(3) { width: 43% !important; }
    .perkim-page #perencanaan th:nth-child(4), .perkim-page #perencanaan td:nth-child(4) { width: 11% !important; }
    .perkim-page #perencanaan th:nth-child(5), .perkim-page #perencanaan td:nth-child(5) { width: 20% !important; }
    .perkim-page #perencanaan thead tr { background: #243447; }
    .perkim-page #perencanaan thead th { padding: 12px 14px; color: #fff; border: 0 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .perkim-page #perencanaan tbody tr { background: #fff; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); cursor: pointer; }
    .perkim-page #perencanaan tbody tr:hover { background: #f0fdfa; transform: translateY(-1px); }
    .perkim-page #perencanaan tbody td { padding: 14px; color: #334155; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; border-left: 0; border-right: 0; font-size: 13px; line-height: 1.55; vertical-align: middle; }
    .perkim-page #perencanaan tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; color: #1e293b; font-weight: 600; }
    .perkim-page #perencanaan tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .perkim-page #perencanaan tbody tr.group { background: transparent; box-shadow: none; cursor: default; }
    .perkim-page #perencanaan tbody tr.group td { padding: 12px 4px 5px; color: #0f766e; background: transparent; border: 0; font-size: 12px; font-weight: 600; text-transform: uppercase; }
    .perkim-page .perkim-desc { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .perkim-page .perkim-file { display: inline-block; max-width: 100%; padding: 4px 8px; overflow: hidden; color: #0f766e; background: #f0fdfa; border-radius: 5px; font-size: 12px; text-overflow: ellipsis; white-space: nowrap; }
    .perkim-page .perkim-year { color: #475569; font-variant-numeric: tabular-nums; }
    .perkim-table-toolbar, .perkim-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .perkim-table-toolbar { justify-content: flex-end; padding: 18px 20px 10px; }
    .perkim-table-footer { padding: 8px 20px 18px; }
    .perkim-actions, .perkim-search, .perkim-actions .dt-buttons { display: flex; align-items: center; height: 38px; }
    .perkim-page .perkim-actions .dt-buttons { float: none; margin: 0; }
    .perkim-search { transform: translateY(6px); }
    .perkim-search .dataTables_filter { display: flex; align-items: center; height: 38px; margin: 0; text-align: left; }
    .perkim-search .dataTables_filter label { display: flex; align-items: center; margin: 0; white-space: nowrap; }
    .perkim-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .perkim-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 500; }
    .perkim-page .dataTables_paginate { float: none !important; }
    .perkim-page .dataTables_paginate .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 0; margin: 0; }
    .perkim-page .dataTables_paginate .pagination .page-item, .perkim-page .dataTables_paginate .paginate_button { min-width: 26px; min-height: 26px; margin: 0 !important; padding: 0 !important; border: 0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .perkim-page .dataTables_paginate .paginate_button .page-link { display: flex; align-items: center; justify-content: center; min-width: 26px; height: 26px; margin: 0 !important; padding: 2px 6px !important; color: #334155 !important; border: 1px solid #e2e8f0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .perkim-page .button-tambah, .perkim-page .button-export { display: inline-flex; align-items: center; height: 38px; box-sizing: border-box; margin: 0 !important; padding: 0 14px !important; border-radius: 6px !important; }
    .perkim-page .button-tambah { color: #fff !important; background: #0f766e !important; border-color: #0f766e !important; }
    .perkim-page .button-export { color: #0f766e !important; background: #f0fdfa !important; border: 1px solid #99f6e4 !important; }
    .perkim-page #perencanaan_wrapper { width: 100% !important; max-width: 100%; overflow: hidden; }
    @media (max-width: 767px) { .perkim-hero, .perkim-panel-header { align-items: flex-start; flex-direction: column; padding: 18px; } .perkim-page .dataTables_filter input { width: min(260px, 100%); } }
</style>

<div class="main-panel">
    <div class="content perkim-page">
        <div class="container-fluid">
            <section class="perkim-hero">
                <div class="perkim-title"><span class="perkim-title-icon"><i class="la la-map-o"></i></span><div><h5>Perencanaan dan Studi/Kajian</h5><p>Data perencanaan dan studi/kajian Kabupaten Kampar.</p></div></div>
                <span class="perkim-chip"><i class="la la-folder-open"></i> Dokumen perencanaan</span>
            </section>
            <section class="perkim-panel">
                <div class="perkim-panel-header"><strong>Daftar Dokumen</strong><span>Pilih dokumen untuk melihat detail dan lampiran.</span></div>
                <div class="table-responsive perkim-table-wrap">
                    <table id="perencanaan" class="table table-borderless dt-responsive" width="100%">
                        <thead><tr><th>Nama Dokumen</th><th>Jenis</th><th>Deskripsi</th><th>Tahun</th><th>Lampiran</th><th>ID</th></tr></thead>
                        <tbody>
                            <?php foreach ($rumah as $rh): ?>
                                <?php $description = strip_tags($rh->deskripsi); ?>
                                <tr><td><?= html_escape($rh->nama_dokumen) ?></td><td><?= html_escape($rh->jenis_dokumen) ?></td><td><span class="perkim-desc"><?= html_escape($description) ?></span></td><td><span class="perkim-year"><?= html_escape($rh->tahun) ?></span></td><td><span class="perkim-file" title="<?= html_escape($rh->lampiranall) ?>"><i class="la la-paperclip"></i> <?= html_escape($rh->lampiranall) ?></span></td><td><?= html_escape($rh->id_perencanaan) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

<script>
$(document).ready(function () {
    var groupColumn = 1;
    var table = $('#perencanaan').DataTable({
        pageLength: 25,
        dom: "<'perkim-table-toolbar'<'perkim-search'f><'perkim-actions'B>>rt<'perkim-table-footer'<'perkim-length'l><'perkim-pagination'p>>",
        buttons: [
            <?php if (cekAkses(37, 'is_create')): ?>{ text: '<i class="la la-plus-circle"></i> Tambah', className: 'button-tambah btn btn-sm', action: function () {} },<?php endif; ?>
            { text: '<i class="la la-file-export"></i> Export', className: 'button-export btn btn-sm', action: function () {} }
        ],
        columnDefs: [{ visible: false, targets: [1, 5] }],
        order: [[groupColumn, 'asc']],
        autoWidth: false,
        language: { search: 'Cari', lengthMenu: 'Tampilkan _MENU_ data', zeroRecords: 'Dokumen tidak ditemukan', emptyTable: 'Belum ada dokumen perencanaan', paginate: { previous: "<i class='la la-angle-left'></i>", next: "<i class='la la-angle-right'></i>" } },
        drawCallback: function () {
            var api = this.api(); var rows = api.rows({ page: 'current' }).nodes(); var last = null;
            api.column(groupColumn, { page: 'current' }).data().each(function (group, index) { if (last !== group) { $(rows).eq(index).before('<tr class="group"><td colspan="4">' + $('<div>').text(group).html() + '</td></tr>'); last = group; } });
        }
    });

    $('#perencanaan tbody').on('click', 'tr', function () {
        var data = table.row(this).data();
        if (!data) return;
        var id = data[5]; var jenis = data[1];
        window.location.href = jenis === 'SK Kawasan' ? '<?= base_url('PerencanaanPerkim/getRekapKawasan/') ?>' + encodeURIComponent(jenis) + '/' + id : '<?= base_url('PerencanaanPerkim/getPerencanaanDetail/') ?>' + id;
    });
    $(document).on('click', '.button-export', function () { window.location.href = '<?= base_url('PerencanaanPerkim/exportExcelPerencanaanPerkim/') ?>'; });
    $(document).on('click', '.button-tambah', function () { window.location.href = '<?= base_url('perencanaanPerkim/perencanaanPerkimAdd/') ?>'; });
});
</script>
