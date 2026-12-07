<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Ocu RahMan</title>
     <link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
	<style>
    table.borderless td,table.borderless th{
        border: none !important;
        margin:0px !important;
    }
    
	</style>
        <script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>
    <?php $this->load->view('_partials/map_assets'); ?>
    
</head>
<body>
    <div class="col-12">
        <table class="table table-bordered  mt-4">
            <tbody>	
        
                <tr>
                    <th bgcolor="#4BACC6" colspan="2" style="color:white; font-size:10p; width: 35%;" >Geografis</th>
                    <th bgcolor="#4BACC6" colspan="4" style="color:white; font-size:10p;width: 25%;" >Lokasi</th>
                    <th bgcolor="#4BACC6" style="color:white; font-size:10p;width: 145%;" >Dok Lapangan </th>
        
                </tr>
                <tr>
                    <td colspan="2" >
                        <table class="table table-borderless ">
                            <tr>
                                <td colspan="2"><b>Kawasan</b></td>
                            </tr>
                            <tr>
                                <td style="width: 40%;">Nama Kawasan</td>
                                <td style="width: 60%;"><?=$rumah[0]->nama_kawasan?></td>
                            </tr>
                            <tr>
                                <td>Nama Kecamatan</td>
                                <td><?=$rumah[0]->nama_kecamatan ?></td>
                            </tr>
                            <tr>
                                <td>Desa / Kelurahan</td>
                                <td><?=$rumah[0]->nama_desa ?></td>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Luas</b></td>
                                
                            </tr>
                            <tr>
                                <td>Luas Kelurahan  </td>
                                <td><?=$rumah[0]->luas_kelurahan?></td> 
                            <tr>
                                <td>Luas Kawasan Kumuh  </td>
                                <td><?=$rumah[0]->kawasan_kumuh?></td>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Koordinat</b></td>
                                
                            </tr>
                            <tr>
                                <td>Lat  </td>
                                <td><?=round($rumah[0]->lat, 6)?></td>
                            </tr>
                            <tr>
                                <td>Longi  </td>
                                <td><?=round($rumah[0]->lng,6)?></td>
                            </tr>
                        </table>
                                                    
                    </td>
                    <td colspan="4" rowspan="7" class="align-top">
                        <div id="map" style="width:100%;height:480px;"></div>
                    </td>
                    <td  rowspan="7" class="align-top" >
                            <div class="row ">
                                <?php 
                                    $foto = array_filter(explode(',', $fotosebaran[0]->fotosebaran));
    
                                    foreach($foto as $dt):  ?>
                                    <div class=" col-md-6 mb-1 ">
                                            <img class="w-100 gambarkawasan "   height="150" src="<?=base_url('apigis/images/').$dt?>"  />
                                     
                                    </div>
                                <?php endforeach?>
                            </div>

                    </td>
                                        
                </tr>
                <tr>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Sosial Ekonomi</td>
                </tr>
                <tr>
                    <td  colspan="2" >

                        <table class="table ">
                                <tr>
                                    <td style="width:65%;">Jumlah Penduduk di <?=$rumah[0]->nama_desa?></td>
                                    <td style="width:35%;"> <?=$rumah[0]->jumlah_penduduk?></td>
                                </tr>
                                <tr>
                                    <td>Jumlah penduduk di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                    <td> <?=$rumah[0]->jumlah_penduduk_kumuh?></td>
                                </tr>
                                <tr>
                                    <td>Jumlah KK di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                    <td> <?=$rumah[0]->jumlahkk?></td>
                                </tr>
                                <tr>
                                    <td>Jumlah MBR di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                    <td> <?=$rumah[0]->jumlahmbr?></td>
                                </tr>
                            </table>
                    </td>
                
            
        
                </tr>
                <tr>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Kategori,Tipologi dan Karakteristik Pemukiman Kumuh </td>
                </tr>														   
                <tr>
                    <td colspan="2" >
                    <table class="table ">
                            <tr>
                                <td >Kategori Kumuh  </td>
                                <td > <?=$rumah[0]->kategori_kumuh?></td>
                            </tr>
                            <tr>
                                <td>Tipologi Kumuh  </td>
                                <td><?=$rumah[0]->tipologi_kumuh?></td>
                            </tr>
                            <tr>
                                <td>Karakteristik  </td>
                                <td><?=$rumah[0]->karakteristik?></td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Permasalahan Utama</td>
                </tr>
                <tr>
                    <td class="align-top" colspan="2" >
                        <?=$rumah[0]->permasalahan_utama?>
                    </td>
                </tr>
                <tr>

                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%" >Pertimbangan Lain</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:24%" >Bangunan Gedung</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%"colspan="2"   >Jalan Lingkungan</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%">Air minum</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Sebaran Permukiman Kumuh</td>
                    
                </tr>
                <tr>
                    <td class="align-top"> 
                        <?=$rumah[0]->pertimbangan_lain?>
                    </td>
                    <td class="align-top" >
                        <table class="table borderless">
                            <tr>
                                <td colspan="2"><b>Jumlah Bangunan = <?=$rumah[0]->jumlah_bangunan==null?'0':$rumah[0]->jumlah_bangunan?></td>
                            </tr>
                            <tr>
                                <td colspan="2"><b>Jumlah RTLH = <?=$rumah[0]->jumlah_rtlh==null?'0':$rumah[0]->jumlah_rtlh?> Unit <b></td>
                            </tr>
                            <tr>
                                <td colspan="2"><?=$rumah[0]->bangunan_tidak_teratur==null?'0':$rumah[0]->bangunan_tidak_teratur?><b> Unit/Ha</b> Bangunan tidak teratur</td>
                            </tr>
                            <tr>
                                <td colspan="2"><?=$rumah[0]->kepadatan_bangunan==null?'0':$rumah[0]->kepadatan_bangunan?><b> Unit</b> Kepadatan bangunan</td>
                            </tr>
                            <tr>
                                <td colspan="2"><?=$rumah[0]->bangunan_tidak_sesuai_teknik==null?'0':$rumah[0]->bangunan_tidak_sesuai_teknik?><b> Unit</b> Rumah tidak layak huni
                            </tr>
                        </table>

                    </td>
                    <td  class="align-top" colspan="2"   >
                        <table class="table borderless">
                            <tr>
                            <td colspan="2"><b>Panjang jalan existing = <?=$rumah[0]->panjang_jalan==null?'0':$rumah[0]->panjang_jalan?> Meter <b></td>

                            </tr>
                            <tr>
                            <td colspan="2"><b><?=$rumah[0]->jalan_ideal==null?'0':$rumah[0]->jalan_ideal?> Meter</b> Jalan ideal</td>
                            
                            
                            </tr>
                            <tr>
                            <td colspan="2"><b><?=$rumah[0]->jalan_takterlayani==null?'0':$rumah[0]->jalan_takterlayani?> Meter</b> Jalan  tidak terlayani</td>
                    
                            </tr>
                            <tr>
                            <td colspan="2"><b><?=$rumah[0]->jalan_rusak==null?'0':$rumah[0]->jalan_rusak?> Meter</b> Jalan rusak / kondisi buruk</td>
                            </tr>
                        </table>
                    </td>
                    <td class="align-top" >
                        <table class="table borderless">
                            <tr>
                            <td colspan="2"><b><?=$rumah[0]->akses_aman_air_minum==null?'0':$rumah[0]->akses_aman_air_minum?>  KK</b> Akses aman air minum tidak tersedia</td>
                            
                            </tr>
                            <tr>
                            <td colspan="2"><b><?=$rumah[0]->kebutuhan_air_minum==null?'0':$rumah[0]->kebutuhan_air_minum?> KK</b> Kebutuhan minimal air minum setiap individu tidak tersedia</td>

                            </tr>
                        </table>
                    </td>
                    <td colspan="2" rowspan="3" class="align-top">
                        <table class="table " style="width:50%">
                            <tr>
                                <th>RT/RW</th>
                                <th>Luas</th>
                                <th>Koordinat</th>
                            </tr>
                            
                            <?php 
                            $no=0;
                            foreach($sebaran as $dt): 
                                $no++?>
                                <tr>
                                <td><?= $dt->deliniasi_kumuh?></td>
                                <td><?=$dt->luas?></td>
                                <td style="width:30%"> <?=round($dt->lat,6).',<br>'.round($dt->longi,6)?></td>
                                <tr>
                            <?php endforeach?>
                        </table>


                    </td>
                                                  
                </tr>
                <tr>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  > Drainase</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  >pesampahan</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2"  >Air Limbah</td>
                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  >Proteksi Kebakaran</td>
                    
                </tr>                                            
                <tr>
                    <td class="align-top" > 
                        <table class="table borderless">
                            <tr>
                                <td><b>Panjang Drainase eksisting = <?=$rumah[0]->panjang_drainase==null?'0':$rumah[0]->panjang_drainase?> Meter </b></td>
                            </tr>
                            <tr>
                                <td><b><?=$rumah[0]->drainase_ideal==null?'0':$rumah[0]->drainase_ideal?>Meter </b> Drainase ideal</td>
                            </tr>
                            <tr>
                                <td><b><?=$rumah[0]->drainase_tidak_terlanyani==null?'0':$rumah[0]->drainase_tidak_terlanyani?>  Meter</b> Drainase tidak terlayani</td>
                            </tr>
                            <tr>
                                <td><b><?=$rumah[0]->drainase_rusak==null?'0':$rumah[0]->drainase_rusak?>Meter</b> Drainase rusak /kondisi buruk</td>
                            </tr>
                            <tr>
                                <td><b><?=$rumah[0]->luas_genangan==null?'0':$rumah[0]->luas_genangan?>Unit</b> Luas kawasan yg terkena genangan</td>
                            </tr>
                        </table>
                    </td>
                    <td class="align-top" >
                        <table class="table borderless">
                            <tr>
                                <td><b><?=$rumah[0]->tidak_terakses_pengolahan_sampah==null?'0':$rumah[0]->tidak_terakses_pengolahan_sampah?> KK </b> Tidak terakses pengolahan sampah sesuai standar teknis </td>
                            </tr>
                            <tr>
                                <td><b><?=$rumah[0]->sapras_pengolahan_sampah==null?'0':$rumah[0]->sapras_pengolahan_sampah?> KK </b> Dengan sapras pengolahan sampah tidak sesuai persyaratan teknis</td>
                            </tr>

                        </table>
                    </td>
                                                    <td class="align-top" colspan="2"   >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b><?=$rumah[0]->air_limbah_tidak_standar==null?'0':$rumah[0]->air_limbah_tidak_standar?> KK </b> Tidak terakses sistem air limbah sesuai standar teknis </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?=$rumah[0]->sapras_air_limbah_tidak_sesai==null?'0':$rumah[0]->sapras_air_limbah_tidak_sesai?> KK </b> Dengan sapras air limbah tidak sesuai persyaratan teknis</td>
                                                            </tr>
          
                                                        </table>
                                                    </td>
                                                    <td class="align-top" >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b><?=$rumah[0]->prasarana_proteksi_kebakaran==null?'0':$rumah[0]->prasarana_proteksi_kebakaran?> KK </b> Bangunan tidak terlayani prasarana proteksi kebakaran </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><?=$rumah[0]->sarana_proteksi_kebakaran==null?'0':$rumah[0]->sarana_proteksi_kebakaran?> KK </b> Bangunan tidak terlayani sarana proteksi kebakaran</td>
                                                            </tr>
          
                                                        </table>
                                                    </td>
                                                   
                                                </tr>


											</tbody>
		</table>   

    </div>

</body>

<script>
    

$(document).ready(()=>{
    
    setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);
        
   
    getData();


    

        
});

function getData(){  
   
   $.ajax({
       url: '<?= base_url('permukiman/getWilayahid') ?>',
       method: 'POST',
       data: {'id':'<?=$rumah[0]->id_kawasan?>'},
       dataType: 'JSON',
       beforeSend: () => {
            
       }
   }).done(resp => {

       data = resp.data;
       console.log(data)
       if(data) {
           initMap(data);
       }
   });

}

function initMap(data) {
    const map = PerkimMap.satellite('map');
    PerkimMap.showBoundaries(map, data);
}



</script>



</html>