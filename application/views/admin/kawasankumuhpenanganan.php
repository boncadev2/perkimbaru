

	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Penanganan Kawasan Kumuh Kabupaten Kampar
                            </h5>
                            <p class="text-muted mb-4 small">
                                Data rekap penanganan kawasan kumuh
                            </p>

                        <?php 
                        $no=1;
                        foreach($tahun as $th) {?>
                           
                            <!-- <h3 class="p pull-right mr-2 " id="btnUpgrade" value="0" > <?=$th["tahun"]?></h3>   -->
                         
                            <!-- <?=var_dump($th["data"][0])?> -->
                        <table id="tabelmasterrumah" class="table table-bordered  dt-responsive"  cellspacing="0" width="100%">
                                <thead>
                                    <tr bgcolor="#4BACC6">
                                        <!-- <th>No</th> -->
                                        <th style="color:white; font-size:10pt; text-align: center;" rowspan="2">Kecamatan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" rowspan="2">Desa/Kelurahan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" rowspan="2">Total Luas Kawasan</th>
                                        <!-- <th style="color:white; font-size:10pt;" rowspan="2">  Jenis Kegiatan yg dilaksanakan</th>
                                        <th style="color:white; font-size:10pt;" rowspan="2">Lokasi / Delineasi(RT/RW)</th> -->
                                        <th style="color:white; font-size:10pt; text-align: center;" rowspan="2">Luas Deleneasi</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" colspan="5">Tahun <?=$th["tahun"]?></th>
                                    </tr>
                                    <tr bgcolor="#4BACC6">
                                    <th style="color:white; font-size:10pt; text-align: center;" >APBD</th>
                                    <th style="color:white; font-size:10pt; text-align: center;" >APBD PROV</th>
                                    <th style="color:white; font-size:10pt; text-align: center;" >APBN</th>
                                    <th style="color:white; font-size:10pt; text-align: center;" >LOAN</th>
                                    <th style="color:white; font-size:10pt; text-align: center;" >View</th>
                                    
                                    </tr>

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
                                </thead>

                            </table>
                    <?php }?>
                         

                    </div>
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

