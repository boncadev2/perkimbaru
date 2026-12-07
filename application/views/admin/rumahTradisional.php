
<?php
$traditionalTitle = isset($traditionalTitle) ? $traditionalTitle : 'Rumah Tradisional';
$traditionalDescription = isset($traditionalDescription) ? $traditionalDescription : 'Kelola dan monitor data rumah tradisional.';
$traditionalDataUrl = isset($traditionalDataUrl) ? $traditionalDataUrl : 'rumahTradisional/getDataRumahTradisional';
$traditionalDetailUrl = isset($traditionalDetailUrl) ? $traditionalDetailUrl : 'rumahTradisional/getrumahlontiokid/';
$traditionalAddUrl = isset($traditionalAddUrl) ? $traditionalAddUrl : 'rumahTradisional/addrumahtradisional/';
$traditionalExportUrl = isset($traditionalExportUrl) ? $traditionalExportUrl : 'rumahTradisional/exportExcelTradisional/';
$traditionalPrintUrl = isset($traditionalPrintUrl) ? $traditionalPrintUrl : 'rumahTradisional/cetakTradisionalPDF/all';
?>

<style>
    #tabelrumahlontiok {
        width: 100% !important;
        table-layout: fixed;
    }

    #tabelrumahlontiok th,
    #tabelrumahlontiok td {
        vertical-align: middle;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    #tabelrumahlontiok td:first-child,
    #tabelrumahlontiok th:first-child {
        width: 320px !important;
        min-width: 320px !important;
    }

    #tabelrumahlontiok .rumah-tradisional-photo {
        display: block;
        width: 300px !important;
        min-width: 300px !important;
        max-width: none !important;
        height: 200px !important;
        min-height: 200px !important;
        object-fit: cover;
        border-radius: 8px;
    }

    .rumah-tradisional-table-wrap {
        width: 100%;
        overflow: visible;
    }

    .rumah-tradisional-table-wrap .dataTables_scrollBody {
        overflow: visible !important;
    }

    #tabelrumahlontiok_wrapper {
        width: 100% !important;
        max-width: 100%;
        min-width: 0;
        overflow: hidden;
    }

    #tabelrumahlontiok_wrapper .dataTables_paginate {
        float: none !important;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        text-align: right;
        overflow: hidden;
    }

    #tabelrumahlontiok_wrapper .dataTables_paginate .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 2px;
        max-width: 100%;
        margin: 8px 0 0;
    }

    #tabelrumahlontiok_wrapper .dataTables_paginate .paginate_button {
        flex: 0 0 auto;
    }

    #tabelrumahlontiok_wrapper .dataTables_info,
    #tabelrumahlontiok_wrapper .dataTables_length,
    #tabelrumahlontiok_wrapper .dataTables_filter {
        max-width: 100%;
    }

    .rumahtradisional-page {
        color: #18212f;
    }

    .rumahtradisional-hero,
    .rumahtradisional-panel {
        background: #ffffff;
        border: 1px solid #e7edf3;
        border-radius: 8px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06);
    }

    .rumahtradisional-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px 24px;
    }

    .rumahtradisional-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .rumahtradisional-title-icon {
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

    .rumahtradisional-title h5 {
        margin: 0;
        color: #111827;
        font-size: 22px;
        font-weight: 800;
    }

    .rumahtradisional-title p,
    .rumahtradisional-panel-header span {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .rumahtradisional-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .rumahtradisional-panel {
        overflow: hidden;
    }

    .rumahtradisional-panel-header {
        padding: 16px 20px;
        border-bottom: 1px solid #edf2f7;
        background: #fbfcfe;
    }

    .rumahtradisional-panel-header strong {
        display: block;
        color: #111827;
        font-size: 15px;
    }

    .rumahtradisional-table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 20px 8px;
        flex-wrap: wrap;
    }

    .rumahtradisional-page div.dt-buttons {
        display: flex;
        gap: 8px;
        float: none;
        margin: 0;
        flex-wrap: wrap;
    }

    .rumahtradisional-page .dt-button {
        margin: 0 !important;
        padding: 9px 13px !important;
        border: 1px solid transparent !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        font-weight: 800;
    }

    .rumahtradisional-page .button-tambah {
        background: #1769aa !important;
        color: #ffffff !important;
    }

    .rumahtradisional-page .button-cetak {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #334155 !important;
    }

    .rumahtradisional-page .button-export {
        background: #12816f !important;
        color: #ffffff !important;
    }

    .rumahtradisional-page .dataTables_filter {
        float: none !important;
        margin: 0 !important;
    }

    .rumahtradisional-page .dataTables_filter label {
        margin: 0;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .rumahtradisional-page .dataTables_filter input {
        width: 260px;
        height: 38px;
        margin-left: 8px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
    }

    .rumahtradisional-page .rumah-tradisional-table-wrap {
        padding: 0 20px 8px;
    }

    .rumahtradisional-page #tabelrumahlontiok {
        border: 0 !important;
        border-spacing: 0 8px !important;
    }

    .rumahtradisional-page #tabelrumahlontiok thead tr {
        background: #243447;
    }

    .rumahtradisional-page #tabelrumahlontiok thead th {
        padding: 12px 14px;
        border: 0 !important;
        color: #ffffff;
        font-size: 11px;
        text-transform: uppercase;
    }

    .rumahtradisional-page #tabelrumahlontiok tbody tr {
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
        cursor: pointer;
    }

    .rumahtradisional-page #tabelrumahlontiok tbody tr:hover {
        background: #f6fbfb;
        transform: translateY(-1px);
    }

    .rumahtradisional-page #tabelrumahlontiok tbody td {
        padding: 14px;
        border-top: 1px solid #e7edf3;
        border-bottom: 1px solid #e7edf3;
        border-left: 0;
        border-right: 0;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .rumahtradisional-page #tabelrumahlontiok tbody td:first-child {
        border-left: 1px solid #e7edf3;
        border-radius: 8px 0 0 8px;
    }

    .rumahtradisional-page #tabelrumahlontiok tbody td:last-child {
        border-right: 1px solid #e7edf3;
        border-radius: 0 8px 8px 0;
    }

    .rumahtradisional-page .rumah-tradisional-photo {
        border-radius: 8px;
    }

    .rumahtradisional-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 20px 18px;
        flex-wrap: wrap;
    }

    .rumahtradisional-page .dataTables_length label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .rumahtradisional-page .dataTables_paginate {
        float: none !important;
    }

    .rumahtradisional-page .dataTables_paginate .paginate_button {
        margin: 0 2px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        color: #334155 !important;
    }

    @media (max-width: 767px) {
        .rumahtradisional-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .rumahtradisional-page .dataTables_filter input {
            width: min(260px, 100%);
            max-width: 100%;
        }
    }
</style>

<div class="main-panel">
		<div class="content rumahtradisional-page">
			<div class="container-fluid">
				 <section class="rumahtradisional-hero">
                    <div class="rumahtradisional-title">
                        <span class="rumahtradisional-title-icon"><i class="la la-home"></i></span>
                        <div>
                            <h5><?= html_escape($traditionalTitle) ?></h5>
                            <p><?= html_escape($traditionalDescription) ?></p>
                        </div>
                    </div>
                    <span class="rumahtradisional-chip"><i class="la la-database"></i> Data rumah tradisional</span>
                </section>

                <section class="rumahtradisional-panel">
                    <div class="rumahtradisional-panel-header">
                        <strong>Daftar <?= html_escape($traditionalTitle) ?></strong>
                        <span>Gunakan pencarian atau pilih baris untuk melihat detail data.</span>
                    </div>
                    <div class="table-responsive rumah-tradisional-table-wrap">
                    <table id="tabelrumahlontiok"
                        class="table table-borderless dt-responsive"
                        width="100%">

                           
                                <thead>
                                <tr>
									<!-- <th>No</th> -->
                                    <th>Gambar</th>
                                    <th>Kecamatan</th>
                                    <th>Desa</th>
									<th>ID</th>
                                    <th>Nama Pemilik</th>
                                    <th>Jenis</th>
                                    <th>Tahun Bangun</th>
                                    <th>RLH/RTLH</th>
                                    <th>id</th>
                                </tr>
                                </thead>
                            </table>

                        </div>
                </section>
                    </div>
        </div>

<script>


$(document).ready(()=>{
    
    let map;
    var litlang;
    var lat;
    var long;

	//Datatable user
    const listData = $('#tabelrumahlontiok').DataTable({
        dom: "<'rumahtradisional-table-toolbar'<'rumahtradisional-actions'B><'rumahtradisional-search'f>>rt<'rumahtradisional-table-footer'<'rumahtradisional-length'l><'rumahtradisional-pagination'p>>",
        buttons: [

           <?php if (cekAkses([10, 11, 12, 16], 'is_create')) : ?>
			{
            text: '<i class="la la-plus-circle"></i> Tambah',
            className: 'button-tambah btn  btn-sm ',
                action: function ( e, dt, node, config ) {
                   
                }

                
            },
               <?php endif; ?>
             <?php if($this->session->userdata('isLogin') == TRUE ): ?>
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
                      
                    }
             }
             <?php endif; ?>
           

        ],

        "columnDefs": [
            // Kolom 0 (Gambar) selalu tampil di semua ukuran layar (tidak disembunyikan ke bawah)
            { "className": "all", "targets": 0 },
            { "width": "320px", "targets": 0 },
            
            // Konfigurasi asli Anda
            { "width": "12%", "targets": 8 },
            { "visible": false, "targets": [8] }
        ],
        "info":     false,
        "responsive": false,
        "scrollX": false,
        "autoWidth": false,
        "lengthChange": true,
        "pageLength": 20,
        "order": [[1, "asc"]],
        "language": {
            "search": "Cari",
            "lengthMenu": "Tampilkan _MENU_ data",
            "processing": "Memuat data...",
            "zeroRecords": "Data rumah tradisional tidak ditemukan",
            "emptyTable": "Belum ada data rumah tradisional",
            "paginate": {
                "previous": "<i class='la la-angle-left'></i>",
                "next": "<i class='la la-angle-right'></i>"
            }
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url($traditionalDataUrl)?>'
        },
        'columns': [
		    { data: 'foto1' },
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'id_rumah' },
            { data: 'nama' },
            { data: 'jenis' },
            { data: 'tahun' },
            { data: 'status' },
            { data: 'id' }
        
        ],
    });




    $('#tabelrumahlontiok  tbody').on( 'click', 'tr', function () {
  
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
   
            id = listData.row(this).data().id;
            window.location.href = '<?=base_url($traditionalDetailUrl)?>'+id;
            <?php } else { ?>
            
         <?php }?>



    } );

    $(document).on("click",".button-tambah",function(){

            window.location.href = '<?=base_url($traditionalAddUrl)?>';
 
    });

    $(document).on("click",".button-export",function(){
    
            window.location.href = '<?=base_url($traditionalExportUrl)?>';

    });

    $(document).on("click",".button-cetak",function(){
    
    <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
        window.location.href = '<?=base_url($traditionalPrintUrl)?>';
        <?php } else { ?>
    
    <?php }?>


    });


        
});


</script>
