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
    .perkim-detail-page { color: #18212f; }
    .perkim-detail-hero, .perkim-detail-page .card, .perkim-detail-actions { background: #fff; border: 1px solid #e7edf3 !important; border-radius: 8px !important; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
    .perkim-detail-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 22px 24px; margin-bottom: 18px; }
    .perkim-detail-title { display: flex; align-items: center; gap: 14px; }
    .perkim-detail-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; color: #fff; background: #0f766e; border-radius: 8px; font-size: 23px; }
    .perkim-detail-title h5 { margin: 0 0 4px; color: #18212f; font-size: 18px; font-weight: 600; }
    .perkim-detail-title p { margin: 0; color: #64748b; font-size: 13px; }
    .perkim-detail-back { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 12px; color: #475569; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; text-decoration: none !important; }
    .perkim-detail-back:hover { color: #0f766e; border-color: #5eead4; }
    .perkim-detail-body { padding: 0; }
    .perkim-detail-page .row.g-4 { margin: 0 -9px; }
    .perkim-detail-page .row.g-4 > [class*='col-'] { padding: 0 9px 18px; }
    .perkim-detail-page .card { height: 100%; overflow: hidden; background: #fff !important; }
    .perkim-detail-page .modern-card { padding: 0 20px 20px; }
    .perkim-detail-page .modern-card-header, .perkim-detail-page .card-header { margin: 0 -20px 18px; padding: 17px 20px; color: #243447; background: #fff !important; border-bottom: 1px solid #e7edf3 !important; font-size: 14px; font-weight: 600; }
    .perkim-detail-page .card-header { margin: 0; }
    .perkim-detail-page .card-body { padding: 20px; }
    .perkim-detail-page label { margin-bottom: 6px; color: #64748b; font-size: 11px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; }
    .perkim-detail-page .form-control { min-height: 38px; color: #243447; border-color: #cbd5e1; border-radius: 6px; font-size: 14px; }
    .perkim-detail-page .form-control:disabled, .perkim-detail-page .form-control[readonly] { color: #475569; background: #f8fafc; border-color: #e2e8f0; }
    .perkim-detail-page #des { display: block; color: #475569; font-size: 14px; line-height: 1.7; overflow-wrap: anywhere; }
    .perkim-detail-page #deskripsi { width: 100%; min-height: 220px; border: 1px solid #cbd5e1; border-radius: 6px; }
    #map { width: 100%; height: 500px; border: 1px solid #e2e8f0; border-radius: 6px; }
    .perkim-detail-page .file-item { gap: 10px; margin-bottom: 8px !important; padding: 12px !important; border: 1px solid #e2e8f0 !important; border-radius: 6px !important; background: #f8fafc; }
    .perkim-detail-page .file-item a { color: #0f766e; font-size: 13px; font-weight: 600; overflow-wrap: anywhere; }
    .perkim-detail-page .btnAddLampiran { min-height: 36px; color: #0f766e; border-color: #99f6e4; border-radius: 6px; }
    .perkim-detail-page #carouselExampleControls { overflow: hidden; border-radius: 6px; background: #f1f5f9; }
    .perkim-detail-page #carouselExampleControls img { width: 100%; height: 340px; object-fit: cover; }
    .perkim-detail-page .carousel-control-prev, .perkim-detail-page .carousel-control-next { width: 46px; opacity: 1; }
    .perkim-detail-page .carousel-control-prev-icon, .perkim-detail-page .carousel-control-next-icon { width: 30px; height: 30px; padding: 8px; border-radius: 50%; background-color: rgba(15, 23, 42, .62); background-size: 45%; }
    .perkim-detail-actions { display: flex; justify-content: flex-end; gap: 8px; margin: 0; padding: 12px 20px; }
    .perkim-detail-actions .btn { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 13px; border-radius: 6px; font-size: 13px; }
    .perkim-detail-actions #btnEdit { color: #fff; background: #0f766e; border-color: #0f766e; }
    @media (max-width: 767px) { .perkim-detail-hero { align-items: flex-start; flex-direction: column; padding: 18px; } .perkim-detail-page .row.g-4 { margin: 0; } .perkim-detail-page .row.g-4 > [class*='col-'] { padding: 0 0 14px; } #map { height: 320px; } .perkim-detail-page #carouselExampleControls img { height: 240px; } .perkim-detail-actions { justify-content: stretch; } .perkim-detail-actions .btn { flex: 1; justify-content: center; padding: 0 8px; } }
</style>

<?php 
if($this->session->userdata('isLogin') != TRUE ) {  
   redirect('web');
}
?>


<div class="main-panel">
		<div class="content perkim-detail-page">
			<div class="container-fluid">
				 <section class="perkim-detail-hero">
                    <div class="perkim-detail-title"><span class="perkim-detail-title-icon"><i class="la la-map-o"></i></span><div><h5>Detail Perencanaan Perkim</h5><p>Tinjau dokumen, kawasan, peta delineasi, dan lampiran.</p></div></div>
                    <a class="perkim-detail-back" href="<?= base_url('PerencanaanPerkim') ?>"><i class="la la-arrow-left"></i> Kembali</a>
                </section>

        <div class="perkim-detail-body">

            <form id="formrencana" enctype="multipart/form-data">

                <input type="hidden" id="vertices" name="vertices" value="<?= $rumah[0]->polygon?>">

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
                                        type="hidden"
                                        name="id_perencanaan"
                                        value="<?=$rumah[0]->id_perencanaan?>">

                                    <input
                                        type="text"
                                        class="form-control form-control-lg"
                                        id="nama_dokumen"
                                        name="nama_dokumen"
                                        value="<?=$rumah[0]->nama_dokumen?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="jenis_dokumen" class="col-sm-4 col-form-label">
                                        Jenis Dokumen
                                    </label>
                                   
                                    <select
                                        class="form-select form-control form-control-lg"
                                        id="jenis_dokumen"
                                        name="jenis_dokumen" disabled>

                                        <option value="">Pilih Jenis Dokumen</option>

                                        <option value="Perumahan"
                                            <?=$rumah[0]->jenis_dokumen=='Perumahan'?'selected':''?>>
                                            Perumahan
                                        </option>

                                        <option value="Permukiman"
                                            <?=$rumah[0]->jenis_dokumen=='Permukiman'?'selected':''?>>
                                            Permukiman
                                        </option>

                                        <option value="SK Kawasan"
                                            <?=$rumah[0]->jenis_dokumen=='SK Kawasan'?'selected':''?>>
                                            SK Kawasan
                                        </option>

                                    </select>
                                </div>

                                <div id="dynamic-fields"></div>

                                <div class="mb-3">
                                    <label for="tahun" class="col-sm-4 col-form-label">
                                        Tahun
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control" 
                                        id="tahun"
                                        name="tahun" disabled value="<?=$rumah[0]->tahun?>">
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
                                    <label for="nama_desa" class="col-sm-4 col-form-label">
                                        Nama Desa
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control "
                                        id="nama_desa"
                                        name="nama_desa" value="<?=$rumah[0]->nama_desa?>" disabled>
                                </div>

                                <div class="mb-3">
                                    <label for="luas" class="col-sm-4 col-form-label">
                                        Luas Kawasan
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="luas"
                                        name="luas" value="<?=$rumah[0]->luas?>" disabled>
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
                                 <span id="des"><?=$rumah[0]->deskripsi?></span>
                                <textarea style="min-width: 100%" id="deskripsi" name="deskripsi" disabled><?=$rumah[0]->deskripsi?></textarea>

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

                            
                                    <?php foreach($lampiran as $lp): ?>

                                        <div
                                            class="d-flex justify-content-between align-items-center border rounded-3 p-3 mb-2 file-item">

                                            <div>

                                                <i class="fas fa-file-pdf text-danger"></i>

                                                <a
                                                    href="<?=base_url('apigis/images/'.$lp->file_berkas)?>"
                                                    target="_blank">

                                                    <?=$lp->nama_berkas?>

                                                </a>

                                            </div>

                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm remove-file" disabled
                                                data-id="<?=$lp->id?>">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </div>

                                    <?php endforeach ?>

                                <div id="input0"></div>

                                <button
                                    type="button"
                                    class="btn btn-outline-primary btnAddLampiran"
                                    onclick="tambahLampiran()" disabled>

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
                                                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                                                    <div id="slidenya">
                                                        <div class="carousel-inner" >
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

                                                                <img class="d-block w-100 " id="outputgambar"  src="<?=$imgSrc?>" width="500" height="350" alt="First slide">
                                                                <input type="file" id="foto1" name="foto1" style="display: none;" onchange="encodeImageFileAsURL(this)" />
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
                                                                <img class="d-block w-100 "  id="outputgambar2" src="<?=$imgSrc2?>" width="500" height="350" alt="Second slide">
                                                                <input type="file" id="foto2" name="foto2" style="display: none;"  onchange="encodeImageFileAsURL(this)" accept="image/*" />
                                                            </div>
                                                            <div class="carousel-item">
                                                                <?php
                                                                    $fotoPath = 'apigis/images/' . $rumah[0]->foto2;
                                                                    $fullPath = FCPATH . $fotoPath; // Path absolut ke file di server
                                                                    
                                                                    if (file_exists($fullPath) && !empty($rumah[0]->foto2)) {
                                                                        $imgSrc3 = base_url($fotoPath);
                                                                    } else {
                                                                        $imgSrc3 = base_url('assets/img/rumah/noimage.jpeg'); // Gambar default
                                                                    }
                                                                ?>
                                                                <img class="d-block w-100 "  id="outputgambar3" src="<?=$imgSrc3?>" width="500" height="350" alt="Third slide">
                                                                <input type="file" id="foto3" name="foto3" style="display: none;" onchange="encodeImageFileAsURL(this)" accept="image/*" />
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
                                                                <img class="d-block w-100 "  id="outputgambar4" src="<?=$imgSrc4?>" width="500" height="350" alt="Third slide">
                                                                <input type="file" id="foto4" name="foto4" style="display: none;" onchange="encodeImageFileAsURL(this)" accept="image/*" />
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

                    <!-- BUTTON -->
                    

                </div>

                <div class="row mt-4 perkim-detail-actions">

                    <div class="col-12 d-flex justify-content-end gap-2">
                    <?php if (cekAkses(37, 'is_update')) : ?>                                    
                        <button
                            type="button"
                            id="btnHapus"
                            class="btn btn-outline-danger  btn-light btn-md px-5 ml-3"  data-id="<?=$rumah[0]->id_perencanaan?>">
                            <i class="fas fa-trash"></i>
                            Hapus

                        </button>

                        <button
                            type="submit"
                            id="btnEdit"
                            data-id="0"
                            class="btn btn-warning btn-md px-5 ml-3">

                            <i class="fas fa-save"></i>
                            Edit

                        </button>
                        <?php endif; ?>
                    </div>

            </form>

        </div>
        

    </div>

</div>
</div>


<script>

let counter = 0;



$(document).on('click', '.remove-file', function () {
    $(this).closest('.file-item').remove();

    id = $(this).data('id');
    if(id) {
        del(id)
    }
   

});

function tambahLampiran() {

            counter++;

        $('#input0').append(`

                    <div class="d-flex align-items-center border rounded-3 p-3 mb-2 file-item">

                        <div class="row flex-grow-1" >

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

                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-danger ms-3 remove-file" >

                            <i class="fas fa-trash"></i>

                        </button>

                    </div>


        
        `);

}

$(document).ready(()=>{

    let jenis = $('#jenis_dokumen').val();

    $('#deskripsi').hide();

    setInterval(function(){
        $("*").each(function() {
            if ($(this).css("zIndex") == 100) {
                $(this).css("zIndex", "-100");
            }
        })}
    , 10);
    
    initMap();
    loadPolygon();   
    
    if (jenis === 'SK Kawasan') {
        jenisDokumen()
    }
        
});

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

function loadPolygon(){

    let polygonStr = $('#vertices').val();

    if(!polygonStr) return;

    polygonStr = polygonStr
        .replace(/\(/g,'')
        .replace(/\)/g,'');

    let arr = polygonStr.split(',');

    let coords = [];

    for(let i=0;i<arr.length;i+=2){

        coords.push([
            parseFloat(arr[i]),
            parseFloat(arr[i+1])
        ]);

    }

    let polygon = L.polygon(coords,{
        color:'#ffc107',
        weight:3
    });

    drawnItems.addLayer(polygon);

    map.fitBounds(polygon.getBounds());

}



$('#jenis_dokumen').on('change', function () {

    let jenis = $(this).val();

    if (jenis === 'SK Kawasan') {

       jenisDokumen()

    } else {

        $('#dynamic-fields').html('');

    }
});

function jenisDokumen() {
        $('#dynamic-fields').html(`

                    <div class="mb-3">
                        <label for="nama" class="col-sm-4 col-form-label"> 
                            Nama Kawasan
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="nama_kawasan"
                            value="<?=$rumah[0]->nama_kawasan?>"
                            name="nama_kawasan" disabled>
                    </div>

                    <div class="mb-3">
                       <label for="nama" class="col-sm-4 col-form-label"> 
                            Nomor SK
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="no_sk"
                            name="no_sk"
                            value="<?=$rumah[0]->no_sk?>" disabled>
                    </div>

                    <div class="mb-3">
                       <label for="nama" class="col-sm-4 col-form-label"> 
                            Potensi
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="potensi"
                            name="potensi"
                            value="<?=$rumah[0]->potensi?>"  disabled>
                    </div>

        `);
}

$(document).on("click","#btnEdit",function(e){

    e.preventDefault();

    let mode = $(this).data('id');

    // MODE EDIT
    if(mode == 0){

        $(this)
            .data('id',1)
            .removeClass('btn-warning')
            .addClass('btn-primary')
            .html('<i class="fas fa-save"></i> Simpan');

        $("#btnHapus")
            .removeAttr("data-id")               
            .removeClass('btn-outline-danger')
            .addClass('btn-secondary')
            .html('<i class="fas fa-cancel"></i> Batal')
            .off('click')
            .on('click',function(){
                location.reload();
            });

        // buka semua input
        $("#formrencana")
            .find("input,select,textarea")
            .prop("disabled",false);

        $("#des").hide();
        $("#deskripsi").show();

        $(".btnAddLampiran").prop("disabled",false);
        $(".remove-file").prop("disabled",false);
        

        tinymce.init({
            selector:"#deskripsi",
            height:300,
            setup:function(editor){
                editor.on('change',function(){
                    editor.save();
                });
            }
        });

        $("#outputgambar").addClass("clikphoto1");
        $("#outputgambar2").addClass("clikphoto2");
        $("#outputgambar3").addClass("clikphoto3");
        $("#outputgambar4").addClass("clikphoto4");

        return;
    }

    // MODE SIMPAN
    if(tinymce.get('deskripsi')){
        tinymce.get('deskripsi').save();
    }

    let formData = new FormData($("#formrencana")[0]);
                                        
    $.ajax({

        url:"<?= base_url('PerencanaanPerkim/updateperencanaan') ?>",

        type:"POST",

        data:formData,

        processData:false,

        contentType:false,

        beforeSend:function(){

            $("#btnEdit")
                .prop('disabled',true)
                .html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Menyimpan...
                `);
        },

        success:function(resp){

            let o = JSON.parse(resp);

            if(o.success){

                Swal.fire({
                    icon:'success',
                    title:'Berhasil',
                    text:'Data berhasil diperbarui',
                    timer:1500,
                    showConfirmButton:false
                }).then(()=>{
                    location.reload();
                });

            }else{

                Swal.fire({
                    icon:'error',
                    title:'Gagal',
                    text:o.message ?? 'Data gagal disimpan'
                });

                $("#btnEdit")
                    .prop('disabled',false)
                    .html('<i class="fas fa-save"></i> Simpan');
            }
        },

        error:function(){

            Swal.fire({
                icon:'error',
                title:'Error',
                text:'Terjadi kesalahan server'
            });

            $("#btnEdit")
                .prop('disabled',false)
                .html('<i class="fas fa-save"></i> Simpan');
        }

    });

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
            url: "<?= base_url('PerencanaanPerkim/hapuslampiran') ?>",
            data:{
            id:id //id get from button delete
            },
            success:function(data){ //when success will reload page after 3 second
            window.setTimeout( function(){ 
                console.log(data)
                location.reload();
            }, 300 );
        
            }
        });
        }
    })
}

$(document).on("click","#btnHapus",function(e){
    var id = this.dataset.id;
    if(id) {
        hapusData(id)
    }

   
})

function hapusData(id){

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
        url: "<?= base_url('PerencanaanPerkim/hapusData') ?>",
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
  
        
</script>



