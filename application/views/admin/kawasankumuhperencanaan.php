<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Rekap Data Kawasan Kumuh',
                'icon' => 'la-map-marker',
                'description' => 'Data rekap kawasan kumuh Kabupaten Kampar.',
            ]); ?>
            <section class="housing-list-panel" aria-labelledby="permukiman-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="permukiman-list-title">Daftar Kawasan</h2>
                </header>
                <table id="tabelkawasankumuhperencanaan" class="table housing-list-table  permukiman-wide-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <!-- <th>No</th> -->
                            <th>Nama Kawasan</th>
                            <th>Kecamatan</th>
                            <th>Desa</th>
                            <th>Deliniasi Kumuh</th>
                            <th>Total Luas Wilayah</th>
                            <th>Total Luas Kawasan kumuh</th>
                            <th>Tingkat Kumuh</th>
                            <th>Detail</th>
                            <th>id</th>
                        </tr>
                    </thead>
                </table>
            </section>
        </div>
    </div>

<script>


$(document).ready(()=>{

	//Datatable user
    <?php if (cekAkses(31, 'is_create')) : ?>
    var domLayout = "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>";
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
    <?php elseif ($this->session->userdata('isLogin') == TRUE): ?>
    var domLayout = "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>";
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
    var domLayout = "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>";
    var buttonsConfig = [
                    
    ];

    <?php endif; ?>
    const listData = $('#tabelkawasankumuhperencanaan').DataTable({
        
        dom: domLayout,
        buttons: buttonsConfig,
        "columnDefs": [
                        { "width": "12%", 
                          "targets":3 },
                          { 'visible': false, 'targets': [8] }
                    ],
        "info":     false,
        "responsive": true,
        "lengthChange": true,
        "oLanguage": {
            "sSearch": "Cari ",
            "oPaginate": {
                "sPrevious": "<span aria-hidden='true'>‹</span><span class='sr-only'>Sebelumnya</span>",
                "sNext": "<span aria-hidden='true'>›</span><span class='sr-only'>Berikutnya</span>"
            }
        },
        'processing': true,
        'serverSide': true,
        'serverMethod': 'post',
        'ajax': {
        'url':'<?=base_url('permukiman/getperencanaan')?>'
        },
        'columns': [
		
            { data: 'nama_kawasan'},
            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'jumlahrt' },
            { data: 'luas_kelurahan' },
            { data: 'total_luas' },
            { data: 'kategori_kumuh' },
            { data: 'aksi' },
            { data: 'id' }
        
        ],
    });

    $('#tabelkawasankumuhperencanaan  tbody').on( 'click', 'td', function () {
        
        let cellIndex = listData.cell(this).index().column;
        
        if (cellIndex === 0) {

            let data = listData.row(this).data();
            let id = data.id;
            console.log(id);
             window.location.href = '<?=base_url('permukiman/addPerencanaan/')?>'+id;
            // window.location.href = '<?=base_url('permukiman/getkawasankumuhdetail/')?>'+id;
        } else if ( cellIndex ===7){
            
            let data = listData.row(this).data();
            let id = data.id;
            console.log(id);
           
               window.location.href = '<?=base_url('permukiman/getkawasankumuhdetailprofil/')?>'+id;
            
        }
    
        
    } );

    $(document).on("click",".button-tambah",function(){
       
            window.location.href = '<?=base_url('permukiman/addperencanaanprofil/')?>';
    });
    
    $(document).on("click",".viewRumah",function(){
        window.location.href = '<?=base_url('permukiman/getkawasankumuhdetail/')?>'+id;
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPerencanaanPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPerencanaan/')?>';
            <?php } else { ?>
        
        <?php }?>
    });


    
        
});



</script>

