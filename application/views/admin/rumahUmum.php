<?php
if($this->session->userdata('isLogin') != TRUE ) {
    redirect('web');
}

$canUseListActions = cekAkses(8, 'is_create');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">

<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">


<div class="main-panel">
    <div class="content housing-list">
        <div class="container-fluid">
            <section class="housing-list-hero" aria-labelledby="rumahumum-title">
                <span class="housing-list-title-icon"><i class="la la-home" aria-hidden="true"></i></span>
                <div>
                    <h1 id="rumahumum-title">Rumah Umum</h1>
                    <p>Data rumah umum terverifikasi di Kabupaten Kampar.</p>
                </div>
            </section>

            <section class="housing-list-panel" aria-labelledby="rumahumum-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="rumahumum-list-title">Daftar Rumah</h2>
                    <p>Pilih ID Rumah untuk membuka detail.</p>
                </header>
                <table id="tabelrumahumum" class="table housing-list-table housing-list-clickable" aria-labelledby="rumahumum-list-title">
                    <thead>
                        <tr>
                            <th scope="col">Kecamatan</th>
                            <th scope="col">Desa</th>
                            <th scope="col">ID Rumah</th>
                            <th scope="col">Nama Pemilik</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">RLH/RTLH</th>
                            <th scope="col">ID</th>
                        </tr>
                    </thead>
                </table>
                <div class="rumahumum-table-footer table-pagination"></div>
            </section>
        </div>
    </div>

<?php if ($canUseListActions): ?>
<div class="modal fade housing-list-modal" id="modalExport" tabindex="-1" role="dialog" aria-labelledby="rumahumum-export-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= base_url('rumahUmum/cetakPDF') ?>" method="get">
                <div class="modal-header">
                    <h2 class="modal-title" id="rumahumum-export-title">Unduh PDF per Wilayah</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="idKec">Kecamatan</label>
                        <select class="form-control" id="idKec" name="id_kec" required></select>
                    </div>
                    <div class="form-group mb-0">
                        <label for="idDesa">Desa</label>
                        <select class="form-control" id="idDesa" name="id_desa" required disabled></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btnExport">
                        <i class="la la-download mr-1" aria-hidden="true"></i> Unduh PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
$(function () {
    <?php if ($canUseListActions): ?>
    const exportModal = $('#modalExport');
    const kecamatan = $('#idKec');
    const desa = $('#idDesa');

    kecamatan.select2({
        width: '100%',
        dropdownParent: exportModal,
        placeholder: 'Pilih kecamatan',
        ajax: {
            url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
            method: 'POST',
            dataType: 'json',
            delay: 250,
            data: function (params) { return {searchTerm: params.term}; },
            processResults: function (data) {
                return {results: $.map(data, item => ({id: item.id_kec, text: item.nama_kecamatan}))};
            }
        }
    });

    desa.select2({
        width: '100%',
        dropdownParent: exportModal,
        placeholder: 'Pilih desa',
        ajax: {
            url: function () {
                return '<?= base_url('kecamatan/pilihDesa/') ?>' + encodeURIComponent(kecamatan.val());
            },
            method: 'POST',
            dataType: 'json',
            delay: 250,
            data: function (params) { return {searchTerm: params.term}; },
            processResults: function (data) {
                return {results: $.map(data, item => ({id: item.id_desa, text: item.nama_desa}))};
            }
        }
    });

    kecamatan.on('change', function () {
        desa.empty().prop('disabled', !this.value).trigger('change');
    });
    <?php endif; ?>

    const houseDetailUrl = '<?= base_url('rumahUmum/getRumahUmumId/') ?>';
    const text = $.fn.dataTable.render.text();
    const table = $('#tabelrumahumum');
    const listData = table.DataTable({
        dom: "<'housing-list-table-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt>lp",
        buttons: [
            <?php if ($canUseListActions): ?>
            {
                text: '<i class="fa fa-database" aria-hidden="true"></i> Tambah',
                className: 'button-tambah btn btn-sm',
                action: function () { window.location.href = '<?= base_url('rumahUmum/addRumahUmum') ?>'; }
            },
            {
                text: '<i class="la la-print" aria-hidden="true"></i> Cetak',
                className: 'button-cetak btn btn-sm',
                action: function () { window.location.href = '<?= base_url('rumahUmum/cetakPDF') ?>'; }
            },
            {
                text: '<i class="la la-file-pdf" aria-hidden="true"></i> PDF per Wilayah',
                className: 'button-export btn btn-sm',
                action: function () { exportModal.modal('show'); }
            }
            <?php endif; ?>
        ],
        columnDefs: [{visible: false, targets: 6}],
        info: false,
        responsive: false,
        lengthChange: true,
        language: {
            search: 'Cari',
            searchPlaceholder: 'Nama, ID, atau wilayah',
            lengthMenu: 'Tampilkan _MENU_ data',
            processing: 'Memuat data...',
            zeroRecords: 'Data rumah tidak ditemukan',
            emptyTable: 'Belum ada data rumah umum',
            paginate: {
                previous: "<i class='la la-angle-left' aria-hidden='true'></i><span class='sr-only'>Sebelumnya</span>",
                next: "<i class='la la-angle-right' aria-hidden='true'></i><span class='sr-only'>Berikutnya</span>"
            }
        },
        processing: true,
        serverSide: true,
        pageLength: 10,
        order: [[0, 'asc']],
        serverMethod: 'post',
        ajax: {url: '<?= base_url('rumahUmum/getDataRumahUmum') ?>'},
        initComplete: function () {
            const wrapper = $(this.api().table().container());
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.rumahumum-table-footer');
            wrapper.find('.housing-list-table-scroll').attr({
                tabindex: 0,
                role: 'region',
                'aria-labelledby': 'rumahumum-list-title'
            });
        },
        columns: [
            {data: 'nama_kecamatan', className: 'housing-list-nowrap', render: text},
            {data: 'nama_desa', className: 'housing-list-nowrap', render: text},
            {
                data: 'id_rumah',
                className: 'housing-list-nowrap',
                render: function (data, type, row) {
                    if (type !== 'display') return data;

                    return '<a class="housing-list-detail-link" target="_blank" rel="noopener" href="'
                        + houseDetailUrl + encodeURIComponent(row.id) + '">' + text.display(data || 'Lihat detail') + '</a>';
                }
            },
            {data: 'nama', render: text},
            {data: 'alamat', render: text},
            {
                data: 'status',
                render: function (data, type) {
                    if (type !== 'display') return data;

                    return data === 'RLH'
                        ? '<span class="housing-list-status is-rlh">RLH</span>'
                        : '<span class="housing-list-status is-rtlh">RTLH</span>';
                }
            },
            {data: 'id'}
        ]
    });

    table.on('click', 'tbody tr', function (event) {
        if ($(event.target).closest('a').length) return;

        const row = listData.row(this).data();
        if (row && row.id) {
            window.open(houseDetailUrl + encodeURIComponent(row.id), '_blank', 'noopener');
        }
    });
});
</script>
