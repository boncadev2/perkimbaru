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
    <h3>Master Rumah  </h3>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                        <thead>
                                <tr>
                                    <td rowspan="2"  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Kecamatan</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;" >Desa</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;" >Total Rumah Seluruhnya</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center"  style="color:white; font-size:10pt;">Jumlah Rumah Ber IMB/PBG</th>
                                    <td colspan="3"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Rumah Umum</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Tradisional</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Jumlah Rumah Subsidi & Komersil</th>
                                    <td colspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Jumlah Rumah Swadaya yang ditangani</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Susun</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;">Rumah Khusus</th>
                                    <td rowspan="2"  bgcolor="#4BACC6" class="text-center" style="color:white; font-size:10pt;" >Rumah Terdampak Bencana</th>
                                </tr>

                                <tr>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Jumlah</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >RLH</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">RTLH</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Uma Lontiok</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Uma Pabung 5</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Jumlah Komplek Perumahan</th>
                                    <td  bgcolor="#4BACC6"  style="color:white; font-size:10pt;">Jumlah Rumah Subsidi & Komersil </th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >RLH</th>
                                    <td  bgcolor="#4BACC6" style="color:white; font-size:10pt;" >Bedah Rumah </th>
                                </tr>

                                </thead>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <?=var_dump($rumah)?>
                                        <tr>
                                                <td align="left" ><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->total_rumah?></td>
                                                <td align="left"><?=$rh->total_imb?></td>
                                                <td align="left"><?=$rh->jumlah_rumah_umum?></td>
                                                <td align="left"><?=$rh->rumah_rlh?></td>
                                                <td align="left"><?=$rh->rumah_rtlh?></td>
                                                <td align="left"><?=$rh->rumah_lontiok?></td>

                                                <td align="left" ><?=$rh->rumah_pabung?></td>
                                                <td align="left"><?=$rh->jumlah_komplek_komersil?></td>
                                                <td align="left"><?=$rh->rumah_rumah_komersil?></td>
                                                <td align="left"><?=$rh->swadaya_rlh?></td>
                                                <td align="left"><?=$rh->swadaya_bedah?></td>
                                                <td align="left"><?=$rh->rumah_susun?></td>
                                                <td align="left"><?=$rh->rumah_khusus?></td>
                                                <td align="left"><?=$rh->rumah_bencana  ?></td>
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