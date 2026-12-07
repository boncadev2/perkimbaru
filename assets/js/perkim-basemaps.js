(() => {
    function withGoogle(layers) {
        const googleSatellite = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            maxZoom: 22,
            attribution: '&copy; <a href="https://maps.google.com/">Google</a>'
        });
        return { ...layers, 'Peta Satelit (Google)': googleSatellite };
    }

    window.PerkimBasemaps = { withGoogle };
})();
