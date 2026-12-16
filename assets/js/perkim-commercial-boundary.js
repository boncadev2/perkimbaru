(() => {
    function areaInSquareMeters(points) {
        const radians = Math.PI / 180;
        let area = 0;
        points.forEach((point, index) => {
            const next = points[(index + 1) % points.length];
            area += (next.lng - point.lng) * radians
                * (2 + Math.sin(point.lat * radians) + Math.sin(next.lat * radians));
        });
        return Math.abs(area * 6378137 ** 2 / 2);
    }

    function bindCommercialBoundary(map, point, options) {
        const pin = PerkimMap.markerUpdater(map, point, options);
        const input = document.getElementById('koordinat_polygon_komersil');
        const size = document.getElementById('idLuasLahan');
        const points = PerkimMap.polygonPoints(options.boundary, true).map(pair => L.latLng(pair));
        const statusPerizinan = $('#idSerahTerima');
        const statusPsu = $('#idStatusSerahTerimaPsu');
        const statusFields = statusPerizinan.add(statusPsu);
        const getOverlayColor = () => {
            const status = (String(statusPsu.val() || '').trim() || String(statusPerizinan.val() || '').trim()).toLowerCase();
            return ['sudah', 'sudah serah terima', 'serah terima'].includes(status) ? '#10b981' : '#ec4899';
        };
        const initialColor = getOverlayColor();
        const polygon = L.polygon(points, {
            color: initialColor, fillColor: initialColor, weight: 2.5, fillOpacity: 0.25, interactive: false
        }).addTo(map);
        const syncColor = () => {
            const c = getOverlayColor();
            polygon.setStyle({ color: c, fillColor: c });
        };
        statusFields.on('change.boundaryColor', syncColor);
        map.once('unload', () => statusFields.off('change.boundaryColor', syncColor));
        if (points.length >= 3) map.fitBounds(polygon.getBounds(), { padding: [15, 15], maxZoom: 21 });
        if (!options.editable) return;

        const suffix = options.detail ? 'Edit' : '';
        const status = $('#lblStatusDelineasi' + suffix);
        const toggle = $('#btnToggleDelineasi' + suffix);
        const reset = $('#btnResetDelineasi' + suffix);
        const undo = $('#btnUndoDelineasi');
        const vertices = L.layerGroup().addTo(map);
        const vertexIcon = L.divIcon({ className: '', iconSize: [12, 12],
            html: '<span style="display:block;width:12px;height:12px;border-radius:50%;background:#10b981;border:2px solid white"></span>' });
        let drawing = false;

        function update() {
            polygon.setLatLngs(points);
            input.value = points.length >= 3 ? JSON.stringify(points.map(p => [p.lng, p.lat])) : '';
            if (size) size.value = points.length >= 3 ? Math.round(areaInSquareMeters(points)) : '';
        }

        function showVertices() {
            vertices.clearLayers();
            points.forEach((point, index) => {
                const vertex = L.marker(point, { icon: vertexIcon, draggable: true, bubblingMouseEvents: false });
                vertex.on('drag', event => {
                    points[index] = event.target.getLatLng();
                    update();
                });
                vertices.addLayer(vertex);
            });
        }
        showVertices();

        toggle.off('click').on('click', () => {
            drawing = !drawing;
            toggle.toggleClass('btn-outline-success', !drawing).toggleClass('btn-success text-white', drawing)
                .text(drawing ? 'Selesai Delineasi' : (options.detail ? 'Gambar / Edit Delineasi' : 'Delineasi'));
            map.getContainer().style.cursor = drawing ? 'crosshair' : '';
            status.text(drawing ? 'Klik peta untuk menambah titik polygon'
                : (options.detail ? 'Geser titik polygon untuk mengubah batas' : 'Klik peta untuk pin lokasi'));
            if (drawing) reset.add(undo).show();
        });

        undo.off('click').on('click', () => {
            if (!points.length) return;
            points.pop();
            update();
            showVertices();
        });
        reset.off('click').on('click', () => {
            points.length = 0;
            update();
            showVertices();
        });

        map.on('click', ({ latlng }) => {
            if (drawing) {
                points.push(latlng);
                update();
                showVertices();
                return;
            }
            pin(latlng);
            document.getElementById('lat').value = latlng.lat;
            document.getElementById('lng').value = latlng.lng;
        });
    }

    window.bindCommercialBoundary = bindCommercialBoundary;
})();
