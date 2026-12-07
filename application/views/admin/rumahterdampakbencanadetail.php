
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

    

   
input[type="text"]:disabled {
            background: #dddddd;
        }

    .card {
		border-radius: 2%;
	}

    .form-control {
    margin:0 5px; // for left and right margin
    margin:5px 0; // form top and bottom margin
    }
    div.dt-buttons {

    margin-bottom: -45px;
    float: right;
    }

    .select2 {
    width:100%!important;
    }

    input[type="text"]{
        background-color:transparent;
        /* border: 0; */
        font-size: 1em;
    }
    input[type="number"]{
        background-color:transparent;
        /* border: 0; */
        font-size: 1em;
    }

    .form-group {
        margin-bottom: 0px!important;
        border-radius: 4px;
           /* box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset; */
            padding: 6px 6px;
            width: 100%;  
            /* background-color: #fff;
            background-image: none; */
           
    }

</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Rumah Terdampak Bencana  </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
                <div class="row">
                  
                  <table class="table table-bordered   mt-0">
                      <tbody>	     
                          <tr class="bg-secondary" >
                              <th style="width: 50%;" class="text-white">Foto Seblum
                              </th>
                              <th style="width: 50%;" class="text-white" >Foto Sesudah 
                              </th>
                          </tr>
                          <tr>
                              <th bgcolor="#FFFFFF" >
                             
                          
                              <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100 " id="outputgambar1"  src="<?=$rumah[0]->photo_bencana1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana1?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                       
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambar2"  src="<?=$rumah[0]->photo_bencana2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana2?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="foto2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambar3"  src="<?=$rumah[0]->photo_bencana3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana3?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambar4"  src="<?=$rumah[0]->photo_bencana4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana4?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>

									</div>
              
                      
                              </th>
                              <th bgcolor="#FFFFFF" >
                           
                              <div id="sesudah" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >

                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100 " id="outputgambarselesai1"  src="<?=$rumah[0]->photo_selesai1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_selesai1?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="fotoselesai1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                       
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambarselesai2"  src="<?=$rumah[0]->photo_selesai2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_selesai2?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="fotoselesai2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambarselesai3"  src="<?=$rumah[0]->photo_selesai3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_selesai3?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="fotoselesai3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>
                                                    <div class="carousel-item">
                                                         <img class="d-block w-100 " id="outputgambarselesai4"  src="<?=$rumah[0]->photo_selesai4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_selesai4?>"  width="500" height="350" alt="First slide">
                                                        <input type="file" id="fotoselesai4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                                    </div>

                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" href="#sesudah" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#sesudah" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </div>

									</div>

  
                              </th>
                          </tr>
                      </tbody>
                  </table>
                  <table class="table table-bordered   mt-0 bg">
                            <tbody>	     
                                <tr class="bg-secondary" >
                                    <th  style="width: 100%;" class="text-white" >Data Rumah
                                    </th>
                                </tr>
                                <tr>
                                    <th  bgcolor="#FFFFFF" >
                                    <form id="idDataRumah">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  
                                        <div class="form-group row">
                                        <input type="hidden" name="foto641" id="foto641" src="<?=$rumah[0]->photo_bencana1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana1?>"/>
                                        <input type="hidden" name="foto642" id="foto642" src="<?=$rumah[0]->photo_bencana2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana2?>"/>
                                        <input type="hidden" name="foto643" id="foto643" src="<?=$rumah[0]->photo_bencana3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana3?>"/>
                                        <input type="hidden" name="foto644" id="foto644" src="<?=$rumah[0]->photo_bencana4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->photo_bencana4?>"/>

                                        <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id_bencana ?>" name="idData" >
                                            <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" readonly name="idRumah">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaPemilik" value="<?=$rumah[0]->nama ?>" readonly name="idNamaPemilik" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">NIP</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNik" value="<?=$rumah[0]->nik ?>" readonly name="idNik">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idAlamat" value="<?=$rumah[0]->alamat ?>" readonly name="idAlamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" readonly>
                                                <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" readonly >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idRt" class="col-sm-4 col-form-label">RT</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRt" value="<?=$rumah[0]->rt ?>" readonly name="idRt" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idRw" class="col-sm-4 col-form-label">RW</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRw" value="<?=$rumah[0]->rw ?>" readonly name="idRw" readonly>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idImb" value="<?=$rumah[0]->imb?>" disabled name="idImb" readonly>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idSlf" value="<?=$rumah[0]->slf?>" disabled name="idSlf" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" readonly>
                                                <option value="<?=$rumah[0]->jenis?>" selected ><?=$rumah[0]->jenis?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi" readonly >
                                                <option value="<?=$rumah[0]->kontruksi?>" selected><?=$rumah[0]->kontruksi?></option> 

                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idHunian" name="idHunian" readonly >
                                                <option value="<?=$rumah[0]->hunian?>" selected><?=$rumah[0]->hunian?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas" value="<?=$rumah[0]->luas?>" disabled  name="idLuas" readonly >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  readonly>
                                                <option value="<?=$rumah[0]->kondisi?>" selected><?=$rumah[0]->kondisi?></option> 

                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  readonly>
                                                <option value="<?=$rumah[0]->letak_lahan?>" selected><?=$rumah[0]->letak_lahan?></option> 

                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKepemilikan" class="col-sm-4 col-form-label">Kepemilikan </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan" readonly >
                                                <option value="<?=$rumah[0]->kepemilikan?>" selected><?=$rumah[0]->kepemilikan?></option> 

                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahKK" class="col-sm-4 col-form-label">Jumlah KK</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahKK" value="<?=$rumah[0]->jumlah_kk?>" readonly name="idJumlahKK">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahJiwa" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahJiwa" value="<?=$rumah[0]->jumlah_jiwa?>" readonly name="idJumlahJiwa">
                                            </div>
                                        </div>
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <input type="hidden" name="fotobaru641" id="fotobaru641" src="<?=$rumah[0]->photo_selesai1==NULL?base_url('assets/img/rumah/noimage.jpeg'): "http://localhost/apigis/images/".$rumah[0]->photo_selesai1?>"/>
                                        <input type="hidden" name="fotobaru642" id="fotobaru642" src="<?=$rumah[0]->photo_selesai2==NULL?base_url('assets/img/rumah/noimage.jpeg'): "http://localhost/apigis/images/".$rumah[0]->photo_selesai2?>"/>
                                        <input type="hidden" name="fotobaru643" id="fotobaru643" src="<?=$rumah[0]->photo_selesai3==NULL?base_url('assets/img/rumah/noimage.jpeg'): "http://localhost/apigis/images/".$rumah[0]->photo_selesai3?>"/>
                                        <input type="hidden" name="fotobaru644" id="fotobaru644" src="<?=$rumah[0]->photo_selesai4==NULL?base_url('assets/img/rumah/noimage.jpeg'): "http://localhost/apigis/images/".$rumah[0]->photo_selesai4?>"/>
                                        
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" readonly name="lat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" readonly name="lng">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAtap" class="col-sm-4 col-form-label">Atap </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAtap" name="idAtap" readonly>
                                                <!-- <option value="" disabled selected>Pilih Atap</option> -->
                                                <option value="<?=$rumah[0]->hitung_atap ?>" selected><?=$rumah[0]->hitung_atap ?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLantai" class="col-sm-4 col-form-label">Lantai</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" readonly >
                                            <option value="<?=$rumah[0]->hitung_lantai ?>" selected><?=$rumah[0]->hitung_lantai ?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDinding" class="col-sm-4 col-form-label">Dinding</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" readonly>
                                            <option value="<?=$rumah[0]->hitung_dinding ?>" selected><?=$rumah[0]->hitung_dinding ?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungLuas" class="col-sm-4 col-form-label">Luas Bangunan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" readonly>
                                            <option value="<?=$rumah[0]->hitung_luas ?>" selected><?=$rumah[0]->hitung_luas==1?'> 7.2 M2/Orang':'< 7.2 M2/Orang' ?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungSinitasi" class="col-sm-4 col-form-label">Sinitasi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" readonly>
                                            <option value="<?=$rumah[0]->hitung_sanitasi ?>" selected><?=$rumah[0]->hitung_sanitasi==1?'Memiliki Septik Tank':'Tidak Memiliki Septik Tank' ?></option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-4 col-form-label">Air Minum</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" readonly>
                                            <option value="<?=$rumah[0]->hitung_airminun ?>" selected><?=$rumah[0]->hitung_airminun==1?'Memiliki Sumber Air Layak Minum':'Tidak Memiliki Sumber Air Layak Minum' ?></option> 

                                            </select>
                                        </div>
                                        </div>

                                         <div class="form-group row">
                                            <label for="idTahunKejadian" class="col-sm-4 col-form-label">Tanggal Kejadian</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahunKejadian" value="<?=$rumah[0]->tahun_kejadian ?>" disabled name="idTahunKejadian">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisBencana" class="col-sm-4 col-form-label">Jenis Bencana</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisBencana" name="idJenisBencana" disabled >
                                            <option value="<?=$rumah[0]->jenis_bencana ?>" selected ><?=$rumah[0]->jenis_bencana?></option> 
                                                <option value="Banjir">Banjir</option> 
                                                <option value="Kebakaran">Kebakaran</option> 
                                                <option value="Tanah Longsor">Tanah Longsor</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKondisiEkonomi" class="col-sm-4 col-form-label">Kondisi Ekonomi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKondisiEkonomi" name="idKondisiEkonomi" disabled >
                                            <option value="<?=$rumah[0]->kondisi_ekonomi ?>" selected ><?=$rumah[0]->kondisi_ekonomi?></option> 
                                                <option value="MBR">MBR</option> 
                                                <option value="Non MBR">Non MBR</option> 
                            
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTingkatKerusakan" class="col-sm-4 col-form-label">Tingkat Kerusakan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idTingkatKerusakan" name="idTingkatKerusakan" disabled >
                                            <option value="<?=$rumah[0]->tingkat_kerusakan ?>" selected ><?=$rumah[0]->tingkat_kerusakan?></option> 
                                                <option value="Rusak Ringan">Rusak Ringan</option> 
                                                <option value="Rusak Sedang">Rusak Sedang</option> 
                                                <option value="Rusak Berat">Rusak Berat</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idPelayanan" class="col-sm-4 col-form-label">Rencana Penanganan diberikan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idPelayanan" name="idPelayanan" disabled >
                                            <option value="<?=$rumah[0]->pelayanan_diberikan ?>" selected ><?=$rumah[0]->pelayanan_diberikan?></option> 
                                                <option value="Rehabilitas">Rehabilitas</option> 
                                                <option value="Pembangunan kembali">Pembangunan Kembali</option> 
                                                <option value="Subisidi Uang Sewa">Subsidi Uang Sewa</option> 
                                                <option value="Relokasi/Pembangunan">Relokasi/Pembangunan</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idRencanTahunSpm" class="col-sm-4 col-form-label">Rencana Tahun SPM</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRencanTahunSpm" value="<?=$rumah[0]->rencana_tahun_spm ?>" disabled name="idRencanTahunSpm">
                                            </div>
                                        </div>


                                        <div class="form-group row ">
                                            <label for="idStatus" class="col-sm-4 col-form-label">Status Pelayanan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idStatus" name="idStatus" disabled>
                                                <option value="<?=$rumah[0]->status_pelayanan ?>" selected ><?=$rumah[0]->status_pelayanan?></option> 
                                                <option value="Terlayani">Terlayani</option> 
                                                <option value="Belum Terlayani">Belum Terlayani</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="sumberdana" >

                                        
                                        </div>


                    
                            </form> 
                                    <?php if (cekAkses(($rumah[0]->status_pelayanan === 'Terlayani' ? 28 : 27), 'is_update')): ?><button type="button" class="button-edit btn btn-sm btn-danger  pull-right mr-4 " id="btnEdit" value="0" >Edit</button><?php endif; ?>  
                                   
                                    </div>
                                         
                                         </div>
                                         </div>
                                     </div>
                                 </div>
         
                                             </th>
                                         </tr>
                                     </tbody>	 
                                 </table>
                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>
        </div>





<script>

var  lampiranfile = document.getElementById("foto641").src;
var  lampiranfile2 = document.getElementById("foto642").src;
var  lampiranfile3 = document.getElementById("foto643").src;
var  lampiranfile4 = document.getElementById("foto644").src;


var  lampiranfilebaru = document.getElementById("fotobaru641").src;
var  lampiranfilebaru2 = document.getElementById("fotobaru642").src;
var  lampiranfilebaru3 = document.getElementById("fotobaru643").src;
var  lampiranfilebaru4 = document.getElementById("fotobaru644").src;


    function formatRupiah(angka, prefix)
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }


    function showError(texts) {
        Swal.fire({
        icon: "error",
        text: texts,
        });
}

$(document).ready(()=>{
    var sumberdana;
    var idJenisBencana;
    var idKondisiEkonomi;
    var idPelayanan;
    var idTingkatKerusakan;
    var idRencanTahunSpm;
    var idTahunKejadian;
    var idStatus;
    var idStatusnya;
    //
    var idSumberDana;
    var idJumlahDana;
    var idTahunTerlayani;
    var idJenisPenanganan;
    //
    var jumlahDanaRupiah

    $("#idTahunKejadian").datepicker({ dateFormat: 'yy-mm-dd' });
    $("#idRencanTahunSpm").datepicker({ dateFormat: 'yy' });


    $(document).on("click","#btnEdit",function(event){
        event.preventDefault();
        var data = $('#formUpgrade').serialize();
        console.log(data);
        $("#idDataRumah :input").prop("disabled", false);

        id = $(this).attr('value');
        if(id==0) {
            $(this).text('Simpan');
            $(this).prop('value', '1');
            $("#idDataRumah :input").prop("disabled", false);
            $('.button-edit').removeClass('btn-danger').addClass('btn-primary ');

            $("#outputgambar1").attr("class", "clikphoto1");
            $("#outputgambar2").attr("class", "clikphoto2");
            $("#outputgambar3").attr("class", "clikphoto3");
            $("#outputgambar4").attr("class", "clikphoto4");


            $("#outputgambarselesai1").attr("class", "clikphotobaru1");
            $("#outputgambarselesai2").attr("class", "clikphotobaru2");
            $("#outputgambarselesai3").attr("class", "clikphotobaru3");
            $("#outputgambarselesai4").attr("class", "clikphotobaru4");


            toDataURL(lampiranfile, function(dataUrl) {
          
            $('#foto641').val(dataUrl);
            })

            toDataURL(lampiranfile2, function(dataUrl) {
             
                $('#foto642').val(dataUrl);
            })

            toDataURL(lampiranfile3, function(dataUrl) {
              
                $('#foto643').val(dataUrl);
            })

            toDataURL(lampiranfile4, function(dataUrl) {
            
                $('#foto644').val(dataUrl);
            })

            //baru
            toDataURL(lampiranfilebaru, function(dataUrl) {
          
            $('#fotobaru641').val(dataUrl);
            })

            toDataURL(lampiranfilebaru2, function(dataUrl) {
               
                $('#fotobaru642').val(dataUrl);
            })

            toDataURL(lampiranfilebaru3, function(dataUrl) {
               
                $('#fotobaru643').val(dataUrl);
            })

            toDataURL(lampiranfilebaru4, function(dataUrl) {
              
                $('#fotobaru644').val(dataUrl);
            })



        } else {


             //VALIDASI

             idJenisBencana = $('#idJenisBencana').val().length;
             idKondisiEkonomi = $('#idKondisiEkonomi').val().length;
             idPelayanan = $('#idPelayanan').val().length;
             idTingkatKerusakan = $('#idTingkatKerusakan').val().length;
             idRencanTahunSpm = $('#idRencanTahunSpm').val().length;
             idTahunKejadian = $('#idTahunKejadian').val().length;
             idStatus = $('#idStatus').val().length;
             idStatusnya = $('#idStatus').val();
            

            if (idJenisBencana == 0 ) {				
				showError("Jenis Bencana Masih Kosong")
				return false;
			}
            if (idKondisiEkonomi == 0 ) {				
				showError("Kondisi Ekonomi Masih Kosong")
				return false;
			}
            if (idPelayanan == 0 ) {				
				showError("Rencana Penanganan Masih Kosong")
				return false;
			}
            if (idTingkatKerusakan == 0 ) {				
				showError("Tingkat Kerusakan Masih Kosong")
				return false;
			}
            if (idRencanTahunSpm == 0 ) {				
				showError("Tahun SPM masih kosong")
				return false;
			}
            if (idTahunKejadian == 0 ) {				
				showError("Tahun Kejadian Masih Kosong")
				return false;
			}
            if (idStatus == 0 ) {				
				showError("Status masih Kosong")
				return false;
			}

            if(idStatusnya=='Terlayani') {
               
                idSumberDana  = $('#idSumberDana').val().length;
                idJumlahDana  = $('#idJumlahDana').val().length;
                idTahunTerlayani  = $('#idTahunTerlayani').val().length;
                idJenisPenanganan  = $('#idJenisPenanganan').val().length;
                if(idSumberDana==0) {
                    showError("Sumber Dana masih Kosong")
                    return false;
                }
                if(idJumlahDana==0) {
                    showError("Jumlah Dana masih Kosong")
                    return false;
                }
                if(idTahunTerlayani==0) {
                    showError("Tahun Terlayani masih Kosong")
                    return false;
                }
                if(idJenisPenanganan==0) {
                    showError("Jenis Penanganan masih Kosong")
                    return false;
                }
            }

            $(this).text('edit');

            $(this).prop('value', '0');
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger');
            var data = $('#idDataRumah,#formUploadFoto').serialize();

            $("#idDataRumah :input").prop("disabled", true);
            $(".button-edit").prop("disabled", false);
            console.log(data)

            

        }
        $.ajax({
                url: '<?= base_url('rumahTerdampakBencana/updateterdampakbencana') ?>',
                method: 'POST',
                data: data,
                dataType: 'JSON',
                beforeSend: () => {
            
                    // $('#btnSimpan').attr('disabled', 'disabled');
                }
        }).done(resp => {
            console.log(resp.success)
            console.log(resp.redirect)
            if (resp.success) {

                    location.reload();
            } else {
                alert("gagal")
            }

        });
       

    });

    $("#idTahunDibangun").datepicker({ dateFormat: 'yy' });
    $("#idTahunTerlayani").datepicker({ dateFormat: 'yy' });
    $('#idStatus').change(function(){
        var status = $(this).val();
        var sumberdana = $('.sumberdana');
        if(status=='Terlayani') {
            sumberdana.empty();
            
            sumberdana.append(`<div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
                                                <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana">
                                                     <option selected value="">-Pilih Sumber Dana-</option>
                                                        <option value="APBD KAB">APBD KAB</option>
                                                     <option value="APBD PROV">APBD PROV</option>
                                                      <option value="APBN">APBN</option>
                                                       <option value="DAK">DAK</option>
                                                        <option value="CSR">CSR</option>
                                                </select>
                                            </div>
                </div>
                        <div class="form-group row">
                            <label for="idJumlahDana" class="col-sm-4 col-form-label">Jumlah Dana</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" id="idJumlahDana" name="idJumlahDana">
                            </div>
                        </div>
                </div>
                                            </div>
                </div>
                        <div class="form-group row">
                            <label for="idTahunTerlayani" class="col-sm-4 col-form-label">Tahun Terlayani</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" id="idTahunTerlayani" name="idTahunTerlayani">
                            </div>
                        </div>
                </div>
                </div>
                    <div class="form-group row">
                                <label for="idJenisPenanganan" class="col-sm-4 col-form-label">Jenis Penanganan</label>
                                <div class="col-sm-8">
                                    <select data-width="92%" class="akses form-control form-control-sm" id="idJenisPenanganan" name="idJenisPenanganan">
                                      <option value="" selected>-Pilih Jenis Penanganan-</option>     
                                        <option value="Rehabilitas">Rehabilitas</option> 
                                        <option value="Pembangunan kembali">Pembangunan Kembali</option> 
                                        <option value="Subisidi Uang Sewa">Subsidi Uang Sewa</option> 
                                        <option value="Relokasi/Pembangunan">Relokasi/Pembangunan</option> 
                                    </select>
                    </div>
                </div>`
            );
            $("#idTahunTerlayani").datepicker({ dateFormat: 'yy' });
            var tanpa_rupiah = document.getElementById('idJumlahDana');
            tanpa_rupiah.addEventListener('keyup', function(e)
            {
                tanpa_rupiah.value = formatRupiah(this.value);
            });
        } else {
            sumberdana.empty();
        }

    })

    
    var status=  $('#idStatus').val();
    sumberdana = $('.sumberdana');
    if(status=='Terlayani') {
          
            sumberdana.empty();
            sumberdana.append(
                `<div class="form-group row">
                    <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                    <div class="col-sm-8">
                        <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana" disabled>
                                <option selected value="<?=$rumah[0]->sumber_dana ?>"><?=$rumah[0]->sumber_dana ?></option>
                                <option value="APBD KAB">APBD KAB</option>
                                <option value="APBD PROV">APBD PROV</option>
                                <option value="APBN">APBN</option>
                                <option value="DAK">DAK</option>
                                <option value="CSR">CSR</option>
                        </select>
                 </div>
                </div>
                        <div class="form-group row">
                            <label for="idJumlahDana" class="col-sm-4 col-form-label">Jumlah Dana</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" id="idJumlahDana" value="<?=number_format($rumah[0]->jumlah_dana,0, ',', '.')?>" name="idJumlahDana" disabled>
                            </div>
                        </div>
                </div>
                 </div>
                </div>
                        <div class="form-group row">
                            <label for="idTahunTerlayani" class="col-sm-4 col-form-label">Tahun Terlayani</label>
                            <div class="col-sm-8">
                            <input type="text" class="form-control" id="idTahunTerlayani" value="<?=$rumah[0]->tahun_terlayani ?>" name="idTahunTerlayani" disabled>
                            </div>
                        </div>
                </div>
                </div>
                    <div class="form-group row">
                                <label for="idJenisPenanganan" class="col-sm-4 col-form-label">Jenis Penanganan</label>
                                <div class="col-sm-8">
                                    <select data-width="92%" class="akses form-control form-control-sm" id="idJenisPenanganan" name="idJenisPenanganan" disabled>
                                      <option value="<?=$rumah[0]->jenis_penanganan ?>" selected><?=$rumah[0]->jenis_penanganan ?></option>     
                                        <option value="Rehabilitas">Rehabilitas</option> 
                                        <option value="Pembangunan kembali">Pembangunan Kembali</option> 
                                        <option value="Subisidi Uang Sewa">Subsidi Uang Sewa</option> 
                                        <option value="Relokasi/Pembangunan">Relokasi/Pembangunan</option> 
                                    </select>
                    </div>
                </div>`
            );
            $("#idTahunTerlayani").datepicker({ dateFormat: 'yy' });



        } else {
            sumberdana.empty();
        }


        // $("#idJumlahDana").keydown(function(){
        //     var kata = $(this).val();
        //         jumlahDanaRupiah = 
        //         jumlahDanaRupiah.value = formatRupiah(this.value);
        //     });

    var tanpa_rupiah = document.getElementById('idJumlahDana');
    tanpa_rupiah.addEventListener('keyup', function(e)
    {
        tanpa_rupiah.value = formatRupiah(this.value);
    });

    
});

$(document).on("click",".clikphoto1",function(event){

    $("input[id='foto1']").click();
})
$(document).on("click",".clikphoto2",function(event){
    
    $("input[id='foto2']").click();
})
$(document).on("click",".clikphoto3",function(event){
    
    $("input[id='foto3']").click();
})
$(document).on("click",".clikphoto4",function(event){
    
    $("input[id='foto4']").click();
})


$(document).on("click",".clikphotobaru1",function(event){

$("input[id='fotoselesai1']").click();
})
$(document).on("click",".clikphotobaru2",function(event){
    
    $("input[id='fotoselesai2']").click();
})
$(document).on("click",".clikphotobaru3",function(event){
    
    $("input[id='fotoselesai3']").click();
})
$(document).on("click",".clikphotobaru4",function(event){
    
    $("input[id='fotoselesai4']").click();
})

function encodeImageFileAsURL(element) {
        var id = element.id;
        console.log("wooii"+id)
        if(id=='foto1') {
            outputgambar1.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotoselesai1') {
            outputgambarselesai1.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotoselesai2') {
            outputgambarselesai2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotoselesai3') {
            outputgambarselesai3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotoselesai4') {
            outputgambarselesai4.src=URL.createObjectURL(event.target.files[0]);  
        }

        console.log(id);
           
        let file = element.files[0];
        let reader = new FileReader();
        reader.onloadend = function () {

            if(id=='foto1') {
                $('#foto641').val(reader.result);
            } else if (id=='foto2') {
                $('#foto642').val(reader.result);
            } else if (id=='foto3') {
                $('#foto643').val(reader.result);
            } else if (id=='foto4') {
                $('#foto644').val(reader.result);
            } else if (id=='fotoselesai1') {
                $('#fotobaru641').val(reader.result);
            } else if (id=='fotoselesai2') {
                $('#fotobaru642').val(reader.result);
            } else if (id=='fotoselesai3') {
                $('#fotobaru643').val(reader.result);
            } else if (id=='fotoselesai4') {
                $('#fotobaru644').val(reader.result);
            }
            
            // console.log(reader.result);
        };
        reader.readAsDataURL(file);

}

function toDataURL(url, callback) {
    var xhr = new XMLHttpRequest();
    xhr.onload = function() {
        var reader = new FileReader();
        reader.onloadend = function() {
        callback(reader.result);
        }
        reader.readAsDataURL(xhr.response);
    };
    xhr.open('GET', url);
    xhr.responseType = 'blob';
    xhr.send();
}

$(function() {
        //rumahumum
        const collapseExample = $("#rumahumum");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }

    });

    $(function() {
        //rumahumum
        const collapseExample = $("#bencana");
        
        collapseExample.on("shown.bs.collapse", function() {
            localStorage.setItem("collapseExample", "show");
            });

        collapseExample.on("hidden.bs.collapse", function() {
            localStorage.setItem("collapseExample", "hide");
        });

        const showExampleCollapse = localStorage.getItem("collapseExample");

        if (showExampleCollapse === "show") {
            collapseExample.collapse("show");
        } else {
            collapseExample.collapse("hide");
        }

    });
</script>

