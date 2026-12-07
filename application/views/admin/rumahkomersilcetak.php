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
                table, th, td {
                border: 0.1px solid black;
                }
                table {
                width: 100%;
                border-collapse: collapse;
                }
	</style>
        <script src="<?=base_url('assets/jquery/jquery.min.js')?>"></script>

</head>
<body>
<div class="col-12">
    <h2>Rumah Komersil</h2>
             
            <div class="row">
                  
            <table class="table table-bordered ">
	
               
                        <tr>
                                <th scope="col"  >Kode</th>
                                <th scope="col" style="text-align: left;" colspan="4"> &nbsp;<?=$rumah[0]->dusun ?> </th>
                                <th scope="col" colspan="3">Lokasi</th>
                                <th scope="col"  >Foto Kondisi Eksisting</th>
                        </tr>
               
                <tbody>
                        <tr >
                                <td bgcolor="Gold">
                                        Nama Perumahan
                                </td>
                                <td bgcolor="Gold" colspan="4">
                                        &nbsp;<?=$rumah[0]->nama_perumahan ?>
                                </td>
                                <td rowspan="20" colspan="3" class="align-top" >
                                        <div id="map" style="width:100%;height:600px; text-align: left;"></div>
                                </td>
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto" > <img class="w-100" id="outputgambar" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto1?>"/></label>
                                               
                                        </div>
                                </td>
                        </tr>
                        <tr>
                                <td >Nama Developer</td>
                                <td colspan="4">
                                        &nbsp;<?=$rumah[0]->nama_develover ?>
                                </td>
                        </tr>
                        <tr>
                                <td >Tahun di Bangun</td>
                                <td colspan="4">
                                        &nbsp;<?=$rumah[0]->tahun_dibangaun ?>
                                </td>									
                        </tr>
                        <tr>
                                <td>Alamat</td>
                                <td  colspan="4">
                                        &nbsp;<?=$rumah[0]->alamat ?>
                                </td>
                                
                        </tr>
                        <tr>
                                <td >Kecamatan</td>
                                 <td colspan="4">
                                        &nbsp;<?=$rumah[0]->nama_kecamatan ?>
                                </td>
                                                                                
                        </tr>

                        <tr>
                                <td >Desa</td>                                       
                                <td colspan="4">
                                        &nbsp;<?=$rumah[0]->nama_desa ?>
                                </td>
                        </tr>
                        <tr>
                                <td rowspan="2">Koordinat</td>
                                <td colspan="4">
                                        &nbsp;<?=$rumah[0]->lat ?>
                                </td>
                                
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto2" > <img class="w-100" id="outputgambar2" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto2?>"/></label>
                                        </div>
                                </td>

                        </tr>
                        <tr>
                                <td colspan="4">
                                        &nbsp;<?=$rumah[0]->longi ?>
                                </td>
                                
                        </tr>
                        <tr>
                                <td>Serah Terima</td>
                                <td  colspan="4">
                                        &nbsp;<?=$rumah[0]->status_serah_terima ?>
                                </td>
                                
                        </tr>
                        <tr >
                                <td colspan="5" bgcolor="Gold">Rumah</td>
                        </tr>
                        <tr >
                                <td>Luas Lahan</td>
                                <td colspan="2" >
                                        &nbsp;<?=$rumah[0]->luas_lahan ?> M2
                                </td>
                                <td colspan="2"  >
                                        &nbsp;<?=$rumah[0]->luas_lahan * 0,0001 ?>  Ha
                                </td>
                                
                        </tr>
                        <tr >
                                <td>Jumlah Kavling Keseluruhan</td>
                                <td colspan="2" >
                                        &nbsp;<?=$rumah[0]->jumlah_kavling_keseluruhan ?>
                                </td>
                                <td colspan="2" > Unit</td>
                                                                        
                        </tr>
                        <tr >
                                <td>Luas Rumah Keseluruhan</td>
                                <td colspan="2" > 
                                        &nbsp;<?=$rumah[0]->jumlah_rumah_keseluruhan ?>
                                </td>
                                <td colspan="2" > Unit</td>
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto3" > <img class="w-100" id="outputgambar3" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto3?>"/></label>
                                        </div>
                                </td>
                        </tr>
                        <tr >
                                <td>Rincian Topologi (Unit)</td>
                                <td colspan="2" >Type 36</td>
                                <td colspan="2"  > &nbsp;<?=$rumah[0]->type36 ?> </td>
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >Type 45 </td>
                                <td colspan="2"  > &nbsp;<?=$rumah[0]->type45 ?></td>
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >Type 54 </td>
                                <td colspan="2"  > &nbsp;<?=$rumah[0]->type54 ?></td>
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >Type 48 </td>
                                <td colspan="2"  > &nbsp;<?=$rumah[0]->type48 ?> </td>
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >Type 38 </td>
                                <td colspan="2"  > &nbsp;<?=$rumah[0]->type38 ?> </td>
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >Type Lainya </td>
                                <td colspan="2"  >&nbsp;<?=$rumah[0]->type_lain ?></td>
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto4" > <img class="w-100" id="outputgambar4" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto4?>"/></label>                               
                                        </div>
                                </td>
                        </tr>
                        <tr >
                                <td>Jumlah Jiwa (KK)</td>
                                <td colspan="4" >&nbsp;<?=$rumah[0]->jumlah_jiwa ?></td>
                        </tr>
                        <tr >
                                
                                <td colspan="5" bgcolor="Gold" >Fasilitas Sosial (FASOS)</td>
                                <td bgcolor="Gold"  >Fasilitas Umum (FASUM)</td>
                                <td bgcolor="Gold"  >Jumlah(Unit)</td>
                                <td bgcolor="Gold" >Keterangan</td>
                                
                                
                        </tr>
                        <tr >
                                          
                                <td colspan="5" bgcolor="Gold">Fasilitas Ibadah</td>
                                <td >Taman</td>
                                <td >&nbsp;<?=$rumah[0]->taman ?></td>
                                <td >&nbsp;<?=$rumah[0]->taman_kondisi ?></td>
                                
                        </tr>
                        <tr >
                                <td>Nama Fasilitas Ibadah(Unit)</td>
                                <td colspan="2" >1. masjid</td>
                                <td colspan="2" > &nbsp;<?=$rumah[0]->masjid ?></td>
                                <td >Sanggar</td>
                                <td >&nbsp;<?=$rumah[0]->sanggar ?> </td>
                                <td >&nbsp;<?=$rumah[0]->sanggar_ket ?></td>
                                
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >2. Mushollah</td>
                                <td colspan="2" >&nbsp;<?=$rumah[0]->mushalla ?> </td>
                                <td >Balai/Gedung Pertemuan</td>
                                <td >&nbsp;<?=$rumah[0]->balai_gedung ?></td>
                                <td >&nbsp;<?=$rumah[0]->balai_gedung_ket ?></td>
                                                  
                        </tr>
                        <tr >
                                <td></td>
                                <td colspan="2" >3. Gareja</td>
                                <td colspan="2" > &nbsp;<?=$rumah[0]->gareja ?></td> 
                                <td >Lapangan Olahraga</td>
                                <td >&nbsp;<?=$rumah[0]->lap_olah_raga ?></td>
                                <td >&nbsp;<?=$rumah[0]->lap_olah_raga_ket ?></td>
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto5" > <img class="w-100" id="outputgambar5" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto5?>"/></label>
                                        </div>
                                
                                
                                </td>
                        </tr>
                        <tr >
                                <td colspan="5" ></td>

                                <td >Ruko</td>
                                <td >&nbsp;<?=$rumah[0]->ruko ?></td>
                                <td >&nbsp;<?=$rumah[0]->ruko_ket ?></td>
                        
                        
                        </tr>
                        <tr >
                                <td colspan="5" ></td>

                                <td >Toko</td>
                                <td >&nbsp;<?=$rumah[0]->toko ?></td>
                                <td >&nbsp;<?=$rumah[0]->toko_ket ?></td>
                        
                        
                        </tr>
                        <tr >
                                <td style="width:15%">Sekolah(Unit)</td>
                                <td style="width:6%" >1. Paud</td>
                                <td style="width:6%" >&nbsp;<?=$rumah[0]->paud ?></td>
                                <td style="width:6%" >5. TPA</td>
                                <td style="width:6%" >&nbsp;<?=$rumah[0]->tpa ?></td>
                                <td style="width:11%" >Pos Kamling</td>
                                <td style="width:11%" >&nbsp;<?=$rumah[0]->pos_kamling ?> </td>
                                <td style="width:11%" >&nbsp;<?=$rumah[0]->pos_kamling_ket ?></td>
                                
                        </tr>
                        <tr >
                                <td></td>
                                <td >2. TK</td>
                                <td >&nbsp;<?=$rumah[0]->tk ?></td>
                                <td >6. MDA</td>
                                <td >&nbsp;<?=$rumah[0]->mda ?></td>
                                <td >Posyandu</td>
                                <td > &nbsp;<?=$rumah[0]->posyandu ?></td>
                                <td >&nbsp;<?=$rumah[0]->posyandu_ket ?>&nbsp;</td>
                                
                        </tr>
                        <tr >
                                <td></td>
                                <td >3. SD</td>
                                <td >&nbsp;<?=$rumah[0]->sd ?></td>
                                <td >7. SMP</td>
                                <td >&nbsp;<?=$rumah[0]->smp ?></td>
                                <td >Lainnya</td>
                                <td >&nbsp;<?=$rumah[0]->fasum_lain ?></td>
                                <td >&nbsp;<?=$rumah[0]->fasum_lain_ket ?></td>
                                
                        </tr>
                        <tr >
                                <td></td>
                                <td >4. SMU/K</td>
                                <td >&nbsp;<?=$rumah[0]->smu ?> </td>
                                <td >8. Lainnya</td>
                                <td >&nbsp;<?=$rumah[0]->sekolah_lain ?></td>
                                <td ></td>
                                <td ></td>
                                <td ></td>
                        
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto6" > <img class="w-100" id="outputgambar6" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto6?> "/></label>
           
                                        </div>
                                </td>
                        </tr>
                        <tr >                    
                                <td colspan="8" bgcolor="Gold" >Infrastruktur / Sarana Prasarana(PSU)</td>
                        </tr>
                        <tr >
                                <td colspan="3" bgcolor="Gold">Air Minum</td>
                                
                                <td bgcolor="Gold" >Jumlah</td>
                                <td bgcolor="Gold" >Satuan</td>
                                
                                <td bgcolor="Gold" >Jalan Lingkungan</td>
                                <td bgcolor="Gold" >Panjang / satuan (M)</td>
                                <td bgcolor="Gold" >Kondisi</td>
                                
                        </tr>
                        <tr >
                                <td colspan="2">Air Bersih Layak</td>
                                <td >Sumur Gali</td>
                                <td >&nbsp;<?=$rumah[0]->sumur_gali ?></td>
                                <td >Unit</td>
                                
                                <td >Aspal</td>
                                <td >&nbsp;<?=$rumah[0]->aspal ?></td>
                                <td >&nbsp;<?=$rumah[0]->aspal_kondisi ?>
                                
                        </tr>
                        <tr >
                                <td colspan="2"></td>
                                <td >Sumur Bor</td>
                                <td >&nbsp;<?=$rumah[0]->sumur_bor ?> </td>
                                <td >Unit</td>
                                
                                <td >Beton</td>
                                <td >&nbsp;<?=$rumah[0]->beton ?></td>
                                <td >&nbsp;<?=$rumah[0]->beton_kondisi ?></td>
                                
                                                                        </tr>
                        <tr >
                                <td colspan="2"></td>
                                <td >PDAM</td>
                                <td >&nbsp;<?=$rumah[0]->pdam ?></td>
                                <td >Unit</td>
                                
                                <td >Paving Block</td>
                                <td >&nbsp;<?=$rumah[0]->paving_blok ?>&nbsp;</td>
                                <td >&nbsp;<?=$rumah[0]->paving_blok_kondisi ?></td>
                                
                        </tr>
                        <tr >
                                <td colspan="2"></td>
                                <td >Air bersih Lainnya</td>
                                <td > &nbsp;<?=$rumah[0]->airlainya ?> </td>
                                <td >Unit</td>
                                
                                <td >Tanah</td>
                                <td >&nbsp;<?=$rumah[0]->tanah ?></td>
                                <td >&nbsp;<?=$rumah[0]->tanah_kondisi ?></td>
                                <td rowspan="6">
                                        <div class="input-group">
                                                <label for="foto7" > <img class="w-100" id="outputgambar7" width="100%" height="300" src="base_url('apigis/images').$rumah[0]->foto7?>" /></label>
                                                
                                        </div>
                                </td>
                                
                        </tr>
                        <tr >
                                <td colspan="2">Air Bersih Tidak Layak</td>
                                <td >Sungai</td>
                                <td >&nbsp;<?=$rumah[0]->sungai ?></td>
                                <td >Unit</td>
                                
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                
                        </tr>
                        <tr >
                                <td colspan="2"></td>
                                <td >Danau</td>
                                <td >&nbsp;<?=$rumah[0]->danau ?></td>
                                <td >Unit</td>
                                
                                <td ></td>
                                <td ></td>
                                <td ></td>
                                
                        </tr>
                        <tr >
                                <td bgcolor="Gold"colspan="3">Air Limbah</td>
                                
                                <td bgcolor="Gold">Jumlah</td>
                                <td bgcolor="Gold">Satuan</td>
                                
                                <td bgcolor="Gold">Drainase Lingkungan</td>
                                <td bgcolor="Gold">Panjang / satuan (M)</td>
                                <td bgcolor="Gold">Kondisi</td>
                                
                        </tr>
                        <tr >
                                <td colspan="2">Sanitasi Layak</td>
                                <td >Septik Tank Pribadi</td>
                                <td >&nbsp;<?=$rumah[0]->limbah_septiktenk ?> </td>
                                <td >Unit</td>
                                
                                <td >Drainase Beton</td>
                                <td >&nbsp;<?=$rumah[0]->drainase_beton ?> </td>
                                <td >&nbsp;<?=$rumah[0]->drainase_beton_kondisi ?></td>
                                
                                        </tr>
                                <tr >
                                <td colspan="2"></td>
                                <td > Ipal Komunal</td>
                                <td >&nbsp;<?=$rumah[0]->limbah_ipal ?></td>
                                <td >Unit</td>

                                <td >Drainase Alami</td>
                                <td >&nbsp;<?=$rumah[0]->drainase_alami ?></td>
                                <td >&nbsp;<?=$rumah[0]->drainase_alami_kondisi ?></td>

                        </tr>
                        <tr >
                                <td colspan="2"></td>
                                <td >Lainnya</td>
                                <td >&nbsp;<?=$rumah[0]->limbah_lainnya ?> </td>
                                <td >Unit</td>

                                <td >Wilayah Tergenang</td>
                                <td >&nbsp;<?=$rumah[0]->wilayah_tergenang ?> </td>
                                <td >&nbsp;<?=$rumah[0]->wilayah_tergenang_kondisi ?></td>
                                <td rowspan="5">
                                        <div class="input-group">
                                                <label for="foto8" > <img class="w-100" id="outputgambar8" width="100%" height="300" src="<?=base_url('apigis/images').$rumah[0]->foto8?>" /></label>
                
                                        </div>
                                </td>
                        </tr>
                        <tr >
                                <td bgcolor="Gold" colspan="2">Persamapahan</td>
                                <td bgcolor="Gold" ></td>
                                <td bgcolor="Gold" >Jumlah</td>
                                <td bgcolor="Gold" >Satuan</td>

                                <td bgcolor="Gold" >Proteksi Kebakaran</td>
                                <td bgcolor="Gold" >Jumlah/Unit</td>
                                <td bgcolor="Gold" >Kondisi</td>

                        </tr>
                        <tr >
                                <td colspan="2">Bak Sampah Umum</td>
                                <td ></td>
                                <td >&nbsp;<?=$rumah[0]->bak_sampah ?> </td>
                                <td >Unit</td>

                                <td >Hydrant/APAR</td>
                                <td >&nbsp;<?=$rumah[0]->hidrant_apar ?> </td>
                                <td >&nbsp;<?=$rumah[0]->hidrant_apar_kondisi ?></td>

                        </tr>
                        <tr >
                                <td colspan="2">TPS3R</td>
                                <td ></td>
                                <td >&nbsp;<?=$rumah[0]->tps3 ?></td>
                                <td >Unit</td>

                                <td bgcolor="Gold" >PENERANGAN JALAN UMUM</td>
                                <td bgcolor="Gold" >Jumlah/Unit</td>
                                <td bgcolor="Gold" >Kondisi</td>

                        </tr>
                        <tr >
                                <td colspan="2">Lainnya</td>
                                <td ></td>
                                <td >&nbsp;<?=$rumah[0]->sampah_lain ?></td>
                                <td >Unit1</td>

                                <td >Lampu jalan</td>
                                <td >&nbsp;<?=$rumah[0]->lampu_jalan ?></td>
                                <td >&nbsp;<?=$rumah[0]->lampu_jalan_kondisi ?></td>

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

// var streetTiles =
//         L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors' });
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