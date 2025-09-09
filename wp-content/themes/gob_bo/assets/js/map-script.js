
// maps
document.addEventListener("DOMContentLoaded", () => {
    const mapContainer = document.getElementById("map");
    if (mapContainer && typeof L !== "undefined") {
        const lat = parseFloat(mapContainer.getAttribute("data-lat"));
        const lng = parseFloat(mapContainer.getAttribute("data-lng"));

        const map = L.map(mapContainer).setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        L.marker([lat, lng]).addTo(map);
    }
});