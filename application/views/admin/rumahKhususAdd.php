<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<h4 class="page-title">Rumah Khusus </h4>
             
				<div class="row">
                <div class="col-12 mt-4">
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
                                <img class="d-block w-100 clikphoto1" id="outputgambar" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>

                            <div class="carousel-item">
                            <img class="d-block w-100 clikphoto1" id="outputgambar2" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar3" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 clikphoto1" id="outputgambar4" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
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
                                    <form id="idDataRumah">
                                <div class="row register-form p-2 mx-2">
                                <div class="col-md-6 ">
                                    
                                        <div class="form-group row">
                                            <label for="idNama" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNama"  name="idNama" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNik"  name="idNik">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idAlamat"  name="idAlamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idKec" name="idKec" >
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                        
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRt"  name="idRt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRw"  name="idRw" >
                                            </div>
                                        </div>

                                       


                                        
                                </div>  
                                                                            
                                <div class="col-md-6">

                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control"  id="lng"  name="lng" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTahunBangun" class="col-sm-3 col-form-label">Tahun Bangun</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idTahunBangun"   name="idTahunBangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-9">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana"  >
                                                <option value="" selected disabled >- Pilih Sumber Dana -</option>     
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
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram"  >
                                                <option value="" selected disabled >- Pilih Program -</option>        
                                                <option value="Reguler Kab">Reguler Kab</option> 
                                                <option value="Bankeu">Bankeu</option> 
                                                <option value="BSPS">BSPS</option> 
                                                <option value="BPPS">BPPS</option> 
                                                <option value="PB">PB</option> 
                                            </select>
                                            </div>
                                        </div>


                                       
                                    </div>
                    
                            </form> 
                                   
                            </div>
                                         
                        </div>
                        
                        </div>
                         <div class="action-area">

                             <button type="submit" class="btn-modern btn btn-danger  " id="btnTambah"  ><i class="fas fa-save"></i> Simpan</button>  
                         </div>
                                        <!-- <button type="button" class="button-edit btn btn-sm btn-primary  pull-right mr-4 " id="btnTambah"  >Simpan</button>   -->
                    </div>
                </div>

    </div>
</div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalUpdatePhoto"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-secondary" id="layak">
					<h6 class="modal-title judulRumah text-white">Uploud Foto  </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">

            <div class="col-md-12">
                            <form id="formUploadFoto" enctype="multipart/form-data" >
                            <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 1</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" >
                                                
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 3</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto3" name="foto3" onchange="encodeImageFileAsURL(this)" >
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 4</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto4" name="foto4" onchange="encodeImageFileAsURL(this)" >
                                               
                                                </div>
                                            </div>
                                        </div>
                          </div>  

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-light" data-dismiss="modal" id="btnBatalUpload"  value=''>Batal</button> -->
                <button type="button" class="btn btn-danger" data-dismiss="modal"  id="btnUpload"  value=''>OK</button>
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->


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
    
        initMap();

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
        $('#modalUpdatePhoto').modal('show');
    })
    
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
   
    function initMap() {
        var myLatlng = new google.maps.LatLng(0.34175354960496535, 101.02739911929599);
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
            center:myLatlng,
            mapTypeControl: false,
            navigationControl: true,
            scrollwheel: true,
            zoom: 13,
            streetViewControl: false,
            styles: myStyles,
            mapTypeId: "satellite"
        }
        map = new google.maps.Map(document.getElementById("map"), mapOptions);
        
        google.maps.event.addListener(map, 'click', function(event) {
        
            placeMarker(map, event.latLng);
        });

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


    }  

    
    $("#idTahunBangun").datepicker({ dateFormat: 'yy' });
    
    $(document).on("click","#btnTambah",function(event){
            
            event.preventDefault();
            var idNama = $('#idNama').val().length;
            var idNik = $('#idNik').val().length;
            var idAlamat = $('#idAlamat').val().length;
            const idKec = $('#idKec').val();	
            const idDesa = $('#idDesa').val();	
            var idRt = $('#idRt').val().length;
            var idRw = $('#idRw').val().length;
            var idTahunBangun = $('#idTahunBangun').val().length;

    
            const idSumberDana = $('#idSumberDana').val();
            const idProgram = $('#idProgram').val();

            var lat = $('#lat').val().length;
            var lng = $('#lng').val().length;
            

        

            var foto1 = $('#foto1').val().length;
            var foto2 = $('#foto2').val().length;
            var foto3 = $('#foto3').val().length;
            var foto4 = $('#foto4').val().length;

            if (idNama == 0 ) {				
				showError("isi nama pemilik")
				return false;
			}
            if (idNik == 0 ) {				
				showError("isi nik ")
				return false;
			}
            if (idAlamat == 0 ) {				
				showError("alamat masih kosong")
				return false;
			}
            if (idRt == 0 ) {				
				showError("RT kosong")
				return false;
			}
            if (idRw == 0 ) {				
				showError("RW Kosong")
				return false;
			}
            if (idTahunBangun == 0 ) {				
				showError("tahun bangun kosong")
				return false;
			}
            if (idKec == null ) {				
				showError("kecamatan kosong")
				return false;
			}
            if (idDesa == null ) {				
				showError("desa kosong")
				return false;
			}
            if (idSumberDana == null ) {				
				showError("sumber dana kosong")
				return false;
			}
            if (idProgram == null ) {				
				showError("program kosong")
				return false;
			}
            if (lat == 0 ) {				
				showError("lat kosong")
				return false;
			}
            if (lng == 0 ) {				
				showError("longi kosong")
				return false;
			}

            if (foto1 == 0 ) {				
                    showError("foto 1 masih kosong")
                    return false;
            }
            if (foto2 == 0 ) {				
                    showError("foto 2 masih kosong")
                    return false;
            }
            if (foto3 == 0 ) {				
                    showError("foto 3 masih kosong")
                    return false;
            }
            if (foto4 == 0 ) {				
                    showError("foto 4 masih kosong")
                    return false;
            }

       
            //gabungkan formData
            let data = new FormData(document.getElementById('idDataRumah'));
            let formUploadFoto = new FormData(document.getElementById('formUploadFoto'));

            formUploadFoto.forEach((value, key) => {
                data.append(key, value);
            });
            
            // data.forEach((value, key) => {
            //     console.log(key, value);
            // });
         
            // return 

            $.ajax({
                url: '<?= base_url('rumahKhusus/postRumahKhusus') ?>',
                type: 'POST',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',

                beforeSend: function () {

                    $('#btnTambah')
                        .prop('disabled', true)
                        .html(`
                            <i class="fa fa-spinner fa-spin"></i>
                            Menyimpan...
                        `);

                }

            })
            .done(function(resp){

                if(resp.success){

                    Swal.fire({
                        title: 'Berhasil',
                        text: resp.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    setTimeout(function(){
                        window.location.href = resp.redirect;
                    },1500);

                }else{

                    Swal.fire({
                        icon:'warning',
                        title:'Peringatan',
                        text:resp.message
                    });
                }

            })
            .fail(function(xhr, status, error){

                console.log(xhr.responseText);

                Swal.fire({
                    icon:'error',
                    title:'Terjadi Kesalahan',
                    text:'Gagal menyimpan data. Silakan coba lagi.'
                });

            })
            .always(function(){

                $('#btnTambah')
                    .prop('disabled', false)
                    .html(`
                        <i class="fa fa-save"></i>
                        Simpan Data
                    `);

            });

        });

</script>

