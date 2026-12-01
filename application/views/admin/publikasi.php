<style>
    .publikasi-page { color: #18212f; }
    .publikasi-hero, .publikasi-panel { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .publikasi-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .publikasi-title { display: flex; align-items: center; gap: 14px; }
    .publikasi-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 22px; }
    .publikasi-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .publikasi-title p { margin: 0; color: #64748b; font-size: 13px; }
    .publikasi-chip { padding: 8px 12px; color: #0f766e; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 999px; font-size: 12px; }
    .publikasi-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 20px; border-bottom: 1px solid #e7edf3; }
    .publikasi-panel-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .publikasi-panel-header span { color: #64748b; font-size: 12px; }
    .publikasi-table-wrap { padding: 0 20px 8px; overflow: hidden; }
    .publikasi-page #perencanaan { width: 100% !important; table-layout: fixed; border: 0 !important; border-spacing: 0 8px !important; }
    .publikasi-page #perencanaan th, .publikasi-page #perencanaan td { box-sizing: border-box; min-width: 0; overflow: hidden; white-space: normal; overflow-wrap: anywhere; }
    .publikasi-page #perencanaan th:nth-child(1), .publikasi-page #perencanaan td:nth-child(1) { width: 24% !important; }
    .publikasi-page #perencanaan th:nth-child(2), .publikasi-page #perencanaan td:nth-child(2) { width: 46% !important; }
    .publikasi-page #perencanaan th:nth-child(3), .publikasi-page #perencanaan td:nth-child(3) { width: 18% !important; }
    .publikasi-page #perencanaan th:nth-child(4), .publikasi-page #perencanaan td:nth-child(4) { width: 12% !important; }
    .publikasi-page #perencanaan thead tr { background: #243447; }
    .publikasi-page #perencanaan thead th { padding: 12px 14px; color: #fff; border: 0 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .publikasi-page #perencanaan tbody tr { background: #fff; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); cursor: pointer; }
    .publikasi-page #perencanaan tbody tr:hover { background: #f0fdfa; transform: translateY(-1px); }
    .publikasi-page #perencanaan tbody td { padding: 14px; color: #334155; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; border-left: 0; border-right: 0; font-size: 13px; line-height: 1.55; vertical-align: middle; }
    .publikasi-page #perencanaan tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; color: #1e293b; font-weight: 600; }
    .publikasi-page #perencanaan tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .publikasi-page .publikasi-author { display: inline-block; padding: 4px 8px; color: #0f766e; background: #f0fdfa; border-radius: 5px; font-size: 12px; }
    .publikasi-page .publikasi-year { color: #475569; font-variant-numeric: tabular-nums; }
    .publikasi-page .short-desc { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .publikasi-page .read-more { display: block; padding: 0; margin-top: 5px; color: #0f766e; background: transparent; border: 0; font-size: 12px; font-weight: 600; cursor: pointer; }
    .publikasi-page .read-more:hover { color: #115e59; text-decoration: underline; }
    .publikasi-page .full-desc { display: none; margin-top: 8px; color: #475569; }
    .publikasi-page .description-expanded .short-desc, .publikasi-page .description-expanded .read-more { display: none; }
    .publikasi-page .description-expanded .full-desc { display: block; }
    .publikasi-table-toolbar, .publikasi-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .publikasi-table-toolbar { justify-content: flex-end; padding: 18px 20px 10px; }
    .publikasi-table-footer { padding: 8px 20px 18px; }
    .publikasi-actions, .publikasi-search, .publikasi-actions .dt-buttons { display: flex; align-items: center; height: 38px; }
    .publikasi-page .publikasi-actions .dt-buttons { float: none; margin: 0; }
    .publikasi-search { transform: translateY(6px); }
    .publikasi-search .dataTables_filter { display: flex; align-items: center; height: 38px; margin: 0; text-align: left; }
    .publikasi-search .dataTables_filter label { display: flex; align-items: center; margin: 0; white-space: nowrap; }
    .publikasi-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .publikasi-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 500; }
    .publikasi-page .dataTables_paginate { float: none !important; }
    .publikasi-page .dataTables_paginate .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 2px; margin: 0; }
    .publikasi-page .dataTables_paginate .paginate_button { min-width: 28px; min-height: 28px; margin: 0 1px !important; padding: 0 !important; border: 0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .publikasi-page .dataTables_paginate .paginate_button .page-link { display: flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 3px 7px !important; color: #334155 !important; border: 1px solid #e2e8f0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .publikasi-page .button-tambah { display: inline-flex; align-items: center; height: 38px; box-sizing: border-box; margin: 0 !important; padding: 0 14px !important; color: #fff !important; background: #0f766e !important; border-color: #0f766e !important; }
    .publikasi-page #perencanaan_wrapper { width: 100% !important; max-width: 100%; overflow: hidden; }
    @media (max-width: 767px) { .publikasi-hero, .publikasi-panel-header { align-items: flex-start; flex-direction: column; padding: 18px; } .publikasi-page .dataTables_filter input { width: min(260px, 100%); } }
</style>

<div class="main-panel">
    <div class="content publikasi-page">
        <div class="container-fluid">
            <section class="publikasi-hero">
                <div class="publikasi-title"><span class="publikasi-title-icon"><i class="la la-book"></i></span><div><h5>Publikasi</h5><p>Data publikasi, penelitian, dan dokumen pendukung.</p></div></div>
                <span class="publikasi-chip"><i class="la la-newspaper-o"></i> Arsip publikasi</span>
            </section>
            <section class="publikasi-panel">
                <div class="publikasi-panel-header"><strong>Daftar Publikasi</strong><span>Pilih baris untuk melihat detail publikasi.</span></div>
                <div class="table-responsive publikasi-table-wrap">
                    <table id="perencanaan" class="table table-borderless dt-responsive" width="100%">
                        <thead><tr><th>Judul Publikasi</th><th>Deskripsi Singkat</th><th>Penulis</th><th>Tahun</th><th>ID</th></tr></thead>
                        <tbody>
                            <?php foreach ($rumah as $rh): ?>
                                <?php $description = strip_tags($rh->deskripsi); $shortText = substr($description, 0, 120); $isLong = strlen($description) > 120; ?>
                                <tr>
                                    <td><?= html_escape($rh->judul) ?></td>
                                    <td class="publikasi-description"><span class="short-desc"><?= html_escape($shortText) ?><?= $isLong ? '...' : '' ?></span><?php if ($isLong): ?><button type="button" class="read-more">Selengkapnya</button><?php endif; ?><div class="full-desc"><?= nl2br(html_escape($description)) ?></div></td>
                                    <td><span class="publikasi-author"><?= html_escape($rh->penulis) ?></span></td>
                                    <td><span class="publikasi-year"><?= html_escape($rh->tahun) ?></span></td>
                                    <td><?= html_escape($rh->id_publikasi) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

<script>
$(document).ready(function () {
    var table = $('#perencanaan').DataTable({
        pageLength: 10,
        dom: "<'publikasi-table-toolbar'<'publikasi-search'f><'publikasi-actions'B>>rt<'publikasi-table-footer'<'publikasi-length'l><'publikasi-pagination'p>>",
        buttons: [<?php if (cekAkses(39, 'is_create')): ?>{ text: '<i class="la la-plus-circle"></i> Tambah Publikasi', className: 'button-tambah btn btn-sm', action: function () {} }<?php endif; ?>],
        columnDefs: [{ width: '24%', targets: 0 }, { width: '46%', targets: 1 }, { width: '18%', targets: 2 }, { width: '12%', targets: 3 }, { width: '12%', targets: 4 }, { visible: false, targets: [4] }],
        autoWidth: false,
        order: [[4, 'desc']],
        language: { search: 'Cari', lengthMenu: 'Tampilkan _MENU_ data', zeroRecords: 'Data publikasi tidak ditemukan', emptyTable: 'Belum ada publikasi', paginate: { previous: "<i class='la la-angle-left'></i>", next: "<i class='la la-angle-right'></i>" } }
    });

    $('#perencanaan tbody').on('click', '.read-more', function (event) { event.stopPropagation(); $(this).closest('.publikasi-description').addClass('description-expanded'); });
    $('#perencanaan tbody').on('click', 'tr', function () { var data = table.row(this).data(); if (data) window.location.href = '<?= base_url('Publikasi/getPublikasiId/') ?>' + data[4]; });
    $(document).on('click', '.button-tambah', function () { window.location.href = '<?= base_url('Publikasi/publikasiAdd/') ?>'; });
});
</script>
