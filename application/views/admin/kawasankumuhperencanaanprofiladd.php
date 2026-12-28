
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="<?= base_url('assets/js/perkim-basemaps.js?v=3') ?>"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>

<link rel="stylesheet" href="<?= base_url('assets/css/housing-list.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/rumah-umum-form.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/permukiman-ui.css') ?>">

<div class="main-panel permukiman-theme">
		<div class="content rumah-form-page permukiman-ui">
			<div class="container-fluid">
				 <div class="page-header mb-4">

                    <?php $this->load->view('_partials/permukiman_hero', [

                        'title' => 'Tambah Profil Kawasan Kumuh',

                        'icon' => 'la-map-marker',

                    ]); ?>

				<div class="row">

                <div class="col-12">
<div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-map-marker" aria-hidden="true"></i><h2>Lokasi Kawasan</h2>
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
							
           <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-clipboard" aria-hidden="true"></i><h2>Data Kawasan</h2>
                    </div>

                <div class="card-body">
                                <form id="formKumuh">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  

                                        <div class="form-group row">
                                      
                                            <label for="nama_kawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_kawasan" placeholder="Nama Kawasan"  name="nama_kawasan" >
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
                                                <!-- <option value="<?=$rumah[0]->id_desa ?>" selected><?=$rumah[0]->nama_desa ?></option>  -->
                                            </select>
                                        
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="luas_kelurahan" class="col-sm-4 col-form-label">Luas Kelurahan (Ha)</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="luas_kelurahan"  name="luas_kelurahan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_penduduk" class="col-sm-4 col-form-label">Jumlah Penduduk</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_penduduk"  name="jumlah_penduduk">
                                            </div>
                                        </div>
                                        
                                       
                                        
                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                       
                                        <div class="form-group row">
                                            <label for="akses_aman_air_minum" class="col-sm-4 col-form-label">Lat</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="lat"  name="lat">
                                            </div>
                                        </div>   
                                        <div class="form-group row">
                                            <label for="kebutuhan_air_minum" class="col-sm-4 col-form-label">Longi</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="lng"  name="lng">
                                            </div>
                                        </div>   

                                   
                                </div>
								</div>
							</div>
						</div>
                         <div class="action-area permukiman-actions">

                            <button type="button" class="btn-modern button-edit btn btn-primary btn-sm permukiman-save"  id="btnSimpan"  > <i class="fa fa-save"> </i> Simpan</button>

                        </div>

                    </div>
                                        

                    </form> 
                </div>
            </div>
        </div>
    </div>



<script>

$(document).ready(()=>{
    
        setInterval(function(){
            $("*").each(function() {
                if ($(this).css("zIndex") == 100) {
                    $(this).css("zIndex", "-100");
                }
            })}
        , 10);
        
    initMap()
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

$('#btnSimpan').click(function(e){
    e.preventDefault()
        
    //validasi 

    const nama_kawasan = $('#nama_kawasan').val().length;
    const luas_kelurahan =   $('#luas_kelurahan').val().length;
    const jumlah_penduduk = $('#jumlah_penduduk').val().length;

    const lng = $('#lng').val().length;
    const lat = $('#lat').val().length;


    const idKec = $('#idKec').val();	
    const idDesa = $('#idDesa').val();	
      
      
    if (nama_kawasan == 0 ) {				
              showError('isi nama kawasan')
              return false;
      }
      
      
      if (idKec == null ) {				
              showError('pilih kecamatan')
              return false;
      }
      if (idDesa == null ) {				
              showError('pilih desa')
              return false;
      }
      
      if (luas_kelurahan == 0 ) {				
              showError('isi luas kelurahan')

              return false;
      }
      if (jumlah_penduduk == 0 ) {				
              showError('isi jumlah penduduk')

              return false;
      }
    

      var data = new FormData($('#formKumuh')[0]);



        $.ajax({
                url: '<?= base_url('permukiman/simpanPerencanaanProfil') ?>',
                type: 'POST',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',

                beforeSend: function () {

                    $('#btnSimpan')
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
                         location.href = resp.redirect;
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

                $('#btnSimpan')
                    .prop('disabled', false)
                    .html(`
                        <i class="fa fa-save"></i>
                        Simpan
                    `);

            });

 

    
    
  });


let map;
let marker = null;

function initMap() {

    // koordinat awal
    let lat = 0.34175354960496535;
    let lng = 101.02739911929599;

    // hapus map lama jika ada
    if (map) {
        map.remove();
    }

    // buat map
    map = L.map('map').setView([lat, lng], 13);

    // Satellite Esri
    const esri = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            maxZoom: 19,
            attribution: '&copy; Esri'
        }
    ).addTo(map);
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': esri });

    // klik peta
    map.on('click', function (e) {
        placeMarker(e.latlng);
    });

}

function placeMarker(location) {

    if (marker) {

        marker.setLatLng(location);

    } else {

        marker = L.marker(location, {
            draggable: true
        }).addTo(map);

        marker.on('dragend', function (e) {

            let pos = e.target.getLatLng();

            $('#lat').val(pos.lat);
            $('#lng').val(pos.lng);

        });

    }

    $('#lat').val(location.lat);
    $('#lng').val(location.lng);

}

</script>

