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
				<h5 class="page-title">Tambah Sanitasi  </h5>
    

                  <div class="row">

                    <div class="col-lg-6">

                        <div class="modern-card">
                            <div class="modern-card-header">
                                <i class="fa fa-map-marker-alt"></i>
                                Lokasi Pemetaan
                            </div>

                            <div class="card-body p-3">
                                <div id="map" style="width:100%;height:350px;"></div>
                            </div>
                        </div>
        
                     </div>

    <div class="col-lg-6">
        <!-- Foto -->
         <div class="modern-card">
            <div class="modern-card-header">
                <i class="fa fa-map-marker-alt"></i>
                Foto
            </div>

            <div class="card-body p-3">
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                      <div id="slidenya">
                                          <div class="carousel-inner" >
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

</div>

<div class="row mt-4">

    <div class="col-lg-12">

      <div class="modern-card">
            <div class="modern-card-header">
                <i class="fa fa-file"></i>
                Data Rumah
            </div>

            <div class="card-body p-3">


                        <form id="idDataRumah">
                            <div class="row register-form">
                            <div class="col-md-6">
                           
                                    
                                    <div class="form-group row">
                                        <label for="nama" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                        <div class="col-sm-8">
                                        <input type="text" class="form-control" id="nama"  name="nama" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="nik" class="col-sm-4 col-form-label">NIK</label>
                                        <div class="col-sm-8">
                                        <input type="number" class="form-control" id="nik"  name="nik">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="nik" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                        <div class="col-sm-8">
                                        <input type="number" class="form-control" id="jumlah_jiwa"  name="jumlah_jiwa">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                        <div class="col-sm-8">
                                        <input type="text" class="form-control" id="alamat"  name="alamat">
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
                                        <label for="rtrw" class="col-sm-4 col-form-label">RT / RW</label>
                                        <div class="col-sm-4">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" name="rt" class="form-control" id="rt"  name="rt" >
                                        </div>
                                        <div class="col-sm-4">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()"  name="rw" class="form-control" id="rw"  name="rw" >
                                        </div>
                                    </div>

                                    
                                    
                            </div>  
                                                                        
                            <div class="col-md-6">
                                    <div class="form-group row">
                                        <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                        <div class="col-sm-9">
                                        <input type="number" class="form-control" id="lat"  name="lat" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                        <div class="col-sm-9">
                                        <input type="number" class="form-control"  id="lng"  name="lng" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="jenis_kegiatan" class="col-sm-3 col-form-label">Nama Kegiatan</label>
                                        <div class="col-sm-9">
                                        <input type="text" class="form-control" id="jenis_kegiatan"   name="jenis_kegiatan" >
                                        </div>
                                    </div>                                       
                                    <div class="form-group row">
                                        <label for="tahun_bangun" class="col-sm-3 col-form-label">Tahun </label>
                                        <div class="col-sm-9">
                                        <input type="number" class="form-control" id="tahun_bangun"   name="tahun_bangun" >
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="biaya" class="col-sm-3 col-form-label">Jumlah Dana</label>
                                        <div class="col-sm-9">
                                        <input type="text" class="form-control" id="biaya"   name="biaya" >
                                        </div>
                                    </div>


                                    <div class="form-group row">
                                        <label for="sumber_dana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                        <div class="col-sm-9">
                                        <select data-width="92%" class="akses form-control form-control-sm" id="sumber_dana" name="sumber_dana"  >
                                            <option value="" selected  >- Pilih Sumber Dana -</option>     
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
                                        <label for="program" class="col-sm-3 col-form-label">Program </label>
                                        <div class="col-sm-9">
                                        <select data-width="92%" class="akses form-control form-control-sm" id="program" name="program"  >
                                            <option value="" selected  >- Pilih Program -</option>        
                                            <option value="Reguler Kab">Reguler Kab</option> 
                                            <option value="Bankeu">Bankeu</option> 
                                            <option value="BSPS">BSPS</option> 
                                            <option value="BPPS">BPPS</option> 
                                            <option value="PB">PB</option> 
                                        </select>
                                        </div>
                                    </div>



                
                                </div>
                
                
                                
                        </div>
                                        
                    </div>
                </div>
                                 <div class="action-area">

                                     <button type="submit" class="button-edit btn btn-sm btn-primary  pull-right  mt-2 mb-2 " id="btnTambah"  ><i class="fas fa-save"></i>  Simpan</button>  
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
				<div class="modal-header bg-secondary" id="layak">
					<h6 class="modal-title judulRumah text-white">Uploud Foto  </h6>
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
                                                <input type="file"  class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                                
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)" accept="image/*">
                                               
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
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->


  <script>

    $(document).on("click",".clikphoto1",function(event){
        $('#modalUpdatePhoto').modal('show');
    })


    var marker;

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
        console.log(id);
        // outputgambar.src=URL.createObjectURL(event.target.files[0]);      
        let file = element.files[0];
        let reader = new FileReader();
        reader.onloadend = function () {

            // if(id=='foto1') {
            //     $('#foto641').val(reader.result);
            // } else if (id=='foto2') {
            //     $('#foto642').val(reader.result);
            // } else if (id=='foto3') {
            //     $('#foto643').val(reader.result);
            // } else if (id=='foto4') {
            //     $('#foto644').val(reader.result);
            // }
            
            // console.log(reader.result);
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
        $('#lng').val(location.lng());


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

        $(document).on("submit","#idDataRumah",function(event){
            event.preventDefault();


            var nama = $('#nama').val().length;
            var nik = $('#nik').val().length;
            var jumlah_jiwa = $('#jumlah_jiwa').val().length;
            var alamat = $('#alamat').val().length;
            const idKec = $('#idKec').val();	
            const idDesa = $('#idDesa').val();	
            var rt = $('#rt').val().length;
            var rw = $('#rw').val().length;
            var tahun_bangun = $('#tahun_bangun').val().length;
            var jenis_kegiatan = $('#jenis_kegiatan').val().length;
            var sumber_dana = $('#sumber_dana').val().length;
            var program = $('#program').val().length;
            var biaya = $('#biaya').val().length;
            var lat = $('#lat').val().length;
            var lng = $('#lng').val().length;
            
    

            var foto641 = $('#foto1').val().length;
            var foto642 = $('#foto2').val().length;
            var foto643 = $('#foto3').val().length;
            var foto644 = $('#foto4').val().length;


            if (nama == 0 ) {				
                showError("Nama pemilik masih kosong")
                return false;
            }
            if (nik == 0 ) {				
                showError("Nik  masih kosong")
                return false;
            }
            if (jumlah_jiwa == 0 ) {				
                showError("Jumlah jiew  masih kosong")
                return false;
            }
            if (alamat == 0 ) {				
                showError("Alamat  masih kosong")
                return false;
            }
            if (rt == 0 ) {				
                showError("RT  masih kosong")
                return false;
            }
            if (rw == 0 ) {				
                showError("RW  masih kosong")
                return false;
            }
            if (tahun_bangun == 0 ) {				
                showError("Tahun bangun  masih kosong")
                return false;
            }
            if (idKec == null ) {				
                showError("Kecamatan  masih kosong")
                return false;
            }
            if (idDesa == null ) {				
                showError("Desa  masih kosong")
                return false;
            }
            if (jenis_kegiatan == 0 ) {				
                showError("Jenis kegiatan masih kosong")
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
            if (biaya == 0 ) {				
                showError("Dana masih kosong")
                return false;
            }
                

            if (lat == 0 ) {				
                showError("lat masih kosong")
                return false;
            }
            if (lng == 0 ) {				
                showError("longi masih kosong")
                return false;
            }

            if (foto641 == 0 ) {				
                showError("foto 1 masih kosong")
                return false;
            }
            if (foto642 == 0 ) {				
                showError("foto 2 masih kosong")
                return false;
            }
            if (foto643 == 0 ) {				
                showError("foto 3 masih kosong")
                return false;
            }
            if (foto644 == 0 ) {				
                showError("foto 4 masih kosong")
                return false;
            }

            // var data = $('#idDataRumah').serialize();
            // console.log(data);
            $.ajax({
                    url: '<?= base_url('permukiman/postSinitasiManfaat') ?>',
                    method: 'POST',
                    data: new FormData(this),
                     processData:false,
                     contentType:false,
                     cache:false,
                     async:false,
                    beforeSend: () => {
                
                        $('#btnTambah').attr('disabled', 'disabled');
                        $('#btnTambah').html(`
                            <span class="spinner-border spinner-border-sm"></span>
                            Menyimpan...
                        `);
                    }
            }).done(resp => {
                var o=JSON.parse(resp)

                if (o.success) {
               
                    Swal.fire({
                            title: 'Success!',
                            text: resp.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        location.href = o.redirect;
                }


            });

        });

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


        $("#tahun_bangun").datepicker({ 
            changeMonth: false,
            changeYear: true,
            showButtonPanel: false,
            dateFormat: 'yy' });

            
    });

    var tanpa_rupiah = document.getElementById('biaya');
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

</script>

