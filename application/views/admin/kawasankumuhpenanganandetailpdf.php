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

	<style>
                table td, table th, table tr {
                border: 1px solid #c9c9c9 !important
                }
	</style>
    <script src="http://maps.googleapis.com/maps/api/js"></script>  
</head>
<body>
<div class="col-12">
    <h2> Detail Rincian Data Penanganan <?=$kawasan?></h2>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                                <thead>
                                    <tr bgcolor="#4BACC6">
                                        <th style="color:white; font-size:10pt; text-align: center;" >Kecamatan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Desa/Kelurahan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Total Luas Kawasan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Jenis Kegiatan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Lokasi/Delineasi </th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Biaya Pembangunan</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Sumber Dana</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Program</th>
                                        <th style="color:white; font-size:10pt; text-align: center;" >Tahun</th>
                              
                             
                                    
                                    </tr>
                                    </thead>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <!-- <?=var_dump($rumah)?> -->
                                        <tr>
                                                <td align="left" ><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->luas_kelurahan?></td>
                                                <td align="left"><?=$rh->jenis_kegiatan?></td>
                                                <td align="left"><?=$rh->deliniasi_kumuh?></td>
                                                <td align="left" ><?=$rh->biaya_pembangunan==null?'0':number_format($rh->biaya_pembangunan,0, ',', '.')?></td>
                                                <td align="left"><?=$rh->sumber_dana?></td>
                                                <td align="left"><?=$rh->program?></td>
                                                <td align="left"><?=$rh->tahun_bangun?></td>
                                        </tr>
                                        <?php endforeach?>
                                        
                                </tbody>

                        </table>
                        
                      

            <!-- end row -->
            </div>

</body>


<script>

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

</script>


</html>