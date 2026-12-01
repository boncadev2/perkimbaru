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
        <!-- <?=var_dump($jenis)?> -->
    <h3> Rumah Susun  </h3>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                                <thead>
                                        <tr bgcolor="#4BACC6">
                                                                                <!-- <th>No</th> -->
                                        <th style="color:white; font-size:10pt;"  align="left" >Kecamatan</th>
                                        <th style="color:white; font-size:10pt;" align="left">Desa</th>
                                        <th style="color:white; font-size:10pt;" align="left">ID </th>
                                        <th style="color:white; font-size:10pt;" align="left">Nama Pemilik</th>
                                        <th style="color:white; font-size:10pt;" align="left">NIK</th>

                                        <th style="color:white; font-size:10pt;"  align="left" >Alamat</th>
                                        <th style="color:white; font-size:10pt;" align="left">Tahun</th>
                                        
                                        <th style="color:white; font-size:10pt;" align="left">Sumber Dana</th>


                                
                                        </tr>
                                </thred>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <!-- <?=var_dump($rumah)?> -->
                                        <tr>
                                                <td align="left" ><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->id_rumah?></td>
                                                <td align="left"><?=$rh->nama?></td>
                                                <td align="left"><?=$rh->nik?></td>
                                                <td align="left"><?=$rh->alamat?></td>
                                                <td align="left"><?=$rh->tahun_bangun?></td>
                                                <td align="left"><?=$rh->sumber_dana?></td>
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