<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Ocu RahMan</title>
     <link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
	<style>
        table {
        /* width: 100%; */
        }
	</style>
        <script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>
    <?php $this->load->view('_partials/map_assets'); ?>
</head>
<body>
<div class="col-12">
    <h4>Lokasi Kumuh kawasan kumuh</h4>
    &nbsp;
             
                        <div class="row">
                  
                        <table class="table width: 100%;">
                            <tbody>	     
                                <tr>
                                    <th bgcolor="#D3D3D3" style="width: 50%;" >Foto Sebelum
                                    </th>
                                    <th bgcolor="#D3D3D3"  style="width: 50%;" >Foto Sesudah
                                    </th>
                                </tr>
                                <tr>
                                    <th bgcolor="#FFFFFF" >
                                   
								
                                        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                    <img class="d-block w-100"  src="<?=$rumah[0]->foto1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto1?>" width="100%" height="350" alt="First slide">
                                                    </div>
                                                </div>
                                            </div>

				        </div>
					
							
                                    </th>
                                    <th bgcolor="#FFFFFF" >
                                     <div id="map" style="width:100%;height:350px;"></div>
                                    </th>
                                </tr>

                                <tr>
                                    <th bgcolor="#D3D3D3" colspan="2" style="text-align: left;"> Data Rumah</th>

                                </tr>
                                <tr>
                                    <td >
                                        <table class="table " style="width: 100%; ">
                                            <tbody>	     
                                                <tr>
                                                        <td style="text-align: left;">Nama Kawasan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nama_kawasan ?></td>
                                                </tr>

                                                <tr>
                                                        <td style="text-align: left;">Kecamatan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nama_kecamatan ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Desa</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nama_desa ?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Deliniasi Kumuh</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->deliniasi_kumuh ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jumlah Jiwa & KK </td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jumlah_jiwa ?> / <?=$rumah[0]->jumlah_kk ?></td>
                                                        
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jumlah MBR</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jumlah_mbr ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Luas</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->luas ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kategori Kekumuhan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->tingkat_kumuh ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Lat</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->lat ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Lng</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->lng ?></td>
                                                </tr>	
                                                
                                                <tr>
                                                        <td style="text-align: left;">Jumlah Bangunan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jumlah_bangunan ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jumlah RLTH</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jumlah_rtlh ?></td>
                                                </tr>	
                                                <tr>
                                                        <td style="text-align: left;">Bangunan tidak teratur</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->bangunan_tidak_teratur ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kepadatan bangunan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kepadatan_bangunan ?></td>
                                                </tr>	
                                                <tr>
                                                        <td style="text-align: left;">Bangunan tidak sesuai persyaratan teknik</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->bangunan_tidak_sesuai_teknik ?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Panjang Jalan Eksisting</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->panjang_jalan ?></td>
                                                </tr>  
                                                <tr>
                                                        <td style="text-align: left;">Jalan Ideal</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jalan_ideal ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jalan tidak terlayani</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jalan_takterlayani?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jalan rusak/kondisi buruk</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jalan_rusak?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td > 
                                        <table class="table " style="width: 100%; ">
                                            <tbody>
                                               


                                                <tr>
                                                        <td style="text-align: left;">Akses aman air minum tidak tersedia </td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->akses_aman_air_minum?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">kebutuhan air minum minimal setiap individu tidak terpenuhi</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kebutuhan_air_minum?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Panjang Drainase Eksisting</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->panjang_drainase?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Drainase Ideal</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->drainase_ideal?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Drainase tidak terlayani</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->drainase_tidak_terlanyani?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Drainase rusak/kondisi buruk</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->drainase_rusak?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Luas Kawasan terkena Genangan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->luas_genangan?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Tidak terakases pengolahan sampah sesuai standar teknis</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->tidak_terakses_pengolahan_sampah?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">dengan Sapras pengolahan sampah tidak sesuai persyaratan teknis</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->sapras_pengolahan_sampah?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Tidak terakases sistem air limbah sesuai standar teknis</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->air_limbah_tidak_standar?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">dengan Sapras Air limbah tidak sesuai dengan persyaratan teknis</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->sapras_air_limbah_tidak_sesai?></td>
                                                </tr>
                                                
                                                <tr>
                                                        <td style="text-align: left;">Bangunan tidak terlayani prasarana proteksi kebakaran</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->sarana_proteksi_kebakaran ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Bangunan tidak terlayani sarana proteksi kebakaran</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->prasarana_proteksi_kebakaran?></td>
                                                </tr>
                                                
                                               
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>


                            </tbody>
                        </table>
                      

            <!-- end row -->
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
         
           // $('#btnSimpan').attr('disabled', 'disabled');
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

// function loadMap(lat,lng) {

// var curLocation =[lat,lng];

// var map = L.map('map').setView(curLocation, 17);

// var streetTiles =
//         L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors' });
//     var satelliteTiles  =
//         L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 21, attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community' });

// map.attributionControl.setPrefix(false);

// var base_url = '<?=base_url()?>';

// map.addLayer(satelliteTiles);

// var MarkerIcon = L.icon({
//         iconUrl: base_url + 'assets/img/location-no.png',
//         iconSize: [50, 60],
//         shadowSize: [50, 64],
//         iconAnchor: [12, 41],
//         shadowAnchor: [4, 62]
//     });

//     L.marker(curLocation, {
//         icon: MarkerIcon
//     }).addTo(map);

    

//     var polygon_kawasan_1 = L.geoJson({"type":"FeatureCollection","features":[{"type":"Feature","properties":{},"geometry":{"type":"Polygon","coordinates": [ [ [ 101.04582780934248,0.31851948042926215],[ 101.04582244492445,0.3182807675129178],[101.0459941063014,0.3184121937259686] ] ]}}]}, {color: 'purple'}).bindPopup(
//             ).addTo(map);

  
        
// var baseMaps = {
//     'Satelit (Esri)': satelliteTiles,
//     'Peta Jalan (OpenStreetMap)': streetTiles
// };

// var layerControl = L.control.layers(baseMaps).addTo(map);
// }

// $(document).ready(()=>{
//         var lat =  <?=$rumah[0]->lat ?>;
//         var lng =  <?=$rumah[0]->longi ?>;
//         loadMap(lat,lng)
// });

</script>


</html>