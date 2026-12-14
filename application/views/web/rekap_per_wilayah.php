<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">

<div class="main-panel">
    <div class="content housing-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="public-housing-title">
                <span class="housing-list-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                <div>
                    <h1 id="public-housing-title"><?= html_escape($title) ?></h1>
                    <p>Jumlah rumah terverifikasi di Kabupaten Kampar.</p>
                </div>
            </section>
            <section class="housing-list-panel" aria-labelledby="public-housing-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="public-housing-list-title">Rekapitulasi Per Wilayah</h2>
                </header>
                <table id="publicHousingTable" class="table housing-list-table" style="--housing-table-min-width: 0" aria-labelledby="public-housing-list-title">
                    <thead>
                        <tr>
                            <th scope="col">Kecamatan</th>
                            <th scope="col">Desa / Kelurahan</th>
                            <th scope="col" class="text-right">Jumlah Rumah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= html_escape($row->nama_kecamatan) ?></td>
                                <td><?= html_escape($row->nama_desa) ?></td>
                                <td class="text-right" data-order="<?= (int) $row->jumlah ?>"><?= number_format($row->jumlah, 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="public-housing-table-footer table-pagination"></div>
            </section>
        </div>
    </div>
</div>

<script>
$(function () {
    $('#publicHousingTable').DataTable({
        dom: "<'housing-list-table-toolbar'<'housing-list-search'f>><'housing-list-table-scroll't>lp",
        autoWidth: false,
        info: false,
        pageLength: 10,
        order: [[0, 'asc'], [1, 'asc']],
        language: {
            search: 'Cari',
            searchPlaceholder: 'Kecamatan atau desa',
            lengthMenu: 'Tampilkan _MENU_ data',
            zeroRecords: 'Wilayah tidak ditemukan',
            emptyTable: 'Belum ada data terverifikasi',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        initComplete: function () {
            $(this.api().table().container()).find('.dataTables_length, .dataTables_paginate')
                .appendTo('.public-housing-table-footer');
        }
    });
});
</script>
