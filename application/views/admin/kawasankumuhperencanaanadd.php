<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>

<script src="<?= base_url('assets/js/perkim-basemaps.js?v=3') ?>"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>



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

                                'title' => 'Tambah Lokasi Kumuh ' . $rumah[0]->nama_kawasan,

                                'icon' => 'la-map-marker',

                            ]); ?>

				<div class="row">
                <div class="col-12">

                <div class="row">

    <div class="col-lg-6">

<div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-map-marker" aria-hidden="true"></i><h2>Lokasi Kawasan</h2>
                    </div>

            <div class="card-body p-2">
                <div id="map"
                     style="height:350px;border-radius:10px;">
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-6">

       <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-camera" aria-hidden="true"></i><h2>Foto Lokasi</h2>
                    </div>

            <div class="card-body p-2">

                <!-- carousel sebelum -->
<div id="sebelum" class="carousel slide permukiman-media" data-ride="carousel" id="slidegambar1">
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


</div>

                        
           <div class="modern-card">
                    <div class="modern-card-header">
                        <i class="la la-clipboard" aria-hidden="true"></i><h2>Data Kawasan</h2>
                    </div>

                <div class="card-body">
								<div class="card-body">
                                <form id="formKumuh" enctype="multipart/form-data">
                                <div class="row register-form">
                                <div class="col-md-6">
                                  

                                        <div class="form-group row">
                                        
                                            <label for="nama_kawasan" class="col-sm-4 col-form-label">Nama Kawasan</label>
                                            <div class="col-sm-8">
                                             <input type="hidden" id="vertices" name="vertices">
                                            <input type="hidden" class="form-control" id="id_kawasan" value="<?=$rumah[0]->id_kawasan?>" readonly  name="id_kawasan" >
                                            <input type="text" class="form-control" id="nama_kawasan" value="<?=$rumah[0]->nama_kawasan?>" readonly  name="nama_kawasan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
          
                                            <label for="nama_kecamatan" class="col-sm-4 col-form-label">Kecamatan</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_kecamatan" value="<?=$rumah[0]->nama_kecamatan?>" readonly  name="nama_kecamatan" >
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                   
                                            <label for="nama_desa" class="col-sm-4 col-form-label">Nama Desa</label>
                                            <div class="col-sm-8">
                                            <input type="text" class="form-control" id="nama_desa" value="<?=$rumah[0]->nama_desa?>" readonly  name="nama_desa" >
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="deliniasi_kumuh" class="col-sm-4 col-form-label">Deliniasi Kumuh</label>
                                            <div class="col-sm-8">
                                            <input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control" id="deliniasi_kumuh"  name="deliniasi_kumuh">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="idDeliniasi" class="col-sm-4 col-form-label">Jumlah Jiwa & KK</label>
                                            <div class="col-sm-4">
                                                <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_jiwa"  name="jumlah_jiwa">
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_kk"  name="jumlah_kk">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_mbr" class="col-sm-4 col-form-label"> Jumlah MBR</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="jumlah_mbr"  name="jumlah_mbr">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="luas" class="col-sm-4 col-form-label"> Luas</label>
                                            <div class="col-sm-8">
                                            <input type="number" class="form-control" id="luas"  name="luas">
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
                                        <hr class="mt-1 mb-3"/>
                                        <div class="form-group row">
                                            <label for="jumlah_bangunan" class="col-sm-4 col-form-label">Jumlah Bangunan</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_bangunan"  name="jumlah_bangunan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jumlah_rtlh" class="col-sm-4 col-form-label">Jumlah RLTH</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jumlah_rtlh"  name="jumlah_rtlh">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="bangunan_tidak_teratur" class="col-sm-4 col-form-label">Bangunan tidak teratur</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="bangunan_tidak_teratur"  name="bangunan_tidak_teratur">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="kepadatan_bangunan" class="col-sm-4 col-form-label">Kepadatan bangunan</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="kepadatan_bangunan"  name="kepadatan_bangunan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="bangunan_tidak_sesuai_teknik" class="col-sm-4 col-form-label">Bangunan tidak sesuai persyaratan teknik</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="bangunan_tidak_sesuai_teknik"  name="bangunan_tidak_sesuai_teknik">
                                            </div>
                                        </div>
                                        <hr class="mt-1 mb-3"/>   
                                        <div class="form-group row">
                                            <label for="panjang_jalan" class="col-sm-4 col-form-label">Pajang Jalan Eksisting</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="panjang_jalan"  name="panjang_jalan">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_ideal" class="col-sm-4  col-form-label">Jalan Ideal</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jalan_ideal"  name="jalan_ideal">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_takterlayani" class="col-sm-4 col-form-label">Jalan tidak terlayani</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jalan_takterlayani"  name="jalan_takterlayani">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jalan_rusak" class="col-sm-4 col-form-label">Jalan rusak/kondisi buruk</label>
                                            <div class="col-sm-8">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="jalan_rusak"  name="jalan_rusak">
                                            </div>
                                        </div>     

                                        
                                </div>  
                                                                            
                                <div class="col-md-6">
                                        
                                        <div class="form-group row">
                                            <label for="akses_aman_air_minum" class="col-sm-5 col-form-label">Akses aman air minum tidak tersedia</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="akses_aman_air_minum"  name="akses_aman_air_minum">
                                            </div>
                                        </div>   
                                        <div class="form-group row">
                                            <label for="kebutuhan_air_minum" class="col-sm-5 col-form-label">kebutuhan air minum minimal setiap individu tidak terpenuhi</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="kebutuhan_air_minum"  name="kebutuhan_air_minum">
                                            </div>
                                        </div>   
                                        <hr class="mt-1 mb-3"/>
                                        <div class="form-group row">
                                            <label for="panjang_drainase" class="col-sm-5  col-form-label">Panjang Drainase Eksisting</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="panjang_drainase"  name="panjang_drainase">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_ideal" class="col-sm-5  col-form-label">Drainase Ideal</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="drainase_ideal"  name="drainase_ideal">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_tidak_terlanyani" class="col-sm-5  col-form-label">Drainase tidak terlayani</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="drainase_tidak_terlanyani"  name="drainase_tidak_terlanyani">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="drainase_rusak" class="col-sm-5  col-form-label">Drainase rusak/kondisi buruk</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="drainase_rusak"  name="drainase_rusak">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="luas_genangan" class="col-sm-5  col-form-label">Luas Kawasan terkena Genangan</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="luas_genangan"  name="luas_genangan">
                                            </div>
                                        </div>    
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="tidak_terakses_pengolahan_sampah" class="col-sm-5  col-form-label">Tidak terakases pengolahan sampah sesuai standar teknis</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="tidak_terakses_pengolahan_sampah"  name="tidak_terakses_pengolahan_sampah">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sapras_pengolahan_sampah" class="col-sm-5  col-form-label">dengan Sapras pengolahan sampah tidak sesuai persyaratan teknis</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="sapras_pengolahan_sampah"  name="sapras_pengolahan_sampah">
                                            </div>
                                        </div>                
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="air_limbah_tidak_standar" class="col-sm-5  col-form-label">Tidak terakases sistem air limbah sesuai standar teknis</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="air_limbah_tidak_standar"  name="air_limbah_tidak_standar">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="sapras_air_limbah_tidak_sesai" class="col-sm-5  col-form-label">dengan Sapras Air limbah tidak sesuai dengan persyaratan teknis</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="sapras_air_limbah_tidak_sesai"  name="sapras_air_limbah_tidak_sesai">
                                            </div>
                                        </div>         
                                        <hr class="mt-1 mb-3"/>           
                                        <div class="form-group row">
                                            <label for="sarana_proteksi_kebakaran" class="col-sm-5  col-form-label">Bangunan tidak terlayani prasarana proteksi kebakaran</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="sarana_proteksi_kebakaran"  name="sarana_proteksi_kebakaran">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="prasarana_proteksi_kebakaran" class="col-sm-5  col-form-label">Bangunan tidak terlayani sarana proteksi kebakaran</label>
                                            <div class="col-sm-7">
                                            <input type="number" oninput="this.value = this.value.toUpperCase()" class="form-control" id="prasarana_proteksi_kebakaran"  name="prasarana_proteksi_kebakaran">
                                            </div>
                                        </div>      
                                        <hr class="mt-1 mb-3"/>     

                                        
                                        
                                        
                                    </div>
                           
                      
                                   
                                </div>
								</div>
                                
							</div>

                            
						</div>
                     <div class="action-area permukiman-actions">

                                            <button type="submit" class="btn-modern btn btn-danger pull-right mt-2 mb-2 btn-sm  permukiman-save" id="btnSimpan"  ><i class="fas fa-save"></i> Simpan</button>
                                        </div>
      </form>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade housing-list-modal permukiman-modal" id="modalUpdatePhoto"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-primary" id="layak">
					<h6 class="modal-title judulRumah">Uploud Foto Lokasi </h6>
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
                                                <input type="file"  class="form-control form-control-sm" id="foto1" name="foto1" onchange="encodeImageFileAsURL(this)" accept="image/*" >
                                               
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="lng" class="col-sm-3 col-form-label">Gambar 2</label>
                                            <div class="col-sm-9">
                                                <div class="mb-3">
                                                <input type="file"  class="form-control form-control-sm" id="foto2" name="foto2" onchange="encodeImageFileAsURL(this)"  accept="image/*" >
                                               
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
let map;
let marker;
let drawnItems;

$(document).ready(()=>{
    
        setInterval(function(){
        $("*").each(function() {
            if ($(this).css("zIndex") == 100) {
                $(this).css("zIndex", "-100");
            }
        })}
    , 10);

    
    getData();
        
    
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


function getData() {  

    $.ajax({
        url: '<?= base_url('permukiman/getWilayahid') ?>',
        method: 'POST',
        data: {'id':'<?=$rumah[0]->id_kawasan?>'},
        dataType: 'JSON',
        beforeSend: () => {

            // $('#btnSimpan').attr('disabled', 'disabled');
        }
    }).done(resp => {

        data = resp.data;

        if(data) {
            initMap(data);
        } else {
            // initMapKosong();
            initMapDraw();
        }
        


    });

}

function initMapDraw() {
    
    if (map) {
        map.remove();
    }

    map = L.map('map').setView([ <?= $rumah[0]->lat ?>, <?= $rumah[0]->lng ?>], 18);

    const esri = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Esri'
        }
    ).addTo(map);
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': esri });

    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    let drawControl = new L.Control.Draw({
        draw: {
            polygon: true,
            rectangle: false,
            circle: false,
            marker: false,
            polyline: false,
            circlemarker: false
        },
        edit: {
            featureGroup: drawnItems
        }
    });

    map.addControl(drawControl);

    map.on(L.Draw.Event.CREATED, function (e) {

        let layer = e.layer;

        drawnItems.addLayer(layer);

         savePolygon(layer);
    });

    map.on('click', function (e) {
        placeMarker(e.latlng);
    });
}

function initMap(data) {

    if (map) {
        map.remove();
    }

    map = L.map('map').setView([ <?= $rumah[0]->lat ?>, <?= $rumah[0]->lng ?>], 18);

    const esri = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Esri'
        }
    ).addTo(map);
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': esri });

    drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    for (let j = 0; j < data.length; j++) {

        let polygon_coords_str = data[j].polygon;

        if (polygon_coords_str) {

            polygon_coords_str = polygon_coords_str.substring(
                1,
                polygon_coords_str.length - 1
            );

            polygon_coords_str = polygon_coords_str.split('),(');

            let polygon_coords = [];

            for (let i = 0; i < polygon_coords_str.length; i++) {

                let parts = polygon_coords_str[i].split(',');

                polygon_coords.push([
                    parseFloat(parts[0]),
                    parseFloat(parts[1])
                ]);
            }

            let polygon = L.polygon(polygon_coords, {
                color: '#FF0000',
                weight: 1,
                fillOpacity: 0.35
            }).addTo(map);

            drawnItems.addLayer(polygon);
        }
    }

    let drawControl = new L.Control.Draw({
        draw: {
            polygon: true,
            rectangle: false,
            circle: false,
            marker: false,
            polyline: false,
            circlemarker: false
        },
        edit: {
            featureGroup: drawnItems
        }
    });

    map.addControl(drawControl);

    map.on(L.Draw.Event.CREATED, function (e) {

        let layer = e.layer;

        drawnItems.addLayer(layer);

        savePolygon(layer);

    });

    map.on(L.Draw.Event.EDITED, function (e) {

        e.layers.eachLayer(function (layer) {
            savePolygon(layer);
        });
        
    });

    map.on('click', function (e) {
        placeMarker(e.latlng);
    });
}

function savePolygon(layer){

    let latlngs = layer.getLatLngs()[0];

    let polygon = latlngs
        .map(p => `(${p.lat},${p.lng})`)
        .join(',');

    $('#vertices').val(polygon);

    console.log(polygon);
}

function placeMarker(latlng) {

    if (marker) {
        marker.setLatLng(latlng);
    } else {
        marker = L.marker(latlng).addTo(map);
    }

    $('#lat').val(latlng.lat);
    $('#lng').val(latlng.lng);
    
}

$(document).on("submit","#formKumuh",function(event){
     event.preventDefault();
    //validasi 

      var deliniasi_kumuh = $('#deliniasi_kumuh').val().length;
      var luas = $('#luas').val().length;
      var jumlah_jiwa = $('#jumlah_jiwa').val();
      var jumlah_kk = $('#jumlah_kk').val().length;
      var jumlah_mbr = $('#jumlah_mbr').val().length;
      var vertices = $('#vertices').val().length;

      if (deliniasi_kumuh == 0 ) {				
            showError('isi deliniasi ')
              return false;
      }
      if (jumlah_jiwa == 0 ) {				
              showError('isi jumlah jiwa')
              return false;
      }
      if (jumlah_kk == 0 ) {				
              showError('isi jumlah kk')
              return false;
      }
      if (luas == 0 ) {				
              showError('isi luas')
              return false;
      }
      
      if (jumlah_mbr == 0) {				
              showError('isi jumlah MBR')
              return false;
      }
      if (vertices == 0) {				
            showError('Peta belum digambar, silahkan gambar area kumuh terlebih dahulu')
            return false;
      }

      
        const formKumuh = document.getElementById('formKumuh');
        const dataKumuh = new FormData(formKumuh);
        
        const formUploadFoto = document.getElementById('formUploadFoto');
        const dataFoto = new FormData(formUploadFoto);
        
        const gabungan = new FormData();
        
        for (const [key, value] of dataKumuh.entries()) {
          gabungan.append(key, value);
        }
        
        for (const [key, value] of dataFoto.entries()) {
          gabungan.append(key, value);
        }
        

        
            // console.log('===== FORM DATA =====');
            // for (let pair of gabungan.entries()) {
            //     if (pair[1] instanceof File) {
            //         console.log(
            //             pair[0],
            //             'FILE →',
            //             pair[1].name,
            //             pair[1].size,
            //             pair[1].type
            //         );
            //     } else {
            //         console.log(pair[0], pair[1]);
            //     }
            // }
    

            $.ajax({
                url: '<?= base_url('permukiman/simpanPerencanaan') ?>',
                type: 'POST',
                data: gabungan,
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
                         location.href = '<?= base_url('Permukiman/perencanaan/') ?>';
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


</script>

