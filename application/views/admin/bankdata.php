<?php
if ($this->session->userdata('isLogin') != TRUE) {
    redirect('web');
}
?>

<style>
    .bankdata-page { color: #18212f; }
    .bankdata-hero, .bankdata-panel { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .bankdata-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .bankdata-title { display: flex; align-items: center; gap: 14px; }
    .bankdata-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 22px; }
    .bankdata-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .bankdata-title p { margin: 0; color: #64748b; font-size: 13px; }
    .bankdata-chip { padding: 8px 12px; color: #0f766e; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 999px; font-size: 12px; }
    .bankdata-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 20px; border-bottom: 1px solid #e7edf3; }
    .bankdata-panel-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .bankdata-panel-header span { color: #64748b; font-size: 12px; }
    .bankdata-table-wrap { padding: 0 20px 8px; overflow: hidden; }
    .bankdata-page #bankdata { width: 100% !important; table-layout: fixed; border: 0 !important; border-spacing: 0 8px !important; }
    .bankdata-page #bankdata th, .bankdata-page #bankdata td { box-sizing: border-box; min-width: 0; overflow: hidden; white-space: normal; overflow-wrap: anywhere; }
    .bankdata-page #bankdata th:nth-child(1), .bankdata-page #bankdata td:nth-child(1) { width: 22% !important; }
    .bankdata-page #bankdata th:nth-child(2), .bankdata-page #bankdata td:nth-child(2) { width: 46% !important; }
    .bankdata-page #bankdata th:nth-child(3), .bankdata-page #bankdata td:nth-child(3) { width: 18% !important; }
    .bankdata-page #bankdata th:nth-child(4), .bankdata-page #bankdata td:nth-child(4) { width: 14% !important; }
    .bankdata-page #bankdata thead tr { background: #243447; }
    .bankdata-page #bankdata thead th { padding: 12px 14px; color: #fff; border: 0 !important; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .bankdata-page #bankdata tbody tr { background: #fff; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); cursor: pointer; }
    .bankdata-page #bankdata tbody tr:hover { background: #f0fdfa; transform: translateY(-1px); }
    .bankdata-page #bankdata tbody td { padding: 14px; color: #334155; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; border-left: 0; border-right: 0; font-size: 13px; line-height: 1.55; vertical-align: middle; overflow-wrap: anywhere; }
    .bankdata-page #bankdata tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; font-weight: 600; color: #1e293b; }
    .bankdata-page #bankdata tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .bankdata-page .bankdata-source { display: inline-block; padding: 4px 8px; color: #0f766e; background: #f0fdfa; border-radius: 5px; font-size: 12px; }
    .bankdata-page .bankdata-year { color: #475569; font-variant-numeric: tabular-nums; }
    .bankdata-page .short-desc { display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .bankdata-page .read-more { display: block; padding: 0; margin-top: 5px; color: #0f766e; background: transparent; border: 0; font-size: 12px; font-weight: 600; cursor: pointer; }
    .bankdata-page .read-more:hover { color: #115e59; text-decoration: underline; }
    .bankdata-page .full-desc { display: none; margin-top: 8px; color: #475569; }
    .bankdata-page .description-expanded .short-desc, .bankdata-page .description-expanded .read-more { display: none; }
    .bankdata-page .description-expanded .full-desc { display: block; }
    .bankdata-table-toolbar, .bankdata-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .bankdata-table-toolbar { justify-content: flex-end; }
    .bankdata-actions, .bankdata-search, .bankdata-actions .dt-buttons { display: flex; align-items: center; height: 38px; }
    .bankdata-search { transform: translateY(6px); }
    .bankdata-page .bankdata-actions .dt-buttons { float: none; margin: 0; }
    .bankdata-search .dataTables_filter { display: flex; align-items: center; height: 38px; margin: 0; text-align: left; }
    .bankdata-search .dataTables_filter label { display: flex; align-items: center; margin: 0; white-space: nowrap; }
    .bankdata-table-toolbar { padding: 18px 20px 10px; }
    .bankdata-table-footer { padding: 8px 20px 18px; }
    .bankdata-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .bankdata-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 500; }
    .bankdata-page .dataTables_paginate { float: none !important; }
    .bankdata-page .dataTables_paginate .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 2px; margin: 0; }
    .bankdata-page .dataTables_paginate .paginate_button { min-width: 28px; min-height: 28px; margin: 0 1px !important; padding: 0 !important; border: 0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .bankdata-page .dataTables_paginate .paginate_button .page-link { display: flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 3px 7px !important; color: #334155 !important; border: 1px solid #e2e8f0 !important; border-radius: 5px !important; font-size: 12px !important; line-height: 16px !important; }
    .bankdata-page .button-tambah { display: inline-flex; align-items: center; height: 38px; box-sizing: border-box; margin: 0 !important; padding: 0 14px !important; background: #0f766e !important; border-color: #0f766e !important; }
    .bankdata-page #bankdata_wrapper { width: 100% !important; max-width: 100%; overflow: hidden; }
    @media (max-width: 767px) { .bankdata-hero, .bankdata-panel-header { align-items: flex-start; flex-direction: column; padding: 18px; } .bankdata-page .dataTables_filter input { width: min(260px, 100%); } }
</style>

<div class="main-panel">
    <div class="content bankdata-page">
        <div class="container-fluid">
            <section class="bankdata-hero">
                <div class="bankdata-title">
                    <span class="bankdata-title-icon"><i class="la la-folder-open"></i></span>
                    <div><h5>Bank Data</h5><p>Kumpulan dokumen dan informasi data.</p></div>
                </div>
                <span class="bankdata-chip"><i class="la la-archive"></i> Arsip data</span>
            </section>
            <section class="bankdata-panel">
                <div class="bankdata-panel-header"><strong>Daftar Dokumen</strong><span>Pilih baris untuk membuka dokumen.</span></div>
                <div class="table-responsive bankdata-table-wrap">
                    <table id="bankdata" class="table table-borderless dt-responsive" width="100%">
                        <thead><tr><th>Nama Data</th><th>Deskripsi Singkat</th><th>Sumber</th><th>Tahun</th><th>ID</th></tr></thead>
                        <tbody>
                            <?php foreach ($rumah as $rh): ?>
                                <?php
                                $limit = 120;
                                $description = strip_tags($rh->deskripsi);
                                $shortText = substr($description, 0, $limit);
                                $isLong = strlen($description) > $limit;
                                ?>
                                <tr>
                                    <td><?= html_escape($rh->nama) ?></td>
                                    <td class="bankdata-description">
                                        <span class="short-desc"><?= html_escape($shortText) ?><?= $isLong ? '...' : '' ?></span>
                                        <?php if ($isLong): ?><button type="button" class="read-more">Selengkapnya</button><?php endif; ?>
                                        <div class="full-desc"><?= nl2br(html_escape($description)) ?></div>
                                    </td>
                                    <td><span class="bankdata-source"><?= html_escape($rh->sumber) ?></span></td>
                                    <td><span class="bankdata-year"><?= html_escape($rh->tahun) ?></span></td>
                                    <td><?= html_escape($rh->id_bank) ?></td>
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
    var table = $('#bankdata').DataTable({
        pageLength: 10,
        dom: "<'bankdata-table-toolbar'<'bankdata-search'f><'bankdata-actions'B>>rt<'bankdata-table-footer'<'bankdata-length'l><'bankdata-pagination'p>>",
        buttons: [
            <?php if (cekAkses(41, 'is_create')): ?>
            { text: '<i class="la la-plus-circle"></i> Tambah Data', className: 'button-tambah btn btn-sm', action: function () {} }
            <?php endif; ?>
        ],
        columnDefs: [
            { width: '20%', targets: 0 },
            { width: '48%', targets: 1 },
            { width: '18%', targets: 2 },
            { width: '14%', targets: 3 },
            { width: '12%', targets: 4 },
            { visible: false, targets: [4] }
        ],
        autoWidth: false,
        language: {
            search: 'Cari', lengthMenu: 'Tampilkan _MENU_ data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada dokumen',
            paginate: { previous: "<i class='la la-angle-left'></i>", next: "<i class='la la-angle-right'></i>" }
        }
    });

    $('#bankdata tbody').on('click', '.read-more', function (event) {
        event.stopPropagation();
        $(this).closest('.bankdata-description').addClass('description-expanded');
    });

    $('#bankdata tbody').on('click', 'tr', function () {
        var data = table.row(this).data();
        if (data) window.location.href = '<?= base_url('bankData/bankdatapdf/') ?>' + data[4];
    });

    $(document).on('click', '.button-tambah', function () {
        window.location.href = '<?= base_url('bankData/bankdataAdd/') ?>';
    });
});
</script>
