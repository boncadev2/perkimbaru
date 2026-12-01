<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
 
<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<h5 class="page-title">Rumah Susun </h5>
                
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

        <div class="row register-form mx-2">
 <!-- LEFT -->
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
                                            <label for="idLembaga" class="col-sm-4 col-form-label">Lembaga Penerima</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLembaga" value="<?=$rumah[0]->nama_lembaga ?>" disabled name="idLembaga" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idPengguna" class="col-sm-4 col-form-label">Pengguna</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idPengguna" value="<?=$rumah[0]->pengguna ?>" disabled name="idPengguna" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJenisRusun" class="col-sm-4 col-form-label">Jenis Rusun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJenisRusun" value="<?=$rumah[0]->jenis_rusun   ?>" disabled name="idJenisRusun" >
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
                                            <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec" disabled>
                                                <option value="<?=$rumah[0]->id_kec ?>" selected><?=$rumah[0]->nama_kecamatan ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                            <div class="col-sm-8">
                                            <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" disabled >
                                                <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option> 
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRt" value="<?=$rumah[0]->rt ?>" disabled  name="idRt" >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" id="idRw" value="<?=$rumah[0]->rw ?>" disabled name="idRw" >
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

                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                    <div class="form-group row">
                                            <label for="idTahunBangun" class="col-sm-4 col-form-label">Tahun di Bangun</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idTahunBangun" value="<?=$rumah[0]->tahun_bangun ?> " disabled  name="idTahunBangun" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idBiaya" class="col-sm-4 col-form-label">Biaya Pembangunan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idBiaya" value="<?=number_format($rumah[0]->biaya_pembangunan,0, ',', '.')?>" disabled  name="idBiaya" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idSerahTerima" class="col-sm-4 col-form-label">Serah Terima</label>
                                            <div class="col-sm-8">
                                            <select data-width="92%" class="akses form-control form-control-sm" id="idSerahTerima" name="idSerahTerima"  disabled>
                                                <option value="<?=$rumah[0]->serah_terima ?>" selected><?=$rumah[0]->serah_terima ?></option> 
                                                <option value="Sudah">Sudah</option> 
                                                <option value="Belum">Belum</option> 
                                                <option value="Proses">Proses</option> 
                                            </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idSumberDana" class="col-sm-4 col-form-label">Sumber Dana</label>
                                            <div class="col-sm-8">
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
                                            <label for="idProgram" class="col-sm-4 col-form-label">Program </label>
                                            <div class="col-sm-8">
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
                                            <label for="idJumlahLantai" class="col-sm-4 col-form-label">Jumlah Lantai</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahLantai" value="<?=$rumah[0]->jumlah_lantai ?>" disabled name="idJumlahLantai">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idLuas" class="col-sm-4 col-form-label">Luas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idLuas" value="<?=$rumah[0]->luas ?>" disabled name="idLuas">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idJumlahKamar" class="col-sm-4 col-form-label">Jumlah Kamar</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idJumlahKamar" value="<?=$rumah[0]->jumlah_kamar ?>" disabled name="idJumlahKamar">
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="form-group row">
                                            <label for="idKapasitas" class="col-sm-4 col-form-label">kapasitas</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idKapasitas" value="<?=$rumah[0]->kapasitas ?>" disabled name="idKapasitas">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="statas" class="col-sm-4 col-form-label">Surveyor</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="surveyor" value="<?=$rumah[0]->surveyor ?>" readonly name="surveyor">
                                            </div>
                                        </div>
                    
                            </form> 

                                   </div>
                                         
                                         </div>
                                         </div>
                                     </div>

                                <div class="action-area">
                                    <?php if (cekAkses(23, 'is_update')) : ?>
                                        <button type="button" class="btn-modern button-hapus btn btn-light   btn-sm  " id="btnCetak" value="0" ><i class="fa fa-print"></i> Cetak</button> 
                                        <button type="button" class="btn-modern button-edit btn btn-primary btn-sm  " id="btnEdit" value="0" ><i class="fa fa-edit"></i> Edit</button>  
                                        
                                    <?php endif?>
                                </div>
                            </div>
                        </div>
                     </div>
                        </div>
    </div>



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
        // styles: myStyles,
        mapTypeId: "hybrid"
    }


    var infowindow = new google.maps.InfoWindow();


    let map = new google.maps.Map(document.getElementById("map"),mapOptions);
        marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, lng),
        icon: new google.maps.MarkerImage("https://maps.google.com/mapfiles/ms/icons/orange-dot.png"),
        map: map,
    });

    marker.addListener('click', function() {
        infowindow.setContent("<div style='float:left'><img src='<?=base_url('apigis/images/').$rumah[0]->foto1?>'  width='54' height='54'></div><div style='float:right; padding: 10px; color:red;'><b>"+kategori+"</b><br/>"+alamat+"<br/>"+desa+","+kec+"</div>");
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


    var kategori = document.getElementById("idKategori").value;
    var alamat = document.getElementById("idAlamat").value;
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

$("#btnCetak").click(function () {
    window.open('<?=base_url('rumahSusun/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')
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
        console.log("wooii"+id)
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

$("#idTahunBangun").datepicker({ dateFormat: 'yy' });


$(document).on("click","#btnEdit",function(event){
        event.preventDefault();
        
        const btnCetak = document.getElementById("btnCetak");      
        const form = document.getElementById('idDataRumah');
        const formData = new FormData(form);
    
        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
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

             $("#btnCetak")
                .removeClass('btn-light')
                .addClass('btn-light')
                .html('<i class="fas fa-cancel"></i> Batal')
                .off('click')
                .on('click',function(){
                        location.reload();
                });

            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"1");
  


            $("#outputgambar").attr("class", "clikphoto1");
            $("#outputgambar2").attr("class", "clikphoto2");
            $("#outputgambar3").attr("class", "clikphoto3");
            $("#outputgambar4").attr("class", "clikphoto4");
            
            
            $("#btnCetak")
            .removeClass('btn-danger')
            .addClass('btn-light')
            .html('<i class="fas fa-cancel"></i> Batal')
            .off('click')
            .on('click',function(){
                    location.reload();
                });
            
            return

        } 

            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");
        
       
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

            $(this).text('edit');
            $(this).prop('value', '0');

            $('.button-edit').removeClass('btn-primary').addClass('btn-danger');

            
            // formData.forEach((value, key) => {
            //     console.log(key, value);
            // });    
            //     return   

                $.ajax({
                    url: '<?= base_url('rumahSusun/updateRumahSusun') ?>',
                    method: 'POST',
                    data: formData,
                    processData:false,
                    contentType:false,
                    dataType:'json',

                    beforeSend: function () {

                        $("#btnEdit").prop('disabled', true);

                        $('.button-edit').html(`

                            <i class="fa fa-spinner fa-spin"></i> Menyimpan...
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

