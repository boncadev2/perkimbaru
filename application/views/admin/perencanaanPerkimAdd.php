
<link rel="stylesheet" href="https://code.jquery.com/ui/1.9.1/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.9.1/jquery-ui.js"></script>
<script src="https://cdn.tiny.cloud/1/yo83nlbo5z3yarw4juu3s66qglisz7mrug0ec03724w9awd4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>


<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css"/>

<script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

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
		<div class="content">
			<div class="container-fluid">
				 <div class="page-header mb-4">
            <h5 class="mb-1 ml-4    ">
              
                Perencanaan Perkim
            </h5>

    

        <div class="card-body p-4">

            <form id="formrencana" enctype="multipart/form-data">

                <input type="hidden" id="vertices" name="vertices">

                <div class="row g-4">

                    <!-- DATA DOKUMEN -->
                    <div class="col-lg-6">

                        <div class="card border-0 bg-light rounded-4">
                        <div class="modern-card">
                            <div class="modern-card-header">
                               Informasi Dokumen
                            </div>

                                <div class="mb-3">
                                    <label for="nama" class="col-sm-4 col-form-label"> Nama Dokumen</label>
                    
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama_dokumen"
                                        name="nama_dokumen">
                                </div>

                                <div class="mb-3">
                                    <label for="nama" class="col-sm-4 col-form-label"> 
                                        Jenis Dokumen
                                    </label>

                                    <select
                                        class="form-select form-select-lg form-control"
                                        id="jenis_dokumen"
                                        name="jenis_dokumen">

                                        <option value="">
                                            Pilih Jenis Dokumen
                                        </option>

                                        <option value="Perumahan">
                                            Perumahan
                                        </option>

                                        <option value="Permukiman">
                                            Permukiman
                                        </option>

                                        <option value="SK Kawasan">
                                            SK Kawasan
                                        </option>

                                    </select>
                                </div>

                                <div id="dynamic-fields"></div>

                                <div class="mb-3 ">
                                     <label for="nama" class="col-sm-4 col-form-label">
                                        Tahun
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control ml-2 mr-2"
                                        id="tahun"
                                        name="tahun" >
                                </div>
                                

                            </div>
                        </div>

                    </div>

                    <!-- INFO KAWASAN -->
                    <div class="col-lg-6">

                        <div class="card border-0 bg-light rounded-4">
                             <div class="modern-card">
                            <div class="modern-card-header">
                               Informasi Kawasan
                            </div>

                                <div class="mb-3">
                                    <label for="nama" class="col-sm-4 col-form-label">
                                        Nama Desa
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama_desa"
                                        name="nama_desa">
                                </div>

                                <div class="mb-3">
                                    <label for="nama" class="col-sm-4 col-form-label">
                                        Luas Kawasan
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control p-2"
                                        id="luas"
                                        name="luas">
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- DESKRIPSI -->
                    <div class="col-12">

                        <div class="card border-0 bg-light rounded-4">
                            <div class="card-body">

                                <h6 class="fw-bold mb-3">
                                    Deskripsi Dokumen
                                </h6>

                                <textarea
                                    id="deskripsi"
                                    name="deskripsi"
                                    class="form-control"
                                    rows="6"></textarea>

                            </div>
                        </div>

                    </div>

                    <!-- PETA -->
                    <div class="col-12">

                        <div class="card border-0 shadow-sm rounded-4">

                            <div class="card-header bg-white">
                                <h6 class="mb-0">
                                    Peta Delineasi Kawasan
                                </h6>
                            </div>

                            <div class="card-body p-2">

                                <div
                                    id="map"
                                    style="height:500px;border-radius:15px;">
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- DOKUMEN -->
                    <div class="col-lg-6">

                        <div class="card border-0 bg-light rounded-4">
                            <div class="card-body">

                                <h6 class="fw-bold mb-3">
                                    Lampiran Dokumen
                                </h6>

                                <div id="input0"></div>

                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    onclick="tambahLampiran()">

                                    <i class="fas fa-plus"></i>
                                    Tambah File

                                </button>

                            </div>
                        </div>

                    </div>

                    <!-- FOTO -->
                    <div class="col-lg-6">

                        <div class="card border-0 bg-light rounded-4">

                            <div class="card-body">

                                <h6 class="fw-bold mb-3">
                                    Dokumentasi Foto
                                </h6>

                                <div class="row g-3">

                                    <div class="row g-3">

    <div class="col-md-6">
        <input type="file" class="form-control image-upload" name="foto1">
        <div class="preview-container mt-2"></div>
    </div>

    <div class="col-md-6">
        <input type="file" class="form-control image-upload" name="foto2">
        <div class="preview-container mt-2"></div>
    </div>

    <div class="col-md-6">
        <input type="file" class="form-control image-upload" name="foto3">
        <div class="preview-container mt-2"></div>
    </div>

    <div class="col-md-6">
        <input type="file" class="form-control image-upload" name="foto4">
        <div class="preview-container mt-2"></div>
    </div>

</div>

                                </div>

                            </div>

                        </div>

                    </div>



                </div>

         
                    <!-- BUTTON -->
                   <div class="action-area">

                        <button
                            type="submit"
                            id="btnSimpan"
                            class="btn btn-primary btn-lg rounded-3 px-5">

                            <i class="fas fa-save me-2"></i>
                            Simpan Data

                        </button>

                    </div>
                       </form>
        </div>

    </div>

</div>
			</div>
        </div>


<script>

let counter = 0;

function tambahLampiran() {

    counter++;

   $('#input0').append(`
<div class="row mb-3 file-item">

    <div class="col-md-5">
        <input
            type="text"
            name="namaberkas[]"
            class="form-control"
            placeholder="Nama File">
    </div>

    <div class="col-md-6">
        <input
            type="file"
            accept="application/pdf"
            name="berkaspdf[]"
            class="form-control">
    </div>

    <div class="col-md-1">
        <button
            type="button"
            class="btn btn-danger remove-file">
            <i class="fas fa-trash"></i>
        </button>
    </div>

</div>
`);

}

$(document).on('click', '.remove-file', function () {

    $(this).closest('.file-item').remove();

});

$(document).ready(()=>{
    
        setInterval(function(){
        $("*").each(function() {
            if ($(this).css("zIndex") == 100) {
                $(this).css("zIndex", "-100");
            }
        })}
    , 10);
    
    
    initMap();
  

});


let map;
let drawnItems;

function initMap(){
    
    var satellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
    );

    var labels = L.tileLayer(
        'https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}'
    );

    map = L.map('map').setView(
        [0.34175354960496535,101.02739911929599],
        13
    );

    const streets = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap contributors</a>'
    });
    const satelliteWithLabels = L.layerGroup([satellite, labels]).addTo(map);
    L.control.layers(PerkimBasemaps.withGoogle({
        'Peta Satelit (Esri)': satelliteWithLabels,
        'Peta Jalan (OpenStreetMap)': streets
    })).addTo(map);

    drawnItems = new L.FeatureGroup();

    map.addLayer(drawnItems);

    let drawControl = new L.Control.Draw({

        draw:{

            polyline:false,
            rectangle:false,
            circle:false,
            marker:false,
            circlemarker:false

        },

        edit:{
            featureGroup: drawnItems
        }

    });

    map.addControl(drawControl);

    map.on(L.Draw.Event.CREATED,function(e){

        drawnItems.clearLayers();

        let layer = e.layer;

        drawnItems.addLayer(layer);

        savePolygon(layer);

    });

    map.on('draw:edited',function(e){

        e.layers.eachLayer(function(layer){

            savePolygon(layer);

        });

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

function showError(text) {
        Swal.fire({
        icon: "error",
        text: text,
        });
}

$('#jenis_dokumen').on('change', function () {

    let jenis = $(this).val();

    if (jenis === 'SK Kawasan') {

        $('#dynamic-fields').html(`

            <div class="mb-3">
                <label class="form-label">
                    Nama Kawasan
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="nama_kawasan"
                    name="nama_kawasan">
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nomor SK
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="no_sk"
                    name="no_sk">
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Potensi
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="potensi"
                    name="potensi">
            </div>

        `);

    } else {

        $('#dynamic-fields').html('');

    }

});




$(document).on('change', '.image-upload', function () {

    let file = this.files[0];

    if (!file) return;

    let reader = new FileReader();

    reader.onload = (e) => {

        $(this)
            .closest('.col-md-6')
            .find('.preview-container')
            .html(`
                <img
                    src="${e.target.result}"
                    class="img-fluid rounded border shadow-sm"
                    style="max-height:150px">
            `);

    };

    reader.readAsDataURL(file);

});




$("#tahun").datepicker({ dateFormat: 'yy' });

  tinymce.init({
    selector: "textarea",
     plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
    setup: function (editor) {
        editor.on('change', function () {
            editor.save();
        });
    }
});  


$('#formrencana').on('submit', function(e){
        e.preventDefault();

    let nama_dokumen = $('#nama_dokumen').val();

    if (!nama_dokumen) {
        showError('Nama dokumen harus diisi');
        return;
    }



    let btn = $('#btnSimpan');

    btn.prop('disabled', true);

    btn.html(`
        <span class="spinner-border spinner-border-sm"></span>
        Menyimpan...
    `);

    let formData = new FormData(this);

    $.ajax({

        url: "<?= base_url('perencanaanPerkim/simpanPerencanaan') ?>",

        type: "POST",

        data: formData,

        processData: false,

        contentType: false,

        cache: false,

        success: function(resp){

            let o = JSON.parse(resp);

            if(o.success){

                Swal.fire({
                    icon:'success',
                    title:'Berhasil',
                    text:'Data berhasil disimpan',
                    timer:1500,
                    showConfirmButton:false
                });

                window.location.href = o.redirect;

            }else{

                btn.prop('disabled', false);

                btn.html(`
                    <i class="fas fa-save me-2"></i>
                    Simpan Data
                `);

                Swal.fire({
                    icon:'error',
                    title:'Gagal',
                    text:'Data gagal disimpan'
                });
            }

        },

        error:function(){

            btn.prop('disabled', false);

            btn.html(`
                <i class="fas fa-save me-2"></i>
                Simpan Data
            `);

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Terjadi kesalahan server'
            });

        }

    });

});

</script>






