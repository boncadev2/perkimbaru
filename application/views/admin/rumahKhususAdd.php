<?php
if ($this->session->userdata('isLogin') != TRUE) {
    redirect('web');
}
?>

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
                        <h1>Tambah Rumah Khusus</h1>
                        <p>Klik peta untuk memilih lokasi dan unggah empat foto rumah.</p>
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
                        'photoModal' => 'modalUpdatePhoto',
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
                                    <label for="idRt" class="col-sm-4 col-form-label">RT / RW</label>
                                    <div class="col-sm-4">
                                        <input type="number"   class="form-control" id="idRt" aria-label="RT"  name="idRt" >
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="number"   class="form-control" id="idRw" aria-label="RW"  name="idRw" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h3 class="rumah-form-subheading">Lokasi &amp; Program</h3>
                                <div class="form-group row">
                                    <label for="lat" class="col-sm-3 col-form-label">Latitude</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="lat"  name="lat" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="lng" class="col-sm-3 col-form-label">Longitude</label>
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
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idSumberDana" name="idSumberDana"  >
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
                                        <select data-width="100%" class="akses form-control form-control-sm" id="idProgram" name="idProgram"  >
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
                        </div>
                    </div>
                </section>

                <section class="modern-card rumah-form-actions" aria-label="Aksi tambah rumah">
                    <a class="btn rumah-form-button rumah-form-button-secondary d-inline-flex align-items-center justify-content-center" href="<?= base_url('rumahKhusus') ?>">Batal</a>
                    <button type="submit" class="btn rumah-form-button" id="btnTambah"><i class="fas fa-save" aria-hidden="true"></i> Simpan</button>
                </section>
            </form>
        </div>
    </div>

    <div class="modal fade rumah-form-photo-modal" id="modalUpdatePhoto" tabindex="-1" role="dialog" aria-labelledby="rumah-khusus-photo-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <form id="formUploadFoto" class="modal-content" enctype="multipart/form-data">
                <div class="modal-header">
                    <h2 class="modal-title" id="rumah-khusus-photo-title">Pilih Foto Rumah</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
                </div>
                <div class="modal-body">
                    <?php for ($index = 1; $index <= 4; $index++): ?>
                        <div class="form-group">
                            <label for="foto<?= $index ?>">Foto <?= $index ?></label>
                            <input type="file" class="form-control-file" id="foto<?= $index ?>" name="foto<?= $index ?>"
                                   accept="image/jpeg,image/png" onchange="encodeImageFileAsURL(this)">
                        </div>
                    <?php endfor; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-dismiss="modal" id="btnUpload">Selesai</button>
                </div>
            </form>
        </div>
    </div>

<script>
    var marker;

    $(document).ready(()=>{
    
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
        if (!element.files.length) return;
        var id = element.id;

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
   
    function initMap() {
        const map = PerkimMap.satellite('map');
        PerkimMap.bindLocation(map, null, { editable: true, longitude: 'lng' });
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

