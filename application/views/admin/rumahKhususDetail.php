<?php $this->load->view('_partials/map_assets'); ?>
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css?v=2') ?>">
<link rel="stylesheet" href="<?= base_url('assets/jquery/jquery-ui.css') ?>">
<script src="<?= base_url('assets/jquery/jquery-ui.js') ?>"></script>

<div class="main-panel">
    <div class="content rumah-form-page">
        <div class="container-fluid">
            <section class="rumah-form-hero">
                <div class="rumah-form-title">
                    <span class="rumah-form-title-icon"><i class="la la-key" aria-hidden="true"></i></span>
                    <div>
                        <h1>Detail Rumah Khusus</h1>
                        <p><?= html_escape($rumah[0]->nama ?? '') ?> &middot; <?= html_escape($rumah[0]->nama_desa ?? '') ?>, <?= html_escape($rumah[0]->nama_kecamatan ?? '') ?></p>
                    </div>
                </div>
                <div class="rumah-form-meta">
                    <a class="rumah-form-chip" href="<?= base_url('rumahKhusus') ?>"><i class="la la-arrow-left" aria-hidden="true"></i> Daftar Rumah Khusus</a>
                </div>
            </section>

            <form id="idDataRumah" enctype="multipart/form-data">
                <div class="row rumah-form-media">
                    <?php $this->load->view('_partials/housing_photo_card', [
                        'carouselId' => 'carouselExampleControls',
                        'photoTitle' => 'Foto Rumah',
                        'photoIds' => ['outputgambar', 'outputgambar2', 'outputgambar3', 'outputgambar4'],
                        'photoFiles' => [$rumah[0]->foto1, $rumah[0]->foto2, $rumah[0]->foto3, $rumah[0]->foto4],
                        'photoInputs' => ['foto1', 'foto2', 'foto3', 'foto4'],
                    ]); ?>
                    <div class="col-md-6">
                        <section class="modern-card">
                            <div class="modern-card-header"><i class="la la-map-marker" aria-hidden="true"></i><h2>Lokasi Rumah</h2></div>
                            <div class="modern-card-body"><div id="map"></div></div>
                        </section>
                    </div>
                </div>

                <section class="modern-card">
                    <div class="modern-card-header"><i class="la la-home" aria-hidden="true"></i><h2>Data Rumah</h2></div>
                    <div class="modern-card-body">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading">Identitas &amp; Alamat</h3>
                                <div class="form-group row">
                                    <input type="hidden" class="form-control form-control-sm" id="photo" value="<?= html_escape($rumah[0]->foto1 ?? '') ?>" name="photo" >
                                    <input type="hidden" class="form-control form-control-sm" id="idKategori" value="<?= html_escape($rumah[0]->kategori ?? '') ?>" name="idKategori" >
                                    <input type="hidden" class="form-control form-control-sm" id="idData" value="<?= html_escape($rumah[0]->id ?? '') ?>" name="idData" >
                                    <label for="idRumah" class="col-sm-4 col-form-label">ID Rumah</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idRumah" value="<?= html_escape($rumah[0]->id_rumah ?? '') ?>" readonly name="idRumah">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idNama" class="col-sm-4 col-form-label">Nama Pemilik</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idNama" value="<?= html_escape($rumah[0]->nama ?? '') ?>" disabled name="idNama" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idNik" class="col-sm-4 col-form-label">NIK</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idNik" value="<?= html_escape($rumah[0]->nik ?? '') ?>" disabled name="idNik">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idAlamat" class="col-sm-4 col-form-label">Alamat</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="idAlamat" value="<?= html_escape($rumah[0]->alamat ?? '') ?>" disabled name="idAlamat">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idKec" class="col-sm-4 col-form-label">Kecamatan</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idKec" name="idKec" disabled>
                                            <option value="<?= html_escape($rumah[0]->id_kec ?? '') ?>" selected><?= html_escape($rumah[0]->nama_kecamatan ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idDesa" class="col-sm-4 col-form-label">Desa</label>
                                    <div class="col-sm-8">
                                        <select data-width="100%" class="akses form-control form-control-sm " id="idDesa" name="idDesa" disabled >
                                            <option value="<?= html_escape($rumah[0]->id_desa ?? '') ?>" selected><?= html_escape($rumah[0]->nama_desa ?? '') ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idRt" class="col-sm-4 col-form-label">RT / RW</label>
                                    <div class="col-sm-4">
                                        <input type="number"   class="form-control" value="<?= html_escape($rumah[0]->rt ?? '') ?>"  id="idRt" aria-label="RT"  name="idRt" disabled >
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="number"   class="form-control" value="<?= html_escape($rumah[0]->rw ?? '') ?>" id="idRw" aria-label="RW"  name="idRw" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading">Lokasi &amp; Program</h3>
                                <div class="form-group row">
                                    <label for="lat" class="col-sm-3 col-form-label">Latitude</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lat" value="<?= html_escape($rumah[0]->lat ?? '') ?>" disabled name="lat" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="lng" class="col-sm-3 col-form-label">Longitude</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control"  id="lng" value="<?= html_escape($rumah[0]->longi ?? '') ?>" disabled name="lng" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idTahunBangun" class="col-sm-3 col-form-label">Tahun Bangun</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="idTahunBangun" value="<?= html_escape($rumah[0]->tahun_bangun ?? '') ?> " disabled  name="idTahunBangun" >
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="idSumberDana" class="col-sm-3 col-form-label">Sumber Dana</label>
                                    <div class="col-sm-9">
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana"  disabled>
                                            <option value="<?= html_escape($rumah[0]->sumber_dana ?? '') ?>" selected><?= html_escape($rumah[0]->sumber_dana ?? '') ?></option>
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
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idProgram" name="idProgram" disabled >
                                            <option value="<?= html_escape($rumah[0]->program ?? '') ?>" selected><?= html_escape($rumah[0]->program ?? '') ?></option>
                                            <option value="Reguler Kab">Reguler Kab</option>
                                            <option value="Bankeu">Bankeu</option>
                                            <option value="BSPS">BSPS</option>
                                            <option value="BPPS">BPPS</option>
                                            <option value="PB">PB</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="surveyor" class="col-sm-3 col-form-label">Surveyor</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="surveyor" value="<?= html_escape($rumah[0]->surveyor ?? '') ?>" readonly name="status">
                                    </div>
                                </div>
                            </div>
                    </div>
                </section>

                <?php if (cekAkses(24, 'is_update')): ?>
                    <section class="modern-card rumah-form-actions" aria-label="Aksi detail rumah">
                        <button type="button" class="button-cetak btn rumah-form-button rumah-form-button-secondary" id="btnCetak"><i class="la la-print" aria-hidden="true"></i> Cetak</button>
                        <button type="button" class="button-edit btn rumah-form-button" id="btnEdit" value="0"><i class="la la-edit" aria-hidden="true"></i> Edit</button>
                    </section>
                <?php endif; ?>
            </form>
        </div>
    </div>

<script>

var marker;

function loadMap(lat, lng, kategori, alamat, foto, desa, kec, editmap) {
    const point = PerkimMap.coordinates(lat, lng);
    const map = PerkimMap.satellite('map', point, point ? 21 : 13);
    PerkimMap.bindLocation(map, point, {
        photo: foto ? <?= json_encode(base_url('apigis/images/')) ?> + encodeURIComponent(foto) : null,
        labels: [kategori, alamat, [desa, kec].filter(Boolean).join(', ')],
        editable: Number(editmap) === 1
    });
}





$(document).ready(()=>{
    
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

$('[data-change-photo]').on('click', function () {
    $($(this).data('changePhoto')).find('.carousel-item.active input[type="file"]').trigger('click');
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
        if (!element.files.length) return;
        var id = element.id;
        console.log("wooii"+id)
        if(id=='foto1') {
            outputgambar.src=URL.createObjectURL(element.files[0]);
        } else if (id=='foto2') {
            outputgambar2.src=URL.createObjectURL(element.files[0]);
        } else if (id=='foto3') {
            outputgambar3.src=URL.createObjectURL(element.files[0]);
        } else if (id=='foto4') {
            outputgambar4.src=URL.createObjectURL(element.files[0]);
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
     

            $('[data-change-photo]').prop('hidden', false);
            $("#outputgambar").addClass("clikphoto1");
            $("#outputgambar2").addClass("clikphoto2");
            $("#outputgambar3").addClass("clikphoto3");
            $("#outputgambar4").addClass("clikphoto4");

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

