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

    <h4>Rekap Pelaksanaan PISEW Kabupaten Kampar</h4>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                                <thead>
                                <tr bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th th style="color:white; font-size:10pt;">Kecamatan</th>
                                    <th th style="color:white; font-size:10pt;">Desa</th>
                                    <th th style="color:white; font-size:10pt;">Jenis Pekerjaan</th>
                                    <th th style="color:white; font-size:10pt;">Rincian Lokasi / Alamat</th>
				        <th th style="color:white; font-size:10pt;">Biaya Pembangunan</th>
                                    <th th style="color:white; font-size:10pt;">Serah Terima</th>
                            
                                    </tr>
                                </thred>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <?=var_dump($rumah)?>
                                        <tr>
                                                <td align="left" ><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->jenis_kegiatan?></td>
                                                <td align="left"><?=$rh->alamat?></td>
                                                <td align="left"><?=number_format($rh->biaya_pembangunan,0, ',', '.')?></td>

                                                <td align="left" ><?=$rh->serah_terima?></td>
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