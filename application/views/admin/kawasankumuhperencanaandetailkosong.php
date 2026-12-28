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
                action: function ( e, dt, node, config ) {
                    // $("#btnSimpan").html('Simpan');
                    // $('#formUser').trigger("reset");
                    // $('#modalTambahRumah').modal('show');
                    // $('#outputgambar').attr('src','<?=base_url('assets/img/noimage.jpeg')?>');
                    // $("#btnSimpan").attr('value', 'save'); 
                }
                
            },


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
            'data': {'id':'0'},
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
        window.location.href = '<?=base_url('permukiman/addPerencanaan/').$id?>';
       
    });

    
    

        
});

$(function() {
        //rumahumum
        const collapseExample = $("#pemukiman");
        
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

    $(function() {
        //rumahumum
        const collapseExample = $("#kumuh");
        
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

