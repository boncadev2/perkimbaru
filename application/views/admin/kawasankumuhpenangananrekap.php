<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Rincian Penanganan Kawasan ' . $rumah[0]->nama_kawasan,
                'icon' => 'la-wrench',
                'description' => 'Data rincian penanganan kawasan kumuh.',
            ]); ?>
            <section class="housing-list-panel" aria-labelledby="permukiman-list-title">
                <header class="housing-list-panel-header">
                    <h2 id="permukiman-list-title">Daftar Penanganan</h2>
                </header>
                <table id="tabelmasterrumah" class="table housing-list-table housing-list-clickable permukiman-wide-table"  width="100%">
                    <thead>
                        <tr>
                            <th >Kecamatan</th>
                            <th >Desa/Kelurahan</th>
                            <th >Total Luas Kawasan</th>
                            <th >Jenis Kegiatan</th>
                            <th >Lokasi/Delineasi </th>
                            <th >Biaya Pembangunan</th>
                            <th >Sumber Dana</th>
                            <th >Program</th>
                            <th >Tahun</th>
                            <th >ID</th>
                        </tr>
                    </thead>
                    <?php foreach($rumah as $rm):?>
                        <tr >
                            <td><?=$rm->nama_kecamatan?>
                            <td><?=$rm->nama_desa?>
                            <td><?=$rm->luas_kelurahan?>
                            <td><?=$rm->jenis_kegiatan?>
                            <td><?=$rm->deliniasi_kumuh?>
                            <td><?=$rm->biaya_pembangunan==null?'0':number_format($rm->biaya_pembangunan,0, ',', '.')?>
                            <td><?=$rm->sumber_dana?>
                            <td><?=$rm->program?>
                            <td><?=$rm->tahun_bangun?>
                            <td><?=$rm->id_penanganan?>
                        </tr>
                    <?php endforeach?>
                </table>
            </section>
        </div>
    </div>

<script>


$(document).ready(()=>{
    

    var table = $('#tabelmasterrumah').DataTable({

    dom: "<'housing-list-table-toolbar'<'housing-list-search'f><'housing-list-actions'B>><'housing-list-table-scroll'rt><'table-pagination table-pagination--rekap permukiman-table-footer'ip>",
    buttons: [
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


    ],
    "columnDefs": [
                        { "width": "12%", "targets": 9 },
                        { 'visible': false, 'targets': [9] }
                    ],
    "oLanguage": {
        "sSearch": "Cari ",
        "oPaginate": {
            "sPrevious": "<span aria-hidden='true'>‹</span><span class='sr-only'>Sebelumnya</span>",
            "sNext": "<span aria-hidden='true'>›</span><span class='sr-only'>Berikutnya</span>"
        }
    },
});



    $('#tabelmasterrumah').on('click', 'tr', function () {
        console.log(table.row(this).data());
        var data = table.row(this).data();
        
        var id = data['9'];
 
        console.log(id)
        window.location.href = '<?=base_url('Permukiman/penanganandetail/')?>'+id;

    });

    $(document).on("click",".button-cetak",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/cetakPenangananDetailPDF/').$rumah[0]->id_kawasan.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });

    $(document).on("click",".button-export",function(){
        <?php if($this->session->userdata('isLogin') == TRUE ){ ?>
            window.location.href = '<?=base_url('permukiman/exportExcelPenangananDetail/').$rumah[0]->id_kawasan.'/'.$rumah[0]->nama_kawasan?>';
            <?php } else { ?>
        
        <?php }?>
    });




        
});


</script>

