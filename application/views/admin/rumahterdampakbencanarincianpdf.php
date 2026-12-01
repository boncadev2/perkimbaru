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
    <h4> Rumah Terdampak Bencana</h4>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                        <thead>
                                <tr  bgcolor="#4BACC6">
									<!-- <th>No</th> -->
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Jenis Bencana</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Tahun Kejadian</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Kecamatan</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Desa</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">RW</th>
									<th style="color:white; font-size:12pt;" width="25%" rowspan="2">RT</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Alamat</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Nama Kepala Keluarga</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">NIK</th>
                                    <th style="color:white; font-size:12pt;" width="25%" rowspan="2">Jumlah Anggota Keluarga</th>
                                    <th style="color:white; font-size:12pt;" width="25%" colspan="2">Kondisi Ekonomi</th>
                                    <th style="color:white; font-size:12pt;" width="25%" colspan="3">Tingkat Kerusakan</th>    
                                    <th style="color:white; font-size:12pt;" width="25%" colspan="3">Status Kepemilikan</th>  
                                 
                                </tr>
                                <tr  bgcolor="#4BACC6">
                                    <th style="color:white; font-size:12pt;" width="25%">MBR</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Non MBR</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Rusak Ringan</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Rusak Sedang</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Rusak Berat</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Milik</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Sewa</th>
                                    <th style="color:white; font-size:12pt;" width="25%">Lainnya</th>
                                </tr>
                                </thred>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <!-- <?=var_dump($rumah)?> -->
                                        <tr>
                                                <td align="left" ><?=$rh->jenis_bencana?></td>
                                                <td align="left"><?=$rh->tahun_kejadian?></td>
                                                <td align="left"><?=$rh->nama_kecamatan?></td>
                                                <td align="left"><?=$rh->nama_desa?></td>
                                                <td align="left"><?=$rh->rw?></td>
                                                <td align="left"><?=$rh->rt?></td>
                                                <td align="left"><?=$rh->alamat?></td>

                                                <td align="left" ><?=$rh->nama?></td>
                                                <td align="left"><?=$rh->nik?></td>
                                                <td align="left"><?=$rh->jumlah_kk?></td>
                                                <td align="left"><?=$rh->mbr?></td>
                                                <td align="left"><?=$rh->non_mbr?></td>
                                                <td align="left"><?=$rh->rusak_ringan?></td>
                                                <td align="left"><?=$rh->rusak_sedang?></td>
                                                <td align="left" ><?=$rh->rusak_berat?></td>
                                                <td align="left"><?=$rh->milik?></td>
                                                <td align="left"><?=$rh->sewa?></td>
                                                <td align="left"><?=$rh->lain?></td>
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