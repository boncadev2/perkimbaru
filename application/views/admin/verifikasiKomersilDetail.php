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
				<h4 class="page-title">Validasi Rumah Komersil </h4>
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
										<div class="card-title">Data Rumah</div>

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
                                            <label for="idDeveloper" class="col-sm-4 col-form-label">Nama Perumahan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNamaPerumahan" value="<?=$rumah[0]->nama_perumahan ?>" disabled name="idNamaPerumahan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">Nama Developer</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idDeveloper" value="<?=$rumah[0]->nama_develover ?>" disabled name="idDeveloper">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTahun" class="col-sm-4 col-form-label">Tahun diBangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahun" value="<?=$rumah[0]->tahun_dibangaun ?>" disabled name="idTahun">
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
                                            <label for="idSerahTerima" class="col-sm-4 col-form-label">Stutus Serah Terima</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idSerahTerima" value="<?=$rumah[0]->status_serah_terima ?>" disabled name="idSerahTerima">
                                            </div>
                                        </div>
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" disabled name="lat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" disabled name="lng">
                                            </div>
                                        </div>
                                <div class="form-group row">
                                    <label for="idLuasLahan" class="col-sm-4 col-form-label">Luas Lahan</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idLuasLahan" value="<?=$rumah[0]->luas_lahan ?>" disabled name="idLuasLahan">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJumlahKavling" class="col-sm-4 col-form-label">Jumlah Kavling Keseluruhan</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idJumlahKavling" value="<?=$rumah[0]->jumlah_kavling_keseluruhan ?>" disabled name="idJumlahKavling">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJumlahRumah" class="col-sm-4 col-form-label">Jumlah Rumah Keseluruhan</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idJumlahRumah" value="<?=$rumah[0]->jumlah_rumah_keseluruhan ?>" disabled name="idJumlahRumah">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="idJumlahJiwa" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idJumlahJiwa" value="<?=$rumah[0]->jumlah_jiwa ?>" disabled name="idJumlahJiwa">
                                    </div>
                                </div>
                                <div class="form-group row">
                                            <label for="statas" class="col-sm-4 col-form-label">Surveyor</label>
                                            <div class="col-sm-8">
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

            // marker.addListener('click', function() {
            //     infowindow.setContent("<div style='float:left'><img src='https://upload.wikimedia.org/wikipedia/commons/thumb/3/3a/Cat03.jpg/600px-Cat03.jpg '  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>Title</b><br/>123 Address<br/> City,Country</div>");
            //     infowindow.open(map, marker);
            // });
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
            text: "Verifikasi Data?",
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
                            text: "Data sudah di Verifikasi",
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
