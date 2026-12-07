(() => {
    const maps = new WeakMap();
    const defaultCenter = [0.34175354960496535, 101.02739911929599];

    function coordinates(lat, lng) {
        if (lat === null || lng === null || String(lat).trim() === '' || String(lng).trim() === '') return null;
        const point = [Number(lat), Number(lng)];
        return Number.isFinite(point[0]) && Number.isFinite(point[1])
            && Math.abs(point[0]) <= 90 && Math.abs(point[1]) <= 180 ? point : null;
    }

    function satellite(container, center = defaultCenter, zoom = 13) {
        const element = document.getElementById(container);
        if (maps.has(element)) maps.get(element).remove();
        const map = L.map(element).setView(center || defaultCenter, zoom);
        maps.set(element, map);
        const esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 19,
            maxZoom: 22,
            attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community'
        }).addTo(map);
        L.control.layers(PerkimBasemaps.withGoogle({ 'Peta Satelit (Esri)': esri })).addTo(map);
        if (typeof ResizeObserver !== 'undefined') {
            const observer = new ResizeObserver(() => map.invalidateSize({ pan: false }));
            observer.observe(element);
            map.on('unload', () => observer.disconnect());
        }
        return map;
    }

    function markerUpdater(map, point, options = {}) {
        const popup = document.createElement('div');
        if (options.photo) {
            const image = document.createElement('img');
            image.src = options.photo;
            image.alt = 'Foto lokasi';
            image.width = image.height = 54;
            popup.appendChild(image);
        }
        for (const text of options.labels || []) {
            if (!text) continue;
            const line = document.createElement('div');
            line.textContent = text;
            popup.appendChild(line);
        }

        let marker;
        function update(latlng) {
            if (marker) {
                marker.setLatLng(latlng);
            } else {
                marker = L.marker(latlng).addTo(map);
                if (popup.childNodes.length) marker.bindPopup(popup);
            }
        }
        if (point) update(point);
        return update;
    }

    function bindLocation(map, point, options = {}) {
        const update = markerUpdater(map, point, options);
        if (!options.editable) return;
        map.on('click', ({ latlng }) => {
            update(latlng);
            document.getElementById('lat').value = latlng.lat;
            document.getElementById(options.longitude || 'lng').value = latlng.lng;
        });
    }

    function polygonPoints(raw, longitudeFirst = false) {
        let pairs = raw;
        if (typeof raw === 'string') {
            try {
                pairs = JSON.parse(raw);
            } catch {
                pairs = Array.from(raw.matchAll(/\(\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*\)/g),
                    match => [match[1], match[2]]);
            }
        }
        if (!Array.isArray(pairs)) return [];
        return pairs.map(pair => Array.isArray(pair)
            ? coordinates(pair[longitudeFirst ? 1 : 0], pair[longitudeFirst ? 0 : 1])
            : coordinates(pair?.lat, pair?.lng)).filter(Boolean);
    }

    function showBoundaries(map, records, options = {}) {
        const layers = L.featureGroup().addTo(map);
        for (const record of records || []) {
            const points = polygonPoints(record.polygon);
            if (points.length < 3) continue;
            L.polygon(points, { color: record.warna || options.color || '#d22', weight: 1, fillOpacity: 0.25 })
                .addTo(layers);
        }
        if (layers.getBounds().isValid()) map.fitBounds(layers.getBounds(), { padding: [12, 12], maxZoom: 19 });
    }

    function drawBoundary(map, onChange) {
        const layers = L.featureGroup().addTo(map);
        map.addControl(new L.Control.Draw({
            draw: { polygon: { allowIntersection: false }, marker: false, circle: false, circlemarker: false,
                rectangle: false, polyline: false },
            edit: { featureGroup: layers }
        }));
        function sync() {
            const layer = layers.getLayers()[0];
            onChange(layer ? layer.getLatLngs()[0] : []);
        }
        map.on(L.Draw.Event.CREATED, event => {
            layers.clearLayers().addLayer(event.layer);
            sync();
        });
        map.on(L.Draw.Event.EDITED + ' ' + L.Draw.Event.DELETED, sync);
    }

    window.PerkimMap = { satellite, coordinates, bindLocation, markerUpdater, polygonPoints, showBoundaries, drawBoundary };
})();
