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
    <h4> Rumah Komersil Rekap</h4>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                                <thred>
                                    <tr bgcolor="#4BACC6">
                                        <!-- <th>No</th> -->
                                        <td rowspan="2"  style="color:white; font-size:10pt;" >Kecamatan</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;">Desa</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;">Dusun</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;">Jumlah Komplek</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;" >Jumlah Rumah</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;">Air Minum</th>
                                        <td rowspan="2" style="color:white; font-size:10pt;" >Air LImbah</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;" >Jalin</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;" > Dralin</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;" > Bak Sampah</th>
                                        <td rowspan="2"  style="color:white; font-size:10pt;" > Proteksi KBKRN</th>
                                        <td colspan="2"  style="color:white; font-size:10pt;" style=" color:white;text-align: center;"> Jumlah FASUM</th>
                                        <td colspan="3"  style="color:white; font-size:10pt;" style=" color:white;text-align: center;" > Jumlah FASOS</th>
                            
                                    </tr>
                                    <tr  bgcolor="#4BACC6">
                                        <td  style="color:white; font-size:10pt;">OLGA</th>
                                        <td  style="color:white; font-size:10pt;">KMRSL</th>
                                        <td  style="color:white; font-size:10pt;">IBADAH</th>
                                        <td  style="color:white; font-size:10pt;">YANDU   </th>
                                        <td  style="color:white; font-size:10pt;">SEKOLAH</th>
                                    

                                    </tr>

                                </thred>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <!-- <?=var_dump($rumah)?> -->
                                        <tr>
                                                <td align="left" ><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->dusun?></td>
                                                <td align="left"><?=$rh->jml_komplek?></td>
                                                <td align="left"><?=$rh->jml_rumah?></td>
                                                <td align="left"><?=$rh->air?></td>
                                                <td align="left"><?=$rh->limbah?></td>

                                                <td align="left"><?=$rh->jalin?></td>
                                                <td align="left"><?=$rh->dralin?></td>
                                                <td align="left"><?=$rh->sampah?></td>
                                                <td align="left"><?=$rh->hidrant_apar?></td>
                                                <td align="left"><?=$rh->olga?></td>
                                                <td align="left"><?=$rh->kmrsl?></td>
                                                <td align="left"><?=$rh->ibadah?></td>
                                                <td align="left"><?=$rh->yandu?></td>
                                                <td align="left"><?=$rh->sekolah?></td>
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