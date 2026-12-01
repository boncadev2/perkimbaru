<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Ocu RahMan</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
     <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
     <link rel="stylesheet" href="<?=base_url('assets/css/bootstrap.min.css')?>">
	<style>
        table {
        /* width: 100%; */
        }
	</style>
        <script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>
    <script src="http://maps.googleapis.com/maps/api/js"></script>  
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

   console.log(data[0].polygon);
   var koordinat = data[0].polygon;
   var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
   let myStyles = [
           {
               featureType: "road",
               elementType: "labels",
               stylers: [
                   { visibility: "off" }
               ]
           }
       ];

       let mapOptions = {
           center:myLatlng,
           mapTypeControl: false,
           navigationControl: true,
           scrollwheel: true,
           zoom: 13,
           streetViewControl: false,
           styles: myStyles,
           mapTypeId: "satellite"
       }
   map = new google.maps.Map(document.getElementById("map"), mapOptions);

   //getData
   for (j = 0; j < data.length; j++) {  
   var polygon_coords_str = data[j].polygon;
   polygon_coords_str = polygon_coords_str.substring(1, polygon_coords_str.length - 1);
   polygon_coords_str = polygon_coords_str.split("),(");
   // console.log(polygon_coords_str);
   var polygon_coords = [];
       for (var i = 0; i < polygon_coords_str.length; i++) {
           polygon_coords.push({
           lat: parseFloat(polygon_coords_str[i].split(',')[0]),
           lng: parseFloat(polygon_coords_str[i].split(',')[1])
           })
       }
       console.log("polygon_coords.length=" + polygon_coords.length);
       for (var i = 0; i < polygon_coords.length; i++) {
           console.log(polygon_coords[i]);
       }
       var coords = new google.maps.Polygon({
           paths: polygon_coords,
           strokeColor: "#FF0000",
           strokeOpacity: 1,
           strokeWeight: 4,
           fillColor: "#FFFF00",
           fillOpacity: 0.35,
           editable: false
       });
       var bounds = new google.maps.LatLngBounds();
       for (var i = 0; i < coords.getPath().getLength(); i++)
           bounds.extend(coords.getPath().getAt(i));
           map.fitBounds(bounds);
           coords.setMap(map);

   }


}

// function loadMap(lat,lng) {

// var curLocation =[lat,lng];

// var map = L.map('map').setView(curLocation, 17);

// var googleStreets =
//         L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',{
//         maxZoom: 21,
//         subdomains:['mt0','mt1','mt2','mt3']});
//     var googleHybrid  =
//         L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}',{
//         maxZoom: 21,
//         subdomains:['mt0','mt1','mt2','mt3']});

// map.attributionControl.setPrefix(false);

// var base_url = '<?=base_url()?>';

// map.addLayer(googleHybrid);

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
//     'Google Hybrid Maps': googleHybrid,
//     'Google Streets Maps': googleStreets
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