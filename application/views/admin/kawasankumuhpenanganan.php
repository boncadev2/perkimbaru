<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/table-pagination.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
    <div class="content housing-list permukiman-ui">
        <div class="container-fluid">
            <?php $this->load->view('_partials/permukiman_hero', [
                'title' => 'Penanganan Kawasan Kumuh Kabupaten Kampar',
                'icon' => 'la-wrench',
                'description' => 'Data rekap penanganan kawasan kumuh.',
            ]); ?>

            <?php if (!$tahun): ?>
                <div class="housing-list-panel"><p class="permukiman-empty">Belum ada data penanganan kawasan kumuh.</p></div>
            <?php endif; ?>

            <?php foreach ($tahun as $th): ?>
                <section class="housing-list-panel">
                    <header class="housing-list-panel-header">
                        <h2>Rekap Penanganan</h2>
                    </header>
                    <div class="housing-list-table-scroll" tabindex="0" role="region" aria-label="Rekap Penanganan">
                    <table id="tabelmasterrumah" class="table housing-list-table permukiman-static-table permukiman-wide-table"  cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <!-- <th>No</th> -->
                                <th rowspan="2">Kecamatan</th>
                                <th rowspan="2">Desa/Kelurahan</th>
                                <th rowspan="2">Total Luas Kawasan</th>
                                <!-- <th rowspan="2">  Jenis Kegiatan yg dilaksanakan</th>
                                <th rowspan="2">Lokasi / Delineasi(RT/RW)</th> -->
                                <th rowspan="2">Luas Deleneasi</th>
                                <th colspan="5">Tahun <?=$th["tahun"]?></th>
                            </tr>
                            <tr>
                                <th >APBD</th>
                                <th >APBD PROV</th>
                                <th >APBN</th>
                                <th >LOAN</th>
                                <th >View</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($th["data"] as $dt) {?>
                                <tr >
                                    <td><?=$dt->nama_kecamatan?></td>
                                    <td><?=$dt->nama_desa?></td>
                                    <td><?=$dt->luas_kelurahan?></td>
                                    <!-- <td><?=$dt->jenis_kegiatan?></td>
                                    <td><?=$dt->deliniasi_kumuh?></td> -->
                                    <td><?=$dt->luas?></td>
                                    <td><?=$dt->apbd==null?'0':number_format($dt->apbd,0, ',', '.')?></td>
                                    <td><?=$dt->apbdprov==null?'0':number_format($dt->apbdprov,0, ',', '.')?></td>
                                    <td><?=$dt->apbn==null?'0':number_format($dt->apbn,0, ',', '.')?></td>
                                    <td><?=$dt->loan==null?'0':number_format($dt->loan,0, ',', '.')?></td>
                                    <td><a class="btn btn-outline-secondary btn-xs tampilkan" title="Detail" id="<?=$dt->id_desa?>" value="<?=$th["tahun"]?>">
                                    <i class="la la-eye"></i>
                                    </a></td>
                                </tr>
                            <?php }?>
                        </tbody>
                    </table>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    </div>

<script>


$(document).ready(()=>{
 
        
});

$(document).on("click",".tampilkan",function(event){
    event.preventDefault();
    var value=$(this).attr("value");
    var id= this.id
    console.log(value)
    window.location.href = '<?=base_url('permukiman/penangananrekap/')?>'+id+'/'+value;
})


</script>

