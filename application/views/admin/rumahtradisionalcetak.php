<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<title>Ocu RahMan</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
     <script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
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

</head>
<body>
<div class="col-12">
    <h2>Rumah Tradisional</h2>
             
                        <div class="row">
                  
                        <table class="table width: 100%;">
                            <tbody>	     
                                <tr>
                                    <th bgcolor="#D3D3D3" style="width: 50%;" >Foto Rumah
                                    </th>
                                    <th bgcolor="#D3D3D3"  style="width: 50%;" >Peta Lokasi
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
                                                        <td style="text-align: left;">ID Rumah</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->id_rumah ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Nama Pemilik</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nama ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Nik</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nik ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Alamat</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->alamat ?></td>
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
                                                        <td style="text-align: left;">RT /RW </td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->rt ?> / <?=$rumah[0]->rw ?></td>
                                                        
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">No Cagar Budaya</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->no_cagar ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Tahun</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->tahun ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jenis Rumah</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jenis ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jenis Kontruksi</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kontruksi ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Keaslian</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->keaslian ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Perkiraan Luas</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->luas ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kondisi Rumah</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kondisi ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Letak Lahan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->letak_lahan ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kepemilikan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kepemilikan ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jml KK / Jiwa</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jumlah_kk ?> / <?=$rumah[0]->jumlah_jiwa ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td > 
                                        <table class="table " style="width: 100%; ">
                                            <tbody>	     
                                                <tr>
                                                        <td style="text-align: left;">Lat</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->lat ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Lng</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->longi ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Atap</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->hitung_atap ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kondisi Atap</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kondisi_atap ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Lantai</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->hitung_lantai ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kondisi Lantai</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kondisi_lantai ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Dinding</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->hitung_dinding ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kondisi Dinding</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->kondisi_dinding ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Pondasi</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->pondasi ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Tiang</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->tiang ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Balok</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->balok ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Luas Bangunan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->hitung_luas==1?'> 7.2 M2/Orang':'< 7.2 M2/Orang' ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Sinitasi</td>
                                                        <td style="text-align: left;">:<?=$rumah[0]->hitung_sanitasi==1?' Memiliki Septik Tank':' Tidak Memiliki Septik Tank' ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Air Minum</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->hitung_airminun==1?' Memiliki Sumber Air Layak Minum':' Tidak Memiliki Sumber Air Layak Minum' ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Total Nilai</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->total_nilai ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Kelayakan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->status =='1'?'RLH':'RTLH' ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">DTKS</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->dtks ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Catatan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->catatan?></td>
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

function loadMap(lat,lng) {

        var curLocation =[lat,lng];

var map = L.map('map').setView(curLocation, 17);

var streetTiles =
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors' });
    var satelliteTiles  =
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxNativeZoom: 19, maxZoom: 21, attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community' });

map.attributionControl.setPrefix(false);

var base_url = '<?=base_url()?>';

map.addLayer(satelliteTiles);

var MarkerIcon = L.icon({
        iconUrl: base_url + 'assets/img/location-no.png',
        iconSize: [50, 60],
        shadowSize: [50, 64],
        iconAnchor: [12, 41],
        shadowAnchor: [4, 62]
    });

    L.marker(curLocation, {
        icon: MarkerIcon
    }).addTo(map);

  
        
var baseMaps = {
    'Satelit (Esri)': satelliteTiles,
    'Peta Jalan (OpenStreetMap)': streetTiles
};

var layerControl = L.control.layers(PerkimBasemaps.withGoogle(baseMaps)).addTo(map);
}

$(document).ready(()=>{
        var lat =  <?=$rumah[0]->lat ?>;
        var lng =  <?=$rumah[0]->longi ?>;
        loadMap(lat,lng)
});

</script>


</html>