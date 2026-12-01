<script src="https://maps.googleapis.com/maps/api/js"></script>  

<style>

    #map{
        width:100%;
        height:350px;
        object-fit:cover;
        border-radius:10px;
    }

    @media(max-width:768px){
        .carousel-inner img,
        #map{
            height:20px !important;
        }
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
				 <div class="page-header mb-4">
                        
                            <h5 class="page-title mb-2">Rumah Tradisional </h5>
           
				<div class="row">
                <div class="col-12 mt-4">
                <form id="idDataRumah">
<div class="row">

    <div class="col-md-6">
        <div class="modern-card">
            
            <div class="modern-card-header">
                📷 Foto Rumah
            </div>

            <div class="modern-card-body">

                <!-- carousel lama -->
                <div id="carouselExampleControls"
                     class="carousel slide"
                     data-ride="carousel">

                 <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                <div class="carousel-item active">
                                                <img class="d-block w-100 " id="outputgambar"  src="<?=$rumah[0]->foto1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto1?>"  width="500" height="350" alt="First slide">
                                                <input type="file" id="foto1" name="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)"  />
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 " id="outputgambar2"  src="<?=$rumah[0]->foto2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto2?>" width="500" height="350" alt="First slide">
                                                <input type="file" id="foto2" name="foto2" style="display: none;"  onchange="encodeImageFileAsURL(this)" />
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 " id="outputgambar3"  src="<?=$rumah[0]->foto3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto3?>" width="500" height="350" alt="First slide">
                                                <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 " id="outputgambar4"  src="<?=$rumah[0]->foto4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto4?>" width="500" height="350" alt="First slide">
                                                <input type="file" id="foto4" name="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)"  />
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
    </div>

    <div class="col-md-6">
        <div class="modern-card">
            <div class="modern-card-header">
                📍 Lokasi Rumah
            </div>

            <div class="modern-card-body">

                <div id="map"
                     style="height:350px;width:100%">
                </div>

            </div>
        </div>
    </div>

</div>

<div class="modern-card">

    <div class="modern-card-header">
        🏠 Data Rumah 
    </div>

    <div class="modern-card-body">

        <div class="row register-form">

                <div class="col-md-6">
                                        
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control form-control-sm" id="photo" value="<?=$rumah[0]->foto1 ?>" name="photo" >
                                        <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                                        <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id ?>" name="idData" >
                                        <!--foto-->
                                         <input type="hidden" class="form-control form-control-sm" id="fotolama1" value="<?=$rumah[0]->foto1 ?>" name="fotolama1" >
                                          <input type="hidden" class="form-control form-control-sm" id="fotolama2" value="<?=$rumah[0]->foto2 ?>" name="fotolama2" >
                                           <input type="hidden" class="form-control form-control-sm" id="fotolama3" value="<?=$rumah[0]->foto3 ?>" name="fotolama3" >
                                            <input type="hidden" class="form-control form-control-sm" id="fotolama4" value="<?=$rumah[0]->foto4 ?>" name="fotolama4" >
                                            <!---->
                                        
                                            <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" readonly name="idRumah">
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
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"  value="<?=$rumah[0]->rt?>"  class="form-control" id="idRt"  name="idRt" disabled>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" value="<?=$rumah[0]->rw?>"  class="form-control" id="idRw"  name="idRw" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idCagar" class="col-sm-4 col-form-label">No Cagar Budaya</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idCagar" value="<?=$rumah[0]->no_cagar ?>" disabled name="idCagar">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idTahun" class="col-sm-4 col-form-label">Tahun </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahun" value="<?=$rumah[0]->tahun ?>" disabled name="idTahun">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRumah" class="col-sm-4 col-form-label">Jenis Rumah</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idJenisRumah" name="idJenisRumah" disabled>
                                                <option value="<?=$rumah[0]->jenis ?>" selected ><?=$rumah[0]->jenis ?></option> 
                                                <option value="Lontiok">Lontiok</option> 
                                                <option value="Pabung 5">Pabung 5</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKontruksi" class="col-sm-4 col-form-label">Jenis Kontruksi</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKontruksi" name="idKontruksi" disabled >
                                                <option value="<?=$rumah[0]->kontruksi ?>" selected><?=$rumah[0]->kontruksi ?></option> 
                                                <option value="Papan">Papan</option> 
                                                <option value="Campuran">Campuran</option> 
                                       
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKeaslian" class="col-sm-4 col-form-label">Keaslian</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKeaslian" name="idKeaslian" disabled >
                                                <option value="<?=$rumah[0]->keaslian ?>" selected><?=$rumah[0]->keaslian ?></option> 
                                                <option value="Asli">Asli</option> 
                                                <option value="Renovasi">Renovasi</option> 
                                                <option value="Revitalisasi">Revitalisasi</option> 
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
                                        <div class="form-group row">
                                            <label for="idLahan" class="col-sm-4 col-form-label">Letak Lahan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLahan" name="idLahan"  disabled>
                                                <option value="<?=$rumah[0]->letak_lahan ?>" selected><?=$rumah[0]->letak_lahan ?></option> 
                                                <option value="Perumahan">Perumahan</option> 
                                                <option value="Permukiman">Permukiman</option> 
                                                <option value="Kawasan Kumuh">Kawasan Kumuh</option> 
                                                <option value="Rawan Bencana">Rawan Bencana</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKepemilikan" class="col-sm-4 col-form-label">Kepemilikan </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKepemilikan" name="idKepemilikan" disabled >
                                                <option value="<?=$rumah[0]->kepemilikan ?>" selected><?=$rumah[0]->kepemilikan ?></option> 
                                                <option value="Sendiri">Sendiri</option> 
                                                <option value="Sewa">Sewa</option> 
                                                <option value="Lain-lain">Lain-lain</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Jml KK / Jiwa</label>
                                            <div class="col-sm-4">
                                                <input type="number"  value="<?=$rumah[0]->jumlah_kk?>"  class="form-control" id="idJumlahKK"  name="idJumlahKK" disabled>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" value="<?=$rumah[0]->jumlah_jiwa?>"  class="form-control" id="idJumlahJiwa"  name="idJumlahJiwa" disabled>
                                            </div>
                                        </div>
                                        
                                </div>  

               <div class="col-md-6">
                                        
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
                                                
                                                <option value="Beton" >Beton</option> 
                                                <option value="genteng" >genteng</option> 
                                                <option value="seng">seng</option> 
                                                <option value="sirap">sirap</option> 
                                                <option value="asbes">asbes</option> 
                                                <option value="bambu">bambu</option> 
                                                <option value="ijuk">ijuk</option> 
                                                <option value="rumbia">rumbia</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row kondisiAtap">

                                        </div>
                                        <div class="form-group row">
                                            <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" disabled >
                                                <option value="<?=$rumah[0]->hitung_lantai ?>" selected><?=$rumah[0]->hitung_lantai ?></option> 
                                                <option value="Granit">Granit</option> 
                                                <option value="Keramik">Keramik</option> 
                                                <option value="Ubin">Ubin</option> 
                                                <option value="Beton">Beton</option> 
                                                <option value="Kayu">Kayu</option> 
                                                <option value="Bambu">Bambu</option> 
                                                <option value="Tanah">Tanah</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row kondisiLantai">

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
                                        <div class="form-group row kondisiDinding">

                                        </div>

                                        <!-- // -->
                                        <div class="form-group row">
                                            <label for="idPondasi" class="col-sm-3 col-form-label">Pondasi</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idPondasi" name="idPondasi" disabled>
                                                <option value="<?=$rumah[0]->pondasi ?>" selected><?=$rumah[0]->pondasi ?></option> 
                                                <option value="Baik"> Baik</option> 
                                                <option value="Patah">Patah</option> 
                                                <option value="Amblas">Amblas</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTiang" class="col-sm-3 col-form-label">Tiang</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idTiang" name="idTiang" disabled>
                                            <option value="<?=$rumah[0]->tiang ?>" selected><?=$rumah[0]->tiang ?></option> 
                                                <option value="Baik"> Baik</option> 
                                                <option value="Patah">Patah</option> 
                                                <option value="Keropos">Keropos</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idBalok" class="col-sm-3 col-form-label">Balok</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idBalok" name="idBalok" disabled>
                                                <option value="<?=$rumah[0]->balok ?>" selected><?=$rumah[0]->balok ?></option> 
                                                <option value="Baik"> Baik</option> 
                                                <option value="Patah">Patah</option> 
                                                <option value="Keropos">Keropos</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <!-- // -->
                                        <div class="form-group row">
                                            <label for="idHitungLuas" class="col-sm-3 col-form-label">Luas Bangunan</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" disabled>
                                                <option value="<?=$rumah[0]->hitung_luas ?>" selected><?=$rumah[0]->hitung_luas==0?'> 7.2 M2/Orang':'< 7.2 M2/Orang' ?></option> 
                                                <option value="0"> > 7.2 M2/Orang</option> 
                                                <option value="1">< 7.2 M2/Orang</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungSinitasi" class="col-sm-3 col-form-label">Sanitasi</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungSinitasi" name="idHitungSinitasi" disabled>
                                                 <option value="<?=$rumah[0]->hitung_sanitasi ?>" selected><?=$rumah[0]->hitung_sanitasi==0?'Memiliki Septik Tank':'Tidak Memiliki Septik Tank' ?></option> 
                                                <option value="0">Memiliki Septik Tank</option> 
                                                <option value="1">Tidak Memiliki Septik Tank</option> 
                                               
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-3 col-form-label">Air Minum</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" disabled>
                                                <option value="<?=$rumah[0]->hitung_airminun ?>" selected><?=$rumah[0]->hitung_airminun==0?'Memiliki Sumber Air Layak Minum':'Tidak Memiliki Sumber Air Layak Minum' ?></option> 
                                                <option value="0">Memiliki Sumber Air Layak Minum</option> 
                                                <option value="1">Tidak Memiliki Sumber Air Layak Minum</option> 
                                            </select>
                                        </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nilai" class="col-sm-3 col-form-label">Total Nilai</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="nilai" value="<?=$rumah[0]->total_nilai?>" readonly name="nilai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Kelayakan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="status" value="<?=$rumah[0]->status =='1'?'RLH':'RTLH' ?>" readonly name="status">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-3 col-form-label">DTKS</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="dtks" name="dtks" disabled>
                                                <option value="<?=$rumah[0]->dtks ?>" selected><?=$rumah[0]->dtks?></option> 
                                                <option value="BPNT">BPNT</option> 
                                                <option value="BST">BST</option> 
                                                <option value="PKH">PKH</option> 
                                                <option value="PBI-JK/KIS">PBI-JK/KIS</option> 
                                                <option value="BLT">BLT</option> 
                                                <option value="YATIM-PIATU">YATIM-PIATU</option> 
                                                <option value="RST">RST</option> 
                                                <option value="SEMBAKO">SEMBAKO</option> 
                                                <option value="PERMAKANAN">PERMAKANAN</option> 
                                                <option value="TIDAK ADA">TIDAK ADA</option> 
                                             
                                            </select>
                                        </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Catatan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="catatan" value="<?=$rumah[0]->catatan ?>" disabled name="catatan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Surveyor</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="surveyor" value="<?=$rumah[0]->surveyor ?>" readonly name="status">
                                            </div>
                                        </div>
                    
                            </form> 


                           
                                </div>
                            </div>
                            
                        </div>
                        
                    </div>   
                     <?php if (cekAkses(9, 'is_update')) : ?>
    
                                <div class="action-area">

                                    <button
                                        type="button"
                                        class="button-cetak btn btn-light"
                                        id="btnCetak">

                                        <i class="fa fa-print"></i>
                                        Cetak
                                    </button>

                                    <button
                                        type="submit"
                                        class="button-edit btn btn-danger"
                                        id="btnEdit"
                                        value="0">

                                        <i class="fa fa-edit"></i>
                                        Edit
                                    </button>

                                </div>
                            <?php endif ?>          
                </div>     
            </div>
        </div> 
    </div>
</div>



<script>
var marker;
$(document).ready(()=>{
    
    setInterval(function(){
        $("*").each(function() {
            if ($(this).css("zIndex") == 100) {
                $(this).css("zIndex", "-100");
            }
        })}
    , 10);
    
    var idAtap = document.getElementById("idAtap").value;
    var idDinding = document.getElementById("idDinding").value;
    var idLantai = document.getElementById("idLantai").value;

    kondisi(idAtap,idLantai,idDinding);
 
    var kategori = document.getElementById("idKategori").value;
    var alamat = document.getElementById("idAlamat").value;
    var foto = document.getElementById("photo").value;
    var desa = $("#idDesa option:selected").text();
    var kec = $("#idKec option:selected").text();
    var lat = document.getElementById("lat").value;
    var lng = document.getElementById("lng").value;
   
    loadMap(lat,lng,kategori,alamat,foto,desa,kec,0);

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



function loadMap(lat,lng,kategori,alamat,foto,desa,kec,editmap) {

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
        // styles: myStyles,
        mapTypeId: "hybrid"
    }


    var infowindow = new google.maps.InfoWindow();


    let map = new google.maps.Map(document.getElementById("map"),mapOptions);
        marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, lng),
        icon: new google.maps.MarkerImage("https://maps.google.com/mapfiles/ms/icons/orange-dot.png"),
        map: map,
    });

    marker.addListener('click', function() {
        infowindow.setContent("<div style='float:left'><img src='<?=base_url('apigis/images/').$rumah[0]->foto1?>'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
        infowindow.open(map, marker);
    });

    if(editmap==1) {
    google.maps.event.addListener(map, 'click', function(event) {
    
            placeMarker(map, event.latLng);

        
        });

    }
}

function encodeImageFileAsURL(element) {
        var id = element.id;
        if(id=='foto1') {
            outputgambar.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(event.target.files[0]);  
        } 

       

}

function placeMarker(map, location) {

    if( marker ){
    // pindahkan marker
    marker.setPosition(location);
    } else {
    // buat marker baru
    marker = new google.maps.Marker({
        position: location,
        map: map
    });
    }

    $('#lat').val(location.lat());
    $('#lng').val(location.lng());

    //ghaisan

}  


$("#btnCetak").click(function () {
    window.open('<?=base_url('rumahTradisional/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')
});

function kondisi(idAtap,idLantai,idDinding){
   

   if(idAtap=='Beton' || idAtap=='Genteng' || idAtap=='Seng' ) {
       kondisi = $('.kondisiAtap');
       kondisi.empty();
       kondisi.append(`
                           <label for="idKondisiAtap" class="col-sm-3 col-form-label">Kondisi Atap </label>
                           <div class="col-sm-9">
                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiAtap" name="idKondisiAtap" disabled>
                               <!-- <option value="" disabled selected>Pilih Atap</option> -->
                               <option value="<?=$rumah[0]->kondisi_atap ?>" selected><?=$rumah[0]->kondisi_atap ?></option> 
                               <option value="Baik" >Baik</option> 
                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                               <option value="Rusak Sedang">Rusak Sedang</option> 
                               <option value="Rusak Berat">Rusak Berat</option> 
                           </select>
                           </div>
                       `)
   }

   if(idLantai=='Keramik' || idLantai=='Granit' || idLantai=='Ubin' || idLantai=='Beton' || idLantai=='Kayu/Papan' ) {
       kondisi = $('.kondisiLantai');
       kondisi.empty();
       kondisi.append(`
                                           <label for="idKondisiLantai" class="col-sm-3 col-form-label">Kondisi Lantai </label>
                                           <div class="col-sm-9">
                                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiLantai" name="idKondisiLantai" disabled>
                                               <!-- <option value="" disabled selected>Pilih Lantai</option> -->
                                               <option value="<?=$rumah[0]->kondisi_lantai ?>" selected><?=$rumah[0]->kondisi_lantai ?></option> 
                                               <option value="Baik" >Baik</option> 
                                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                                               <option value="Rusak Sedang">Rusak Sedang</option> 
                                               <option value="Rusak Berat">Rusak Berat</option> 
                                           </select>
                                           </div>
                                       `)
   }
   if(idDinding=='Tembok Bata' || idDinding=='Cor' || idDinding=='Papan' ) {
       kondisi = $('.kondisiDinding');
       kondisi.empty();
       kondisi.append(`
                                           <label for="idKondisiDinding" class="col-sm-3 col-form-label">Kondisi Dinding </label>
                                           <div class="col-sm-9">
                                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiDinding" name="idKondisiDinding" disabled>
                                               <!-- <option value="" disabled selected>Pilih Atap</option> -->
                                               <option value="<?=$rumah[0]->kondisi_dinding ?>" selected><?=$rumah[0]->kondisi_dinding ?></option> 
                                               <option value="Baik" >Baik</option> 
                                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                                               <option value="Rusak Sedang">Rusak Sedang</option> 
                                               <option value="Rusak Berat">Rusak Berat</option> 
                                           </select>
                                           </div>
                                       `)
   }

}

$('#idAtap').change(function(){
   kondisi = $('.kondisiAtap');
   var status = $(this).val();
   if(status=='Beton' || status=='Genteng' || status=='Seng' ) {
    
       kondisi.empty();
       kondisi.append(`
                                           <label for="idKondisiAtap" class="col-sm-3 col-form-label">Kondisi Atap </label>
                                           <div class="col-sm-9">
                                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiAtap" name="idKondisiAtap" >
                                               <option value="" selected>-Pilih Kondisi Atap- </option> 
                                               <option value="Baik" >Baik</option> 
                                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                                               <option value="Rusak Sedang">Rusak Sedang</option> 
                                               <option value="Rusak Berat">Rusak Berat</option> 
                                           </select>
                                           </div>
                                       `)
   } else {
       kondisi.empty();
   }
});

$('#idLantai').change(function(){
   kondisi = $('.kondisiLantai');
   var status = $(this).val();
   if(status=='Keramik' || status=='Granit' || status=='Ubin' || status=='Beton' || status=='Kayu/Papan'  ) {
    
       kondisi.empty();
       kondisi.append(`
                                           <label for="idKondisiLantai" class="col-sm-3 col-form-label">Kondisi Lantai </label>
                                           <div class="col-sm-9">
                                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiLantai" name="idKondisiLantai" >
                           
                                               <option value="" selected>-Pilih Kondisi Lantai- </option> 
                                               <option value="Baik" >Baik</option> 
                                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                                               <option value="Rusak Sedang">Rusak Sedang</option> 
                                               <option value="Rusak Berat">Rusak Berat</option> 
                                           </select>
                                           </div>
                                       `)
   } else {
       kondisi.empty();
   }
});

$('#idDinding').change(function(){
   kondisi = $('.kondisiDinding');
   var status = $(this).val();
   if(status=='Tembok Bata' || status=='Cor' || status=='Papan' ) {

       kondisi.empty();
       kondisi.append(`
                                           <label for="idKondisiDinding" class="col-sm-3 col-form-label">Kondisi Dinding </label>
                                           <div class="col-sm-9">
                                           <select data-width="92%" class=" form-control form-control-sm" id="idKondisiDinding" name="idKondisiDinding" >
                                               <option value="" selected>-Pilih Kondisi Dinding- </option> 
                                               <option value="Baik" >Baik</option> 
                                               <option value="Rusak Ringan" >Rusak Ringan</option> 
                                               <option value="Rusak Sedang">Rusak Sedang</option> 
                                               <option value="Rusak Berat">Rusak Berat</option> 
                                           </select>
                                           </div>
                                       `)
   } else {
       kondisi.empty();
   }
});

$(document).on("click","#btnEdit",function(event){
        event.preventDefault();
        
        var form_data = new FormData($('#idDataRumah')[0]);
        
        id = $(this).attr('value');
        var lat = document.getElementById("lat").value;
        var lng = document.getElementById("lng").value;
      
        //
        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
        var foto = document.getElementById("photo").value;
        var desa = $("#idDesa option:selected").text();
        var kec = $("#idKec option:selected").text();

        if(id==0) {

         
            $(this).prop('value', '1');
            $("#idDataRumah :input").prop("disabled", false);
            $('.button-edit').removeClass('btn-danger').addClass('btn-primary ').html('<i class="fas fa-save"></i> Simpan')



            $("#btnCetak")
            .removeClass('btn-danger')
            .addClass('btn-light')
            .html('<i class="fas fa-cancel"></i> Batal')
            .off('click')
            .on('click',function(){
                    location.reload();
                });


            // $(this).addClass('btn-success').removeClass('btn-primary ');
       
            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"1");

            $("#outputgambar").addClass("clikphoto1");
            $("#outputgambar2").addClass("clikphoto2");
            $("#outputgambar3").addClass("clikphoto3");
            $("#outputgambar4").addClass("clikphoto4");

            return
           
        } 
            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");

            //validasi 
            var idNamaPemilik = $('#idNamaPemilik').val().length;
            var idNik = $('#idNik').val().length;
            var idAlamat = $('#idAlamat').val().length;
            const idKec = $('#idKec').val();	
            const idDesa = $('#idDesa').val();	
            var idRt = $('#idRt').val().length;
            var idRw = $('#idRw').val().length;
            const idJenisRumah = $('#idJenisRumah').val();
            const idKontruksi = $('#idKontruksi').val();
            const idKeaslian = $('#idKeaslian').val();
            var idLuas = $('#idLuas').val().length;
            const idKondisi = $('#idKondisi').val();
            const idLahan = $('#idLahan').val();
            const idKepemilikan = $('#idKepemilikan').val();
            var idJumlahKK = $('#idJumlahKK').val().length;
            var idJumlahJiwa = $('#idJumlahJiwa').val().length;
            var lat = $('#lat').val().length;
            var lng = $('#lng').val().length;


            const idAtap = $('#idAtap').val();	
            const idLantai = $('#idLantai').val();
            const idDinding = $('#idDinding').val();

            var idHitungLuas = $('#idHitungLuas').val();
            var idHitungSinitasi = $('#idHitungSinitasi').val()

            var idAirMinum = $('#idAirMinum').val();
      

            var foto641 = $('#foto1').val().length;
            var foto642 = $('#foto2').val().length;
            var foto643 = $('#foto3').val().length;
            var foto644 = $('#foto4').val().length;

            if (idNamaPemilik == 0 ) {				
				showError()
				return false;
			}
            if (idNik == 0 ) {				
				showError()
				return false;
			}
            if (idAlamat == 0 ) {				
				showError()
				return false;
			}

            if(idKec==null) {
               showError()
                return false;
            }

            if(idDesa==null) {
                showError()
                return false;
            }

            if (idRt == 0 ) {				
				showError()
				return false;
			}
            if (idRw == 0 ) {				
				showError()
				return false;
			}

            if (idJenisRumah == null ) {				
				showError()
				return false;
			}
            if (idKontruksi == null ) {				
				showError()
				return false;
			}
            if (idKeaslian == null ) {				
				showError()
				return false;
			}


            if (idLuas == 0 ) {				
				showError()
				return false;
			}
            if (idKondisi == null ) {				
                    showError()
                    return false;
            }
            if (idLahan == null ) {				
                    showError()
                    return false;
            }
            if (idKepemilikan == null ) {				
                    showError()
                    return false;
            }

            if (idJumlahKK == 0 ) {				
				showError()
				return false;
			}
            if (idJumlahJiwa == 0 ) {				
				showError()
				return false;
			}
            if (lat == 0 ) {				
				showError()
				return false;
			}
            if (lng == 0 ) {				
				showError()
				return false;
			}

            if (idAtap == null ) {				
                    showError()
                    return false;
            }
            if (idLantai == null ) {				
                    showError()
                    return false;
            }
            if (idDinding == null ) {				
                    showError()
                    return false;
            }

            if (idHitungLuas == null ) {				
                    showError()
                    return false;
            }
            if (idAirMinum == null ) {				
                    showError()
                    return false;
            }


            if(idAtap=='Beton' || idAtap=='Genteng' || idAtap=='Seng' ) {
                
                var idKondisiAtap = $('#idKondisiAtap').val().length;
                if (idKondisiAtap == 0 ) {				
                    showError("isi kondisi Atap")
                    return false;
                }
            }
            if(idLantai=='Keramik' || idLantai=='Granit' || idLantai=='Ubin' || idLantai=='Beton' || idLantai=='Kayu/Papan' ) {
                
                var idKondisiLantai = $('#idKondisiLantai').val().length;
                if (idKondisiLantai == 0 ) {				
                    showError("isi kondisi Lantai")
                    return false;
                }
            }

            if(idDinding=='Tembok Bata' || idDinding=='Cor' || idDinding=='Papan' ) {
                
                var idKondisiDinding = $('#idKondisiDinding').val().length;
                if (idKondisiDinding == 0 ) {				
                    showError("isi kondisi Dinding")
                    return false;
                }
            }

         

            $(this).prop('value', '0');
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger');

            
            $.ajax({
                url: '<?= base_url('rumahTradisional/updateRumahTradisional') ?>',
                method: 'POST',
                data: form_data,
                processData:false,
                contentType:false,
                dataType:'json',

                beforeSend: function () {

                    $("#btnEdit").prop('disabled', true);

                    $('.button-edit').html(`
                        <span class="spinner-border spinner-border-sm"></span>
                        Menyimpan...
                    `);
                }

            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        title:'Success!',
                        text:resp.message,
                        icon:'success',
                        showConfirmButton:false,
                        timer:1500
                    });

                    location.reload();

                }else{

                    Swal.fire({
                        icon:'error',
                        title:'Gagal',
                        text:resp.message
                    });
                }

            })
            .fail(function(xhr, status, error){

                console.log(xhr.responseText);

                Swal.fire({
                    icon:'error',
                    title:'Error',
                    text:'Terjadi kesalahan server'
                });

            })
            .always(function(){

                $("#btnEdit").prop('disabled', false);

                $('.button-edit')
                    .removeClass('btn-danger')
                    .addClass('btn-primary')
                    .html('<i class="fa fa-edit"></i> Edit');

            });


            

    });
</script>

