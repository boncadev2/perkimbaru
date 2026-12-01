<script src="https://maps.googleapis.com/maps/api/js"></script>  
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
				<h4 class="page-title">Rumah Tradisional </h4>
                <div class="loading"></div>
				<div class="row">
                <div class="col-12">
             
                        <div class="row">
						<div class="col-md-6">
							<div class="card card-round">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Foto</div>

									</div>
								</div>
								<div class="card-body">
                                <div class="chart-container" style="min-height: 375px">
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100"  src="<?=base_url('apigis/images/').$rumah[0]->foto1?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?=base_url('apigis/images/').$rumah[0]->foto2?>?>" width="500" height="350" alt="Second slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?=base_url('apigis/images/').$rumah[0]->foto3?>?>" width="500" height="350" alt="Third slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?=base_url('apigis/images/').$rumah[0]->foto4?>?>" width="500" height="350" alt="Third slide">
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
									<div id="myChartLegend"></div>
								</div>
							</div>
						</div>
                        <div class="col-md-6">
							<div class="card card-round">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Lokasi</div>

									</div>
								</div>
								<div class="card-body">
									<div class="chart-container" style="min-height: 375px">
                                        <div id="map" style="width:100%;height:380px;"></div>
										
									</div>
									<div id="myChartLegend"></div>
								</div>
							</div>
						</div>
                        <div class="col-md-12">
							<div class="card card-round">
								<div class="card-header">
									<div class="card-head-row">
										<div class="card-title">Data Rumah Tradisional</div>

									</div>
								</div>
								<div class="card-body">
                                <form id="idDataRumah">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  
                                        <div class="form-group row">
                                        <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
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
                                                <option value="Revitalis">Revitalis</option> 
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
                                                <option value="Genteng" >Genteng</option> 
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
                                                <option value="0">Memiliki Sumber Air Layak Minum</option> 
                                                <option value="1">Tidak Memiliki Sumber Air Layak Minum</option> 
                                            </select>
                                        </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Kelayakan</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="status" value="<?=$rumah[0]->status ='1'?'RLH':'RLTH' ?>" readonly name="status">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-3 col-form-label">Surveyor</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="surveyor" value="<?=$rumah[0]->surveyor ?>" readonly name="status">
                                            </div>
                                        </div>
                    
                            </form> 
                                    <button type="button" class="button-edit btn btn-sm btn-danger  pull-right mr-4 " id="btnVerif" value="0" >Verifikasi</button>  
                                   
                                </div>
                                         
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
                // infowindow.setContent("<div style='float:left'><img src='<?=base_url('apigis/images/')?>"+foto+"'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
                //     infowindow.open(map, marker);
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


$(document).on("click","#btnVerif",function(event){
    event.preventDefault();
    var id = $('#idData').val();
    var kat = $('#idKategori').val();

    Swal.fire({
        // title: "Validasi",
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
            data: {'id':id,'kat':kat},
            dataType: 'JSON',
            beforeSend: () => {
        
                // $('#btnSimpan').attr('disabled', 'disabled');
            }
            }).done(resp => {
                if (resp.success) {
                    location.href = resp.redirect;
                    Swal.fire({
                        text: "Data sudah divalidasi",
                        icon: "success"
                    });
                } else {
                    alert("gagal")
                }


            });
                   
        }
    });

});

    
});


</script>

