<?php
if($this->session->userdata('isLogin') != TRUE ) {
    redirect('web');
}
?>

<style>
    .rumahumum-page {
        color: #18212f;
    }

    .rumahumum-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }

    .rumahumum-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .rumahumum-title-icon {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef7f4;
        color: #12816f;
        font-size: 24px;
    }

    .rumahumum-title h5 {
        margin: 0;
        font-size: 22px;
        font-weight: 800;
        color: #111827;
    }

    .rumahumum-title p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .rumahumum-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .rumahumum-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .rumahumum-panel {
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .rumahumum-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #edf2f7;
        background: #fbfcfe;
    }

    .rumahumum-panel-header strong {
        display: block;
        color: #111827;
        font-size: 15px;
    }

    .rumahumum-panel-header span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-top: 2px;
    }

    .rumahumum-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 20px 8px;
        flex-wrap: wrap;
    }

    .rumahumum-actions,
    .rumahumum-search {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .rumahumum-page div.dt-buttons {
        float: none;
        margin: 0;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .rumahumum-page .dt-button {
        margin: 0 !important;
        border-radius: 8px !important;
        padding: 9px 13px !important;
        box-shadow: none !important;
        font-weight: 800;
        border: 1px solid transparent !important;
    }

    .rumahumum-page .dt-button:hover {
        transform: translateY(-1px);
    }

    .rumahumum-page .button-tambah {
        background: #1769aa !important;
        color: #ffffff !important;
    }

    .rumahumum-page .button-cetak {
        background: #f8fafc !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    .rumahumum-page .button-export {
        background: #12816f !important;
        color: #ffffff !important;
    }

    .rumahumum-page .dataTables_filter {
        float: none !important;
        margin: 0 !important;
    }

    .rumahumum-page .dataTables_filter label {
        margin: 0;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .rumahumum-page .dataTables_filter input {
        width: 260px;
        height: 38px;
        border-radius: 8px !important;
        border: 1px solid #cbd5e1 !important;
        background: #ffffff;
    }

    .rumahumum-page .table-responsive {
        border-radius: 0;
        padding: 0 20px 8px;
        white-space: normal;
    }

    .rumahumum-page table.dataTable {
        border: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 8px !important;
        width: 100% !important;
    }

    .rumahumum-page #tabelrumahumum thead tr {
        background: #243447;
    }

    .rumahumum-page #tabelrumahumum thead th {
        color: #ffffff;
        font-size: 11px;
        letter-spacing: 0;
        text-transform: uppercase;
        border: 0 !important;
        padding: 12px 14px;
    }

    .rumahumum-page #tabelrumahumum tbody tr {
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
        cursor: pointer;
    }

    .rumahumum-page #tabelrumahumum tbody tr:hover {
        background: #f6fbfb;
        transform: translateY(-1px);
    }

    .rumahumum-page #tabelrumahumum tbody td {
        border-top: 1px solid #e7edf3;
        border-bottom: 1px solid #e7edf3;
        border-left: 0;
        border-right: 0;
        padding: 14px;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .rumahumum-page #tabelrumahumum tbody td:first-child {
        border-left: 1px solid #e7edf3;
        border-radius: 8px 0 0 8px;
        font-weight: 800;
        color: #162033;
    }

    .rumahumum-page #tabelrumahumum tbody td:nth-child(3) {
        font-family: "Courier New", monospace;
        color: #1769aa;
        font-weight: 700;
    }

    .rumahumum-page #tabelrumahumum tbody td:last-child {
        border-right: 1px solid #e7edf3;
        border-radius: 0 8px 8px 0;
    }

    .rumahumum-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 76px;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
    }

    .rumahumum-status.is-rlh {
        background: #e8f7ef;
        color: #167044;
    }

    .rumahumum-status.is-rtlh {
        background: #fff3e5;
        color: #a55305;
    }

    .rumahumum-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 20px 18px;
        flex-wrap: wrap;
    }

    .rumahumum-page .dataTables_length label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .rumahumum-page .dataTables_length select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 4px 8px;
    }

    .rumahumum-page .dataTables_paginate {
        float: none !important;
    }

    .rumahumum-page .dataTables_paginate .paginate_button {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        margin: 0 2px !important;
        color: #334155 !important;
    }

    .rumahumum-page .dataTables_paginate .paginate_button.current {
        background: #1769aa !important;
        color: #ffffff !important;
        border-color: #1769aa !important;
    }

    .rumahumum-page .dataTables_processing {
        border-radius: 8px;
        color: #111827;
        font-weight: 800;
    }

    .rumahumum-modal .modal-content {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, .22);
    }

    .rumahumum-modal .modal-header {
        background: #243447;
        color: #ffffff;
        border-radius: 8px 8px 0 0;
        border-bottom: 0;
    }

    .rumahumum-modal .modal-title {
        font-size: 16px;
        font-weight: 800;
    }

    .rumahumum-modal .close {
        color: #ffffff;
        opacity: .9;
    }

    .rumahumum-modal .modal-footer {
        border-top: 1px solid #edf2f7;
    }

    @media(max-width: 768px) {
        .rumahumum-hero,
        .rumahumum-panel-header,
        .rumahumum-table-toolbar,
        .rumahumum-table-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .rumahumum-meta {
            justify-content: flex-start;
        }

        .rumahumum-page .dataTables_filter input {
            width: 100%;
            margin: 8px 0 0 !important;
        }

        .rumahumum-page .table-responsive {
            padding-left: 12px;
            padding-right: 12px;
        }
    }
</style>

<div class="main-panel">
    <div class="content rumahumum-page">
        <div class="container-fluid">
            <section class="rumahumum-hero">
                <div class="rumahumum-title">
                    <span class="rumahumum-title-icon"><i class="la la-home"></i></span>
                    <div>
                        <h5>Rumah Umum</h5>
                        <p>Kelola dan monitor data rumah umum terverifikasi.</p>
                    </div>
                </div>
                <div class="rumahumum-meta">
                    <span class="rumahumum-chip"><i class="la la-check-circle"></i> Data terverifikasi</span>
                    <span class="rumahumum-chip"><i class="la la-mouse-pointer"></i> Klik baris untuk detail</span>
                </div>
            </section>

            <section class="rumahumum-panel">
                <div class="rumahumum-panel-header">
                    <div>
                        <strong>Daftar Rumah</strong>
                        <span>Pencarian dan paginasi diproses langsung dari server.</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="tabelrumahumum" class="table table-borderless dt-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Kecamatan</th>
                                <th>Desa</th>
                                <th>ID Rumah</th>
                                <th>Nama Pemilik</th>
                                <th>Alamat</th>
                                <th>RLH/RTLH</th>
                                <th>id</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </section>
        </div>
    </div>

 <!-- modal export  -->
  <div class="modal fade rumahumum-modal" id="modalExport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="<?= base_url('rumahUmum/cetakPDF') ?>" method="GET">

                <div class="modal-header">
                    <h5 class="modal-title"><i class="la la-file-export mr-2"></i>Filter Export</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        
                        <label>Kecamatan</label>
                        <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="id_kec" required >
                                    
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Desa</label>
                        <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="id_desa" required >
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button class="btn btn-success" id="btnExport">
                        <i class="la la-download mr-1"></i> Export Excel
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- end modal export -->


<script>


$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

    $('#idKec').select2({
        placeholder: "Pilih Kecamatan",

        ajax: {
            dataType: 'json',
            delay: 250,
            method:'post',
            url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
            data: function(params) {
                return {
                    searchTerm: params.term,
                }
            },
            processResults: function(data) {
                return {
                    results: $.map(data, function(obj) {
                        return {
                            id: obj.id_kec,
                            text: obj.nama_kecamatan,
                            
                        };
                    })
                };

            
            }
        }
            
    });

    $(document).on('change','#idKec',function(){

        $("#idDesa").val(null).trigger("change");
        var idKec= $('#idKec').val();

        $('#idDesa').select2({
            placeholder: "Pilih Desa",
            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                data: function(params) {
                    return {
                        searchTerm: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                    
                        results: $.map(data, function(obj) {
                            return {
                                id: obj.id_desa,
                                text: obj.nama_desa,
                                
                            };
                        })
                    };            
                }
            }
        });     
    });
        
	//Datatable user
    const listData = $('#tabelrumahumum').DataTable({
        dom: "<'rumahumum-table-toolbar'<'rumahumum-actions'B><'rumahumum-search'f>>rt<'rumahumum-table-footer'<'rumahumum-length'l><'rumahumum-pagination'p>>",
        buttons: [

        <?php if (cekAkses(8, 'is_create')) : ?>
			{
                 text: '<i class="la la-plus-circle"></i> Tambah',
            className: 'button-tambah btn  btn-sm ',
                    action: function ( e, dt, node, config ) {
                }
                
            },
            {
                    text:'<i class="la la-print"></i> Cetak',
                    className: 'button-cetak btn btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
            {
                   text: '<i class="la la-file-export"></i> Export',
                    className: 'button-export btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             }
        <?php endif ;?>

        ],

        "columnDefs": [
                        { "width": "12%", "targets": 6 },
                        { 'visible': false, 'targets': [6] }
                    ],
        "info":     false,
        "responsive": true,
        "lengthChange": true,
        "language": {
            "search": "Cari",
            "lengthMenu": "Tampilkan _MENU_ data",
            "processing": "Memuat data...",
            "zeroRecords": "Data rumah tidak ditemukan",
            "emptyTable": "Belum ada data rumah umum",
            "paginate": {
                "previous": "<i class='la la-angle-left'></i>",
                "next": "<i class='la la-angle-right'></i>"
            }
        },
        'processing': true,
        'serverSide': true,
        "pageLength": 20, 
        "order": [[0, "asc"]],
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('rumahUmum/getDataRumahUmum')?>'
        },
        'columns': [
		
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah' },
            { data: 'nama' },
            { data: 'alamat' },
            {
                data: 'status',
                render: function(data) {
                    const statusClass = data === 'RLH' ? 'is-rlh' : 'is-rtlh';
                    const icon = data === 'RLH' ? 'la-check-circle' : 'la-exclamation-circle';
                    return '<span class="rumahumum-status '+statusClass+'"><i class="la '+icon+'"></i>'+data+'</span>';
                }
            },
            { data: 'id' }
        
        ],
    });


    $('#tabelrumahumum  tbody').on( 'click', 'tr', function () {
        const rowData = listData.row(this).data();
        if (!rowData || !rowData.id) {
            return;
        }

        const id = rowData.id;
        var url= '<?=base_url('rumahUmum/getRumahumumId/')?>'+id;
        window.open(url,'_blank')

    
    } );

    $(document).on("click",".button-tambah",function(){

            window.location.href = '<?=base_url('rumahUmum/addRumahUmum/')?>';
       
    });

    $(document).on("click",".button-cetak",function(){
        window.location.href = '<?=base_url('rumahUmum/cetakPDF/')?>';
       
    });
    
    $(document).on("click",".button-export",function(){
        // window.location.href = '<?=base_url('rumahUmum/exportExcel/')?>';
        $("#modalExport").modal("show");
    });
    
        
});


        
</script>
