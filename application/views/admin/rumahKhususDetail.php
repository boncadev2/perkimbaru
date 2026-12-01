<script src="https://maps.googleapis.com/maps/api/js"></script>  
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>

<div class="main-panel">
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
				<h5 class="page-title">Rumah Khusus </h5>
     
				<div class="row">
                <div class="col-12">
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
                        <div class="carousel-inner" >
                            <div class="carousel-item active">
        
                                <img class="d-block w-100 " id="outputgambar"  src="<?=$rumah[0]->foto1==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto1?>"  width="500" height="350" alt="First slide">
                                <input type="file" id="foto1" name="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 " id="outputgambar2"  src="<?=$rumah[0]->foto2==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto2?>" width="500" height="350" alt="First slide">
                                <input type="file" id="foto2" name="foto2" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 " id="outputgambar3"  src="<?=$rumah[0]->foto3==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto3?>" width="500" height="350" alt="First slide">
                                <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" />
                            </div>
                            <div class="carousel-item">
                                <img class="d-block w-100 " id="outputgambar4"  src="<?=$rumah[0]->foto4==NULL?base_url('assets/img/rumah/noimage.jpeg'): base_url('apigis/images/').$rumah[0]->foto4?>" width="500" height="350" alt="First slide">
                                <input type="file" id="foto4" name="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
<!--  -->

<div class="modern-card">

    <div class="modern-card-header">
        🏠 Data Rumah 
    </div>

    <div class="modern-card-body">
                                    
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
                                            <label for="idNama" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="idNama" value="<?=$rumah[0]->nama ?>" disabled name="idNama" >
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
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">RT / RW</label>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" value="<?=$rumah[0]->rt ?>"  id="idRt"  name="idRt"disabled >
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number"   class="form-control" value="<?=$rumah[0]->rw ?>" id="idRw"  name="idRw" disabled>
                                            </div>
                                        </div>



                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        <div class="form-group row">
                                            <label for="lat" class="col-sm-3 col-form-label">Lat</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="lat" value="<?=$rumah[0]->lat ?>" disabled name="lat" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Lng</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control"  id="lng" value="<?=$rumah[0]->longi ?>" disabled name="lng" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="idTahunBangun" class="col-sm-3 col-form-label">Tahun Bangun</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="idTahunBangun" value="<?=$rumah[0]->tahun_bangun ?> " disabled  name="idTahunBangun" >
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
                                            <label for="statas" class="col-sm-3 col-form-label">Surveyor</label>
                                            <div class="col-sm-9">
                                            <input type="text" class="form-control" id="surveyor" value="<?=$rumah[0]->surveyor ?>" readonly name="status">
                                            </div>
                                        </div>


                    
                            </form> 
                               
                                    </div>
                                         
                                         </div>
                                         </div>
                                     </div>
                                     <div class="action-area">
                                    <?php if (cekAkses(24, 'is_update')) : ?>
                                        <button type="button" class="btn-modern button-cetak btn btn-light btn-sm  " id="btnCetak"> <i class="fa fa-trash"></i> Cetak</button> 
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
    window.open('<?=base_url('rumahKhusus/cetak/'.$rumah[0]->id)?>', '_Details', 'width=750, height=600, scrollbars=1, resizable=1')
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
    
        var kategori = document.getElementById("idKategori").value;
        var alamat = document.getElementById("idAlamat").value;
        var foto = document.getElementById("photo").value;
        var desa = $("#idDesa option:selected").text();
        var kec = $("#idKec option:selected").text();
        var lat = document.getElementById("lat").value;
        var lng = document.getElementById("lng").value;
        id = $(this).attr('value');

        if(id==0) {
            $(this).text('Simpan');
            $(this).prop('value', '1');
            $("#idDataRumah :input").prop("disabled", false);
            $('.button-edit').removeClass('btn-primary').addClass('btn-danger ').html('<i class="fas fa-save"></i> Simpan')
            
            
            $("#btnCetak")
            .removeClass('btn-danger')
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

            return
        }

            loadMap(lat,lng,kategori,alamat,foto,desa,kec,"0");

              //validasi 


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
            

        
            if (idNama == 0 ) {				
				showError()
				return false;
			}
            if (idNik == 0 ) {				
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
            if (idKec == null ) {				
				showError()
				return false;
			}
            if (idDesa == null ) {				
				showError()
				return false;
			}
            if (idSumberDana == null ) {				
				showError()
				return false;
			}
            if (idProgram == null ) {				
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

            // data.forEach((value, key) => {
            //     console.log(key, value);
            // });

            // return
           
            $.ajax({
                    url: '<?= base_url('rumahKhusus/updateRumahKhusus') ?>',
                    method: 'POST',
                    data: data,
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

