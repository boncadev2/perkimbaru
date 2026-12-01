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
				<h4 class="page-title">Verifikasi Rumah Susun </h4>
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
                                            <label for="idLembaga" class="col-sm-4 col-form-label">Lembaga Penerima</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLembaga" value="<?=$rumah[0]->nama_lembaga ?>" disabled name="idLembaga" >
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
                                            <label for="idTahunBangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahunBangun" value="<?=$rumah[0]->tahun_bangun ?> " disabled  name="idTahunBangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idBiaya" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idBiaya" value="<?=$rumah[0]->biaya_pembangunan ?> " disabled  name="idBiaya" >
                                            </div>
                                        </div>
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <div class="form-group row">
                                            <label for="idSerahTerima" class="col-sm-3 col-form-label">Serah Terima</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSerahTerima" name="idSerahTerima"  disabled>
                                                <option value="<?=$rumah[0]->serah_terima ?>" selected><?=$rumah[0]->serah_terima ?></option> 
                                                <option value="Sudah">Sudah</option> 
                                                <option value="Belum">Belum</option> 
                                                <option value="Proses">Proses</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana"  disabled>
                                                <option value="<?=$rumah[0]->sumber_dana ?>" selected><?=$rumah[0]->sumber_dana ?></option> 
                                                <option value="APDB Kab">APDB Kab</option> 
                                                <option value="APBD Prov">APBD Prov</option> 
                                                <option value="APBN">APBN</option> 
                                                <option value="DAK">DAK</option> 
                                                <option value="Laon">Laon</option> 
                                                <option value="CSR">CSR</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idProgram" class="col-sm-3 col-form-label">Program </label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram" disabled >
                                                <option value="<?=$rumah[0]->program ?>" selected><?=$rumah[0]->program ?></option> 
                                                <option value="Reguler Kab">Reguler Kab</option> 
                                                <option value="Bankeu">Bankeu</option> 
                                                <option value="BSPS">BSPS</option> 
                                                <option value="BPPS">BPPS</option> 
                                                <option value="PB">PB</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahLantai" class="col-sm-3 col-form-label">Jumlah Lantai</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idJumlahLantai" value="<?=$rumah[0]->jumlah_lantai ?>" disabled name="idJumlahLantai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-3 col-form-label">Luas</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idLuas" value="<?=$rumah[0]->luas ?>" disabled name="idLuas">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahKamar" class="col-sm-3 col-form-label">Jumlah Kamar</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idJumlahKamar" value="<?=$rumah[0]->jumlah_kamar ?>" disabled name="idJumlahKamar">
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
                                            <label for="idKapasitas" class="col-sm-3 col-form-label">kapasitas</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idKapasitas" value="<?=$rumah[0]->kapasitas ?>" disabled name="idKapasitas">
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

