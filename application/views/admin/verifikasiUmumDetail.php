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
                        
				<h5 class="page-title">Verifikasi Rumah Umum </h5>
         
				<div class="row mt-4">
                <div class="col-12">
          
<form id="idDataRumah" enctype="multipart/form-data">
<div class="row">

    <div class="col-md-6">
        <div class="modern-card">
            
            <div class="modern-card-header">
                📷 Foto Rumah
            </div>

          
<div class="modern-card-body">
         <!-- carousel lama -->
            <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                <div id="slidenya">

                    <div class="carousel-inner">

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
                            <img id="outputgambar" class="d-block w-100" src="<?= $imgSrc ?>">
                            <input type="file" id="foto1" name="foto1" hidden onchange="encodeImageFileAsURL(this)">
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
                            <img id="outputgambar2" class="d-block w-100" src="<?= $imgSrc2 ?>">
                            <input type="file" id="foto2" name="foto2" hidden onchange="encodeImageFileAsURL(this)">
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
                            <img id="outputgambar3" class="d-block w-100" src="<?= $imgSrc3 ?>">
                            <input type="file" id="foto3" name="foto3" hidden onchange="encodeImageFileAsURL(this)">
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
                            <img id="outputgambar4" class="d-block w-100" src="<?= $imgSrc4 ?>">
                            <input type="file" id="foto4" name="foto4" hidden onchange="encodeImageFileAsURL(this)">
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
        <div class="modern-card">
            <div class="modern-card-header">
                📍 Lokasi Rumah
            </div>

            <div class="modern-card-body">

                <div id="map">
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

        <div class="row register-form mx-2">

                                <div class="col-md-6">
                                  
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                                        <input type="hidden" class="form-control form-control-sm" id="photo" value="<?=$rumah[0]->foto1 ?>" name="photo" >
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
                                                
                                                <option value="Beton" >Beton</option> 
                                                <option value="Genteng">Genteng</option> 
                                                <option value="Seng">Seng</option> 
                                                <option value="Sirap">Sirap</option> 
                                                <option value="Asbes">Asbes</option> 
                                                <option value="Bambu">Bambu</option> 
                                                <option value="Ijuk">Ijuk</option> 
                                                <option value="Rumbia">Rumbia</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLantai" class="col-sm-3 col-form-label">Lantai</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idLantai" name="idLantai" disabled >
                                                <option value="<?=$rumah[0]->hitung_lantai ?>" selected><?=$rumah[0]->hitung_lantai ?></option> 
                                                <option value="Granit" >Granit</option> 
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
                                                <option value="Triplek/Sejenisnya">Triplek/Sejenisnya</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idHitungLuas" class="col-sm-3 col-form-label">Luas Bangunan</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idHitungLuas" name="idHitungLuas" disabled>
                                                <option value="<?=$rumah[0]->hitung_luas ?>" selected><?=$rumah[0]->hitung_luas==1?'< 7.2 M2/Orang':'> 7.2 M2/Orang' ?></option> 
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
                                                <option value="Memiliki Septik Tank">Memiliki Septik Tank</option> 
                                                <option value="Tidak Memiliki Septik Tank">Tidak Memiliki Septik Tank</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAirMinum" class="col-sm-3 col-form-label">Air Minum</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class=" form-control form-control-sm" id="idAirMinum" name="idAirMinum" disabled>
                                                <option value="<?=$rumah[0]->hitung_airminun ?>" selected><?=$rumah[0]->hitung_airminun==0?'Memiliki Sumber Air Layak Minum':'Tidak Memiliki Sumber Air Layak Minum' ?></option> 
                                                <option value="1">Memiliki Sumber Air Layak Minum</option> 
                                                <option value="0">Tidak Memiliki Sumber Air Layak Minum</option> 
                                            </select>
                                        </div>
                                    
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Catatan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="status" value="<?=$rumah[0]->catatan?>" readonly name="status">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Kelayakan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="status" value="<?=$rumah[0]->status =='1'?'RLH':'RTLH' ?>" readonly name="status">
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

                             <?php if (cekAkses(6, 'is_update')) : ?>
                                        <div class="action-area mt-4 my-2">
                                            <button type="button" class="button-edit btn btn-sm btn-primary " id="btnVerif" value="0" > <i class="fa fa-check"></i> Verifikasi</button>  
                                        </div>
                                   <?php endif; ?>
							</div>

        </div>
        </div>
        </div>
        </div>



<script>

    function loadMap(lat,lng,kategori,alamat,foto,desa,kec) {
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
                    // styles: myStyles,
                    mapTypeId: "hybrid"
                }


                var infowindow = new google.maps.InfoWindow();


                let map = new google.maps.Map(document.getElementById("map"),mapOptions);
                let marker = new google.maps.Marker({
                    position: new google.maps.LatLng(lat, lng),
                    icon: new google.maps.MarkerImage("<?=base_url('assets/img/location-no.png')?>"),
                    map: map,
                });

                marker.addListener('click', function() {
                    infowindow.setContent("<div style='float:left'><img src='<?=base_url('apigis/images/')?>"+foto+"'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
                    infowindow.open(map, marker);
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
    //
    var kategori = document.getElementById("idKategori").value;
    var alamat = document.getElementById("idAlamat").value;
    var foto = document.getElementById("photo").value;
    var desa = $("#idDesa option:selected").text();
    var kec = $("#idKec option:selected").text();

    loadMap(lat,lng,kategori,alamat,foto,desa,kec);

    $(document).on("click","#btnVerif",function(event){
        event.preventDefault();
        var id = $('#idData').val();
        var kat = $('#idKategori').val();

        Swal.fire({
            text: "Validasi Data?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('verifikasi/verifikasidata') ?>',
                    method: 'POST',
                    data: { 'id': id, 'kat': kat },
                    dataType: 'JSON',
                    beforeSend: () => {
                        // Optional: show loading
                    }
                }).done(resp => {
                    if (resp.success) {
                        Swal.fire({
                            text: "Data sudah divalidasi",
                            icon: "success",
                            timer: 1000,
                            showConfirmButton: false
                        }).then(() => {
                            // Refresh datatable di tab sebelumnya
                            if (window.opener && !window.opener.closed) {
                                window.opener.$('#tabelrumah').DataTable().ajax.reload(null, false); 
                            }
                            window.close(); // Tutup tab ini
                        });
                    } else {
                        Swal.fire({
                            text: "Validasi gagal",
                            icon: "error"
                        });
                    }
                });
            }
        });


    });

        
});

 function openZoom(src) {
  
    document.getElementById('zoomedImg').src = src;
    document.getElementById('zoomOverlay').classList.add('active');
  }

  function closeZoom() {
    document.getElementById('zoomOverlay').classList.remove('active');
  }

  // Tambahkan event listener untuk semua gambar di carousel
  document.addEventListener('DOMContentLoaded', function () {
    const carouselImages = document.querySelectorAll('.carousel-inner img');
    carouselImages.forEach(img => {
      img.style.cursor = 'zoom-in';
      img.addEventListener('click', function () {
        openZoom(this.src);
      });
    });
  });


</script>

