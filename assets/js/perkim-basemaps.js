(() => {
    function addLayerControl(map, layers, overlays, options) {
        // Hide Google points of interest and transit labels while keeping road labels.
        const googleStyle = encodeURIComponent('s.t:2|s.e:l|p.v:off,s.t:4|s.e:l|p.v:off');
        const googleSatellite = L.tileLayer('https://{s}.google.com/vt/?lyrs=s,h&x={x}&y={y}&z={z}&apistyle=' + googleStyle, {
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            maxZoom: 22,
            attribution: '&copy; <a href="https://maps.google.com/">Google</a>'
        });

        // Replace any legacy initial basemap while keeping overlays on the map.
        for (const layer of Object.values(layers)) {
            if (map.hasLayer(layer)) map.removeLayer(layer);
        }
        googleSatellite.addTo(map);

        return L.control.layers({ 'Peta Satelit (Google)': googleSatellite, ...layers }, overlays, options).addTo(map);
    }

    window.PerkimBasemaps = { addLayerControl };
})();
