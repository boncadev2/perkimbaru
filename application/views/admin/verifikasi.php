

<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<style>
    .verifikasi-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
    .verifikasi-page > .container-fluid { max-width: 1500px; margin: 0 auto; padding: 0; }
    .verifikasi-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 18px; padding: 22px 24px; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .verifikasi-title { display: flex; align-items: center; gap: 14px; }
    .verifikasi-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 8px; color: #9a3412; background: #fff7ed; font-size: 24px; }
    .verifikasi-title h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
    .verifikasi-title p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
    .verifikasi-meta { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .verifikasi-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #f8fafc; font-size: 12px; font-weight: 800; }
    .verifikasi-panel { overflow: hidden; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .verifikasi-panel-header { padding: 16px 20px; border-bottom: 1px solid #edf2f7; background: #fbfcfe; }
    .verifikasi-panel-header strong { display: block; color: #111827; font-size: 15px; }
    .verifikasi-panel-header span { display: block; margin-top: 2px; color: #64748b; font-size: 12px; }
    .verifikasi-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 16px 20px 8px; flex-wrap: wrap; }
    .verifikasi-actions, .verifikasi-search { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .verifikasi-page .dt-button { margin: 0 !important; padding: 9px 13px !important; border: 0 !important; border-radius: 8px !important; color: #fff !important; background: #c2410c !important; box-shadow: none !important; font-weight: 800; }
    .verifikasi-page .dt-button:hover { background: #9a3412 !important; transform: translateY(-1px); }
    .verifikasi-page .button-tambah { background: #dc2626 !important; }
    .verifikasi-page .button-tambah:hover { background: #b91c1c !important; }
    .verifikasi-page .button-export { background: #16a34a !important; margin-left: 6px !important; }
    .verifikasi-page .button-export:hover { background: #15803d !important; }
    .verifikasi-page .dataTables_filter { float: none !important; margin: 0 !important; }
    .verifikasi-page .dataTables_filter label { margin: 0; color: #475569; font-size: 13px; font-weight: 700; }
    .verifikasi-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .verifikasi-table-wrap { overflow-x: auto; padding: 0 20px 8px; }
    .verifikasi-page #tabelrumah { min-width: 980px; margin: 0 !important; border: 0; font-size: 13px; }
    .verifikasi-page #tabelrumah thead th { padding: 12px 14px; border: 0 !important; color: #fff; background: #243447; font-size: 11px; font-weight: 800; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .verifikasi-page #tabelrumah tbody tr { background: #fff; transition: background-color .15s ease; }
    .verifikasi-page #tabelrumah tbody tr:hover { background: #fff7ed; }
    .verifikasi-page #tabelrumah tbody td { padding: 13px 14px; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; color: #334155; vertical-align: middle; }
    .verifikasi-page #tabelrumah tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; }
    .verifikasi-page #tabelrumah tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    .verifikasi-page .badge-kategori { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; }
    .verifikasi-page .viewRumah { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 1px solid #fed7aa; border-radius: 8px; color: #c2410c; background: #fff7ed; }
    .verifikasi-page .viewRumah:hover { color: #fff; background: #c2410c; }
    .verifikasi-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 8px 20px 18px; flex-wrap: wrap; }
    .verifikasi-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 700; }
    .verifikasi-page .dataTables_length select { padding: 4px 8px; border: 1px solid #cbd5e1; border-radius: 8px; }
    .verifikasi-page .dataTables_paginate { float: none !important; }
    .verifikasi-page .dataTables_paginate .paginate_button { margin: 0 2px !important; border: 1px solid #e2e8f0 !important; border-radius: 8px !important; color: #334155 !important; }
    .verifikasi-page .dataTables_paginate .paginate_button.current { border-color: #c2410c !important; color: #fff !important; background: #c2410c !important; }
    @media (max-width: 768px) {
        .verifikasi-page { padding: 16px 10px !important; }
        .verifikasi-hero, .verifikasi-toolbar, .verifikasi-table-footer { align-items: stretch; flex-direction: column; }
        .verifikasi-meta { justify-content: flex-start; }
        .verifikasi-page .dataTables_filter input { width: 100%; margin: 8px 0 0 !important; }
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
                        <div class="verifikasi-actions"></div>
                        <div class="verifikasi-search"></div>
                    </div>
                    <div class="verifikasi-table-wrap">
                        <table id="tabelrumah"
                                    class="table table-hover dt-responsive"
                                    width="100%">
                                <thead>
                                <tr bgcolor="#FFFFFF">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:10pt;">Kategori</th>
                                    <th style="color:white; font-size:10pt;">Nama Pemilik</th>
                                    <th style="color:white; font-size:10pt;">Alamat</th>
									<th style="color:white; font-size:10pt;">Kelurahan</th>
                                    <th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th style="color:white; font-size:10pt;">Surveyor</th>
                                    <th style="color:white; font-size:10pt;">Tanggal Input</th>
                                    <th style="color:white; font-size:10pt;">Aksi</th>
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
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden;">
                <form id="formExportTahun" action="<?= base_url('verifikasi/exportData') ?>" method="GET" target="_blank">
                    <div class="modal-header" style="background: #1e293b; color: #fff; padding: 16px 20px;">
                        <h5 class="modal-title font-weight-bold" id="modalExportTahunLabel" style="font-size: 16px; display: flex; align-items: center; gap: 8px;">
                            <i class="la la-file-excel-o" style="font-size: 20px; color: #4ade80;"></i> Export Data Rumah
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.8;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding: 24px 20px;">
                        <div class="form-group mb-0">
                            <label for="selectTahun" class="font-weight-bold text-dark" style="font-size: 13px;">Pilih Tahun</label>
                            <select class="form-control" id="selectTahun" name="tahun" required style="border-radius: 8px; height: 42px; border: 1px solid #cbd5e1; font-weight: 600;">
                                <option value="">-- Pilih Tahun --</option>
                                <option value="all">Semua Tahun</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                            </select>
                            <small class="form-text text-muted mt-2">
                                <i class="la la-info-circle text-info"></i> File Excel akan memuat kolom data: <strong>Kecamatan | Desa | Jumlah Rumah</strong>.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer" style="background: #f8fafc; padding: 12px 20px; border-top: 1px solid #e2e8f0;">
                        <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 8px; font-weight: 600;">Batal</button>
                        <button type="submit" class="btn btn-success" style="border-radius: 8px; font-weight: 700; background: #16a34a; border-color: #16a34a; padding: 8px 18px;">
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
            wrapper.find('.dt-buttons').appendTo('.verifikasi-actions');
            wrapper.find('.dataTables_filter').appendTo('.verifikasi-search');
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
