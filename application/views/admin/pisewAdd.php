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
				<h5 class="page-title">Tambah Pelaksanaan Kegiatan PISEW </h5>

				<div class="row">
                <div class="col-12 mt-4">
             
                <div class="row">

    <div class="col-lg-4">
<div class="modern-card">
    <div class="modern-card-header">
                📍 Peta Lokasi
            </div>

            <div class="card-body p-2">
                <div id="map"
                     style="height:350px;border-radius:10px;">
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">
<div class="modern-card">
    <div class="modern-card-header">
                📷 Foto Sebelum
            </div>

            <div class="card-body p-2">

                <!-- carousel sebelum -->
<div id="sebelum" class="carousel slide" data-ride="carousel" id="slidegambar1">
                                    <div id="slide">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100 clikphoto1" id="outputgambar" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto1" id="outputgambar2" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Second slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto1" id="outputgambar3" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Third slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto1" id="outputgambar4" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Third slide">
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="carousel-control-prev" href="#sebelum" role="button" data-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                            <a class="carousel-control-next" href="#sebelum" role="button" data-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="sr-only">Next</span>
                                            </a>

									</div>
            </div>

        </div>

    </div>

    <div class="col-lg-4">
<div class="modern-card">
    <div class="modern-card-header">
                ✅ Foto Sesudah
            </div>

            <div class="card-body p-2">

                <!-- carousel sesudah -->
<div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                            <div id="slidenya">
                                                <div class="carousel-inner" >
                                                    <div class="carousel-item active">
                                                        <img class="d-block w-100 clikphoto2" id="outputgambarbaru" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="First slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto2" id="outputgambarbaru2" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Second slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto2" id="outputgambarbaru3" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Third slide">
                                                    </div>
                                                    <div class="carousel-item">
                                                        <img class="d-block w-100 clikphoto2" id="outputgambarbaru4" src="<?=base_url('assets/img/rumah/noimage.jpeg')?>" width="500" height="350" alt="Third slide">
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


        <div class="main-card">

                <div class="modern-card">
    <div class="modern-card-header">
                    Data Kegiatan Pelaksanaan
                    </div>
						<div class="card-header">
		
								<div class="card-body">
                                <form id="formpisew">
                                <div class="row register-form">
                                <div class="col-md-6">
                                

                                        <div class="form-group row">
                                            <label for="nama_kawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_kawasan"   name="nama_kawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="alamat"  name="alamat">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec" >
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa"  >
                                        
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="longi" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="longi"  name="longi" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tahun_bangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="tahun_bangun"   name="tahun_bangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biaya_pembangunan" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="biaya_pembangunan"  name="biaya_pembangunan" >
                                            </div>
                                        </div>
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <div class="form-group row">
                                            <label for="sumber_dana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="sumber_dana" name="sumber_dana"  >
                                                <option value="" selected>-Pilih sumber dana-</option> 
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
                                            <label for="program" class="col-sm-4 col-form-label">Program </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="program" name="program"  >
                                                <option value="" selected>-Pilih Program-</option> 
                                                <option value="Reguler Kab">Pisew</option> 
   
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jenis_kegiatan" class="col-sm-4 col-form-label">Jenis Kegiatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="jenis_kegiatan"  name="jenis_kegiatan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="output" class="col-sm-4 col-form-label">Out Put</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="output"   name="output" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="outcome" class="col-sm-4 col-form-label">Out Come</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="outcome"  name="outcome" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="serah_terima" class="col-sm-4 col-form-label">Serah Terima </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="serah_terima" name="serah_terima"  >
                                                <option value="" selected>-Pilih Status-</option> 
                                                <option value="Belum">Belum</option> 
                                                <option value="Sudah">Sudah</option> 
                                            </select>
                                            </div>
                                        </div>                           
                                    </div>                                                            
                                </div>
								</div>
							</div>
                            
						</div>
                        <div class="action-area">

                            <button type="submit" class="btn-modern btn btn-danger pull-right mt-2 mb-2 btn-sm " id="btnTambah"  ><i class="fas fa-save"></i> Simpan</button>  
                        </div>
                        </div>
                        
                        </div>

                    </div>
                </div> 
                </div> 
         
        </div>
        
        
 <!-- Modal -->
 <div class="modal fade" id="modalUpdatePhoto"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-light" id="layak">
					<h6 class="modal-title judulRumah">Uploud Foto Sebelum </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">

            <div class="col-md-12">
                        
                            <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 1</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" accept="image/*">
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 3</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto3" name="foto3" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 4</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto4" name="foto4" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
                                                </div>
                                            </div>
                                        </div>
                          </div>  

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-light" data-dismiss="modal" id="btnBatalUpload"  value=''>Batal</button> -->
                <button type="button" class="btn btn-danger" data-dismiss="modal"  id="btnUpload"  value=''>OK</button>
            </div>
  
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->

 <!-- Modal -->
 <div class="modal fade" id="modalUpdatePhotoBaru"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-primary" id="layak">
					<h6 class="modal-title judulRumah">Uploud Foto Sesudah </h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">

            <div class="col-md-12">
                           
                            <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 1</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="fotobaru1" name="fotobaru1" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="fotobaru2" name="fotobaru2" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 3</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="fotobaru3" name="fotobaru3"  onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                                
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 4</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="fotobaru4" name="fotobaru4"  onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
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

$(document).on("click",".clikphoto1",function(event){
    $('#modalUpdatePhoto').modal('show');
})

$(document).on("click",".clikphoto2",function(event){
    $('#modalUpdatePhotoBaru').modal('show');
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
        } else if (id=='fotobaru1') {
            outputgambarbaru.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru2') {
            outputgambarbaru2.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru3') {
            outputgambarbaru3.src=URL.createObjectURL(event.target.files[0]);  
        } else if (id=='fotobaru4') {
            outputgambarbaru4.src=URL.createObjectURL(event.target.files[0]);  
        }
        console.log(id);
        // outputgambar.src=URL.createObjectURL(event.target.files[0]);      
        let file = element.files[0];
        let reader = new FileReader();
        reader.onloadend = function () {


        };
        reader.readAsDataURL(file);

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
        $('#longi').val(location.lng());


    }  
    //ghaisan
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

    $("#tahun_bangun").datepicker({ dateFormat: 'yy' });

    var tanpa_rupiah = document.getElementById('biaya_pembangunan');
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

    $(document).on("submit","#formpisew",function(event){
            event.preventDefault();
            var nama_kawasan = $('#nama_kawasan').val().length;
            var alamat = $('#alamat').val().length;

            const idKec = $('#idKec').val();	
            const idDesa = $('#idDesa').val();	
            var lat = $('#lat').val().length;
            var longi = $('#longi').val().length;
            
            var tahun_bangun = $('#tahun_bangun').val().length;
            var biaya_pembangunan = $('#biaya_pembangunan').val().length;
            var jenis_kegiatan = $('#jenis_kegiatan').val().length;

            var output = $('#output').val().length;
            var outcome = $('#outcome').val().length;

            const sumber_dana = $('#sumber_dana').val().length;
            const program = $('#program').val().length;
            const serah_terima = $('#serah_terima').val().length;


            //gambar
            var foto641 = $('#foto1').val().length;
            var foto642 = $('#foto2').val().length;
            var foto643 = $('#foto3').val().length;
            var foto644 = $('#foto4').val().length;

            var foto641baru = $('#fotobaru1').val().length;
            var foto642baru = $('#fotobaru2').val().length;
            var foto643baru = $('#fotobaru3').val().length;
            var foto644baru = $('#fotobaru4').val().length;

            


            
            if (nama_kawasan == 0 ) {				
				showError("Nama kawasan masih kosong")
				return false;
			}
            if (alamat == 0 ) {				
				showError("Alamat masih kosong")
				return false;
			}

            if (idKec == null ) {				
				showError("kecamatan masih kosong")
				return false;
			}
            if (idDesa == null ) {				
				showError("desa masih kosong")
				return false;
			}
            if (lat == 0 ) {				
				showError("lat masih kosong")
				return false;
			}
            if (longi == 0 ) {				
				showError("long masih kosong")
				return false;
			}

            if (tahun_bangun == 0 ) {				
				showError("tahun bangun masihkosong")
				return false;
			}
            if (biaya_pembangunan == 0 ) {				
				showError("biaya pembangunan masih kosong")
				return false;
			}
            if (jenis_kegiatan == 0 ) {				
				showError("jenis kegiatan masih kosong")
				return false;
			}
            if (output == 0 ) {				
				showError("output masih kosong")
				return false;
			}

            if (outcome == 0 ) {				
				showError("outcome masih kosong")
				return false;
			}

            if (sumber_dana == 0 ) {				
				showError("sumber dana masih kosong")
				return false;
			}
            if (program == 0 ) {				
				showError("program masih kosong")
				return false;
			}
            if (serah_terima == 0 ) {				
				showError("serah terima masih kosong")
				return false;
			}

            //gambar

            if (foto641 == 0 ) {				
				showError("foto masih kosong")
				return false;
			}
            if (foto642 == 0 ) {				
				showError("foto terima masih kosong")
				return false;
			}
            if (foto643 == 0 ) {				
				showError("foto terima masih kosong")
				return false;
			}
            if (foto644 == 0 ) {				
				showError("foto terima masih kosong")
				return false;
			}
            if (foto641baru == 0 ) {				
				showError("foto sesudah terima masih kosong")
				return false;
			}
            if (foto642baru == 0 ) {				
				showError("foto sesudah  terima masih kosong")
				return false;
			}
            if (foto643baru == 0 ) {				
				showError("foto sesudah  terima masih kosong")
				return false;
			}
            if (foto644baru == 0 ) {				
				showError("foto sesudah  terima masih kosong")
				return false;
			}

   
        
            // var data = $('#formpisew').serialize();
            // console.log(data);
            $.ajax({
                url: '<?= base_url('permukiman/postPisew') ?>',
                type: 'POST',
                data: new FormData(this),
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

