<?php
$columns = [];
$hasGroups = false;
foreach ($headers as $header) {
    if (isset($header['columns'])) {
        $hasGroups = true;
        $columns += $header['columns'];
    } else {
        $columns[$header['field']] = $header['label'];
    }
}
if (isset($detail)) {
    $columns[$detail['id']] = 'ID Internal';
}
?>
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css?v=2') ?>">

<div class="main-panel">
    <div class="content housing-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="housing-page-title">
                <span class="housing-list-title-icon"><i class="la <?= html_escape($icon) ?>" aria-hidden="true"></i></span>
                <div>
                    <h1 id="housing-page-title"><?= html_escape($title) ?></h1>
                    <p><?= html_escape($description) ?></p>
                </div>
            </section>

            <?php if (!empty($navigation)): ?>
                <nav class="housing-list-nav" aria-label="Submenu Rumah Terdampak Bencana">
                    <?php foreach ($navigation as $item): ?>
                        <a href="<?= html_escape(base_url($item['url'])) ?>"<?= $item['current'] ? ' aria-current="page"' : '' ?>>
                            <?= html_escape($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <section id="housing-data-panel" class="housing-list-panel" aria-labelledby="housing-data-title">
                <header class="housing-list-panel-header">
                    <h2 id="housing-data-title"><?= html_escape($tableTitle) ?></h2>
                    <?php if (isset($detail)): ?>
                        <p>Pilih nama atau klik baris untuk membuka detail.</p>
                    <?php endif; ?>
                </header>
                <table id="<?= html_escape($tableId) ?>" class="table housing-list-table<?= isset($detail) ? ' housing-list-clickable' : '' ?>"<?= $hasGroups ? ' style="--housing-table-min-width: ' . (count($columns) > 10 ? '1540px' : '900px') . '"' : '' ?> aria-labelledby="housing-data-title">
                    <thead>
                        <tr>
                            <?php foreach ($headers as $header): ?>
                                <?php if (isset($header['columns'])): ?>
                                    <th scope="colgroup" colspan="<?= count($header['columns']) ?>"><?= html_escape($header['label']) ?></th>
                                <?php else: ?>
                                    <th scope="col"<?= $hasGroups ? ' rowspan="2"' : '' ?>><?= html_escape($header['label']) ?></th>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <?php if (isset($detail)): ?>
                                <th scope="col"<?= $hasGroups ? ' rowspan="2"' : '' ?>>ID Internal</th>
                            <?php endif; ?>
                        </tr>
                        <?php if ($hasGroups): ?>
                            <tr>
                                <?php foreach ($headers as $header): ?>
                                    <?php foreach ($header['columns'] ?? [] as $label): ?>
                                        <th scope="col"><?= html_escape($label) ?></th>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </tr>
                        <?php endif; ?>
                    </thead>
                </table>
                <div class="table-pagination"></div>
            </section>
        </div>
    </div>

<script>
$(function () {
    const panel = $('#housing-data-panel');
    const table = panel.find('table');
    const fields = <?= json_encode(array_keys($columns), JSON_HEX_TAG) ?>;
    const actions = <?= json_encode($actions, JSON_HEX_TAG) ?>;
    const detail = <?= json_encode($detail ?? null, JSON_HEX_TAG) ?>;
    const text = $.fn.dataTable.render.text();

    function detailUrl(row) {
        const id = row && row[detail.id];
        return id ? detail.url + encodeURIComponent(id) : '';
    }

    const listData = table.DataTable({
        dom: "<'housing-list-table-toolbar justify-content-end'<'housing-list-search mr-0'f><'housing-list-actions'B>><'housing-list-table-scroll'rt>lp",
        buttons: actions.map(function (item) {
            return {
                text: '<i class="la ' + item.icon + '" aria-hidden="true"></i> ' + item.label,
                className: 'btn btn-sm ' + item.className,
                action: function () { window.location.href = item.url; }
            };
        }),
        info: false,
        responsive: false,
        lengthChange: true,
        processing: true,
        serverSide: true,
        serverMethod: 'post',
        pageLength: 10,
        ajax: {url: <?= json_encode(base_url($ajax), JSON_HEX_TAG) ?>},
        language: {
            search: 'Cari',
            searchPlaceholder: <?= json_encode($searchPlaceholder, JSON_HEX_TAG) ?>,
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat data...',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        columns: fields.map(function (field) {
            return {
                data: field,
                defaultContent: '',
                visible: !detail || field !== detail.id,
                className: ['nama_kecamatan', 'nama_desa', 'id_rumah', 'nik'].includes(field) ? 'housing-list-nowrap' : '',
                render: detail && field === 'nama' ? function (value, type, row) {
                    if (type !== 'display') return value;
                    const url = detailUrl(row);
                    if (!url) return text.display(value);
                    return $('<a>', {href: url, class: 'housing-list-detail-link'})
                        .text(value || 'Lihat detail').prop('outerHTML');
                } : text
            };
        }),
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo(panel.find('.table-pagination'));
            wrapper.find('.housing-list-table-scroll').attr({
                tabindex: 0,
                role: 'region',
                'aria-labelledby': 'housing-data-title'
            });
        }
    });

    if (detail) {
        table.on('click', 'tbody tr', function (event) {
            if ($(event.target).closest('a').length) return;
            const url = detailUrl(listData.row(this).data());
            if (url) window.location.href = url;
        });
    }
});
</script>
