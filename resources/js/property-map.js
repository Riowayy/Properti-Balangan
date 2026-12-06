import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet.markercluster/dist/MarkerCluster.css';
import 'leaflet.markercluster/dist/MarkerCluster.Default.css';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

const markerIcon = L.icon({
    iconUrl, iconRetinaUrl, shadowUrl,
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    shadowSize: [41, 41],
});

const boundaryFiles = {
    regency: '/geo/balangan/regency.geojson',
    district: '/geo/balangan/districts.geojson',
    village: '/geo/balangan/villages.geojson',
};

export async function loadBalanganBoundary(level) {
    if (!Object.hasOwn(boundaryFiles, level)) {
        throw new Error('Tingkat batas wilayah tidak valid.');
    }

    const response = await fetch(boundaryFiles[level]);
    if (!response.ok) {
        throw new Error('Batas wilayah tidak dapat dimuat.');
    }

    return L.geoJSON(await response.json(), {
        attribution: 'Batas wilayah: <a href="https://geoservices.big.go.id/">BIG</a>',
    });
}

const districtStyle = { color: '#8c654c', weight: 1.4, fillColor: '#dfb083', fillOpacity: .15 };

export async function createPropertyMap(container) {
    const districts = await loadBalanganBoundary('district');

    // MarkerCluster 1.x reads Leaflet from the browser global.
    window.L = L;
    await import('leaflet.markercluster');

    const map = L.map(container, { scrollWheelZoom: false });
    const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);
    districts.setStyle(districtStyle).addTo(map);
    map.fitBounds(districts.getBounds());

    const cluster = L.markerClusterGroup({ chunkedLoading: true });
    cluster.addTo(map);

    return { map, districts, cluster, tiles };
}

const symbols = { Rumah: 'R', Kos: 'K', Ruko: 'U', Tanah: 'T' };

function popupContent(property, roomTemplate) {
    const content = document.createElement('article');
    content.className = 'region-popup';
    if (property.photo) {
        const photo = document.createElement('img');
        photo.src = property.photo;
        photo.alt = '';
        content.append(photo);
    }
    for (const [tag, value] of [
        ['small', property.illustrative ? property.category + ' · Lokasi ilustratif demo' : property.category],
        ['strong', property.title], ['span', property.place], ['b', property.price],
    ]) {
        const element = document.createElement(tag);
        element.textContent = value;
        content.append(element);
    }
    const rooms = roomTemplate.content.firstElementChild.cloneNode(true);
    for (const row of rooms.querySelectorAll('[data-room-count]')) {
        const count = property[row.dataset.roomCount];
        if (count == null) row.remove();
        else row.querySelector('b').textContent = count;
    }
    if (rooms.childElementCount) content.append(rooms);

    const link = document.createElement('a');
    link.href = property.detail;
    link.textContent = 'Lihat detail';
    content.append(link);
    return content;
}

async function initExplorer(explorer) {
    const frame = explorer.querySelector('[data-map-frame]');
    const status = frame.querySelector('[data-map-status]');
    const roomTemplate = frame.querySelector('[data-marker-room-counts]');
    const markerIndex = new Map();
    let selection = null;
    let villageLayer;
    let latest = 0;
    let outline;
    let redraw = null;
    let pending = { markers: JSON.parse(frame.querySelector('[data-initial-markers]').textContent) };

    explorer.addEventListener('p06-results', event => {
        pending = event.detail;
        redraw?.(pending);
    });

    const { map, districts, cluster, tiles } = await createPropertyMap(frame.querySelector('[data-property-map]'));
    status.hidden = true;
    tiles.on('tileerror', () => {
        status.textContent = 'Sebagian peta dasar belum dapat dimuat.';
        status.hidden = false;
    });
    tiles.on('load', () => {
        if (frame.querySelector('.leaflet-tile-loaded')) status.hidden = true;
    });
    L.control.scale({ position: 'bottomleft', imperial: false }).addTo(map);

    const fit = () => map.fitBounds(selection?.getBounds() ?? districts.getBounds(), {
        padding: [24, 24], maxZoom: 15, animate: false,
    });
    redraw = async ({ markers, district, village }) => {
        const current = ++latest;
        selection = districts.getLayers().find(layer => layer.feature.properties.code === district);
        outline?.remove();
        outline = null;
        districts.setStyle(districtStyle);
        selection?.setStyle({ color: '#89411f', weight: 3, fillColor: '#cd8351', fillOpacity: .28 });
        map.closePopup();
        cluster.clearLayers();
        markerIndex.clear();
        for (const property of markers) {
            const kind = Object.hasOwn(symbols, property.category) ? property.category : '';
            const icon = kind ? L.divIcon({
                className: 'region-marker', iconSize: [32, 32], iconAnchor: [16, 29], popupAnchor: [0, -24],
                html: '<span data-kind="' + kind + '">' + symbols[kind] + '</span>',
            }) : markerIcon;
            const marker = L.marker([property.latitude, property.longitude], {
                icon, title: property.title, alt: property.title,
            }).bindPopup(() => popupContent(property, roomTemplate), {
                maxWidth: 220,
                autoPanPaddingTopLeft: [12, 60],
                autoPanPaddingBottomRight: [12, 20],
            });
            marker.on('popupopen popupclose', event => {
                const card = explorer.querySelector('[data-property-card="' + property.id + '"]');
                card?.classList.toggle('is-selected', event.type === 'popupopen');
            });
            markerIndex.set(String(property.id), marker);
        }
        cluster.addLayers([...markerIndex.values()]);
        fit();
        if (!village) return;
        try {
            villageLayer ??= await loadBalanganBoundary('village');
            if (current !== latest) return;
            const feature = villageLayer.getLayers().find(layer => layer.feature.properties.code === village)?.feature;
            if (feature) {
                outline = selection = L.geoJSON(feature, {
                    interactive: false, style: { color: '#89411f', weight: 3, fillColor: '#cd8351', fillOpacity: .35 },
                }).addTo(map);
                fit();
            }
        } catch {
            status.textContent = 'Batas desa belum dapat dimuat. Peta menampilkan kecamatan.';
            status.hidden = false;
        }
    };
    redraw(pending);

    explorer.addEventListener('click', async event => {
        const focus = event.target.closest('[data-focus-property]');
        if (focus) {
            const marker = markerIndex.get(focus.dataset.focusProperty);
            if (marker) {
                frame.scrollIntoView({ block: 'nearest' });
                cluster.zoomToShowLayer(marker, () => {
                    marker.openPopup();
                    marker.getElement()?.focus({ preventScroll: true });
                });
            }
        }
        if (event.target.closest('[data-map-reset]')) {
            map.closePopup();
            fit();
        }
        if (event.target.closest('[data-map-fullscreen]')) {
            if (document.fullscreenElement === frame) await document.exitFullscreen();
            else if (frame.requestFullscreen) {
                try {
                    await frame.requestFullscreen();
                } catch {
                    frame.classList.toggle('region-map-expanded');
                    map.invalidateSize();
                }
            } else {
                frame.classList.toggle('region-map-expanded');
                map.invalidateSize();
            }
        }
    });
    document.addEventListener('fullscreenchange', () => {
        frame.querySelector('[data-map-fullscreen]').setAttribute('aria-pressed', String(document.fullscreenElement === frame));
        map.invalidateSize();
    });
}

const explorer = document.querySelector('[data-explorer]');
if (explorer) initExplorer(explorer).catch(() => {
    const status = explorer.querySelector('[data-map-status]');
    status.textContent = 'Peta tidak dapat dimuat. Daftar properti masih dapat digunakan.';
    status.hidden = false;
});
