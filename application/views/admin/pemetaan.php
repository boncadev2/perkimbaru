<style>

.pemetaan-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
.pemetaan-page > .container-fluid { max-width: 1500px; margin: 0 auto; padding: 0; }
.pemetaan-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 18px; padding: 22px 24px; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.pemetaan-title { display: flex; align-items: center; gap: 14px; }
.pemetaan-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 8px; color: #12816f; background: #eef7f4; font-size: 24px; }
.pemetaan-title h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
.pemetaan-title p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
.pemetaan-status { display: inline-flex; align-items: center; gap: 8px; padding: 9px 13px; border: 1px solid #bbf7d0; border-radius: 8px; color: #166534; background: #f0fdf4; font-size: 12px; font-weight: 800; }
.pemetaan-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
.pemetaan-stat { display: flex; align-items: center; gap: 12px; padding: 15px 16px; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 8px 20px rgba(15, 23, 42, .04); }
.pemetaan-stat-icon { display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 8px; font-size: 19px; }
.pemetaan-stat strong { display: block; color: #111827; font-size: 20px; line-height: 1; }
.pemetaan-stat span { display: block; margin-top: 4px; color: #64748b; font-size: 11px; }
.pemetaan-stat.rtlh .pemetaan-stat-icon { color: #b91c1c; background: #fef2f2; }
.pemetaan-stat.rlh .pemetaan-stat-icon { color: #15803d; background: #f0fdf4; }
.pemetaan-stat.tradisional .pemetaan-stat-icon { color: #a16207; background: #fefce8; }
.pemetaan-stat.susun .pemetaan-stat-icon { color: #1d4ed8; background: #eff6ff; }
.pemetaan-panel { overflow: hidden; border: 1px solid #e7edf3; border-radius: 8px; background: #fff; box-shadow: 0 12px 30px rgba(15, 23, 42, .06); }
.pemetaan-filter-bar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 14px 20px; border-bottom: 1px solid #edf2f7; background: #fbfcfe; }
.pemetaan-filters { display: flex; flex-wrap: wrap; gap: 8px; }
.pemetaan-filter-chip { display: inline-flex; align-items: center; gap: 6px; padding: 8px 11px; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; background: #fff; font-size: 12px; font-weight: 800; cursor: pointer; transition: .15s ease; }
.pemetaan-filter-chip:hover { border-color: #94a3b8; transform: translateY(-1px); }
.pemetaan-filter-chip.active { border-color: #12816f; color: #fff; background: #12816f; }
.pemetaan-filter-chip .badge-count { margin-left: 2px; padding: 2px 6px; color: inherit; background: rgba(15, 23, 42, .08); }
.pemetaan-panel-label { color: #64748b; font-size: 12px; font-weight: 700; }
.pemetaan-map-wrap { padding: 0; }
.pemetaan-page #map { height: 650px !important; border-radius: 0; }
.pemetaan-page .legend-box { display: flex; gap: 14px; flex-wrap: wrap; padding: 13px 20px; border-bottom: 1px solid #edf2f7; }
.pemetaan-page .legend-box span { font-size: 12px; font-weight: 700; }
.pemetaan-page .legend-box img { width: 18px; }
.pemetaan-page .leaflet-control-layers { border-radius: 8px !important; }
.pemetaan-page .leaflet-control-zoom a { color: #334155; }
@media (max-width: 900px) { .pemetaan-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 768px) { .pemetaan-page { padding: 16px 10px !important; } .pemetaan-hero, .pemetaan-filter-bar { align-items: flex-start; flex-direction: column; } .pemetaan-stats { grid-template-columns: 1fr 1fr; } .pemetaan-page #map { height: 520px !important; } }
@media (max-width: 480px) { .pemetaan-stats { grid-template-columns: 1fr; } }
 
.map-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
}

.map-header{
    background:#fff;
    border-bottom:1px solid #edf2f7;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.map-header h5{
    font-weight:700;
    margin:0;
}

.map-header small{
    color:#9ca3af;
}

#map{
    height:650px !important;
}

.legend-box{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.legend-box span{
    font-size:13px;
    display:flex;
    align-items:center;
    gap:6px;
    color:#4b5563;
}

.legend-box img{
    width:18px;
}

/* popup menu  */
.map-popup{
    width:280px;
}

.popup-img{
    width:100%;
    height:170px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:12px;
}

.popup-info{
    color:#6b7280;
    font-size:13px;
}

/* modal modren  */
.modal-content{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

.modal-header{
    border:none;
    padding:20px;
}

.modal-title{
    font-weight:700;
}

.modal-body{
    padding:30px;
}

.modal-footer{
    border:none;
}



/* leaflet */
.leaflet-control-layers {
    border: none !important;
    border-radius: 15px !important;
    box-shadow: 0 5px 20px rgba(0,0,0,.15) !important;
    padding: 8px;
}

.leaflet-control-layers-expanded {
    padding: 12px;
}

.leaflet-control-layers label {
    margin-bottom: 8px;
    font-size: 13px;
}

.map-filter-bar{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    padding:15px 20px;
    background:#fff;
    border-bottom:1px solid #edf2f7;
}

.filter-chip{
    border:none;
    padding:10px 18px;
    border-radius:50px;
    background:#f3f4f6;
    color:#374151;
    font-weight:600;
    cursor:pointer;
    transition:.25s;
}

.filter-chip:hover{
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(0,0,0,.1);
}

.filter-chip.active{
    background:#4BACC6;
    color:#fff;
}

.badge-count{
    background:rgba(255,255,255,.25);
    padding:2px 8px;
    border-radius:20px;
    margin-left:8px;
    font-size:12px;
}

</style>
<div class="main-panel">
		<div class="content pemetaan-page">
			<div class="container-fluid">
                <section class="pemetaan-hero">
                    <div class="pemetaan-title">
                        <span class="pemetaan-title-icon"><i class="la la-map-marker"></i></span>
                        <div>
                            <h1>Peta Sebaran Rumah</h1>
                            <p>Visualisasi lokasi rumah Kabupaten Kampar berdasarkan area peta.</p>
                        </div>
                    </div>
                    <span class="pemetaan-status"><i class="la la-refresh"></i> Data area aktif</span>
                </section>
                <section class="pemetaan-stats">
                    <div class="pemetaan-stat rtlh"><span class="pemetaan-stat-icon"><i class="la la-home"></i></span><div><strong id="countRTLH">0</strong><span>RTLH</span></div></div>
                    <div class="pemetaan-stat rlh"><span class="pemetaan-stat-icon"><i class="la la-check-circle"></i></span><div><strong id="countRLH">0</strong><span>RLH</span></div></div>
                    <div class="pemetaan-stat tradisional"><span class="pemetaan-stat-icon"><i class="la la-landmark"></i></span><div><strong id="countTradisional">0</strong><span>Tradisional</span></div></div>
                    <div class="pemetaan-stat susun"><span class="pemetaan-stat-icon"><i class="la la-building"></i></span><div><strong id="countSusun">0</strong><span>Rumah Susun</span></div></div>
                </section>
                <section class="pemetaan-panel">
                    <div class="pemetaan-filter-bar">
                        <div class="pemetaan-filters">
                            <!-- <button type="button" class="pemetaan-filter-chip active" data-filter="rtlh"><i class="la la-home"></i> RTLH <span class="badge-count" id="filterCountRTLH">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="rlh"><i class="la la-check"></i> RLH <span class="badge-count" id="filterCountRLH">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="tradisional"><i class="la la-landmark"></i> Tradisional <span class="badge-count" id="filterCountTradisional">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="susun"><i class="la la-building"></i> Susun <span class="badge-count" id="filterCountSusun">0</span></button> -->
                        </div>
                        <span class="pemetaan-panel-label"><i class="la la-hand-pointer-o"></i> Klik marker untuk detail</span>
                    </div>
                    <div class="legend-box">
                                <span><img src="<?=base_url('assets/img/location-hijau.png')?>"> RLH</span>
                                <span><img src="<?=base_url('assets/img/location-merah.png')?>"> RTLH</span>
                                <span><img src="<?=base_url('assets/img/location-kuning.png')?>"> Tradisional</span>
                                <span><img src="<?=base_url('assets/img/location-biru.png')?>"> Susun</span>
                    </div>
                    <div class="pemetaan-map-wrap">
                            <div id="map"></div>
                    </div>
                </section>
            </div>
        </div>
    <!-- Modal -->
<div class="modal fade" id="modalDetailRumah"  role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
				<div class="modal-header bg-primary" id="layak">
					<h6 class="modal-title judulRumah"></h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">
              

                <table class="table table-head-bg-primary" id="judulData">
                    <thead>
                        <tr>
                            <th >Data Pemilik</th>
                            <th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td width="25%">
                            <p>Nama Pemilik</p>
                        </td>
                        <td width="75%"><p class="text-primary namapemilik"></p></span></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Alamat</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Desa/Kelurahan</p>
                        </td>
                        <td><p class="text-primary desa"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></span></td>
                    </tr>
                    </tbody>
				</table>
                <table class="table table-head-bg-primary" id="judulLokasi">
                    <thead>
                        <tr>
                        <th >Gambar Rumah</th>
                            <th ></th>
                        </tr>
                        <tr>
                    </thead>

				</table>
                <!-- lokasi -->
                <table class="table">
                    <tr>
                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel" id="slidegambar">
                        <div id="slidenya">
                        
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
                    </tr>
				</table>


                <table class="table table-head-bg-primary" id="judulPenilaian">
                    <thead>
                        <tr>
                            <th >Data Penilaian</th>
                            <th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td width="25%">
                            <p>Aspek Keselamatan    </p>
                        </td>
                        <td width="75%"><p class="text-primary namapemilik"></p></span></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Aspek Kesehatan</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Aspek Komponen dan Bahan Bangunan</p>
                        </td>
                        <td><p class="text-primary desa"></p></span></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></span></td>
                    </tr>
                    </tbody>
				</table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">keluar</button>
               
            </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->


  
<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css">

<link rel="stylesheet"
href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css">

<link rel="stylesheet"
href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css">

<script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
<script>


var filterRTLH = true;
var filterRLH = true;
var filterTradisional = true;
var filterSusun = true;


$(document).ready(function(){

    initMap();

    loadPolygon();

    loadMarkers();

    });

    $(document).on('click', '.pemetaan-filter-chip', function () {
        $(this).toggleClass('active');
        filterRTLH = $('[data-filter="rtlh"]').hasClass('active');
        filterRLH = $('[data-filter="rlh"]').hasClass('active');
        filterTradisional = $('[data-filter="tradisional"]').hasClass('active');
        filterSusun = $('[data-filter="susun"]').hasClass('active');
        loadMarkers();
    });


var map;
var markers;

function initMap()
{
    var satellite = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: '&copy; Esri',
            maxZoom: 22,
            maxNativeZoom: 18
        }
    );

    map = L.map('map',{
        center:[0.3417535,101.0273991],
        zoom:10,
         minZoom: 7,
        maxZoom: 22,
        scrollWheelZoom: true,
        layers:[satellite]
    });
    L.control.layers(PerkimBasemaps.withGoogle({ 'Peta Satelit (Esri)': satellite })).addTo(map);

    markers = L.markerClusterGroup({
        chunkedLoading:true,
        removeOutsideVisibleBounds:true
    });

    map.addLayer(markers);

    map.on('moveend', function () {
        if(map.getZoom() > 18){
            return;
        }
        loadMarkers();
    });
}

function loadMarkers()
{
    var b = map.getBounds();

    $.ajax({
        url:'<?=base_url('pemetaan/getRumahArea')?>',
        type:'POST',
        dataType:'json',
        data:{
            north:b.getNorth(),
            south:b.getSouth(),
            east:b.getEast(),
            west:b.getWest()
        },
        success:function(resp){

            markers.clearLayers();
            $('#countRTLH').text(
                resp.data.filter(x => x.status == 0).length
            );

            $('#countRLH').text(
                resp.data.filter(x => x.status == 1).length
            );
            $('#countTradisional, #filterCountTradisional').text(
                resp.data.filter(x => x.kategori == 'rumah tradisional').length
            );
            $('#countSusun, #filterCountSusun').text(
                resp.data.filter(x => x.kategori == 'rumah susun').length
            );
            $('#filterCountRTLH').text(resp.data.filter(x => x.status == 0).length);
            $('#filterCountRLH').text(resp.data.filter(x => x.status == 1).length);
            resp.data.forEach(function(item){

                            // RTLH
                if(item.status == 0 && !filterRTLH){
                    return;
                }

                // RLH
                if(item.status == 1 && !filterRLH){
                    return;
                }

                // Tradisional
                if(item.kategori == 'rumah tradisional' && !filterTradisional){
                    return;
                }

                // Susun
                if(item.kategori == 'rumah susun' && !filterSusun){
                    return;
                }


                var iconUrl;

                if(item.kategori=="rumah tradisional"){
                    iconUrl='<?=base_url('assets/img/location-kuning.png')?>';
                }
                else if(item.kategori=="rumah susun"){
                    iconUrl='<?=base_url('assets/img/location-biru.png')?>';
                }
                else{
                    iconUrl=
                        item.status==1
                        ? '<?=base_url('assets/img/location-hijau.png')?>'
                        : '<?=base_url('assets/img/location-merah.png')?>';
                }

                var customIcon = L.icon({
                    iconUrl:iconUrl,
                    iconSize:[32,32],
                    iconAnchor:[16,32]
                });

                var marker = L.marker(
                    [item.lat,item.longi],
                    {
                        icon:customIcon
                    }
                );

                var kategori =
                    item.kategori.replaceAll(' ','');
                
                var foto =
                    item.foto1
                    ? "<?=base_url('apigis/images/')?>"+item.foto1
                    : "<?=base_url('assets/img/noimage.jpeg')?>";

                var content = `
                    <div class="map-popup">

                        <img
                            class="popup-img"
                            src="${foto}"
                        >

                        <h6>${item.nama}</h6>

                        <div class="popup-info">
                            ${item.alamat}<br>
                            ${item.nama_desa}<br>
                            ${item.nama_kecamatan}
                        </div>

                        <hr>

                        <button
                            class="btn btn-primary btn-block mt-2"
                            onclick="DetailRumah(
                                ${item.id},
                                '${kategori}'
                            )">
                            Detail Rumah
                        </button>

                    </div>
                `;

                marker.bindPopup(content);

                markers.addLayer(marker);
            });

        }
    });
}
function DetailRumah(id,kategori) {

        var id=id;
        var kategori=kategori;
        var url;

        if(kategori=='rumahkomersil') {
            window.open('<?=base_url('rumahKomersil/getrumahkomersilid/')?>'+id, '_blank');
        } else if (kategori=='rumahkhusus') {
            window.open('<?=base_url('rumahKhusus/getrumahkhususid/')?>'+id, '_blank');
        
        } else if (kategori=='rumahsusun') {
            window.open('<?=base_url('rumahSusun/getrumahsusunid/')?>'+id, '_blank');
        
        } else if (kategori=='rumahumum') {
            window.open('<?=base_url('rumahUmum/getrumahumumid/')?>'+id, '_blank');
        } else if (kategori=='rumahtradisional') {
            window.open('<?=base_url('rumahTradisional/getrumahlontiokid/')?>'+id, '_blank');
        }

    }

</script>
