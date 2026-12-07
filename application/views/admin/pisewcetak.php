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
    <h4>REALISASI PELAKSANAAN PISEW KABUPATEN KAMPAR</h4>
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
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                    <img class="d-block w-100"  src="<?=$rumah[0]->fotobaru1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto1?>" width="100%" height="350" alt="First slide">
                                                    </div>
                                                </div>
                                            </div>

				        </div>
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
                                                        <td style="text-align: left;">ID Kawasan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->id_pisew ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Nama Kawasan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->nama_kawasan ?></td>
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
                                                        <td style="text-align: left;">Lat</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->lat ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Lng</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->longi ?></td>
                                                </tr>	 
                                                <tr>
                                                        <td style="text-align: left;">Tahun di Bangun</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->tahun_bangun ?></td>
                                                </tr>  
                                                
                                            </tbody>
                                        </table>
                                    </td>
                                    <td > 
                                        <table class="table " style="width: 100%; ">
                                            <tbody>
                                               


                                                <tr>
                                                        <td style="text-align: left;">Biaya Pembangunan </td>
                                                        <td style="text-align: left;">: <?=number_format($rumah[0]->biaya_pembangunan,0, ',', '.')?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Sumber Dana</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->sumber_dana ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Program</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->program ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Jenis Kegiatan</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->jenis_kegiatan ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Out Put</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->output ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Out Come</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->outcome ?></td>
                                                </tr>
                                                <tr>
                                                        <td style="text-align: left;">Serah Terima</td>
                                                        <td style="text-align: left;">: <?=$rumah[0]->serah_terima ?></td>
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