<script src="https://maps.googleapis.com/maps/api/js"></script>  

<style>

  /* Background halaman */
.content{
    background: #f5f7fb;
    padding: 20px;
}

/* Card */
.card{
    border: none;
    border-radius: 20px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 10px 35px rgba(0,0,0,.08);
}

/* Judul */
.page-title{
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 25px;
}

/* Tabel */
.table{
     border-radius: 10px;
    overflow: hidden;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0;
    font-size: 14px;
}

.table td,
.table th{
    padding: 12px 15px;
    vertical-align: middle;
    border: 0.5px solid #edf2f7;
}

/* Header biru modern */
.table thead th{
    background: linear-gradient(135deg, #7dd3fc, #38bdf8);
    color: #fff;
    border: none;
    font-weight: 600;
    text-align: center;
    font-size: 14px;
}

/* Warna gold menjadi lebih soft */
.table td[bgcolor="Gold"],
.table th[bgcolor="Gold"]{
    background: #fff8e7 !important;
    color: #92400e;
    font-weight: 600;
}

/* Hover */
.table tbody tr:hover{
    background: #f8fafc;
    transition: .3s;
}

/* Input */
.woy,
.form-control{
    width: 100%;
    border: 1px solid #dbe2ea;
    border-radius: 10px;
    padding: 8px 12px;
    background: #fff;
    transition: .3s;
}

.woy:focus,
.form-control:focus{
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37,99,235,.15);
    outline: none;
}

/* Input disabled */
input:disabled,
select:disabled{
    background: #f8fafc !important;
    color: #475569;
}

/* Foto */
#outputgambar,
#outputgambar2,
#outputgambar3,
#outputgambar4,
#outputgambar5,
#outputgambar6,
#outputgambar7,
#outputgambar8{
    border-radius: 15px;
    object-fit: cover;
    border: 3px solid #fff;
    box-shadow: 0 5px 20px rgba(0,0,0,.15);
}

/* Map */
#map{
    border-radius: 20px;
    overflow: hidden;
    box-shadow: inset 0 0 20px rgba(0,0,0,.08);
}

/* Tombol */
.button-edit,
.button-cetak, .button-hapus {
    border: none;
    border-radius: 12px;
    padding: 10px 22px;
    font-weight: 600;
    transition: .3s;
    box-shadow: 0 5px 15px rgba(0,0,0,.1);
}

.button-edit:hover,
.button-cetak:hover,
.button-hapus:hover{
    transform: translateY(-3px);
}

.button-edit{
    background: linear-gradient(135deg,#ef4444,#dc2626);
    color: #fff;
}

.button-hapus{
    background: black;
    color: #fff;
}

/* Scroll table */
.table-responsive{
    border-radius: 20px;
    overflow: hidden;
}

/* Scrollbar */
::-webkit-scrollbar{
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-thumb{
    background: #cbd5e1;
    border-radius: 10px;
}

td .input-group{
    width: 100%;
    height: 100%;
}

td .input-group label{
    width: 100%;
    margin: 0;
}

td .input-group img{
    width: 100%;
    height: 300px;
    object-fit: cover;
}
</style>


	<div class="main-panel" >
		<div class="content">
			<div class="card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center ">
                        <div>
                            <h5 class="mb-1 font-weight-bold">
                                Profil kumuh kawasan <?=$rumah[0]->nama_kawasan?>
                            </h5>
                            <p class="text-muted small mb-0">
                                Data kawasan kumuh kab. kampar
                            </p>
                        </div>
                    </div>
                        <table class="table table-bordered mt-4" style="min-width:1800px;">
									<div class="card-body">
                                        <form id="idDataRumah">
                                            <input type="hidden" value="<?=$rumah[0]->id_kawasan?>" id="id_kawasan" name="id_kawasan">
                                    <table class="table table-bordered  mt-4">
                                            <tbody>	
                                      
                                                <tr>
                                                    <th bgcolor="#4BACC6" colspan="2" style="color:white; font-size:10p; width: 40%;" >Geografis

                                                    </th>
                                                        <th bgcolor="#4BACC6" colspan="4" style="color:white; font-size:10p;width: 20%;" >Lokasi
                                                    </th>
                                                    <th bgcolor="#4BACC6" style="color:white; font-size:10p;width: 145%;" >Dok Lapangan 
                                                    </th>
                                        
                                                </tr>
                                                <tr>
                                                    <td colspan="2" >

                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b>Kawasan</b></td>
                                                              
                                                            </tr>
                                                            <tr>
                                                                <td style="width: 40%;">Nama Kawasan</td>
                                                                <td style="width: 60%;"><input type="text" class="woy"  style="width: 100%;"  value="<?=$rumah[0]->nama_kawasan?>"   name="nama_kawasan"  id="nama_kawasan"  disabled ></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Nama Kecamatan</td>
                                                                <td>
                                                                <select class="woy"  id="idKec" name="idKec" style="width: 100%;" disabled >
                                                                    <option  value="<?=$rumah[0]->id_kec ?>" selected ><?=$rumah[0]->nama_kecamatan ?></option> 
                                                                </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Desa / Kelurahan</td>
                                                                <td>
                                                                <select  id="idDesa" name="idDesa" style="width: 100%;" disabled>
                                                                    <option value="<?=$rumah[0]->id_desa ?>" selected ><?=$rumah[0]->nama_desa ?></option> 
                                                                </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Luas</b></td>
                                                                <td><b>Koordinat</b></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Luas Kelurahan : <input type="text" class="woy" value="<?=$rumah[0]->luas_kelurahan?>"   name="luas_kelurahan"   id="luas_kelurahan"  disabled ></td>
                                                                <td>Lat : <input class="woy" type="text" value="<?=round($rumah[0]->lat, 6)?>"   name="lat"  id="lat"  disabled ></td>
                                                            </tr>
                                                            <tr>
                                                                <td>Luas Kawasan Kumuh : <input type="text" class="woy"  value="<?=$rumah[0]->kawasan_kumuh?>"   name="luas"  id="luas"  readonly ></td>
                                                                <td>Long : <input class="woy" type="text" value="<?=round($rumah[0]->lng,6)?>"   name="lng"  id="lng"   disabled ></td>
                                                            </tr>
                                                        </table>
                                                    
                                                    </td>
                                                    <td colspan="4" rowspan="7" class="align-top">
                                                        <div id="map" style="width:100%;height:480px;"></div>
                                                    </td>
                                                    <td  rowspan="7" class="align-top" >
<!-- gambar  -->
                                                           
                                                                <div class="row ">

                                                                    <?php 
                                                                        foreach($fotosebaran as $dt):
                                                                            
                                                                    ?>  
                                                                    <div class=" col-md-6 mb-1 ">
                                                                        <img class="w-100 gambarkawasan "   height="150" src="<?=base_url('apigis/images/').$dt?>"  />
                                                                    </div>
                                                                    
                                                                    <?php endforeach; ?>
                                                            </div>
                                                           

                                                    </td>
                                        
                                                </tr>
                                                <tr>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Sosial Ekonomi</td>
                                                
                                                   
                                        
                                                </tr>
                                                <tr>
                                                    <td  colspan="2" >

                                                    <table class="table borderless">
                                                            <tr>
                                                                <td style="width:65%;">Jumlah Penduduk di <?=$rumah[0]->nama_desa?></td>
                                                                <td style="width:35%;">: <input type="text" class="woy"  value="<?=$rumah[0]->jumlah_penduduk?>"   name="jumlah_penduduk"  id="jumlah_penduduk" size ="5" disabled > Jiwa</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jumlah penduduk di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                                                <td>: <input type="text" class="woy"  value="<?=$rumah[0]->jumlah_penduduk_kumuh?> "   name="jumlah_penduduk_kumuh"  id="jumlah_penduduk_kumuh" size ="5" readonly > Jiwa</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jumlah KK di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                                                <td>: <input type="text" class="woy"  value="<?=$rumah[0]->jumlahkk?>"   name="jumlahkk"  id="jumlahkk" size ="5" readonly > KK</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jumlah MBR di kawasan <?=$rumah[0]->nama_kawasan?></td>
                                                                <td>: <input type="text" class="woy"  value="<?=$rumah[0]->jumlahmbr?>"   name="jumlahmbr"  id="jumlahmbr" size ="5" readonly > KK</td>
                                                            </tr>
                                                        </table>



                                                    </td>
                                                
                                            
                                        
                                                </tr>
                                                <tr>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Kategori,Tipologi dan Karakteristik Pemukiman Kumuh </td>
                                                
                                               
                                        
                                                </tr>									
									
   
                                                <tr>
                                                    <td colspan="2" >
                                                    <table class="table borderless">
                                                            <tr>
                                                                <td>Kategori Kumuh</td>
                                                                <td><input type="text" style="width: 100%;" class="woy"  value="<?=$rumah[0]->kategori_kumuh?>"   name="kategori_kumuh"  id="kategori_kumuh"  disabled > </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Tipologi Kumuh</td>
                                                                <td><input type="text" style="width: 100%;" class="woy"  value="<?=$rumah[0]->tipologi_kumuh?>"   name="tipologi_kumuh"  id="tipologi_kumuh"  disabled > </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Karakteristik</td>
                                                                <td><input type="text" style="width: 100%;" class="woy"  value="<?=$rumah[0]->karakteristik?>"   name="karakteristik"  id="karakteristik"  disabled > </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                
                                                  
                                        
                                                </tr>

                                                <tr>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Permasalahan Utama</td>
                                                  
                                        
                                   
                                                </tr>
                                                <tr>
                                                    <td class="align-top" colspan="2" >
                                                       
                                                        <!-- <p class="permasalahan"><?=$rumah[0]->permasalahan_utama?><p> -->
                                                        <textarea class="form-control" style="min-width: 100%" id="permasalahan_utama" name="permasalahan_utama" disabled><?=$rumah[0]->permasalahan_utama?> </textarea>
                                                    </td>
                                                   
                                    
                                                </tr>
                                                <tr>

                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%" >Pertimbangan Lain</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:24%" >Bangunan Gedung</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%"colspan="2"   >Jalan Lingkungan</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;width:22%">Air minum</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2" >Sebaran Permukiman Kumuh</td>
                                                  
                                                </tr>
                                                <tr>
                                                    <td class="align-top"> 
                                                    <textarea class="form-control" style="min-width: 100%" id="pertimbangan_lain" name="pertimbangan_lain" disabled><?=$rumah[0]->pertimbangan_lain?></textarea>
                                                    </td>
                                                    <td class="align-top" >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td colspan="2"><b>Jumlah Bangunan = <input type="text"  class="woy"  value="<?=$rumah[0]->jumlah_bangunan==null?'0':$rumah[0]->jumlah_bangunan?>"   name="jumlah_bangunan"  id="jumlah_bangunan"  size ="4" readonly > Unit <b></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2"><b>Jumlah RTLH = <input type="text"  class="woy"  value="<?=$rumah[0]->jumlah_rtlh==null?'0':$rumah[0]->jumlah_rtlh?>"   name="jumlah_rtlh"  id="jumlah_rtlh"  size ="4" readonly > Unit <b></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2"><input type="text"  class="woy"  value="<?=$rumah[0]->bangunan_tidak_teratur==null?'0':$rumah[0]->bangunan_tidak_teratur?>"   name="bangunan_tidak_teratur"  id="bangunan_tidak_teratur"  size ="4" readonly ><b> Unit/Ha</b> Bangunan tidak teratur</td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2"><input type="text"  class="woy"  value="<?=$rumah[0]->kepadatan_bangunan==null?'0':$rumah[0]->kepadatan_bangunan?>"   name="kepadatan_bangunan"  id="kepadatan_bangunan"  size ="4" readonly ><b> Unit</b> Kepadatan bangunan</td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2"><input type="text"  class="woy"  value="<?=$rumah[0]->bangunan_tidak_sesuai_teknik==null?'0':$rumah[0]->bangunan_tidak_sesuai_teknik?>"   name="bangunan_tidak_sesuai_teknik"  size ="4" id="bangunan_tidak_sesuai_teknik"  readonly ><b> Unit</b> Rumah tidak layak huni
                                                            </tr>
                                                        </table>

                                                    </td>
                                                    <td  class="align-top" colspan="2"   >
                                                        <table class="table borderless">
                                                            <tr>
                                                            <td colspan="2"><b>Panjang jalan existing = <input type="text"  class="woy"  value="<?=$rumah[0]->panjang_jalan==null?'0':$rumah[0]->panjang_jalan?>"   name="panjang_jalan"  size ="4" id="panjang_jalan"  readonly > Meter <b></td>

                                                            </tr>
                                                            <tr>
                                                            <td colspan="2"><b><input type="text"  class="woy"  value="<?=$rumah[0]->jalan_ideal==null?'0':$rumah[0]->jalan_ideal?>"   name="jalan_ideal"  size ="4" id="jalan_ideal"  readonly > Meter</b> Jalan ideal</td>
                                                          
                                                            
                                                            </tr>
                                                            <tr>
                                                            <td colspan="2"><b><input type="text"  class="woy"  value="<?=$rumah[0]->jalan_takterlayani==null?'0':$rumah[0]->jalan_takterlayani?>"   name="jalan_takterlayani"  size ="4" id="jalan_takterlayani"  readonly > Meter</b> Jalan  tidak terlayani</td>
                                                   
                                                            </tr>
                                                            <tr>
                                                            <td colspan="2"><b><input type="text"  class="woy"  value="<?=$rumah[0]->jalan_rusak==null?'0':$rumah[0]->jalan_rusak?>"   name="jalan_rusak"  size ="4" id="jalan_rusak"  readonly > Meter</b> Jalan rusak / kondisi buruk</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td class="align-top" >
                                                        <table class="table borderless">
                                                            <tr>
                                                            <td colspan="2"><b><input type="text"  class="woy"  value="<?=$rumah[0]->akses_aman_air_minum==null?'0':$rumah[0]->akses_aman_air_minum?>"   name="akses_aman_air_minum"  id="akses_aman_air_minum"  size ="4" readonly > KK</b> Akses aman air minum tidak tersedia</td>
                                                            
                                                            </tr>
                                                            <tr>
                                                            <td colspan="2"><b><input type="text"  class="woy"  value="<?=$rumah[0]->kebutuhan_air_minum==null?'0':$rumah[0]->kebutuhan_air_minum?>"   name="kebutuhan_air_minum"  id="kebutuhan_air_minum"  size ="4" readonly > KK</b> Kebutuhan minimal air minum setiap individu tidak tersedia</td>

                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td colspan="2" rowspan="3" class="align-top">
                                                        <table class="table " style="width:50%">
                                                            <tr>
                                                                <th>RT/RW</th>
                                                                <th>Luas</th>
                                                                <th>Koordinat</th>
                                                            </tr>
                                                           
                                                            <?php 
                                                            $no=0;
                                                            foreach($sebaran as $dt): 
                                                                $no++?>
                                                                <tr>
                                                                <td><?= $dt->deliniasi_kumuh?></td>
                                                                <td><?=$dt->luas?></td>
                                                                <td style="width:30%"> <?=round($dt->lat,6).',<br>'.round($dt->longi,6)?></td>
                                                                <tr>
                                                            <?php endforeach?>
                                                        </table>


                                                    </td>
                                                  
                                                </tr>
                                                <tr>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  > Drainase</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  >pesampahan</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;" colspan="2"  >Air Limbah</td>
                                                    <td bgcolor="#4BACC6" style="color:white; font-size:10p;"  >Proteksi Kebakaran</td>
                                                   
                                                </tr>                                            
                                                <tr>
                                                    <td class="align-top" > 
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b>Panjang Drainase eksisting = <input type="text"  class="woy"  value="<?=$rumah[0]->panjang_drainase==null?'0':$rumah[0]->panjang_drainase?>"   name="panjang_drainase"  size ="4" id="panjang_drainase"  readonly > Meter </b></td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->drainase_ideal==null?'0':$rumah[0]->drainase_ideal?>"   name="drainase_ideal"  size ="4" id="drainase_ideal"  readonly > Meter </b> Drainase ideal</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->drainase_tidak_terlanyani==null?'0':$rumah[0]->drainase_tidak_terlanyani?>"   name="drainase_tidak_terlanyani"  size ="4" id="drainase_tidak_terlanyani"  readonly > Meter</b> Drainase tidak terlayani</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->drainase_rusak==null?'0':$rumah[0]->drainase_rusak?>"   name="drainase_rusak"  size ="4" id="drainase_rusak"  readonly > Meter</b> Drainase rusak /kondisi buruk</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->luas_genangan==null?'0':$rumah[0]->luas_genangan?>"   name="luas_genangan"  size ="4" id="luas_genangan"  readonly > Unit</b> Luas kawasan yg terkena genangan</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td class="align-top" >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->tidak_terakses_pengolahan_sampah==null?'0':$rumah[0]->tidak_terakses_pengolahan_sampah?>"   name="tidak_terakses_pengolahan_sampah"  size ="4" id="tidak_terakses_pengolahan_sampah"  readonly > KK </b> Tidak terakses pengolahan sampah sesuai standar teknis </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->sapras_pengolahan_sampah==null?'0':$rumah[0]->sapras_pengolahan_sampah?>"   name="sapras_pengolahan_sampah"  size ="4" id="sapras_pengolahan_sampah"  readonly > KK </b> Dengan sapras pengolahan sampah tidak sesuai persyaratan teknis</td>
                                                            </tr>
          
                                                        </table>
                                                    </td>
                                                    <td class="align-top" colspan="2"   >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->air_limbah_tidak_standar==null?'0':$rumah[0]->air_limbah_tidak_standar?>"   name="air_limbah_tidak_standar"  size ="4" id="air_limbah_tidak_standar"  readonly > KK </b> Tidak terakses sistem air limbah sesuai standar teknis </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->sapras_air_limbah_tidak_sesai==null?'0':$rumah[0]->sapras_air_limbah_tidak_sesai?>"   name="sapras_air_limbah_tidak_sesai"  size ="4" id="sapras_air_limbah_tidak_sesai"  readonly > KK </b> Dengan sapras air limbah tidak sesuai persyaratan teknis</td>
                                                            </tr>
          
                                                        </table>
                                                    </td>
                                                    <td class="align-top" >
                                                        <table class="table borderless">
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->prasarana_proteksi_kebakaran==null?'0':$rumah[0]->prasarana_proteksi_kebakaran?>"   name="prasarana_proteksi_kebakaran"  size ="4" id="prasarana_proteksi_kebakaran"  readonly > KK </b> Bangunan tidak terlayani prasarana proteksi kebakaran </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b><input type="text"  class="woy"  value="<?=$rumah[0]->sarana_proteksi_kebakaran==null?'0':$rumah[0]->sarana_proteksi_kebakaran?>"   name="sarana_proteksi_kebakaran"  size ="4" id="sarana_proteksi_kebakaran"  readonly > KK </b> Bangunan tidak terlayani sarana proteksi kebakaran</td>
                                                            </tr>
          
                                                        </table>
                                                    </td>
                                                   
                                                </tr>


											</tbody>
										</table>
                                    </form>
                                     <?php if (cekAkses(30, 'is_update')) : ?>    

                                     <div class="text-right mt-4">
                                         <button type="button"
                                            class="button-hapus btn-sm"
                                            id="btnHapus" data-id="<?=$rumah[0]->id_kawasan?>">
                                            <i class="fas fa-trash" ></i> Hapus</button>
                                       <button type="button"
                                           class="button-cetak btn-sm"
                                           id="btnCetak">
                                           <i class="fas fa-print"></i> Cetak</button>
                                        <button type="button" 
                                            class="button-edit btn-sm"
                                            data-id="0"
                                            id="btnEdit"> <i class="fas fa-pencil"></i> Edit</button>

                                    </div>

                                    <?php endif?>
                                </div>
                                    </div>              
                                    </div>
                                    </div>
			
                </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>

 



<script>

$(document).ready(()=>{
    
    setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);
        
   
    getData();
  

    $('#idKec').select2({
        placeholder: "Pilih Kecamatan",

        ajax: {
            dataType: 'json',
            delay: 250,
            method:'post',
            url: '<?= base_url('kecamatan/pilihKecamatan') ?>',
            data: function(params) {
                return {
                    searchTerm: params.term,
                }
            },
            processResults: function(data) {
                return {
                    results: $.map(data, function(obj) {
                        return {
                            id: obj.id_kec,
                            text: obj.nama_kecamatan,
                            
                        };
                    })
                };

            
            }
        }
            
    });

    $(document).on('change','#idKec',function(){

        $("#idDesa").val(null).trigger("change");
        var idKec= $('#idKec').val();
 
        $('#idDesa').select2({
            placeholder: "Pilih Desa",
            ajax: {
                dataType: 'json',
                delay: 250,
                method:'post',
                url: '<?= base_url('kecamatan/pilihDesa/') ?>'+idKec,
                data: function(params) {
                    return {
                        searchTerm: params.term,
                    }
                },
                processResults: function(data) {
                    return {
                       
                        results: $.map(data, function(obj) {
                            return {
                                id: obj.id_desa,
                                text: obj.nama_desa,
                                
                            };
                        })
                    };            
                }
            }
        });     
    });
        
});


function getData(){  
   
   $.ajax({
       url: '<?= base_url('permukiman/getWilayahid') ?>',
       method: 'POST',
       data: {'id':'<?=$rumah[0]->id_kawasan?>'},
       dataType: 'JSON',
       beforeSend: () => {
            
       }
   }).done(resp => {

       data = resp.data;
       console.log(data)
       if(data) {
           initMap(data);
       }
   });

}

function initMap(data) {

    console.log(data[0].polygon);
    var koordinat = data[0].polygon;

    
    let myStyles = [
        {
            featureType: "road",
            elementType: "labels",
            stylers: [
                { visibility: "off" }
            ]
        }
    ];
    
    let mapOptions = {
        center: new google.maps.LatLng(0.34175354960496535, 101.02739911929599),
        mapTypeControl: false,
        navigationControl: true,
        scrollwheel: true,
        zoom: 21,
        streetViewControl: false,
        styles: myStyles,
        mapTypeId: "satellite"
    }

    map = new google.maps.Map(document.getElementById("map"), mapOptions);

    //getData
    for (j = 0; j < data.length; j++) {  
    var polygon_coords_str = data[j].polygon;
    polygon_coords_str = polygon_coords_str.substring(1, polygon_coords_str.length - 1);
    polygon_coords_str = polygon_coords_str.split("),(");
    // console.log(polygon_coords_str);
    var polygon_coords = [];
    for (var i = 0; i < polygon_coords_str.length; i++) {
        polygon_coords.push({
        lat: parseFloat(polygon_coords_str[i].split(',')[0]),
        lng: parseFloat(polygon_coords_str[i].split(',')[1])
        })
    }
    console.log("polygon_coords.length=" + polygon_coords.length);
    for (var i = 0; i < polygon_coords.length; i++) {
        console.log(polygon_coords[i]);
    }
    var coords = new google.maps.Polygon({
        paths: polygon_coords,
        strokeColor: "#FF0000",
        strokeOpacity: 0.8,
        strokeWeight: 1,
        // fillColor: "#FF0000",
        fillOpacity: 0.35,
        editable: false
    });
    var bounds = new google.maps.LatLngBounds();
    for (var i = 0; i < coords.getPath().getLength(); i++)
        bounds.extend(coords.getPath().getAt(i));
    map.fitBounds(bounds);
    coords.setMap(map);

    }


}



$("textarea").each(function () {
this.setAttribute("style", "height:" + (this.scrollHeight) + "px;overflow-y:hidden;");
}).on("input", function () {
this.style.height = 0;
this.style.height = (this.scrollHeight) + "px";
});


$(document).on("click","#btnHapus",function(e){
    e.preventDefault();

    id = $(this).data('id');
    if (id) {e;
        hapusData(id)        
    } 
    
});


function hapusData(id){

    Swal.fire({

    text: "Hapus data?",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Ya, hapus sekarang!'
    }).then((result) => {
        if (result.value) {
        Swal.fire({
            title: 'Terhapus!',
            text: 'Data berhasil dihapus.',
            icon: 'success',
            showConfirmButton: false
        });
        $.ajax({
            type:"POST",
            url: "<?= base_url('permukiman/hapusDataKawasanProfil') ?>",
            data:{
            id:id
            },
            success:function(data){ //when success will reload page after 3 second
            window.setTimeout( function(){ 
                var datas  = JSON.parse(data)
                        console.log(datas.redirect)
                        location.href = datas.redirect;
            
        
            }, 300 );
        
            }
        });
        }
    })
}
   

$("#btnCetak").click(function () {
        window.open('<?=base_url('permukiman/cetakKawasan/'.$rumah[0]->id_kawasan)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')
});

$(document).on("click","#btnEdit",function(event){
        event.preventDefault();

        id = $(this).data('id');

        if(id==0) {
            
        

            $(this)
            .data('id',1)
            .removeClass('btn-danger')
            .addClass('btn-primary')
            .html('<i class="fas fa-save"></i> Simpan');

            
            $("#btnCetak")
                .removeClass('btn-danger')
                .addClass('btn-light')
                .html('<i class="fas fa-cancel"></i> Batal')
                .off('click')
                .on('click',function(){
                        location.reload();
                    });
                  
            $("#idDataRumah :input").prop("disabled", false);

            
            
            // Ubah tombol Hapus menjadi Batal
            $("#btnHapus").hide()
        
        return                          

        } 

            $(this).text('edit');
            $(this).prop('value', '0');
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger');
      

            var jumlah_penduduk= $('#jumlah_penduduk').val().length;

            var nama_kawasan= $('#nama_kawasan').val().length;
            var idKec= $('#idKec').val().length;
            var idDesa= $('#idDesa').val().length;
            var luas_kelurahan = $('#luas_kelurahan').val().length;
            var kategori_kumuh= $('#kategori_kumuh').val().length;
            var tipologi_kumuh= $('#tipologi_kumuh').val().length;
            var karakteristik= $('#karakteristik').val().length;
            var permasalahan_utama= $('#permasalahan_utama').val().length;
            var pertimbangan_lain= $('#pertimbangan_lain').val().length;
            var jumlah_bangunan= $('#jumlah_bangunan').val().length;
            var lat= $('#lat').val().length;
            var lng= $('#lng').val().length;
           

             let formData = new FormData($("#idDataRumah")[0]);

            $.ajax({
                url: '<?= base_url('permukiman/updatePerencanaanProfil') ?>',
                type: 'POST',
                data: formData,
                processData:false,
                contentType:false,
                dataType:'json',
                beforeSend:function(){
                    $("#btnEdit")
                        .prop('disabled',true)
                        .html(`
                            <span class="spinner-border spinner-border-sm"></span>
                            Menyimpan...
                        `);
                }
            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        icon:'success',
                        title:'Berhasil',
                        text:resp.message,
                        timer:1500,
                        showConfirmButton:false
                    });


                    $("#idDataRumah")
                        .find("input,select")
                        .prop("disabled",true);
                    location.reload()
                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Gagal',
                        text:resp.message
                    });

                    $("#btnEdit").prop('disabled', false);
                    
                    // buka semua input
                    $("#idDataRumah")
                        .find("input,select")
                        .prop("disabled",false);

                    }

            })
            .fail(function(xhr){

                Swal.fire({
                    icon:'error',
                    title:'Server Error',
                    text: xhr.responseText
                });

                $("#btnEdit").prop('disabled', false);
            })
            .always(function(){
                $(".button-cetak").prop("disabled", false);
            });


           
         

    });



</script>

