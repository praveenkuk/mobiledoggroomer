// Loaded on demand (only on pages that show a map, and only once the map scrolls into view).
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

export default function initMap(el) {
    let points = [];
    try {
        points = JSON.parse(el.dataset.points || '[]');
    } catch (e) {
        return;
    }
    if (!points.length) {
        el.remove();
        return;
    }

    const map = L.map(el, { scrollWheelZoom: false, zoomControl: true });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);

    const icon = L.divIcon({ className: 'map-pin-wrap', html: '<span class="map-pin"></span>', iconSize: [28, 28], iconAnchor: [14, 28], popupAnchor: [0, -26] });

    const bounds = [];
    points.forEach((p) => {
        const marker = L.marker([p.lat, p.lng], { icon, title: p.name, alt: p.name }).addTo(map);
        // Build the popup with DOM nodes, never HTML strings, so names can't inject markup.
        const box = document.createElement('div');
        const strong = document.createElement('strong');
        strong.textContent = p.name;
        box.appendChild(strong);
        if (p.rating) {
            const r = document.createElement('div');
            r.textContent = p.rating + ' on Google';
            box.appendChild(r);
        }
        if (p.url) {
            const a = document.createElement('a');
            a.href = p.url;
            a.textContent = 'View profile';
            box.appendChild(a);
        }
        marker.bindPopup(box);
        bounds.push([p.lat, p.lng]);
    });

    if (bounds.length === 1) {
        map.setView(bounds[0], 14);
    } else {
        map.fitBounds(bounds, { padding: [30, 30], maxZoom: 13 });
    }
}
