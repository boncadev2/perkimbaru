<link rel="stylesheet" href="<?= base_url('assets/leaflet/leaflet.css') ?>" />
<script src="<?= base_url('assets/js/perkim-basemaps.js') ?>"></script>
<script src="<?= base_url('assets/leaflet/leaflet.js') ?>"></script>
<script src="<?= base_url('assets/js/psu_map_style.js?v=' . (defined('ENVIRONMENT') && ENVIRONMENT === 'development' ? time() : '2.1')) ?>"></script>

<style>
    #webgis-container {
        height: 680px;
        width: 100%;
        border-radius: 12px;
        z-index: 1;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
    }
    .legend-box {
        background: rgba(255, 255, 255, 0.95);
        padding: 12px 16px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        font-size: 12px;
        line-height: 1.6;
    }
    .legend-line {
        display: inline-block;
        width: 24px;
        height: 4px;
        margin-right: 8px;
        vertical-align: middle;
        border-radius: 2px;
    }
    .legend-poly {
        display: inline-block;
        width: 18px;
        height: 14px;
        margin-right: 8px;
        vertical-align: middle;
        border: 2px solid #2563eb;
        background: rgba(37, 99, 235, 0.2);
        border-radius: 2px;
    }
    .custom-popup-img {
        width: 100%;
        max-height: 130px;
        object-fit: cover;
        border-radius: 6px;
        margin-top: 6px;
    }
    .leaflet-popup-content {
        margin: 12px 14px;
        line-height: 1.4;
    }
</style>

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">
            <!-- PAGE HEADER -->
            <div class="page-header mb-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-1 font-weight-bold text-dark">
                            <i class="la la-globe text-primary mr-1"></i> WebGIS Peta PSU Permukiman
                        </h4>
                        <p class="text-muted mb-0 small">
                            Visualisasi spasial batas wilayah delineasi dan sebaran sarana jalan & drainase permukiman Kabupaten Kampar
                        </p>
                    </div>
                    <?php if (cekAkses([45, 46], 'is_view')): ?>
                    <div class="d-flex gap-2">
                        <?php if (cekAkses(45, 'is_view')): ?>
                        <a href="<?= base_url('psu/jalan') ?>" class="btn btn-warning btn-sm btn-round text-white font-weight-bold">
                            <i class="la la-road mr-1"></i> Data Jalan
                        </a>
                        <?php endif; ?>
                        <?php if (cekAkses(46, 'is_view')): ?>
                        <a href="<?= base_url('psu/drainase') ?>" class="btn btn-info btn-sm btn-round text-white font-weight-bold ml-1">
                            <i class="la la-tint mr-1"></i> Data Drainase
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- FILTER PANEL -->
            <div class="card card-round border-0 shadow-sm mb-3">
                <div class="card-body py-2 px-3">
                    <form id="formFilterMap" class="form-row align-items-center">
                        <div class="col-md-3 col-sm-6 my-1">
                            <label class="small text-muted font-weight-bold mb-1">Filter Kecamatan:</label>
                            <select id="filterKecamatan" class="form-control form-control-sm">
                                <option value="">-- Semua Kecamatan --</option>
                                <?php foreach ($kecamatan_list as $k): ?>
                                    <option value="<?= (int)$k->id_kec ?>" <?= (int)$k->id_kec === (int)$map_kec_id ? 'selected' : '' ?>><?= html_escape($k->nama_kecamatan) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 my-1">
                            <label class="small text-muted font-weight-bold mb-1">Filter Desa / Kelurahan:</label>
                            <select id="filterDesa" class="form-control form-control-sm">
                                <option value="">-- Semua Desa --</option>
                                <?php foreach ($map_desa_list as $desa): ?>
                                    <option value="<?= (int)$desa->id_desa ?>" <?= (int)$desa->id_desa === (int)$map_desa_id ? 'selected' : '' ?>><?= html_escape($desa->nama_desa) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 my-1">
                            <label class="small text-muted font-weight-bold mb-1">Kategori Sarana:</label>
                            <select id="filterJenis" class="form-control form-control-sm">
                                <option value="">-- Semua Sarana (Jalan & Drainase) --</option>
                                <option value="JALAN" <?= $this->input->get('jenis') == 'JALAN' ? 'selected' : '' ?>>Hanya Jalan Kawasan</option>
                                <option value="DRAINASE" <?= $this->input->get('jenis') == 'DRAINASE' ? 'selected' : '' ?>>Hanya Saluran Drainase</option>
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 my-1 d-flex align-items-end">
                            <button type="button" id="btnApplyFilter" class="btn btn-primary btn-sm btn-round flex-grow-1 mr-1 mt-4">
                                <i class="la la-filter mr-1"></i> Terapkan
                            </button>
                            <button type="button" id="btnResetFilter" class="btn btn-outline-secondary btn-sm btn-round mt-4" title="Reset Filter">
                                <i class="la la-refresh"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="psuMapStatus" class="alert d-none mb-3" role="status" aria-live="polite"></div>

            <!-- MAP CONTAINER -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round border-0 shadow-sm p-1 bg-white">
                        <div id="webgis-container"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

<!-- MODAL PHOTO ZOOM -->
<div class="modal fade" id="modalGisPhoto" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0 bg-dark text-white">
            <div class="modal-header py-2 border-0">
                <h6 class="modal-title font-weight-bold mb-0" id="gisPhotoTitle">Foto Dokumentasi Lapangan</h6>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-2 text-center" id="gisPhotoBody">
                <img id="gisPhotoImg" src="" class="img-fluid rounded" style="max-height: 480px;">
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Inisialisasi Peta Leaflet
    var map = L.map('webgis-container', {
        zoomControl: true
    }).setView([0.334, 100.985], 13); // Default pusat Kampar / Bangkinang

    // Basemaps
    var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    });

    var esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        maxNativeZoom: 19, maxZoom: 22,
        attribution: 'Tiles &copy; Esri'
    }).addTo(map);

    var cartoKey = <?= json_encode(defined('CARTO_API_KEY') ? CARTO_API_KEY : '') ?>;
    var cartoUrl = 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png' + (cartoKey ? '?key=' + encodeURIComponent(cartoKey) + '&api_key=' + encodeURIComponent(cartoKey) : '');
    var cartoLight = L.tileLayer(cartoUrl, {
        subdomains: 'abcd',
        maxZoom: 19,
        attribution: '&copy; CARTO'
    });

    // Layer Groups
    var layerKecamatan = L.layerGroup().addTo(map);
    var layerDesa = L.layerGroup().addTo(map);
    var layerJalan = L.layerGroup().addTo(map);
    var layerDrainase = L.layerGroup().addTo(map);

    // Layer Control
    var baseMaps = {

        "Peta Standar (OSM)": osm,
        "Peta Satelit (Esri)": esriSat,
        "Peta Terang (Carto)": cartoLight
    };

    var overlayMaps = {
        "<span style='color:#2563eb; font-weight:bold;'>Batas Kecamatan</span>": layerKecamatan,
        "<span style='color:#059669; font-weight:bold;'>Batas Desa</span>": layerDesa,
        "<span style='color:#1d4ed8; font-weight:bold;'>Ruas Jalan</span>": layerJalan,
        "<span style='color:#b45309; font-weight:bold;'>Saluran Drainase</span>": layerDrainase
    };

    L.control.layers(PerkimBasemaps.withGoogle(baseMaps), overlayMaps, { collapsed: false, position: 'topright' }).addTo(map);

    // Legend Control
    var legend = L.control({ position: 'bottomright' });
    legend.onAdd = function (m) {
        var div = L.DomUtil.create('div', 'legend-box');
        div.style.maxHeight = '360px';
        div.style.overflowY = 'auto';
        div.innerHTML = '<strong style="font-size:13px; color:#1f2937;"><i class="la la-map-signs mr-1"></i> Legenda WebGIS PSU</strong><br>' +
            '<div class="mt-1"><span class="legend-poly" style="border-color:#2563eb; background:rgba(37,99,235,0.2);"></span> Batas Kecamatan</div>' +
            '<div><span class="legend-poly" style="border-color:#059669; background:rgba(5,150,105,0.25);"></span> Batas Desa/Kelurahan</div>' +
            '<hr class="my-1">' +
            '<div class="font-weight-bold text-dark mb-1" style="font-size:11px;">Jalan Kawasan (Semakin rusak semakin memudar):</div>' +
            '<div><span class="legend-line" style="background:#1d4ed8;"></span> Aspal (Biru)</div>' +
            '<div><span class="legend-line" style="background:#6d28d9;"></span> Beton (Ungu)</div>' +
            '<div><span class="legend-line" style="background:#c2410c;"></span> Paving Blok (Oranye)</div>' +
            '<div><span class="legend-line" style="background:#334155;"></span> Makadam / Kerikil (Slate)</div>' +
            '<div><span class="legend-line" style="background:#78350f;"></span> Tanah / Belum Ada (Cokelat)</div>' +
            '<hr class="my-1">' +
            '<div class="font-weight-bold text-dark mb-1" style="font-size:11px;">Drainase (Semakin rusak semakin memudar):</div>' +
            '<div><span class="legend-line" style="background:#b45309;"></span> Pasangan Batu / Mortar (Kuning)</div>' +
            '<div><span class="legend-line" style="background:#047857;"></span> Beton Konvensional (Hijau)</div>' +
            '<div><span class="legend-line" style="background:#0e7490;"></span> U-Ditch / Precast (Cyan)</div>' +
            '<div><span class="legend-line" style="background:#be123c;"></span> Gorong-gorong (Rose)</div>' +
            '<div><span class="legend-line" style="background:#86198f;"></span> Box Culvert (Magenta)</div>' +
            '<div><span class="legend-line" style="background:#38bdf8; border-top:2px dashed #38bdf8;"></span> Belum Ada / Perencanaan</div>';
        return div;
    };
    legend.addTo(map);

    var mapRequest = null;
    var desaRequest = null;
    var $mapStatus = $('#psuMapStatus');

    function showMapStatus(message, tone) {
        $mapStatus.text(message).removeClass('alert-info alert-danger alert-warning')
            .toggleClass('d-none', !message).addClass(tone ? 'alert-' + tone : '');
    }

    function escapePopupText(value) {
        return $('<span>').text(String(value ?? '')).html().replace(/"/g, '&quot;');
    }

    function loadGisData() {
        if (mapRequest) {
            mapRequest.abort();
        }
        var idDesa = $('#filterDesa').val();
        showMapStatus('Memuat data peta…', 'info');
        mapRequest = $.getJSON('<?= base_url("psu/getMapData") ?>', {
            id_kec: $('#filterKecamatan').val(),
            id_desa: idDesa,
            jenis: $('#filterJenis').val()
        }).done(function(resp) {
            if (!resp || !resp.success || !resp.data) {
                showMapStatus(resp && resp.message ? resp.message : 'Data peta gagal dimuat. Silakan coba lagi.', 'danger');
                return;
            }
            try {
                renderGisData(resp.data, Boolean(idDesa));
            } catch (error) {
                showMapStatus('Data peta tidak dapat ditampilkan. Silakan coba lagi.', 'danger');
            }
        }).fail(function(xhr, status) {
            if (status !== 'abort') {
                showMapStatus('Data peta gagal dimuat. Silakan coba lagi.', 'danger');
            }
        }).always(function() {
            mapRequest = null;
        });
    }

    function renderGisData(data, focusDesa) {
        var nextKecamatan = L.layerGroup();
        var nextDesa = L.layerGroup();
        var nextJalan = L.layerGroup();
        var nextDrainase = L.layerGroup();

        var allBounds = L.latLngBounds([]);

        // 1. Render Kecamatan Polygon
        if (data.kecamatan && data.kecamatan.features) {
            L.geoJSON(data.kecamatan, {
                style: {
                    color: '#2563eb',
                    weight: 2,
                    opacity: 0.8,
                    fillColor: '#3b82f6',
                    fillOpacity: 0.1,
                    dashArray: '5, 5'
                },
                onEachFeature: function(feature, layer) {
                    var p = feature.properties;
                    var popup = '<div style="min-width:180px;">' +
                        '<h6 class="font-weight-bold text-primary mb-1">Kecamatan ' + escapePopupText(p.nama_kecamatan) + '</h6>' +
                        '<small class="text-muted">Luas Wilayah: ' + (p.luas_m2 > 0 ? (p.luas_m2 / 10000).toFixed(2) + ' Ha' : '-') + '</small>' +
                    '</div>';
                    layer.bindPopup(popup);
                    if (!focusDesa) {
                        allBounds.extend(layer.getBounds());
                    }
                }
            }).addTo(nextKecamatan);
        }

        // 2. Render Desa Polygon
        if (data.desa && data.desa.features) {
            L.geoJSON(data.desa, {
                style: {
                    color: '#059669',
                    weight: 2,
                    opacity: 0.9,
                    fillColor: '#10b981',
                    fillOpacity: 0.18
                },
                onEachFeature: function(feature, layer) {
                    var p = feature.properties;
                    var popup = '<div style="min-width:200px;">' +
                        '<h6 class="font-weight-bold text-success mb-1">Desa ' + escapePopupText(p.nama_desa) + '</h6>' +
                        '<p class="mb-1 small">Kecamatan: <strong>' + escapePopupText(p.nama_kecamatan) + '</strong></p>' +
                        '<p class="mb-0 small">Luas Delineasi: <strong>' + (p.luas_m2 > 0 ? (p.luas_m2 / 10000).toFixed(2) + ' Ha' : '-') + '</strong></p>' +
                    '</div>';
                    layer.bindPopup(popup);
                    allBounds.extend(layer.getBounds());
                }
            }).addTo(nextDesa);
        }

        // 3. Render Sarana (Jalan & Drainase Polyline)
        if (data.sarana && data.sarana.features) {
            L.geoJSON(data.sarana, {
                style: function(feature) {
                    var p = feature.properties || {};
                    var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(p) : (p.jenis_jalan || p.jenis_saluran || p.tipe_saluran || '');
                    return (typeof getPsuLineStyle === 'function') ? getPsuLineStyle(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : { color: '#047857', weight: 4, opacity: 0.9 };
                },
                onEachFeature: function(feature, layer) {
                    var p = feature.properties || {};
                    var isJalan = String(p.jenis_sarana || '').toUpperCase() === 'JALAN';
                    var subJenis = (typeof getPsuSubJenis === 'function') ? getPsuSubJenis(p) : (p.jenis_jalan || p.jenis_saluran || p.tipe_saluran || '');
                    var lineStyle = (typeof getPsuLineStyle === 'function') ? getPsuLineStyle(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : { color: (isJalan ? '#1d4ed8' : '#047857'), weight: 4, opacity: 0.9 };
                    var badgeStyle = (typeof getPsuBadgeStyle === 'function') ? getPsuBadgeStyle(p.kondisi_eksisting, p.kondisi) : { bg: '#DCFCE7', text: '#16A34A', label: (p.kondisi || 'Baik') };
                    var colorDesc = (typeof getPsuColorDescription === 'function') ? getPsuColorDescription(p.jenis_sarana, p.kondisi_eksisting, subJenis, p.kondisi) : (subJenis || p.jenis_sarana);
                    var icon = isJalan ? 'la-road' : 'la-tint';

                    // Explicitly apply stroke styling to ensure SVG path renders correctly
                    if (layer.setStyle) {
                        layer.setStyle(lineStyle);
                    }

                    // Tooltip saat mouse hover
                    var tooltipContent = '<strong>' + escapePopupText(p.nama_sarana || 'Sarana') + '</strong><br>' +
                                         '<span class="badge ' + (isJalan ? 'badge-warning' : 'badge-info') + ' text-white">' + escapePopupText(p.jenis_sarana) + '</span> ' +
                                         '<small>' + escapePopupText(colorDesc) + '</small>';
                    layer.bindTooltip(tooltipContent, { sticky: true });

                    var pjg = parseFloat(p.panjang_meter) || 0;
                    var lbr = parseFloat(p.lebar_meter) || 0;

                    var popup = '<div style="min-width:240px; max-width:280px;">' +
                        '<div class="d-flex justify-content-between align-items-center mb-1">' +
                            '<span class="badge ' + (isJalan ? 'badge-warning' : 'badge-info') + ' text-white px-2 py-1"><i class="la ' + icon + '"></i> ' + escapePopupText(p.jenis_sarana) + '</span>' +
                            '<span class="badge border" style="background:' + badgeStyle.bg + '; color:' + badgeStyle.text + '; font-weight:600;">' + escapePopupText(badgeStyle.label) + '</span>' +
                        '</div>' +
                        '<h6 class="font-weight-bold text-dark mb-1">' + escapePopupText(p.nama_sarana) + '</h6>' +
                        '<small class="text-muted d-block mb-1">Desa ' + escapePopupText(p.nama_desa || '-') + ', Kec. ' + escapePopupText(p.nama_kecamatan || '-') + '</small>' +
                        '<hr class="my-1">' +
                        '<div class="small">' +
                            '<div><strong>Panjang:</strong> ' + pjg.toFixed(1) + ' m' + (lbr > 0 ? ' | <strong>Lebar:</strong> ' + lbr.toFixed(1) + ' m' : '') + '</div>' +
                            '<div><strong>Eksisting / Jenis:</strong> ' + escapePopupText(p.kondisi_eksisting || subJenis || '-') + (subJenis && subJenis !== p.kondisi_eksisting ? ' (' + escapePopupText(subJenis) + ')' : '') + '</div>' +
                            '<div class="mt-1 d-flex align-items-center"><span style="display:inline-block; width:14px; height:14px; border-radius:3px; background:' + lineStyle.color + '; margin-right:6px; border:1px solid #ccc; flex-shrink:0;"></span><span class="text-muted" style="font-size:11px;">' + escapePopupText(colorDesc) + '</span></div>' +
                            (p.sumber_dana ? '<div class="mt-1"><strong>Dana:</strong> ' + escapePopupText(p.sumber_dana) + (p.tahun_bangun ? ' (' + escapePopupText(p.tahun_bangun) + ')' : '') + '</div>' : '') +
                        '</div>';

                    if (p.fotos && p.fotos.length > 0) {
                        popup += '<img src="' + escapePopupText(p.fotos[0]) + '" class="custom-popup-img js-gis-photo" alt="Foto dokumentasi" title="Klik untuk memperbesar" style="cursor:pointer;">';
                        if (p.fotos.length > 1) {
                            popup += '<small class="text-primary d-block text-right mt-1">+' + (p.fotos.length - 1) + ' foto lainnya</small>';
                        }
                    }

                    <?php if (cekAkses(44, 'is_view')): ?>
                    if (p.desa_id) {
                        popup += '<a href="<?= base_url('psu/desa/') ?>' + p.desa_id + '" class="btn btn-xs btn-outline-primary btn-round mt-2 d-block text-center"><i class="la la-list"></i> Buka Inventarisasi Desa</a>';
                    }
                    <?php endif; ?>

                    layer.bindPopup(popup + '</div>');
                    layer.on('popupopen', function(event) {
                        $(event.popup.getElement()).find('.js-gis-photo').on('click', function() {
                            showPopupPhoto(p.fotos[0], p.nama_sarana);
                        });
                    });

                    if (isJalan) {
                        nextJalan.addLayer(layer);
                    } else {
                        nextDrainase.addLayer(layer);
                    }

                    if (layer.getBounds) {
                        allBounds.extend(layer.getBounds());
                    }
                }
            });
        }

        [
            [layerKecamatan, nextKecamatan],
            [layerDesa, nextDesa],
            [layerJalan, nextJalan],
            [layerDrainase, nextDrainase]
        ].forEach(function(pair) {
            pair[0].clearLayers().addLayer(pair[1]);
        });

        if (allBounds.isValid()) {
            map.fitBounds(allBounds, { padding: [30, 30] });
            showMapStatus('');
        } else {
            showMapStatus('Tidak ada data peta untuk filter ini.', 'warning');
        }
    }

    // Load awal
    loadGisData();

    $('#filterKecamatan').on('change', function() {
        var idKec = $(this).val();
        var $desa = $('#filterDesa');
        if (desaRequest) {
            desaRequest.abort();
        }
        $desa.empty().append($('<option>', { value: '', text: '-- Semua Desa --' }));
        if (!idKec) {
            return;
        }

        $desa.prop('disabled', true);
        desaRequest = $.getJSON('<?= base_url("psu/getDesaByKecamatan/") ?>' + idKec)
            .done(function(resp) {
                if (!resp || !resp.success || !Array.isArray(resp.data)) {
                    showMapStatus('Daftar desa gagal dimuat. Silakan pilih kembali kecamatan.', 'danger');
                    return;
                }
                resp.data.forEach(function(item) {
                    $desa.append($('<option>', { value: item.id_desa, text: item.nama_desa }));
                });
            }).fail(function(xhr, status) {
                if (status !== 'abort') {
                    showMapStatus('Daftar desa gagal dimuat. Silakan pilih kembali kecamatan.', 'danger');
                }
            }).always(function() {
                $desa.prop('disabled', false);
                desaRequest = null;
            });
    });

    $('#formFilterMap').on('submit', function(event) {
        event.preventDefault();
        loadGisData();
    });
    $('#btnApplyFilter').on('click', loadGisData);

    $('#btnResetFilter').on('click', function() {
        $('#filterKecamatan').val('').trigger('change');
        $('#filterDesa').val('');
        $('#filterJenis').val('');
        loadGisData();
    });
});

function showPopupPhoto(url, title) {
    $('#gisPhotoTitle').text(title || 'Dokumentasi Lapangan');
    $('#gisPhotoImg').attr('src', url);
    $('#modalGisPhoto').modal('show');
}
</script>
