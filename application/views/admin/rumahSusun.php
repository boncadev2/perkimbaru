
<style>
    .rumahsusun-page { color: #18212f; }
    .rumahsusun-page .rumahsusun-hero,
    .rumahsusun-page .rumahsusun-panel { background: #fff; border: 1px solid #e7edf3; border-radius: 8px; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .rumahsusun-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .rumahsusun-title { display: flex; align-items: center; gap: 14px; }
    .rumahsusun-title-icon { display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; color: #fff; background: #c2410c; border-radius: 8px; font-size: 22px; }
    .rumahsusun-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .rumahsusun-title p { margin: 0; color: #64748b; font-size: 13px; }
    .rumahsusun-chip { padding: 8px 12px; color: #9a3412; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 999px; font-size: 12px; }
    .rumahsusun-panel-header { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 20px; border-bottom: 1px solid #e7edf3; }
    .rumahsusun-panel-header strong { color: #243447; font-size: 14px; font-weight: 600; }
    .rumahsusun-panel-header span { color: #64748b; font-size: 12px; }
    .rumahsusun-table-wrap { width: 100%; overflow: visible; padding: 0 20px 8px; }
    #tabelrumahsusun { width: 100% !important; table-layout: fixed; border: 0 !important; border-spacing: 0 8px !important; }
    #tabelrumahsusun th, #tabelrumahsusun td { vertical-align: middle; white-space: normal; overflow-wrap: anywhere; }
    #tabelrumahsusun th:first-child, #tabelrumahsusun td:first-child { width: 320px !important; min-width: 320px !important; }
    #tabelrumahsusun .rumah-susun-photo { display: block; width: 300px !important; min-width: 300px !important; max-width: none !important; height: 200px !important; min-height: 200px !important; object-fit: cover; border-radius: 8px; }
    .rumahsusun-page #tabelrumahsusun thead tr { background: #243447; }
    .rumahsusun-page #tabelrumahsusun thead th { padding: 12px 14px; border: 0 !important; color: #fff; font-size: 11px; font-weight: 600; text-transform: uppercase; }
    .rumahsusun-page #tabelrumahsusun tbody tr { background: #fff; box-shadow: 0 2px 10px rgba(15, 23, 42, .05); cursor: pointer; }
    .rumahsusun-page #tabelrumahsusun tbody tr:hover { background: #f6fbfb; transform: translateY(-1px); }
    .rumahsusun-page #tabelrumahsusun tbody td { padding: 14px; border-top: 1px solid #e7edf3; border-bottom: 1px solid #e7edf3; border-left: 0; border-right: 0; color: #334155; font-size: 13px; }
    .rumahsusun-page #tabelrumahsusun tbody td:first-child { border-left: 1px solid #e7edf3; border-radius: 8px 0 0 8px; }
    .rumahsusun-page #tabelrumahsusun tbody td:last-child { border-right: 1px solid #e7edf3; border-radius: 0 8px 8px 0; }
    #tabelrumahsusun_wrapper { width: 100%; max-width: 100%; overflow: hidden; }
    .rumahsusun-table-toolbar, .rumahsusun-table-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .rumahsusun-table-toolbar { padding: 18px 20px 10px; }
    .rumahsusun-table-footer { padding: 8px 20px 18px; }
    .rumahsusun-page .dataTables_filter input { width: 260px; height: 38px; margin-left: 8px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; }
    .rumahsusun-page .dataTables_length label { color: #64748b; font-size: 13px; font-weight: 500; }
    .rumahsusun-page .dataTables_paginate { float: none !important; }
    .rumahsusun-page .dataTables_paginate .pagination { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 2px; margin: 0; }
    .rumahsusun-page .dataTables_paginate .paginate_button { margin: 0 !important; border: 1px solid #e2e8f0 !important; border-radius: 8px !important; color: #334155 !important; }
    .rumahsusun-page .button-tambah { background: #c2410c !important; border-color: #c2410c !important; }
    @media (max-width: 767px) { .rumahsusun-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .rumahsusun-panel-header { align-items: flex-start; flex-direction: column; } .rumahsusun-page .dataTables_filter input { width: min(260px, 100%); } }
</style>

<div class="main-panel">
    <div class="content rumahsusun-page">
        <div class="container-fluid">
            <section class="rumahsusun-hero">
                <div class="rumahsusun-title">
                    <span class="rumahsusun-title-icon"><i class="la la-building"></i></span>
                    <div><h5>Rumah Susun</h5><p>Kelola dan monitor data rumah susun.</p></div>
                </div>
                <span class="rumahsusun-chip"><i class="la la-database"></i> Data rumah susun</span>
            </section>
            <section class="rumahsusun-panel">
                <div class="rumahsusun-panel-header"><strong>Daftar Rumah Susun</strong><span>Gunakan pencarian atau pilih baris untuk melihat detail data.</span></div>
                <div class="table-responsive rumahsusun-table-wrap">
                    <table id="tabelrumahsusun" class="table table-borderless dt-responsive" width="100%">
                        <thead><tr>
                            <th>Gambar</th><th>Lembaga Penerima</th><th>Pengguna</th><th>Alamat</th><th>Jenis Rusun</th><th>Jumlah Lantai</th><th>Jumlah Kamar</th><th>Kapasitas</th><th>Biaya Pembangunan</th><th>Tahun Pembangunan</th><th>Serah Terima Aset</th><th>Aksi</th>
                        </tr></thead>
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

    <?php if (cekAkses(23, 'is_create')) : ?>
    var domLayout = "<'rumahsusun-table-toolbar'<'rumahsusun-actions'B><'rumahsusun-search'f>>rt<'rumahsusun-table-footer'<'rumahsusun-length'l><'rumahsusun-pagination'p>>";
    var buttonsConfig = [
            {
             
                text: '<i class="fa fa-database"></i> Tambah Data',
                className: 'button-tambah btn btn-rounded btn-danger btn-sm ',
                action: function ( e, dt, node, config ) {

                }
                
             
            },
             {
                    text:'<i class="fa fa-print"></i> Cetak',
                    className: 'button-cetak btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
            {
                    text: '<i class="fa fa-file-export"></i> Export',
                    className: 'button-export btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             }

    ];
    <?php elseif($this->session->userdata('isLogin') == TRUE ): ?>
        
    var domLayout = "<'rumahsusun-table-toolbar'<'rumahsusun-actions'B><'rumahsusun-search'f>>rt<'rumahsusun-table-footer'<'rumahsusun-length'l><'rumahsusun-pagination'p>>";

    var buttonsConfig = [
                    {
                    text:'<i class="fa fa-print"></i> Cetak',
                    className: 'button-cetak btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             },
            {
                    text: '<i class="fa fa-file-export"></i> Export',
                    className: 'button-export btn btn-rounded btn-light btn-sm ',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             }
    ];

    <?php else: ?>
        
    var domLayout = "<'rumahsusun-table-toolbar'<'rumahsusun-search'f>>rt<'rumahsusun-table-footer'<'rumahsusun-length'l><'rumahsusun-pagination'p>>";

    var buttonsConfig = [
                    
                    
    ];

    <?php endif; ?>


    const listData = $('#tabelrumahsusun').DataTable({
        dom: domLayout,
        buttons: buttonsConfig,

        "columnDefs": [
                        { "className": "all", "targets": 0 },
                        { "width": "320px", "targets": 0 },
                        { "width": "12%", "targets": 11 },
                        { 'visible': false, 'targets': [11] }
                    ],
        "info":     false,
        "responsive": false,
        "scrollX": false,
        "autoWidth": false,
        "lengthChange": true,
        "pageLength": 20,
        "language": {
            "search": "Cari",
            "lengthMenu": "Tampilkan _MENU_ data",
            "processing": "Memuat data...",
            "zeroRecords": "Data rumah susun tidak ditemukan",
            "emptyTable": "Belum ada data rumah susun",
            "paginate": { "previous": "<i class='la la-angle-left'></i>", "next": "<i class='la la-angle-right'></i>" }
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('rumahSusun/getDataRumahSusun')?>'
        },
        'columns': [
		    { data: 'foto1'},
            { data: 'nama_lembaga'},
            { data: 'pengguna' },
            { data: 'alamat' },
            { data: 'jenis_rusun' },
            { data: 'jumlah_lantai' },
            { data: 'jumlah_kamar' },
            { data: 'kapasitas' },
            { data: 'biaya_pembangunan' },
            { data: 'tahun_bangun' },
            { data: 'serah_terima' },
            { data: 'id' }
        
        ],
    });


    $(document).on("click",".button-tambah",function(){
        
            window.location.href = '<?=base_url('rumahSusun/addrumahsusun/')?>';

    });

    <?php if (cekAkses(23, 'is_view')): ?>
    $('#tabelrumahsusun  tbody').on( 'click', 'tr', function () {

        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('rumahSusun/getrumahsusunid/')?>'+id;
    } );
    <?php endif; ?>
    
    $(document).on("click",".button-export",function(){

        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahSusun/exportExcel/')?>';

            <?php } else { ?>
           
         <?php }?>

    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('rumahSusun/cetakSusunPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


        
});





</script>
