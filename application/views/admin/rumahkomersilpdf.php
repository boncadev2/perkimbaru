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
    <h4> Rincian Data Perumahan di Kabupaten Kampar</h4>
             
                        <div class="row">
                        <table id="tabelrumahumum" class="table table-bordered " cellspacing="0" width="100%">
                                <<thead>
                                <tr bgcolor="#4BACC6">
				<!-- <th>No</th> -->
                                    <td colspan="4" style="color:white; font-size:10pt;"  class="text-center">Data Umum</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Luas Lahan</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Jumlah Kapling</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;"> Jumlah Keseluruhan Rumah</th>
                                    <td colspan="5" style="color:white; font-size:10pt;" class="text-center" >Topologi</th>
                                    <td rowspan="2" style="color:white; font-size:10pt;">Jumlah KK</th>
                                    <td colspan="9" style="color:white; font-size:10pt;" class="text-center" >Fasilitas Sosial</th>
                                    <td colspan="5" style="color:white; font-size:10pt;" class="text-center" >Fasilitas Umum</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Komersial</th>
                                    <td colspan="4" style="color:white; font-size:10pt;" class="text-center" > Air Bersih</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Air LImbah</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Persampahan</th>
                                    <td colspan="4" style="color:white; font-size:10pt;" class="text-center" > Jalan LIngkungan</th>
                                    <td colspan="3" style="color:white; font-size:10pt;" class="text-center" > Drainase</th>
                               
                                </tr>
                                <tr bgcolor="#4BACC6">
                                    <td style="color:white; font-size:10pt;">Nama Kawasan Perumahan</td>
                                    <td style="color:white; font-size:10pt;">Alamat</td>
                                    <td style="color:white; font-size:10pt;">Nama Developer</td>
                                    <td style="color:white; font-size:10pt;">Tahun Awal Pembangunan</td>
                                    <td style="color:white; font-size:10pt;">Type 36</td>
                                    <td style="color:white; font-size:10pt;">Type 45</td>
                                    <td style="color:white; font-size:10pt;">Type 54</td>
                                    <td style="color:white; font-size:10pt;">Type 48</td>
                                    <td style="color:white; font-size:10pt;">Type 38</td>

                                    <td style="color:white; font-size:10pt;">Ibadah</td>
                                    <td style="color:white; font-size:10pt;">TK/Paud</td>
                                    <td style="color:white; font-size:10pt;">SD</td>
                                    <td style="color:white; font-size:10pt;">SMP</td>
                                    <td style="color:white; font-size:10pt;">SMA/K</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>
                                    <td style="color:white; font-size:10pt;">Pos Kamling</td>
                                    <td style="color:white; font-size:10pt;">Posyandu</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Tanaman/RTH</td>
                                    <td style="color:white; font-size:10pt;">Sanggar</td>
                                    <td style="color:white; font-size:10pt;">Balai Pertemuan</td>
                                    <td style="color:white; font-size:10pt;">Lap Olahraga</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>


                                    <td style="color:white; font-size:10pt;">Ruko</td>
                                    <td style="color:white; font-size:10pt;">Toko</td>
                                    <td style="color:white; font-size:10pt;">Pergudangan</td>

                                   
                                    <td style="color:white; font-size:10pt;">Sumur Gali</td>
                                    <td style="color:white; font-size:10pt;">Sumur Bor</td>
                                    <td style="color:white; font-size:10pt;">PDAM</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Tangki Setik Individu</td>
                                    <td style="color:white; font-size:10pt;">Ipal</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Bak Sampah</td>
                                    <td style="color:white; font-size:10pt;">TPS3R</td>
                                    <td style="color:white; font-size:10pt;">Lainnya</td>

                                    <td style="color:white; font-size:10pt;">Aspal</td>
                                    <td style="color:white; font-size:10pt;">Beton</td>
                                    <td style="color:white; font-size:10pt;">paving Block</td>
                                    <td style="color:white; font-size:10pt;">Tanah</td>

                                    <td style="color:white; font-size:10pt;">Beton</td>
                                    <td style="color:white; font-size:10pt;">Alami</td>
                                    <td style="color:white; font-size:10pt;">Genangan</td>
                                   
                                </tr>
                                </thred>
                                <tbody>
           
                                        <?php foreach($rumah as $rh):?>
                                        <!-- <?=var_dump($rumah)?> -->
                                        <tr>
                                                <td align="left" ><?=$rh->nama_perumahan?></td>
                                                <td align="left"><?=$rh->alamat?></td>
                                                <td align="left"><?=$rh->nama_develover?></td>
                                                <td align="left"><?=$rh->tahun_dibangaun?></td>
                                                <td align="left"><?=$rh->luas_lahan?></td>
                                                <td align="left"><?=$rh->jumlah_kavling_keseluruhan?></td>
                                                <td align="left"><?=$rh->jumlah_rumah_keseluruhan?></td>
                                                <td align="left"><?=$rh->type36?></td>
                                                <td align="left"><?=$rh->type45?></td>
                                                <td align="left"><?=$rh->type54?></td>
                                                <td align="left"><?=$rh->type48?></td>
                                                <td align="left"><?=$rh->type38?></td>

                                                <td align="left"><?=$rh->jumlah_jiwa?></td>
                                                <td align="left"><?=$rh->ibadah?></td>
                                                <td align="left"><?=$rh->tk_paud?></td>
                                                <td align="left"><?=$rh->sd?></td>
                                                <td align="left"><?=$rh->smp?></td>
                                                <td align="left"><?=$rh->smu?></td>
                                                <td align="left"><?=$rh->sekolah_lain?></td>
                                                <td align="left"><?=$rh->pos_kamling?></td>
                                                <td align="left"><?=$rh->posyandu?></td>
                                                <td align="left"><?=$rh->fasos_lain?></td>
                                                <td align="left"><?=$rh->taman?></td>
                                                <td align="left"><?=$rh->sanggar?></td>

                                                <td align="left"><?=$rh->balai_gedung?></td>
                                                <td align="left"><?=$rh->lap_olah_raga?></td>
                                                <td align="left"><?=$rh->fasum_lain?></td>
                                                <td align="left"><?=$rh->toko?></td>
                                                <td align="left"><?=$rh->ruko?></td>
                                                <td align="left"><?=$rh->pergudangan?></td>
                                                <td align="left"><?=$rh->sumur_gali?></td>
                                                <td align="left"><?=$rh->sumur_bor?></td>
                                                <td align="left"><?=$rh->pdam?></td>

                                                <td align="left"><?=$rh->airlainya?></td>
                                                <td align="left"><?=$rh->limbah_septiktenk?></td>
                                                <td align="left"><?=$rh->limbah_ipal?></td>
                                                <td align="left"><?=$rh->limbah_lainnya?></td>
                                                <td align="left"><?=$rh->bak_sampah?></td>
                                                <td align="left"><?=$rh->tps3?></td>
                                                <td align="left"><?=$rh->sampah_lain?></td>
                                                <td align="left"><?=$rh->aspal?></td>
                                                <td align="left"><?=$rh->beton?></td>

                                                <td align="left"><?=$rh->paving_blok?></td>
                                                <td align="left"><?=$rh->tanah?></td>
                                                <td align="left"><?=$rh->drainase_beton?></td>
                                                <td align="left"><?=$rh->drainase_alami?></td>
                                                <td align="left"><?=$rh->wilayah_tergenang?></td>
                                                    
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