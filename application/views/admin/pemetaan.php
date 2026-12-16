<style>
/* ==========================================================================
   PEMETAAN — Peta Sebaran Rumah
   Desain dirapikan mengikuti bahasa halaman Daftar/Rekap/Master.
   Warna tema dipertahankan: aksen teal #12816f, warna kategori sesuai penanda.
   CSS lama yang tidak terpakai / duplikat sudah dihapus.
   ========================================================================== */

/* ---------- Kerangka halaman ---------- */
.pemetaan-page { min-height: calc(100vh - var(--header-height)); padding: 28px !important; color: #18212f; background: #f8fafc !important; }
.pemetaan-page > .container-fluid { max-width: 1500px; margin: 0 auto; padding: 0; }

/* ---------- Hero ---------- */
.pemetaan-hero { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 16px; padding: 20px 24px; border: 1px solid #e7edf3; border-top: 4px solid #12816f; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
.pemetaan-title { display: flex; align-items: center; gap: 14px; }
.pemetaan-title-icon { display: inline-flex; align-items: center; justify-content: center; width: 46px; height: 46px; border-radius: 10px; color: #12816f; background: #eef7f4; font-size: 24px; }
.pemetaan-title h1 { margin: 0; color: #111827; font-size: 22px; font-weight: 800; }
.pemetaan-title p { margin: 4px 0 0; color: #64748b; font-size: 13px; }
.pemetaan-status { display: inline-flex; align-items: center; gap: 8px; padding: 9px 13px; border: 1px solid #bbf7d0; border-radius: 8px; color: #166534; background: #f0fdf4; font-size: 12px; font-weight: 800; white-space: nowrap; }

/* ---------- Statistik ---------- */
.pemetaan-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 16px; }
.pemetaan-stat { display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid #e7edf3; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); transition: border-color .15s ease; }
.pemetaan-stat:hover { border-color: #cbd5e1; }
.pemetaan-stat-icon { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex: 0 0 40px; border-radius: 10px; font-size: 20px; }
.pemetaan-stat strong { display: block; color: #111827; font-size: 21px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; }
.pemetaan-stat span { display: block; margin-top: 4px; color: #64748b; font-size: 12px; font-weight: 700; }
.pemetaan-stat.rtlh .pemetaan-stat-icon { color: #b91c1c; background: #fef2f2; }
.pemetaan-stat.rlh .pemetaan-stat-icon { color: #15803d; background: #f0fdf4; }
.pemetaan-stat.tradisional .pemetaan-stat-icon { color: #a16207; background: #fefce8; }
.pemetaan-stat.susun .pemetaan-stat-icon { color: #1d4ed8; background: #eff6ff; }

/* ---------- Panel peta ---------- */
.pemetaan-panel { overflow: hidden; border: 1px solid #e7edf3; border-radius: 12px; background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }

/* Bar filter — kepala panel, tint teal muda */
.pemetaan-filter-bar { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 12px 20px; border-bottom: 1px solid #e2e8f0; background: #f0f7f5; flex-wrap: wrap; }
.pemetaan-filters { display: flex; flex-wrap: wrap; gap: 8px; }
.pemetaan-filter-chip { display: inline-flex; align-items: center; gap: 7px; padding: 8px 13px; border: 1px solid #cbd5e1; border-radius: 8px; color: #475569; background: #fff; font-size: 12px; font-weight: 700; cursor: pointer; transition: all .15s ease; }
.pemetaan-filter-chip:hover { border-color: #12816f; color: #0f766e; }
.pemetaan-filter-chip.active { border-color: #12816f; color: #fff; background: #12816f; }
.pemetaan-filter-chip .badge-count { padding: 2px 7px; border-radius: 999px; color: inherit; background: rgba(15, 23, 42, .08); font-size: 11px; font-weight: 800; }
.pemetaan-filter-chip.active .badge-count { background: rgba(255, 255, 255, .22); }
.pemetaan-panel-label { display: inline-flex; align-items: center; gap: 6px; color: #64748b; font-size: 12px; font-weight: 700; white-space: nowrap; }

/* Legenda */
.pemetaan-page .legend-box { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; padding: 12px 20px; border-bottom: 1px solid #edf2f7; background: #fff; }
.pemetaan-page .legend-box .legend-title { color: #94a3b8; font-size: 11px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
.pemetaan-page .legend-box span { display: inline-flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 700; color: #475569; }
.pemetaan-page .legend-box img { width: 18px; height: 18px; }

/* Peta */
.pemetaan-map-wrap { padding: 0; }
.pemetaan-page #map { height: 650px !important; border-radius: 0; }
.pemetaan-page .leaflet-control-layers { border: 1px solid #e2e8f0 !important; border-radius: 8px !important; box-shadow: 0 4px 14px rgba(0, 0, 0, .10) !important; }
.pemetaan-page .leaflet-control-layers-expanded { padding: 10px 12px; }
.pemetaan-page .leaflet-control-layers label { margin-bottom: 6px; font-size: 13px; }
.pemetaan-page .leaflet-control-zoom a { color: #334155; }

/* Popup marker (konten dibuat JS) */
.map-popup { width: 280px; }
.popup-img { width: 100%; height: 170px; object-fit: cover; border-radius: 10px; margin-bottom: 12px; }
.popup-info { color: #6b7280; font-size: 13px; }
.map-popup h6 { color: #111827; font-weight: 800; }
.map-popup .btn-primary { background: #12816f !important; border-color: #12816f !important; border-radius: 8px; font-weight: 700; }
.map-popup .btn-primary:hover { background: #0f766e !important; border-color: #0f766e !important; }

/* ---------- Modal detail ---------- */
#modalDetailRumah .modal-content { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, .18); }
#modalDetailRumah .modal-header { border: none; padding: 16px 20px; background: #12816f; }
#modalDetailRumah .modal-header .modal-title { color: #fff; font-weight: 700; }
#modalDetailRumah .modal-header .close { color: #fff; opacity: .85; text-shadow: none; }
#modalDetailRumah .modal-header .close:hover { opacity: 1; }
#modalDetailRumah .modal-body { padding: 20px; }
#modalDetailRumah .modal-footer { border: none; padding: 14px 20px; }
#modalDetailRumah .modal-body h6 { color: #111827; font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; margin: 0 0 10px; }
#modalDetailRumah .table { margin-bottom: 18px; }
#modalDetailRumah .table thead th { background: #f1f5f9; color: #334155; border: none; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 800; padding: 10px 12px; }
#modalDetailRumah .table td { padding: 10px 12px; border-top: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
#modalDetailRumah .table td p { margin: 0; }
#modalDetailRumah .text-primary { color: #0f766e !important; }
#modalDetailRumah .carousel-inner img { border-radius: 10px; object-fit: cover; }
#modalDetailRumah .carousel-control-prev-icon,
#modalDetailRumah .carousel-control-next-icon { background-color: rgba(15, 23, 42, .45); border-radius: 50%; padding: 14px; }

/* ---------- Responsif ---------- */
@media (max-width: 900px) { .pemetaan-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 768px) {
    .pemetaan-page { padding: 16px 10px !important; }
    .pemetaan-hero, .pemetaan-filter-bar { align-items: flex-start; flex-direction: column; }
    .pemetaan-stats { grid-template-columns: 1fr 1fr; }
    .pemetaan-page #map { height: 520px !important; }
}
@media (max-width: 480px) { .pemetaan-stats { grid-template-columns: 1fr; } }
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
                            <button type="button" class="pemetaan-filter-chip active" data-filter="rtlh"><i class="la la-home"></i> RTLH <span class="badge-count" id="filterCountRTLH">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="rlh"><i class="la la-check"></i> RLH <span class="badge-count" id="filterCountRLH">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="tradisional"><i class="la la-landmark"></i> Tradisional <span class="badge-count" id="filterCountTradisional">0</span></button>
                            <button type="button" class="pemetaan-filter-chip active" data-filter="susun"><i class="la la-building"></i> Susun <span class="badge-count" id="filterCountSusun">0</span></button>
                        </div>
                        <span class="pemetaan-panel-label"><i class="la la-hand-pointer-o"></i> Klik marker untuk detail</span>
                    </div>
                    <div class="legend-box">
                                <span class="legend-title">Legenda</span>
                                <span><img src="<?=base_url('assets/img/location-hijau.png')?>"> RLH</span>
                                <span><img src="<?=base_url('assets/img/location-merah.png')?>"> RTLH</span>
                                <span><img src="<?=base_url('assets/img/location-kuning.png')?>"> Tradisional</span>
                                <span><img src="<?=base_url('assets/img/location-biru.png')?>"> Susun</span>
                    </div>
                    <p id="pemetaan-marker-status" class="px-3 pt-2 mb-2 text-muted" role="status" hidden></p>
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
				<div class="modal-header" id="layak">
					<h6 class="modal-title judulRumah"></h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
            <div class="modal-body">


                <table class="table" id="judulData">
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
                        <td width="75%"><p class="text-primary namapemilik"></p></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Alamat</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Desa/Kelurahan</p>
                        </td>
                        <td><p class="text-primary desa"></p></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></td>
                    </tr>
                    </tbody>
				</table>
                <table class="table" id="judulLokasi">
                    <thead>
                        <tr>
                            <th >Gambar Rumah</th>
                            <th ></th>
                        </tr>
                    </thead>
				</table>
                <!-- lokasi -->
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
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


                <table class="table" id="judulPenilaian">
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
                        <td width="75%"><p class="text-primary namapemilik"></p></td>
                    </tr>
                    <tr>
                        <td width="25%">
                            <p>Aspek Kesehatan</p>
                        </td>
                        <td width="75%"><p class="text-primary alamat"></p></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Aspek Komponen dan Bahan Bangunan</p>
                        </td>
                        <td><p class="text-primary desa"></p></td>
                    </tr>
                    <tr>
                        <td>
                            <p>Kecamatan</p>
                        </td>
                        <td><p class="text-primary kecamatan"></p></td>
                    </tr>
                    </tbody>
				</table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">keluar</button>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
<!-- end modal -->



<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

<script src="<?= base_url('assets/js/perkim-basemaps.js?v=3') ?>"></script>
<script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>


var filterRTLH = true;
var filterRLH = true;
var filterTradisional = true;
var filterSusun = true;


$(document).ready(function(){

    initMap();

    loadMarkers();

    });

    $(document).on('click', '.pemetaan-filter-chip', function () {
        $(this).toggleClass('active');
        filterRTLH = $('[data-filter="rtlh"]').hasClass('active');
        filterRLH = $('[data-filter="rlh"]').hasClass('active');
        filterTradisional = $('[data-filter="tradisional"]').hasClass('active');
        filterSusun = $('[data-filter="susun"]').hasClass('active');
        renderMarkers();
    });


var map;
var markers;
var markerRequest;
var markerFrame;
var areaPoints = [];
var markerIcons;
var markerCanvas;
var markerStyles = {
    rtlh: { image: '<?= base_url('assets/img/location-merah.png') ?>', color: '#b91c1c' },
    rlh: { image: '<?= base_url('assets/img/location-hijau.png') ?>', color: '#15803d' },
    tradisional: { image: '<?= base_url('assets/img/location-kuning.png') ?>', color: '#a16207' },
    susun: { image: '<?= base_url('assets/img/location-biru.png') ?>', color: '#1d4ed8' }
};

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
    PerkimBasemaps.addLayerControl(map, { 'Peta Satelit (Esri)': satellite });

    if (typeof L.markerClusterGroup === 'function') {
        markers = L.markerClusterGroup({ removeOutsideVisibleBounds: true });
        markerIcons = {};
        Object.keys(markerStyles).forEach(function(key) {
            markerIcons[key] = L.icon({ iconUrl: markerStyles[key].image, iconSize: [32, 32], iconAnchor: [16, 32] });
        });
    } else {
        markers = L.layerGroup();
        markerCanvas = L.canvas();
    }

    map.addLayer(markers);

    map.on('moveend', function () {
        loadMarkers();
    });
}

function loadMarkers()
{
    var b = map.getBounds();
    var status = $('#pemetaan-marker-status');
    if (markerRequest) {
        markerRequest.abort();
    }
    status.text('Memuat titik rumah di area peta…').prop('hidden', false);

    markerRequest = $.ajax({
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
            if (!resp || !resp.success || !Array.isArray(resp.data)) {
                status.text('Titik rumah gagal dimuat. Coba geser peta atau muat ulang halaman.').prop('hidden', false);
                return;
            }

            areaPoints = resp.data.filter(function(item) {
                return item.lat != null && String(item.lat).trim() !== '' && Math.abs(Number(item.lat)) <= 90
                    && item.longi != null && String(item.longi).trim() !== '' && Math.abs(Number(item.longi)) <= 180;
            });
            $('#countRTLH, #filterCountRTLH').text(areaPoints.filter(x => x.status == 0).length);
            $('#countRLH, #filterCountRLH').text(areaPoints.filter(x => x.status == 1).length);
            $('#countTradisional, #filterCountTradisional').text(areaPoints.filter(x => x.kategori === 'rumah tradisional').length);
            $('#countSusun, #filterCountSusun').text(areaPoints.filter(x => x.kategori === 'rumah susun').length);
            renderMarkers();
            status.text(areaPoints.length
                ? areaPoints.length.toLocaleString('id-ID') + ' titik rumah di area peta.'
                : 'Belum ada titik rumah terverifikasi di area ini.');
        },
        error:function(xhr, state){
            if (state !== 'abort') {
                status.text('Titik rumah gagal dimuat. Coba geser peta atau muat ulang halaman.').prop('hidden', false);
            }
        },
        complete:function(){
            markerRequest = null;
        }
    });
}
function renderMarkers()
{
    cancelAnimationFrame(markerFrame);
    markers.clearLayers();

    var points = areaPoints.filter(function(item) {
        return (item.status != 0 || filterRTLH)
            && (item.status != 1 || filterRLH)
            && (item.kategori !== 'rumah tradisional' || filterTradisional)
            && (item.kategori !== 'rumah susun' || filterSusun);
    });

    var start = 0;
    function renderBatch() {
        var batch = points.slice(start, start + 1000).map(function(item) {
            var category = item.kategori === 'rumah tradisional' ? 'tradisional'
                : item.kategori === 'rumah susun' ? 'susun'
                : item.status == 1 ? 'rlh' : 'rtlh';
            var position = [item.lat, item.longi];
            var marker = markerIcons
                ? L.marker(position, { icon: markerIcons[category] })
                : L.circleMarker(position, { renderer: markerCanvas, radius: 5, color: markerStyles[category].color, fillOpacity: 0.8 });

            return marker.bindPopup(function() {
                return createRumahPopup(item);
            });
        });

        if (markerIcons) {
            markers.addLayers(batch);
        } else {
            batch.forEach(marker => markers.addLayer(marker));
        }

        start += batch.length;
        if (start < points.length) {
            markerFrame = requestAnimationFrame(renderBatch);
        }
    }

    if (points.length) {
        markerFrame = requestAnimationFrame(renderBatch);
    }
}

function createRumahPopup(item)
{
    var content = $('<div>', { class: 'map-popup' });
    var photo = item.foto1
        ? '<?= base_url('apigis/images/') ?>' + item.foto1
        : '<?= base_url('assets/img/noimage.jpeg') ?>';
    $('<img>', { class: 'popup-img', src: photo, alt: 'Foto rumah' }).appendTo(content);
    $('<h6>').text(item.nama || '').appendTo(content);
    var address = $('<div>', { class: 'popup-info' }).appendTo(content);
    address.append(document.createTextNode(item.alamat || ''), '<br>',
        document.createTextNode(item.nama_desa || ''), '<br>', document.createTextNode(item.nama_kecamatan || ''));
    content.append('<hr>');
    $('<button>', { type: 'button', class: 'btn btn-primary btn-block mt-2', text: 'Detail Rumah' })
        .on('click', function() {
            DetailRumah(item.id, String(item.kategori || '').replace(/\s+/g, ''));
        })
        .appendTo(content);
    return content[0];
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
</div>
