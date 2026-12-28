<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Detail Kawasan ' . $rumah[0]->nama_kawasan,
                'icon' => 'la-map-marker',
            ]); ?>
            <div class="loading"></div>
            <section class="housing-list-panel" aria-labelledby="permukiman-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="permukiman-list-title">Daftar Delineasi</h2>
                </header>
                <table id="tabelkawasankumuhperencanaan" class="table housing-list-table housing-list-clickable" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <!-- <th>No</th> -->
                            <th>Deliniasi kumuh</th>
                            <th>Luas Deliniasi</th>
                            <th>Jumlah Penduduk</th>
                            <th>Jumlah KK</th>
                            <th>Jumlah MBR</th>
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
    const listData = $('#tabelkawasankumuhperencanaan').DataTable({
    
        dom: "<'housing-list-table-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>",
        buttons: [
			{
                text: 'Tambah',
                className: 'button-tambah btn btn-rounded btn-danger btn-xs',

                
            },
            {
                    text: 'Cetak',
                    className: 'button-cetak btn btn-rounded btn-info btn-xs',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
            },
            {
                    text: 'export',
                    className: 'button-export btn btn-rounded btn-warning btn-xs',
                    action: function (e, dt, node, conf) {
                        // alert('Button 3 clicked on');
                    }
             }


        ],

        "columnDefs": [
                        { "width": "12%", 
                          "targets":3 },
                          { 'visible': false, 'targets': [5] }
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
            'data': {'id':'<?=$rumah[0]->id_kawasan?>'},
            'url':'<?=base_url('permukiman/getperencanaandetail/')?>'
        },
        'columns': [
		
            { data: 'deliniasi_kumuh'},
            { data: 'luas'},
            { data: 'jumlah_jiwa' },
            { data: 'jumlah_kk' },
            { data: 'jumlah_mbr' },
            { data: 'id' }
        
        ],
    });

    $('#tabelkawasankumuhperencanaan  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id);
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('permukiman/viewPerencanaan/')?>'+id;
    } );

    $(document).on("click",".button-tambah",function(){

        <?php if(cekAkses(31, 'is_create')){ ?>
            window.location.href = '<?=base_url('permukiman/addPerencanaan/').$id?>';
            <?php } else { ?>
            alert('anda tidak memiliki akses');
         <?php }?>

       
       
    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPerencanaanDetailPDF/').$id.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPerencanaanDetail/').$id.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });
    

        
});





</script>

