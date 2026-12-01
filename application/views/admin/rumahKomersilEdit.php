<script src="http://maps.googleapis.com/maps/api/js"></script>  
<style>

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


    .dataTable thead tr {
    background-color: silver;
    }
    .datepicker{ z-index:1600 !important; }

</style>


	<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				<h4 class="page-title">Rumah Komersil </h4>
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
                                                        <img class="d-block w-100"  src="<?="http://localhost/apigis/images/".$rumah[0]->foto1?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?="http://localhost/apigis/images/".$rumah[0]->foto2?>?>" width="500" height="350" alt="Second slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?="http://localhost/apigis/images/".$rumah[0]->foto3?>?>" width="500" height="350" alt="Third slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100" src="<?="http://localhost/apigis/images/".$rumah[0]->foto4?>?>" width="500" height="350" alt="Third slide">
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
                                        <input type="hidden" class="form-control form-control-sm" id="photo" value="<?=$rumah[0]->foto1 ?>" name="photo" >
                                        <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?=$rumah[0]->kategori ?>" name="idKategori" >
                                        <input type="hidden" class="form-control form-control-sm" id="idData" value="<?=$rumah[0]->id ?>" name="idData" >
                                            <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idRumah" value="<?=$rumah[0]->id_rumah ?>" readonly name="idRumah">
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
                                    <label for="idRidan" class="col-sm-4 col-form-label">Ridan Topologi</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idRidan" value="<?=$rumah[0]->rindan_topologi ?>" disabled name="idRidan">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idJumlahJiwa" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                    <div class="col-sm-8">
                                    <input type="text" class="form-control" id="idJumlahJiwa" value="<?=$rumah[0]->jumlah_jiwa ?>" disabled name="idJumlahJiwa">
                                    </div>
                                </div>
                    
                            </form> 
                            <?php if($this->session->userdata('role') == 1 ): ?>
                                    <button type="button" class="button-edit btn btn-sm btn-danger  pull-right mr-2 " id="btnEdit" value="0" >Simpan</button>  
                                    <button type="button" class="button-cetak btn btn-sm btn-light pull-right mr-3 " id="btnCetak" >Cetak</button>  
                                   <?php endif?>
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

var marker;
function loadMap(lat,lng,editmap,kategori,alamat,foto,desa,kec,editmap) {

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
        marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, lng),
        icon: new google.maps.MarkerImage("https://maps.google.com/mapfiles/ms/icons/orange-dot.png"),
        map: map,
    });

    marker.addListener('click', function() {
        infowindow.setContent("<div style='float:left'><img src='http://localhost/apigis/images/"+foto+"'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
        infowindow.open(map, marker);
    });

    if(editmap==1) {
    google.maps.event.addListener(map, 'click', function(event) {
    
            placeMarker(map, event.latLng);

        
        });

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

function showError() {
        Swal.fire({
        icon: "error",
        text: "Masih Ada data yang kosong!",
        });
}

$(document).ready(()=>{
    var lat = document.getElementById("lat").value;
    var lng = document.getElementById("lng").value;
    var editmap = 1;
    var kategori = document.getElementById("idKategori").value;
    var alamat = document.getElementById("idAlamat").value;
    var foto = document.getElementById("photo").value;
    var desa = $("#idDesa option:selected").text();
    var kec = $("#idKec option:selected").text();
    var lat = document.getElementById("lat").value;
    var lng = document.getElementById("lng").value;
    $("#idDataRumah :input").prop("disabled", false);
    loadMap(lat,lng,editmap,kategori,alamat,foto,desa,kec,editmap);



    $(document).on("click","#btnEdit",function(event){
        event.preventDefault();
        var idrumah = $('#idData').val();
        var idNamaPerumahan = $('#idNamaPerumahan').val().length;
        var idDeveloper = $('#idDeveloper').val().length;
        var idTahun = $('#idTahun').val().length;
        var idAlamat = $('#idAlamat').val().length;
        const idKec = $('#idKec').val();	
        const idDesa = $('#idDesa').val();	
        var idSerahTerima = $('#idSerahTerima').val().length;
        var idLuasLahan = $('#idLuasLahan').val().length;
        var idJumlahKavling = $('#idJumlahKavling').val().length;

        
        var idJumlahRumah = $('#idJumlahRumah').val().length;
        var idRidan = $('#idRidan').val().length;
        var idJumlahJiwa = $('#idJumlahJiwa').val().length;



        var lat = $('#lat').val().length;
        var lng = $('#lng').val().length;

        if (idKec == null ) {				
            showError()
            return false;
        }
        if (idDesa == null ) {				
            showError()
            return false;
        }

        if (idNamaPerumahan == 0 ) {				
            showError()
            return false;
        }
        if (idDeveloper == 0 ) {				
            showError()
            return false;
        }
        if (idTahun == 0 ) {				
            showError()
            return false;
        }
        if (idAlamat == 0 ) {				
            showError()
            return false;
        }
        if (idSerahTerima == 0 ) {				
            showError()
            return false;
        }
        if (idLuasLahan == 0 ) {				
            showError()
            return false;
        }
        if (idJumlahKavling == 0 ) {				
            showError()
            return false;
        }
        if (idJumlahRumah == 0 ) {				
            showError()
            return false;
        }
        if (idRidan == 0 ) {				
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

        

        $(this).text('edit');
        $(this).prop('value', '0');
        $('.button-edit').removeClass('btn-primary').addClass('btn-danger');
        var data = $('#idDataRumah').serialize();
        console.log(data)
        
        $.ajax({
            url: '<?= base_url('rumahkomersil/updateRumahKomersil') ?>',
            method: 'POST',
            data: data,
            dataType: 'JSON',
            beforeSend: () => {
        
                // $('#btnSimpan').attr('disabled', 'disabled');
            }
        }).done(resp => {

            if (resp.success) {
                Swal.fire({
                        title: 'Success!',
                        text: resp.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    });
                
                window.location.href = '<?=base_url('rumahkomersil/getrumahkomersilid/')?>'+idrumah;
            } else {
                alert("gagal")
            }


        });
        

    })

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

    $(document).on("click","#btnCetak",function(){
        alert("edit");
       
    });

        
});


</script>

