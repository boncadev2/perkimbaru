<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Rekap Pelaksanaan PISEW Kabupaten Kampar',
                'icon' => 'la-road',
                'description' => 'Data rekap pelaksanaan PISEW.',
            ]); ?>
            <section class="housing-list-panel" aria-labelledby="permukiman-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="permukiman-list-title">Daftar Kegiatan</h2>
                </header>
                <table id="tablepisew" class="table housing-list-table housing-list-clickable permukiman-wide-table" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <!-- <th>No</th> -->
                            <th>Kecamatan</th>
                            <th>Desa</th>
                            <th>Jenis Pekerjaan</th>
                            <th>Rincian Lokasi / Alamat</th>
                            <th>Biaya Pembangunan</th>
                            <th>Serah Terima</th>
                            <th>Tahun Pembangunan</th>
                            <th>Id</th>
                        </tr>
                    </thead>
                </table>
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
    <?php if (cekAkses(33, 'is_create')) : ?>
    var domLayout = "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>";
    var buttonsConfig = [
        {
             
           text: '<i class="fa fa-database"></i> Tambah Data',
            className: 'button-tambah btn btn-rounded btn-danger btn-sm ',
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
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
    <?php else: ?>
    var domLayout = "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>";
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

    <?php endif; ?>

    const listData = $('#tablepisew').DataTable({
        dom: "<'housing-list-table-toolbar permukiman-toolbar-right'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>",
        buttons: buttonsConfig,

        "columnDefs": [
                        { "width": "12%", "targets":7},
                        { 'visible': false, 'targets': [7] }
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
        'url':'<?=base_url('permukiman/getDataRekap')?>'
        },
        
        'columns': [

            { data: 'nama_kecamatan'},
            { data: 'nama_desa' },
            { data: 'jenis_kegiatan'},
            { data: 'alamat'},
            { data: 'biaya_pembangunan' },
            { data: 'serah_terima' },
            { data: 'tahun_bangun' },
            { data: 'id' },

            

        ],
    });



    <?php if (cekAkses(33, 'is_view')): ?>
    $('#tablepisew  tbody').on( 'click', 'tr', function () {
        console.log( listData.row(this).data().id);
        id = listData.row(this).data().id;
        window.location.href = '<?=base_url('permukiman/getpisewid/')?>'+id;
    } );
    <?php endif; ?>

    $(document).on("click",".button-tambah",function(){
            window.location.href = '<?=base_url('permukiman/pisewadd/')?>';
       
    });


    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPisewPDF/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPisew/')?>';
            <?php } else { ?>
        
        <?php }?>
    });

        
});


</script>

