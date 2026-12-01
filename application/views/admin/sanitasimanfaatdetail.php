<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script> 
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
     <form id="formpisew" enctype="multipart/form-data">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<h5 class="page-title"> Sanitasi  </h5>
              

                  <div class="row mt-4">
            
                    <div class="col-lg-6 ">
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
                                📷 Foto Rumah
                            </div>

                            <div class="card-body p-3">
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

</div>
 <div class="col-lg-12">
        <div class="modern-card">
            <div class="modern-card-header">
                <i class="fa fa-file"></i>
                Data Rumah
            </div>

            <div class="card-body ">
                   
                        <div class="row register-form">
                                <div class="col-md-6">
                                    <div class="form-group row">
                                            <label for="id_sanitasi" class="col-sm-4 col-form-label">ID Rumah</label>
                                            <div class="col-sm-8">
                                            <input type="hidden" class="form-control form-control-sm" id="photo" value="<?=$rumah[0]->foto1 ?>" name="photo" >
                                            <input type="text" class="form-control" id="id_sanitasi" value="<?=$rumah[0]->id_sanitasi?>"  name="id_sanitasi" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nama" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama"  value="<?=$rumah[0]->nama?>" name="nama" disabled >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nik" class="col-sm-4 col-form-label">NIK</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="nik"  value="<?=$rumah[0]->nik?>" name="nik" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nik" class="col-sm-4 col-form-label">Jumlah Jiwa</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="jumlah_jiwa"  value="<?=$rumah[0]->jumlah_jiwa?>" name="jumlah_jiwa" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="alamat" class="col-sm-4 col-form-label">Alamat</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="alamat" value="<?=$rumah[0]->alamat?>" name="alamat" disabled>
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
                                            <label for="rtrw" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="text" oninput="this.value = this.value.toUpperCase()" value="<?=$rumah[0]->rt?>"name="rt" class="form-control" id="rt"  name="rt" disabled>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="text" oninput="this.value = this.value.toUpperCase()"  value="<?=$rumah[0]->rw?>" name="rw" class="form-control" id="rw"  name="rw" disabled>
                                            </div>
                                        </div>
                
                            </div>  
                                                                            
                            <div class="col-md-6">
                                      <div class="form-group row">
                                            <label for="lat" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="lat" value="<?=$rumah[0]->lat?>" name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-4 col-form-label">Lng</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control"  id="lng" value="<?=$rumah[0]->longi?>" name="lng" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jenis_kegiatan" class="col-sm-4 col-form-label">Jenis Kegiatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="jenis_kegiatan" value="<?=$rumah[0]->jenis_kegiatan?>"  name="jenis_kegiatan"  disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="tahun_bangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="tahun_bangun" value="<?=$rumah[0]->tahun_bangun?>"  name="tahun_bangun"  disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="biaya" class="col-sm-4 col-form-label">Jumlah Dana</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="biaya" value="<?=number_format($rumah[0]->biaya,0, ',', '.')?>"  name="biaya" disabled >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sumber_dana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="sumber_dana" name="sumber_dana" disabled >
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
                                            <label for="program" class="col-sm-4 col-form-label">Program </label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="program" name="program" disabled >
                                            <option value="<?=$rumah[0]->program ?>" selected><?=$rumah[0]->program ?></option> 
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
                                     <?php if (cekAkses(34, 'is_update')) : ?>
                                 <div class="action-area">

                                      <button type="button"  class="button-cetak btn btn-light btn-sm "  id="btnCetak"  ><i class="fa fa-print   "></i> Cetak</button> 
                                      <button type="button" class="button-hapus btn btn-danger btn-sm  " id="btnHapus" value="<?=$rumah[0]->id_sanitasi?>" ><i class="fa fa-trash"></i> Hapus</button> 
                                      <button type="button" class="button-edit btn btn-primary btn-sm  " id="btnEdit" value="0" ><i class="fa fa-edit"></i> Edit</button>  

                                  </div>
                                            <?php endif?>
                    </div>

                 </div>
                     </div>

                 </div>
       </form>                                  

<script>

var marker;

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
        var kategori ="Sanitasi";
        var alamat = document.getElementById("alamat").value;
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

$("#tahun_bangun").datepicker({ 
            changeMonth: false,
            changeYear: true,
            showButtonPanel: false,
            dateFormat: 'yy'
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

$(document).on("click","#btnCetak",function(){
    window.open('<?=base_url('permukiman/cetakSanitasi/'.$rumah[0]->id_sanitasi)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')

});

$('#btnHapus').click(function(e){
    e.preventDefault()
    var id = this.value;
    del(id);

});

function del(id){

        Swal.fire({

        text: "Hapus data?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus sekarang!'
        }).then((result) => {
            if (result.value) {
            Swal.fire({
                title: 'Terhapus!',
                text: 'Data berhasil dihapus.',
                icon: 'success',
                showConfirmButton: false
            });
            $.ajax({
                type:"POST",
                url: "<?= base_url('permukiman/hapusSanitasi') ?>",
                data:{
                id:id //id get from button delete
                },
                success:function(data){ //when success will reload page after 3 second
                window.setTimeout( function(){ 
                  
                    var datas  = JSON.parse(data)
                    console.log(datas.redirect)
                    location.href = datas.redirect;
                }, 300 );
               
                }
            });
            }
        })
 }

$(document).on("click","#btnEdit",function(event){
    event.preventDefault();

    var kategori ="Sanitasi";
    var alamat = document.getElementById("alamat").value;
    var foto = document.getElementById("photo").value;
    var desa = $("#idDesa option:selected").text();
    var kec = $("#idKec option:selected").text();
    var lat = document.getElementById("lat").value;
    var lng = document.getElementById("lng").value;
    id = $(this).attr('value');


    if(id==0) {
        
        $(this).prop('value', '1');
        $("#idDataRumah :input").prop("disabled", false);
        $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Simpan')
        
        $("#btnHapus")
            .removeClass('btn-danger')
            .addClass('btn-light')
            .html('<i class="fas fa-cancel"></i> Batal')
            .off('click')
            .on('click',function(){
                location.reload();
            });
        $("#btnCetak").hide()
            


        loadMap(lat,lng,kategori,alamat,foto,desa,kec,"1");


        $("#outputgambar").attr("class", "clikphoto1");
        $("#outputgambar2").attr("class", "clikphoto2");
        $("#outputgambar3").attr("class", "clikphoto3");
        $("#outputgambar4").attr("class", "clikphoto4");

        return                                  

    } 

        loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");

        //validasi 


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
        

        if (nama == 0 ) {				
            showError()
            return false;
        }
        if (nik == 0 ) {				
            showError()
            return false;
        }
        if (jumlah_jiwa == 0 ) {				
            showError()
            return false;
        }
        if (alamat == 0 ) {				
            showError()
            return false;
        }
        if (rt == 0 ) {				
            showError()
            return false;
        }
        if (rw == 0 ) {				
            showError()
            return false;
        }
        if (tahun_bangun == 0 ) {				
            showError()
            return false;
        }
        if (idKec == null ) {				
            showError()
            return false;
        }
        if (idDesa == null ) {				
            showError()
            return false;
        }
        if (jenis_kegiatan == 0 ) {				
            showError()
            return false;
        }
        if (sumber_dana == 0 ) {				
            showError()
            return false;
        }
        if (program == 0 ) {				
            showError()
            return false;
        }
        if (biaya == 0 ) {				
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


        $(this).prop('value', '0');
        
        $('.button-edit').removeClass('btn-primary').addClass('btn-danger');


        var data = new FormData($('#idDataRumah')[0]);    

        
        $.ajax({
            url: '<?= base_url('permukiman/updateSanitasiManfaat') ?>',
            method: 'POST',
            data: data,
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


