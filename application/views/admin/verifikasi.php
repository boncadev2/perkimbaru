<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<style>
    /* ==========================================================================
       VERIFIKASI — dirapikan mengikuti bahasa Daftar/Rekap/Master.
       Warna header mengikuti stylesheet dashboard.
       ========================================================================== */
    .verifikasi-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
    .verifikasi-page > .container-fluid { max-width: 1500px; margin: 0 auto; padding: 0; }

    /* Hero — garis atas oranye seperti Daftar/Rekap/Master */
    .verifikasi-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 16px; padding: 20px 24px; border: 1px solid #e5e7eb; border-top: 4px solid #ea580c; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .verifikasi-title { display: flex; align-items: center; gap: 14px; }
    .verifikasi-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 10px; color: #c2410c; background: #fff7ed; font-size: 24px; }
    .verifikasi-eyebrow { display: block; margin-bottom: 4px; color: #c2410c; font-size: 11px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .verifikasi-title h1 { margin: 0; color: #111827; font-size: 20px; font-weight: 800; }
    .verifikasi-title p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
    .verifikasi-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .verifikasi-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 12px; font-weight: 800; }

    /* Panel */
    .verifikasi-panel { overflow: hidden; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .verifikasi-panel-header { padding: 16px 20px; border-bottom: 1px solid #ffedd5; background: #fff7ed; }
    .verifikasi-panel-header strong { display: block; color: #111827; font-size: 15px; font-weight: 800; }
    .verifikasi-panel-header span { display: block; margin-top: 2px; color: #64748b; font-size: 12px; }

    /* Letakkan pencarian sebelum Progres Surveyor dan Export Data. */
    .verifikasi-toolbar { --verifikasi-toolbar-gap: 8px; display: flex; align-items: center; justify-content: flex-end; gap: var(--verifikasi-toolbar-gap); padding: 14px 20px; flex-wrap: wrap; }
    .verifikasi-search { display: flex; align-items: center; gap: var(--verifikasi-toolbar-gap); min-width: 0; max-width: 100%; }
    .verifikasi-actions .dt-buttons { float: none; margin: 0; }
    .verifikasi-search .button-tambah { flex: none; }
    .verifikasi-page .dt-button { display: inline-flex; align-items: center; gap: 7px; height: 38px; margin: 0 !important; padding: 0 14px !important; border: 0 !important; border-radius: 8px !important; color: #fff !important; background: #c2410c !important; box-shadow: none !important; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .verifikasi-page .dt-button:hover { background: #9a3412 !important; }
    .verifikasi-page .button-tambah { background: #dc2626 !important; }
    .verifikasi-page .button-tambah:hover { background: #b91c1c !important; }
    .verifikasi-page .button-export { background: #555151 !important; }
    .verifikasi-page .button-export:hover { background: #6a6b6a !important; }
    .verifikasi-page .dataTables_filter { float: none !important; margin: 0 !important; min-width: 0; }
    .verifikasi-page .dataTables_filter label { display: inline-flex; align-items: center; margin: 0; color: #475569; font-size: 13px; font-weight: 700; }
    .verifikasi-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .verifikasi-page .dataTables_filter input:focus { border-color: #ea580c !important; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15); outline: none; }

    /* Tabel dengan baris datar seperti halaman Daftar. */
    .verifikasi-table-wrap { overflow-x: auto; padding: 0 20px 8px; }
    .verifikasi-page #tabelrumah { min-width: 980px; margin: 0 !important; border: 0; font-size: 13px; }
    .verifikasi-page #tabelrumah thead th { padding: 12px 14px; border: 0 !important; font-size: 11px; font-weight: 800; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .verifikasi-page #tabelrumah tbody tr { background: #fff; transition: background-color .15s ease; }
    .verifikasi-page #tabelrumah tbody tr:nth-child(even) { background: #f8fafc; }
    .verifikasi-page #tabelrumah tbody tr:hover { background: #fff7ed; }
    .verifikasi-page #tabelrumah tbody td { padding: 13px 14px; border: 0 !important; border-bottom: 1px solid #eef2f7 !important; color: #334155; vertical-align: middle; }
    .verifikasi-page .badge-kategori { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; }
    .verifikasi-page .viewRumah { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 1px solid #fed7aa; border-radius: 8px; color: #c2410c; background: #fff7ed; }
    .verifikasi-page .viewRumah:hover { color: #fff; background: #c2410c; }

    /* Footer & pagination — kecil 28px, oranye, seperti Daftar/Master */
    .verifikasi-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px 16px; padding: 10px 20px 14px; border-top: 1px solid #eef2f7; flex-wrap: wrap; }
    .verifikasi-page .dataTables_length label { display: flex; align-items: center; gap: 6px; margin: 0; color: #64748b; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .verifikasi-page .dataTables_length select { padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .verifikasi-page .dataTables_paginate { float: none !important; margin-left: auto; padding-top: 0; }

    /* Override pagination template (custom-dashboard.css) — ID + !important */
    #tabelrumah_paginate .pagination { display: flex !important; gap: 4px !important; margin: 0 !important; padding: 0 !important; list-style: none !important; }
    #tabelrumah_paginate .paginate_button.page-item { min-width: 0 !important; height: auto !important; margin: 0 !important; padding: 0 !important; border: 0 !important; border-radius: 0 !important; background: transparent !important; font-size: inherit !important; line-height: inherit !important; box-shadow: none !important; }
    #tabelrumah_paginate .page-item .page-link { display: inline-flex !important; align-items: center !important; justify-content: center !important; min-width: 28px !important; height: 28px !important; margin: 0 !important; padding: 0 8px !important; border: 1px solid #e2e8f0 !important; border-radius: 6px !important; color: #334155 !important; background: #fff !important; font-size: 12px !important; line-height: 1 !important; text-decoration: none !important; box-shadow: none !important; }
    #tabelrumah_paginate .page-item .page-link:hover { background: #f8fafc !important; }
    #tabelrumah_paginate .page-item .page-link:focus { outline: none !important; box-shadow: 0 0 0 3px rgba(234, 88, 12, .15) !important; }
    #tabelrumah_paginate .page-item.active .page-link { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    #tabelrumah_paginate .page-item.disabled .page-link { color: #94a3b8 !important; background: #fff !important; }
    #tabelrumah_paginate .paginate_button { min-width: 28px !important; height: 28px !important; margin: 0 2px !important; padding: 0 8px !important; border: 1px solid #e2e8f0 !important; border-radius: 6px !important; color: #334155 !important; background: #fff !important; font-size: 12px !important; line-height: 26px !important; text-align: center !important; box-shadow: none !important; }
    #tabelrumah_paginate .paginate_button:hover { background: #f8fafc !important; }
    #tabelrumah_paginate .paginate_button.current { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    #tabelrumah_paginate .paginate_button.disabled { color: #94a3b8 !important; }

    /* Modal export — inline style dipindah ke CSS, header oranye */
    .verifikasi-modal .modal-content { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, .1), 0 10px 10px -5px rgba(0, 0, 0, .04); }
    .verifikasi-modal .modal-header { background: #c2410c; color: #fff; padding: 16px 20px; border: none; }
    .verifikasi-modal .modal-header .modal-title { font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px; color: #fff; }
    .verifikasi-modal .modal-header .modal-title i { font-size: 20px; color: #ffedd5; }
    .verifikasi-modal .modal-header .close { color: #fff; opacity: .8; text-shadow: none; }
    .verifikasi-modal .modal-header .close:hover { opacity: 1; }
    .verifikasi-modal .modal-body { padding: 24px 20px; }
    .verifikasi-modal .modal-body label { font-size: 13px; font-weight: 700; color: #1e293b; }
    .verifikasi-modal .modal-body select.form-control { border-radius: 8px !important; height: 42px !important; border: 1px solid #cbd5e1 !important; font-weight: 600; }
    .verifikasi-modal .modal-body .form-text { margin-top: 8px; }
    .verifikasi-modal .modal-footer { background: #f8fafc; padding: 12px 20px; border-top: 1px solid #e2e8f0; }
    .verifikasi-modal .modal-footer .btn { border-radius: 8px; font-weight: 600; }
    .verifikasi-modal .modal-footer .btn-success { font-weight: 700; background: #16a34a; border-color: #16a34a; padding: 8px 18px; }
    .verifikasi-modal .modal-footer .btn-success:hover { background: #15803d; border-color: #15803d; }

    /* Responsif — toolbar tetap satu baris yang membungkus (bukan kolom) */
    @media (max-width: 768px) {
        .verifikasi-page { padding: 16px 10px !important; }
        .verifikasi-hero { align-items: flex-start; flex-direction: column; }
        .verifikasi-meta { justify-content: flex-start; }
        .verifikasi-toolbar { padding-inline: 12px; }
        .verifikasi-page .dataTables_filter label { display: flex; width: 100%; }
        .verifikasi-page .dataTables_filter input { flex: 1; width: auto; min-width: 0; margin: 0 0 0 8px !important; }
        .verifikasi-table-wrap { padding-right: 12px; padding-left: 12px; }
    }
</style>

	<div class="main-panel">
		<div class="content verifikasi-page">
			<div class="container-fluid">
                <section class="verifikasi-hero">
                    <div class="verifikasi-title">
                        <span class="verifikasi-title-icon"><i class="la la-shield"></i></span>
                        <div>
                            <span class="verifikasi-eyebrow">Verifikasi &middot; Kabupaten Kampar</span>
                            <h1>Verifikasi Data Rumah</h1>
                            <p>Kelola antrian data rumah dari hasil pendataan lapangan.</p>
                        </div>
                    </div>
                    <div class="verifikasi-meta">
                        <span class="verifikasi-chip"><i class="la la-clock-o"></i> <span id="verifikasi-count">Memuat antrean...</span></span>
                        <span class="verifikasi-chip"><i class="la la-external-link"></i> Detail di tab baru</span>
                    </div>
                </section>
                <section class="verifikasi-panel">
                    <div class="verifikasi-panel-header">
                        <strong>Antrian Verifikasi</strong>
                        <span>Periksa detail data sebelum melakukan verifikasi.</span>
                    </div>
                    <div class="verifikasi-toolbar">
                        <div class="verifikasi-search"></div>
                        <div class="verifikasi-actions"></div>
                    </div>
                    <div class="verifikasi-table-wrap">
                        <table id="tabelrumah"
                                    class="table table-hover dt-responsive"
                                    width="100%">
                                <thead>
                                <tr>
									<!-- <th>No</th> -->
                                    <th>Kategori</th>
                                    <th>Nama Pemilik</th>
                                    <th>Alamat</th>
									<th>Kelurahan</th>
                                    <th>Kecamatan</th>
                                    <th>Surveyor</th>
                                    <th>Tanggal Input</th>
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                            </table>
                    </div>
                    <div class="verifikasi-table-footer"></div>
                </section>
            </div>
        </div>

    <!-- Modal Export Data Per Tahun -->
    <div class="modal fade verifikasi-modal" id="modalExportTahun" tabindex="-1" role="dialog" aria-labelledby="modalExportTahunLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formExportTahun" action="<?= base_url('verifikasi/exportData') ?>" method="GET" target="_blank">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold" id="modalExportTahunLabel">
                            <i class="la la-file-excel-o"></i> Export Data Rumah
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-0">
                            <label for="selectTahun" class="font-weight-bold text-dark">Pilih Tahun</label>
                            <select class="form-control" id="selectTahun" name="tahun" required>
                                <option value="">-- Pilih Tahun --</option>
                                <option value="all">Semua Tahun</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                            <small class="form-text text-muted">
                                <i class="la la-info-circle text-info"></i> File Excel akan memuat kolom data: <strong>Kecamatan | Desa | Jumlah Rumah</strong>.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="la la-download mr-1"></i> Export Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>



$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

	//Datatable user
    const listData = $('#tabelrumah').DataTable({
        dom: 'Bfrtip',
        buttons: [
			{
                text: '<i class="fa-solid fa-bars-progress"></i> Progres Surveyor',
                className: 'button-tambah btn btn-rounded btn-danger btn-sm',
                action: function ( e, dt, node, config ) {
                }
            },
            {
                text: '<i class="fa-solid fa-file-excel"></i> Export Data',
                className: 'button-export btn btn-rounded btn-success btn-sm',
                action: function ( e, dt, node, config ) {
                    $('#modalExportTahun').modal('show');
                }
            }
        ],

        columnDefs: [
            {
                targets: 7,
                className: 'text-center'
            }
        ],
        "info":     false,
        "responsive": false,
        "autoWidth": true,
        "lengthChange": true,

        "pageLength": 50,
        "language": {
            "search": "Cari",
            "lengthMenu": "Tampilkan _MENU_ data",
            "processing": "Memuat data...",
            "zeroRecords": "Data verifikasi tidak ditemukan",
            "emptyTable": "Belum ada data untuk diverifikasi",
            "paginate": { "previous": "<i class='la la-angle-left'></i>", "next": "<i class='la la-angle-right'></i>" }
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('verifikasi/getDataVerifikasi')?>'
        },
        xhr: function (event, settings, json) {
            if (json) {
                $('#verifikasi-count').text((json.iTotalDisplayRecords || 0) + ' data menunggu');
            }
        },
        'columns': [
            { data: 'kategori'},
            { data: 'nama'},
            { data: 'alamat' },
            { data: 'nama_desa' },
            { data: 'nama_kecamatan' },
            { data: 'surveyor' },
            { data: 'tglinput' },
            { data: 'aksi' }
        
        ],
        initComplete: function () {
            const wrapper = $('#tabelrumah_wrapper');
            const buttons = wrapper.find('.dt-buttons').appendTo('.verifikasi-actions');
            wrapper.find('.dataTables_filter').appendTo('.verifikasi-search');
            buttons.find('.button-tambah').appendTo('.verifikasi-search');
            wrapper.find('.dataTables_length, .dataTables_paginate').appendTo('.verifikasi-table-footer');
        }
    });

$(document).on("click", ".viewRumah", function() {
    var id = $(this).attr('id'); 
    var kategori = $(this).attr("kat");  
    kategori = kategori.replace(" ", "");
    
    var url = '<?=base_url('verifikasi/getVerifikasiId/')?>' + kategori + '/' + id;

    // Buka di tab baru
    window.open(url, '_blank');
});

    $(document).on("click",".button-tambah",function(){
        window.location.href = '<?=base_url('verifikasi/progresUser/')?>';

    });

    $(document).on("click",".button-export",function(){
        $('#modalExportTahun').modal('show');
    });

    $(document).on("submit","#formExportTahun",function(){
        setTimeout(function(){
            $('#modalExportTahun').modal('hide');
        }, 150);
    });
    




        
});

$(function() {
                    //rumahumum
                    const collapseExample = $("#maindata");
                    
                    collapseExample.on("shown.bs.collapse", function() {
                        localStorage.setItem("collapseExample", "show");
                        });

                    collapseExample.on("hidden.bs.collapse", function() {
                        localStorage.setItem("collapseExample", "hide");
                    });

                    const showExampleCollapse = localStorage.getItem("collapseExample");

                    if (showExampleCollapse === "show") {
                        collapseExample.collapse("show");
                    } else {
                        collapseExample.collapse("hide");
                    }


    });
    
</script>
</div>
