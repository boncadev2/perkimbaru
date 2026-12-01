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
                         
                            <h5 class="page-title mb-0">
                                <!-- <i class="fa fa-tint text-primary mr-2"></i> -->
                               Rumah Susun
                            </h5>
                            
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

        <div class="row register-form">
 <!-- LEFT -->
                    <div class="col-md-6">

                                        <div class="form-group row">
                                            <label for="idLembaga" class="col-sm-4 col-form-label">Lembaga Penerima</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLembaga"  name="idLembaga" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idPengguna" class="col-sm-4 col-form-label">Pengguna</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idPengguna"  name="idPengguna" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRusun" class="col-sm-4 col-form-label">Jenis Rusun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJenisRusun"  name="idJenisRusun" >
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
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRt"  name="idRt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRw"  name="idRw" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idImb" class="col-sm-4 col-form-label">No IMB/PBG</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idImb"  name="idImb">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idSlf" class="col-sm-4 col-form-label">SLF </label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idSlf"  name="idSlf">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control"  id="lng"  name="lng" readonly>
                                            </div>
                                        </div>
                                        
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">

                                        
                                        <div class="form-group row">
                                            <label for="idTahunBangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahunBangun"   name="idTahunBangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idBiaya" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idBiaya"   name="idBiaya" >
                                            </div>
                                        </div>
                                        
                                        <div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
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
                                            <label for="idProgram" class="col-sm-4 col-form-label">Program </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idProgram" name="idProgram"  >
                                            <option value="" selected  disabled>- Pilih Program -</option>     
                                                <option value="Reguler Kab">Reguler Kab</option> 
                                                <option value="Bankeu">Bankeu</option> 
                                                <option value="BSPS">BSPS</option> 
                                                <option value="BPPS">BPPS</option> 
                                                <option value="PB">PB</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahLantai" class="col-sm-4 col-form-label">Jumlah Lantai</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahLantai"  name="idJumlahLantai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas"  name="idLuas">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahKamar" class="col-sm-4 col-form-label">Jumlah Kamar</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahKamar"  name="idJumlahKamar">
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="form-group row">
                                            <label for="idKapasitas" class="col-sm-4 col-form-label">kapasitas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idKapasitas"  name="idKapasitas">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idSerahTerima" class="col-sm-4 col-form-label">Serah Terima</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSerahTerima" name="idSerahTerima"  >
                                                <option value="" selected disabled >- Pilih Status Serah Terima -</option>     
                                                <option value="Sudah">Sudah</option> 
                                                <option value="Belum">Belum</option> 
                                                <option value="Proses">Proses</option> 
                                            </select>
                                            </div>
                                        </div>

                    
                            </form> 
                                   
                            </div>
                                         
                                         </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                                <div class="action-area">

                                     <button type="submit" class="btn-modern btn btn-danger  " id="btnTambah"  ><i class="fas fa-save"></i> Simpan</button>  
                                 </div>
                                  
            </div> <!-- end row -->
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
                            <form id="formUploadFoto" >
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
        // styles: myStyles,
        mapTypeId: "hybrid"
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

$("#idTahunBangun").datepicker({ dateFormat: 'yy' });

var tanpa_rupiah = document.getElementById('idBiaya');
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

 $(document).on("click","#btnTambah",function(event){
        event.preventDefault();
        //validasi 
        var idLembaga = $('#idLembaga').val().length;
        var idAlamat = $('#idAlamat').val().length;
        const idKec = $('#idKec').val();	
        const idDesa = $('#idDesa').val();	
        var idRt = $('#idRt').val().length;
        var idRw = $('#idRw').val().length;
        var idTahunBangun = $('#idTahunBangun').val().length;
        var idBiaya = $('#idBiaya').val().length;

        const idSerahTerima = $('#idSerahTerima').val();
        const idSumberDana = $('#idSumberDana').val();
        const idProgram = $('#idProgram').val();

        var idJumlahLantai = $('#idJumlahLantai').val().length;
        var idLuas = $('#idLuas').val().length;
        var idJumlahKamar = $('#idJumlahKamar').val().length;
        var lat = $('#lat').val().length;
        var lng = $('#lng').val().length;
        var idKapasitas = $('#idKapasitas').val().length;

        var foto641 = $('#foto1').val().length;
        var foto642 = $('#foto2').val().length;
        var foto643 = $('#foto3').val().length;
        var foto644 = $('#foto4').val().length;

        if (idLembaga == 0 ) {				
            showError()
            return false;
        }
        if (idAlamat == 0 ) {				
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
        if (idTahunBangun == 0 ) {				
            showError()
            return false;
        }
        if (idBiaya == 0 ) {				
            showError()
            return false;
        }
        if (idJumlahLantai == 0 ) {				
            showError()
            return false;
        }
        if (idLuas == 0 ) {				
            showError()
            return false;
        }
        if (idJumlahKamar == 0 ) {				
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
        if (idKapasitas == 0 ) {				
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
        if(idSerahTerima==null) {
            showError()
            return false;
        }
        if(idSumberDana==null) {
            showError()
            return false;
        }
        if(idProgram==null) {
            showError()
            return false;
        }
        if (foto641 == 0 ) {				
                showError()
                return false;
        }
        if (foto642 == 0 ) {				
                showError()
                return false;
        }
        if (foto643 == 0 ) {				
                showError()
                return false;
        }
        if (foto644 == 0 ) {				
                showError()
                return false;
        }

        const dataRumah = document.getElementById('idDataRumah');
        const formDataRumah = new FormData(dataRumah);
        
        const dataFoto = document.getElementById('formUploadFoto');
        const formDataFoto = new FormData(dataFoto);
        
        const gabungan = new FormData();
        
        for (const [key, value] of formDataRumah.entries()) {
          gabungan.append(key, value);
        }
        
        for (const [key, value] of formDataFoto.entries()) {
          gabungan.append(key, value);
        }
        


        $.ajax({
                url: '<?= base_url('rumahSusun/postRumahSusun') ?>',
                type: 'POST',
                data: gabungan,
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
                        location.href = '<?=base_url('rumahSusun')?>';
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
                        Simpan
                    `);

            });

    });
   
</script>


