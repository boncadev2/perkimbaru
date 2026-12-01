<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<style>

body{
    background:#f4f6f9;
}

.page-title{
    font-size:28px;
    font-weight:700;
    color:#343a40;
    margin-bottom:25px;
}

.main-card{
    background:#fff;
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.card-header-modern{
    background:linear-gradient(
        135deg,
        #495057,
        #6c757d
    );
    color:#fff;
    padding:10px 20px;
    font-size:16px;
    font-weight:600;
}

.card-body{
    padding:20px;
}


/* form */
.form-control,
.select2-selection{
    border-radius:10px !important;
    min-height:42px;
}

.form-control:focus{
    box-shadow:0 0 0 3px rgba(108,117,125,.15);
}

label{
    font-weight:600;
    color:#495057;
}

.form-group{
    margin-bottom:15px !important;
}

.form-group{
    margin-bottom:6px !important;
    padding:2px 0;
}

.form-group.row{
    margin-bottom:6px !important;
}

label.col-form-label{
    padding-top:6px;
    padding-bottom:6px;
    font-size:13px;
    font-weight:600;
}

.form-control{
    height:36px;
    min-height:36px;
    margin:0 !important;
}

.select2-selection{
    min-height:36px !important;
    height:36px !important;
}

.select2-selection__rendered{
    line-height:34px !important;
}

.select2-selection__arrow{
    height:34px !important;
}



.btn-modern{
    border-radius:10px;
    padding:10px 25px;
    font-weight:600;
    background:linear-gradient(
        135deg,
        #000000,
        #000000
    );

}

.btn-modern:hover{
    transform:translateY(-2px);
    transition:.3s;
}

.info-box{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    text-align:center;
}

.info-box h6{
    color:#6c757d;
}

.info-box h3{
    color:#343a40;
    font-weight:700;
}

.modal-content{
    border:none;
    border-radius:15px;
}

.modal-header{
    background:linear-gradient(
        135deg,
        #495057,
        #6c757d
    );
    color:white;
}


</style>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<div class="main-panel">
    <form id="idDataRumah" enctype="multipart/form-data">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Pembangunan Baru </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
<div class="row mb-4">

    <div class="col-md-6">

        <div class="main-card">

            <div class="card-header-modern">
                📷 Foto Sebelum
            </div>

            <div class="card-body">

                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                        <div id="slidenya">
                        <div class="carousel-inner" >
                            <div class="carousel-item active">

                            <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto1;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto1)) {
                                    $imgSrc = base_url($fotoPath);
                                } else {
                                    $imgSrc = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>

                                <img class="d-block w-100 " id="outputgambar"  src="<?=$imgSrc?>" width="500" height="350" alt="First slide">
                                <input type="file" id="foto1" name="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">
                                <?php
                                $fotoPath = 'apigis/images/' . $rumah[0]->foto2;
                                $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                
                                if (file_exists($fullPath) && !empty($rumah[0]->foto2)) {
                                    $imgSrc2 = base_url($fotoPath);
                                } else {
                                    $imgSrc2 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                }
                            ?>
                                <img class="d-block w-100 "  id="outputgambar2" src="<?=$imgSrc2?>" width="500" height="350" alt="Second slide">
                                 <input type="file" id="foto2" name="foto2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">
                                <?php
                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto3;
                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                    
                                    if (file_exists($fullPath) && !empty($rumah[0]->foto3)) {
                                        $imgSrc3 = base_url($fotoPath);
                                    } else {
                                        $imgSrc3 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                    }
                                ?>
                                <img class="d-block w-100 "  id="outputgambar3" src="<?=$imgSrc3?>" width="500" height="350" alt="Third slide">
                                <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">

                                    <?php
                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto4;
                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                    
                                    if (file_exists($fullPath) && !empty($rumah[0]->foto4)) {
                                        $imgSrc4 = base_url($fotoPath);
                                    } else {
                                        $imgSrc4 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                    }
                                ?>
                                <img class="d-block w-100 "  id="outputgambar4" src="<?=$imgSrc4?>" width="500" height="350" alt="Third slide">
                                <input type="file" id="foto4" name="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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

        </div>

    </div>

    <div class="col-md-6">

        <div class="main-card">

            <div class="card-header-modern">
                Lokasi
            </div>

            <div class="card-body">

                 <div id="map" style="width:100%;height:350px;"></div>


			</div>

            </div>

        </div>

    </div>

<div class="main-card">
        <div class="card-header-modern">
            <p>Data Rumah</p>
            </div>
                <div class="card-body">        
                                <div class="row register-form">
                                <div class="col-md-6">
                                
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id ?>" name="idData" >
                                            <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" disabled name="idRumah">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaPemilik" value="<?=$rumah[0]->nama ?>" disabled name="idNamaPemilik" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNik" value="<?=$rumah[0]->nik ?>" disabled name="idNik">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idAlamat" value="<?=$rumah[0]->alamat ?>" disabled name="idAlamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" disabled>
                                                <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" disabled >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idRt" class="col-sm-4 col-form-label">RT</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRt" value="<?=$rumah[0]->rt ?>" disabled name="idRt">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idRw" class="col-sm-4 col-form-label">RW</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRw" value="<?=$rumah[0]->rw ?>" disabled name="idRw">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idImb" value="<?=$rumah[0]->imb ?>" disabled name="idImb">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idSlf" value="<?=$rumah[0]->slf ?>" disabled name="idSlf">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" disabled>
                                                <option value="<?=$rumah[0]->jenis ?>" selected ><?=$rumah[0]->jenis ?></option> 
                                                <option value="Tapak">Tapak</option> 
                                                <option value="Panggung">Panggung</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi" disabled >
                                                <option value="<?=$rumah[0]->kontruksi ?>" selected><?=$rumah[0]->kontruksi ?></option> 
                                                <option value="Non">Non</option> 
                                                <option value="Semi">Semi</option> 
                                                <option value="Permanen">Permanen</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHunian" class="col-sm-4 col-form-label">Jenis Hunian</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idHunian" name="idHunian" disabled >
                                                <option value="<?=$rumah[0]->hunian ?>" selected><?=$rumah[0]->hunian ?></option> 
                                                <option value="Tunggal">Tunggal</option> 
                                                <option value="Kopel">Kopel</option> 
                                                <option value="Deret">Deret</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Perkiraan Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas" value="<?=$rumah[0]->luas ?> M" disabled  name="idLuas" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKondisi" class="col-sm-4 col-form-label">Kondisi Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKondisi" name="idKondisi"  disabled>
                                                <option value="<?=$rumah[0]->kondisi ?>" selected><?=$rumah[0]->kondisi ?></option> 
                                                <option value="Baik">Baik</option> 
                                                <option value="Rusak Ringan">Rusak Ringan</option> 
                                                <option value="Rusak">Rusak</option> 
                                            </select>
                                            </div>
                                        </div>
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <div class="form-group row">
                                            <label for="idLahan" class="col-sm-3 col-form-label">Letak Lahan</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  disabled>
                                                <option value="<?=$rumah[0]->letak_lahan ?>" selected><?=$rumah[0]->letak_lahan ?></option> 
                                                <option value="Permukiman">Permukiman</option> 
                                                <option value="Kawasan Kumuh">Kawasan Kumuh</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKepemilikan" class="col-sm-3 col-form-label">Kepemilikan </label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan" disabled >
                                                <option value="<?=$rumah[0]->letak_lahan ?>" selected><?=$rumah[0]->kepemilikan ?></option> 
                                                <option value="Sendiri">Sendiri</option> 
                                                <option value="Sewa">Sewa</option> 
                                                <option value="Lain-lain">Lain-lain</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahKK" class="col-sm-3 col-form-label">Jumlah KK</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idJumlahKK" value="<?=$rumah[0]->jumlah_kk ?>" disabled name="idJumlahKK">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahJiwa" class="col-sm-3 col-form-label">Jumlah Jiwa</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idJumlahJiwa" value="<?=$rumah[0]->jumlah_jiwa ?>" disabled name="idJumlahJiwa">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" disabled name="lat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" disabled name="lng">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAtap" class="col-sm-3 col-form-label">Atap </label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAtap" name="idAtap" disabled>
                                                <!-- <option value="" disabled selected>Pilih Atap</option> -->
                                                <option value="<?=$rumah[0]->hitung_atap ?>" selected><?=$rumah[0]->hitung_atap ?></option> 
                                                
                                                <option value="Beton" selected>Beton</option> 
                                                <option value="genteng" selected>genteng</option> 
                                                <option value="seng">seng</option> 
                                                <option value="sirap">sirap</option> 
                                                <option value="asbes">asbes</option> 
                                                <option value="bambu">bambu</option> 
                                                <option value="ijuk">ijuk</option> 
                                                <option value="rumbia">rumbia</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" disabled >
                                                <option value="<?=$rumah[0]->hitung_lantai ?>" selected><?=$rumah[0]->hitung_lantai ?></option> 
                                                <option value="Granit" selected>Granit</option> 
                                                <option value="Keramik">Keramik</option> 
                                                <option value="Ubin">Ubin</option> 
                                                <option value="Semen">Semen</option> 
                                                <option value="Kayu">Kayu</option> 
                                                <option value="Bambu">Bambu</option> 
                                                <option value="Tanah">Tanah</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDinding" class="col-sm-3 col-form-label">Dinding</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idDinding" name="idDinding" disabled>
                                                <option value="<?=$rumah[0]->hitung_dinding ?>" selected><?=$rumah[0]->hitung_dinding ?></option> 
                                                <option value="Tembok Bata">Tembok Bata</option> 
                                                <option value="Cor">Cor</option> 
                                                <option value="Sasak">Sasak</option> 
                                                <option value="Papan">Papan</option> 
                                                <option value="Anyaman Bambu">Anyaman Bambu</option> 
                                                <option value="riplek/Sejenisnya">riplek/Sejenisnya</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungLuas" class="col-sm-3 col-form-label">Luas Bangunan</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" disabled>
                                                <option value="<?=$rumah[0]->hitung_luas ?>" selected><?=$rumah[0]->hitung_luas==1?'> 7.2 M2/Orang':'< 7.2 M2/Orang' ?></option> 
                                                <option value="1"> 7.2 M2/Orang</option> 
                                                <option value="0">< 7.2 M2/Orang</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungSinitasi" class="col-sm-3 col-form-label">Sinitasi</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" disabled>
                                                <option value="<?=$rumah[0]->hitung_sanitasi ?>" selected><?=$rumah[0]->hitung_sanitasi==1?'Memiliki Septik Tank':'Tidak Memiliki Septik Tank' ?></option> 
                                                <option value="Memiliki Septik Tank">Memiliki Septik Tank</option> 
                                                <option value="Tidak Memiliki Septik Tank">Tidak Memiliki Septik Tank</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-3 col-form-label">Air Minum</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" disabled>
                                                <option value="<?=$rumah[0]->hitung_airminun ?>" selected><?=$rumah[0]->hitung_airminun==1?'Memiliki Sumber Air Layak Minum':'Tidak Memiliki Sumber Air Layak Minum' ?></option> 
                                                <option value="1">Memiliki Sumber Air Layak Minum</option> 
                                                <option value="0">Tidak Memiliki Sumber Air Layak Minum</option> 
                                            </select>
                                        </div>
                                        </div>
                                        <!--<div class="form-group row">-->
                                        <!--    <label for="idKeamanan" class="col-sm-3 col-form-label">Keamanan</label>-->
                                        <!--    <div class="col-sm-9">-->
                                        <!--    <select data-width="92%" class=" form-control form-control-sm" id="idKeamanan" name="idKeamanan" disabled>-->
                                        <!--        <option value="<?=$rumah[0]->hitung_keamanan ?>" selected><?=$rumah[0]->hitung_keamanan==1?'Aman dari Lokasi Bencana':'Berada di/Dekat dengan Lokasi Bencana' ?></option> -->
                                        <!--        <option value="1">Aman dari Lokasi Bencana</option> -->
                                        <!--        <option value="0">Berada di/Dekat dengan Lokasi Bencana</option> -->
                                        <!--    </select>      -->
                                        <!--</div>-->
                                        <!--</div>-->
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Kelayakan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="status" value="<?=$rumah[0]->status ==1?'RLH':'RTLH' ?>" readonly name="status">
                                            </div>
                                        </div>
                    
                            </form> 
                                    <?php if (cekAkses(17, 'is_update')) : ?>
                                    <button type="button" class=" btn-modern btn btn-sm text-white  pull-right mr-2 mb-2 mt-2 " id="btnUpgrade" value="0" ><i class="fa fa-edit"></i> Buat Bantuan</button>  
                                    <?php endif?>
                                    </div>
                                         
                                         </div>
                                         </div>
                                     </div>
                                 </div>
         
                                             </th>
                                         </tr>
                                     </tbody>	 
                                 </table>
                     <!-- end row -->
                     </div>
                 </div>
                 </div>
                 </div>
                 </div>

        <!-- Modal -->
<div class="modal fade" id="modalUpgradeRumah"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-secondary" id="layak">
					<h6 class="modal-title judulRumah text-white">Bantuan Rumah </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
              

            <div class="col-md-12">
                                  <form id="formUpgrade" >
                                  <div class="form-group row">
                                  <input type="hidden" class="form-control form-control-sm" id="idRumah" value="<?=$rumah[0]->id ?>" name="idRumah" >
                                  <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                                      <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" disabled name="idRumah">
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idNamaPemilik" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idNamaPemilik" value="<?=$rumah[0]->nama ?>" disabled name="idNamaPemilik" >
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idNik" value="<?=$rumah[0]->nik ?>" disabled name="idNik">
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idAlamat" value="<?=$rumah[0]->alamat ?>" disabled name="idAlamat">
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                      <div class="col-sm-8">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" disabled>
                                          <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                      </select>
                                  
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                      <div class="col-sm-8">
                                      <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" disabled >
                                          <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                      </select>
                                  
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                      <label for="idRt" class="col-sm-4 col-form-label">RT</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idRt" value="<?=$rumah[0]->rt ?>" disabled name="idRt">
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idRw" class="col-sm-4 col-form-label">RW</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idRw" value="<?=$rumah[0]->rw ?>" disabled name="idRw">
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                      <div class="col-sm-8">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana" >
                                          <option value=" " disabled selected > -Pilih Sumber Dana</option> 
                                          <option value="APBD Kab">APBD Kab</option> 
                                          <option value="APBD Prov">APBD Prov</option> 
                                          <option value="APBN">APBN</option> 
                                          <!-- <option value="DAK">DAK</option> 
                                          <option value="Loan">Loan</option> 
                                          <option value="CSR">CSR</option>  -->
                                      </select>
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                      <label for="idProgram" class="col-sm-4 col-form-label">Program</label>
                                      <div class="col-sm-8">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram"  >
                                      <option value=" " disabled selected > -Pilih Sumber Program</option> 
                                      </select>
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="idJenisSwadaya" class="col-sm-4 col-form-label">Jenis Swadaya</label>
                                      <div class="col-sm-8">
                                      <select data-width="92%" class="akses form-control form-control-sm" id="idJenisSwadaya" name="idJenisSwadaya" >
                                          <option value=" " disabled selected > -Pilih Jenis Swadaya-</option> 
                                      </select>
                                      </div>
                                  </div>
                                  <div class="form-group row">
                                      <label for="jumlahDana" class="col-sm-4 col-form-label">Jumlah Dana</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="jumlahDana"   name="jumlahDana">
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                      <label for="idTahun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                      <div class="col-sm-8">
                                      <input type="text" class="form-control" id="idTahun"   name="idTahun">
                                      </div>
                                  </div>



                                  
                          </div>  

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-danger mr-4" id="btnSimpan"  value=''>Simpan</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->



<script>

$('#idSumberDana').change(function() {
    var sumberdana = $(this).val();
    var program = $('#idProgram');
    var jenisswadaya = $('#idJenisSwadaya');
    jenisswadaya.empty();
    program.empty();

    if(sumberdana=='APBD Kab') {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['-'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    } else if (sumberdana=='APBD Prov') {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['Reguler','Bankeu'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    } else {
        program.append('<option value="" disabled selected> -Pilih Program- </option>');
        $.each(['Reguler','DAK','Loan BSPS','Loan BPPS'], function(index, value) {
            program.append('<option value="' + value + '">' + value + '</option>');
        });
    }
});

$('#idProgram').change(function(){
    var jenisswadaya = $('#idJenisSwadaya');
    jenisswadaya.empty();
    jenisswadaya.append('<option value="" disabled selected> -Pilih Swadaya- </option>');
    jenisswadaya.append('<option value="Peningkatan Kualitas"  > Peningkatan Kualitas </option>');
    jenisswadaya.append('<option value="Pembangunan Baru"  > Pembangunan Baru </option>');
})

    function loadMap(lat,lng) {
                console.log(lat);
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
                    center:new google.maps.LatLng(lat, lng),
                    mapTypeControl: false,
                    navigationControl: true,
                    scrollwheel: true,
                    zoom: 21,
                    streetViewControl: false,
                    styles: myStyles,
                    mapTypeId: "satellite"
                }


                var infowindow = new google.maps.InfoWindow();


                let map = new google.maps.Map(document.getElementById("map"),mapOptions);
                let marker = new google.maps.Marker({
                    position: new google.maps.LatLng(lat, lng),
                    icon: new google.maps.MarkerImage("https://maps.google.com/mapfiles/ms/icons/orange-dot.png"),
                    map: map,
                });

                marker.addListener('click', function() {
                    infowindow.setContent("<div style='float:left'><img src='<?=base_url('apigis/images/').$rumah[0]->foto1?>'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>Title</b><br/>123 Address<br/> City,Country</div>");
                    infowindow.open(map, marker);
                });
    }

    var tanpa_rupiah = document.getElementById('jumlahDana');
    tanpa_rupiah.addEventListener('keyup', function(e)
    {
        tanpa_rupiah.value = formatRupiah(this.value);
    });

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
    
    function showError(txt) {
        Swal.fire({
        icon: "error",
        text: txt,
        });
    }





$(document).ready(()=>{
    
    setInterval(function(){
        $("*").each(function() {
            if ($(this).css("zIndex") == 100) {
                $(this).css("zIndex", "-100");
            }
        })}
    , 10);
        
        
    var lat = document.getElementById("lat").value;
    var lng = document.getElementById("lng").value;
    loadMap(lat,lng);

    $(document).on("click","#btnUpgrade",function(event){
        event.preventDefault();
        id = $(this).attr('value');

        $('#modalUpgradeRumah').modal('show');
    });


    $(document).on("click","#btnSimpan",function(event){
        event.preventDefault();

        
        //validasi 
        var idSumberDana = $('#idSumberDana').val();
        var idProgram = $('#idProgram').val();
        var idJenisSwadaya = $('#idJenisSwadaya').val();
        
        var jumlahDana = $('#jumlahDana').val().length;
        var idTahun = $('#idTahun').val().length;
        

        if (idSumberDana == null ) {				
				showError("Pilih Sumber Dana")
				return false;
		}
        if (idProgram == null ) {				
				showError("Pilih Jenis Program")
				return false;
		}
        if (idJenisSwadaya == null ) {				
				showError("Pilih Jenis Swadaya")
				return false;
		}
        if (jumlahDana == 0 ) {				
				showError("Jumlah Dana Masih Kosong")
				return false;
		}
        if (idTahun == 0 ) {				
				showError("Tahun Masih Kosong")
				return false;
		}

        var data = $('#formUpgrade').serialize();
     
        $.ajax({
                url: '<?= base_url('swadaya/postSwadaya') ?>',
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

                    location.href = resp.redirect;
            } else {
                alert("gagal")
            }

        });
       

    });

    $("#idTahun").datepicker({ dateFormat: 'yy' });
  
});


</script>

