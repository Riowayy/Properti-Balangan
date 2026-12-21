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

const boundaries = new Map();
const boundaryOptions = {
    attribution: 'Batas wilayah: <a href="https://geoservices.big.go.id/">BIG</a>',
    interactive: false,
};

let pageLifecycle;
const pageMaps = new Set();
let previewObserver;
let initializedPage;

function createMap(container, options) {
    const map = L.map(container, options);
    pageMaps.add(map);
    return map;
}

function loadBoundary(level, url) {
    const cached = boundaries.get(level);
    if (cached?.url === url) {
        return cached.data;
    }

    const data = fetch(url).then(response => {
        if (!response.ok) throw new Error('Batas wilayah tidak dapat dimuat.');
        return response.json();
    }).catch(error => {
        if (boundaries.get(level)?.data === data) boundaries.delete(level);
        throw error;
    });
    boundaries.set(level, { url, data });
    return data;
}

const regencyStyle = { color: '#fff1d7', weight: 4, fill: false, className: 'region-regency-outline' };
const districtStyle = { color: '#f3dfbb', weight: 1.75, fillColor: '#9d603e', fillOpacity: .13, className: 'region-district-outline' };
const selectionStyle = { color: '#ffd580', weight: 3, fillColor: '#b67540', fillOpacity: .28 };
const osmCredit = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

function setupBasemap(map, frame, preferSatellite = false) {
    const status = frame.querySelector('[data-map-status]');
    const streetsButton = frame.querySelector('[data-map-streets]');
    const satelliteButton = frame.querySelector('[data-map-satellite]');
    const key = frame.dataset.maptilerKey.trim();
    const streets = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: osmCredit,
    });
    const satellite = key ? L.tileLayer(
        'https://api.maptiler.com/maps/satellite-v4/{z}/{x}/{y}.jpg?key=' + encodeURIComponent(key),
        {
            tileSize: 512, zoomOffset: -1, minZoom: 1, maxZoom: 19,
            className: 'maptiler-satellite',
            referrerPolicy: 'strict-origin-when-cross-origin',
            attribution: '<a href="https://www.maptiler.com/copyright/">&copy; MapTiler</a> ' + osmCredit,
        },
    ) : null;

    const logo = L.control({ position: 'bottomleft' });
    logo.onAdd = () => {
        const link = L.DomUtil.create('a', 'maptiler-logo');
        link.href = 'https://www.maptiler.com/';
        const image = L.DomUtil.create('img', '', link);
        image.src = 'https://api.maptiler.com/resources/logo.svg';
        image.alt = 'MapTiler';
        return link;
    };
    let active;

    const show = (layer, message = '') => {
        status.textContent = message;
        status.hidden = !message;
        if (layer === active) return;
        active?.remove();
        logo.remove();
        active = layer;
        const isSatellite = layer === satellite;
        frame.dataset.basemap = isSatellite ? 'satellite' : 'streets';
        streetsButton?.setAttribute('aria-pressed', String(!isSatellite));
        satelliteButton?.setAttribute('aria-pressed', String(isSatellite));
        if (isSatellite) logo.addTo(map);
        layer.addTo(map);
    };

    satellite?.on('tileerror', () => {
        if (active === satellite) show(streets, 'Satelit gagal dimuat. Peta jalan ditampilkan.');
    });
    streets.on('tileerror', () => {
        if (active !== streets) return;
        const message = 'Sebagian peta jalan belum dapat dimuat.';
        if (!status.textContent.includes(message)) {
            status.textContent = [status.textContent, message].filter(Boolean).join(' ');
        }
        status.hidden = false;
    });

    const showSatellite = () => satellite
        ? show(satellite)
        : show(streets, 'Satelit belum dikonfigurasi. Peta jalan ditampilkan.');
    streetsButton?.addEventListener('click', () => show(streets));
    satelliteButton?.addEventListener('click', showSatellite);
    if (preferSatellite) showSatellite();
    else show(streets);
}

function containsPoint(boundary, longitude, latitude) {
    const inRing = ring => {
        let inside = false;
        for (let i = 0, previous = ring.length - 1; i < ring.length; previous = i++) {
            const [x, y] = ring[i];
            const [px, py] = ring[previous];
            if ((y > latitude) !== (py > latitude) && longitude < (px - x) * (latitude - y) / (py - y) + x) {
                inside = !inside;
            }
        }
        return inside;
    };
    return boundary.getLayers().some(({ feature: { geometry } }) => {
        const polygons = geometry.type === 'MultiPolygon' ? geometry.coordinates : [geometry.coordinates];
        return polygons.some(([exterior, ...holes]) => inRing(exterior) && !holes.some(inRing));
    });
}

function setupUserLocation(map, frame, regency, fitRegency) {
    const button = frame.querySelector('[data-map-locate]');
    const status = frame.querySelector('[data-location-status]');
    const location = L.layerGroup().addTo(map);
    const pane = map.createPane('userLocation');
    pane.style.zIndex = 620;
    pane.style.pointerEvents = 'none';
    const announce = message => {
        status.textContent = message;
        status.hidden = false;
        button.disabled = false;
    };

    button.addEventListener('click', () => {
        location.clearLayers();
        if (!navigator.geolocation || !window.isSecureContext) {
            announce('Lokasi tidak tersedia. Buka halaman melalui HTTPS atau localhost.');
            return;
        }

        announce('Mencari lokasi Anda…');
        button.disabled = true;
        navigator.geolocation.getCurrentPosition(({ coords: { latitude, longitude, accuracy } }) => {
            if (!frame.isConnected) return;
            if (!containsPoint(regency, longitude, latitude)) {
                announce('Lokasi Anda berada di luar Kabupaten Balangan.');
                return;
            }
            const point = [latitude, longitude];
            L.circle(point, {
                radius: accuracy, color: '#2563eb', fillColor: '#60a5fa', fillOpacity: .2,
                weight: 2, pane: 'userLocation', interactive: false, className: 'region-location-accuracy',
            }).addTo(location);
            L.circleMarker(point, {
                radius: 7, color: '#fff', weight: 2, fillColor: '#2563eb',
                fillOpacity: 1, pane: 'userLocation', interactive: false, className: 'region-location-dot',
            }).addTo(location);
            // Use the fixed regency view when the point is offscreen.
            if (!map.getBounds().contains(point)) fitRegency();
            announce('Lokasi Anda ditampilkan. Akurasi sekitar ' + Math.round(accuracy) + ' m.');
        }, ({ code }) => frame.isConnected && announce({
            1: 'Izin lokasi ditolak. Anda tetap dapat menelusuri peta.',
            3: 'Waktu pencarian lokasi habis. Coba lagi.',
        }[code] ?? 'Lokasi tidak dapat ditemukan. Coba lagi.'), { timeout: 10000 });
    });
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
    link.addEventListener('click', event => {
        if (event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        window.Livewire.navigate(property.detail);
    });
    link.textContent = 'Lihat detail';
    content.append(link);
    return content;
}

async function initExplorer(explorer) {
    const signal = pageLifecycle.signal;
    const frame = explorer.querySelector('[data-map-frame]');
    frame.querySelector('[data-map-tools]').disabled = true;
    const status = frame.querySelector('[data-map-status]');
    const roomTemplate = frame.querySelector('[data-marker-room-counts]');
    const markerIndex = new Map();
    const urls = JSON.parse(explorer.closest('[data-boundary-urls]').dataset.boundaryUrls);
    let selection = null;
    let latest = 0;
    let outline;
    let redraw = null;
    const initial = JSON.parse(frame.querySelector('[data-initial-markers]').textContent);
    let pending = Array.isArray(initial) ? { markers: initial } : initial;

    explorer.addEventListener('p06-results', event => {
        pending = event.detail;
        redraw?.(pending);
    }, { signal });

    // MarkerCluster 1.x reads Leaflet from the browser global.
    window.L = L;
    const [regencyData, districtData] = await Promise.all([
        loadBoundary('regency', urls.regency), loadBoundary('district', urls.district), import('leaflet.markercluster'),
    ]);
    if (signal.aborted) return;
    const regency = L.geoJSON(regencyData, boundaryOptions);
    const districts = L.geoJSON(districtData, boundaryOptions);
    const map = createMap(frame.querySelector('[data-property-map]'), {
        scrollWheelZoom: false, minZoom: 2, maxZoom: 19, zoomSnap: .25,
    });
    const fitBounds = layer => map.fitBounds(layer.getBounds(), {
        paddingTopLeft: [20, 20], paddingBottomRight: [20, 28], maxZoom: 15, animate: false,
    });
    fitBounds(regency);
    setupBasemap(map, frame);
    districts.setStyle(districtStyle).addTo(map);
    regency.setStyle(regencyStyle).addTo(map);
    const cluster = L.markerClusterGroup({ chunkedLoading: true }).addTo(map);
    L.control.scale({ position: 'bottomleft', imperial: false }).addTo(map);
    setupUserLocation(map, frame, regency, () => fitBounds(regency));
    frame.querySelector('[data-map-tools]').disabled = false;

    const fit = () => fitBounds(selection ?? regency);
    redraw = async ({ markers, district, village }) => {
        if (signal.aborted) return;
        frame.querySelector('[data-initial-markers]').textContent = JSON.stringify({ markers, district, village });
        const current = ++latest;
        selection = districts.getLayers().find(layer => layer.feature.properties.code === district);
        outline?.remove();
        outline = null;
        districts.setStyle(districtStyle);
        selection?.setStyle(selectionStyle);
        map.closePopup();
        cluster.clearLayers();
        markerIndex.clear();
        for (const property of markers) {
            const categoryKey = property.category_key ?? property.category;
            const kind = Object.hasOwn(symbols, categoryKey) ? categoryKey : '';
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
            const villageData = await loadBoundary('village', urls.village);
            if (signal.aborted || current !== latest) return;
            const feature = villageData.features.find(feature => feature.properties.code === village);
            if (feature) {
                outline = selection = L.geoJSON(feature, {
                    interactive: false, style: { ...selectionStyle, dashArray: '6 4', className: 'region-village-outline' },
                }).addTo(map);
                fit();
            }
        } catch {
            if (signal.aborted || current !== latest) return;
            status.textContent = 'Batas desa belum dapat dimuat. Peta menampilkan kecamatan.';
            status.hidden = false;
        }
    };
    redraw(pending);

    const syncFullscreen = () => {
        const expanded = document.fullscreenElement === frame || frame.classList.contains('region-map-expanded');
        frame.querySelector('[data-map-fullscreen]').setAttribute('aria-pressed', String(expanded));
        if (expanded) map.scrollWheelZoom.enable();
        else map.scrollWheelZoom.disable();
        map.invalidateSize({ debounceMoveend: true });
    };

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
            else if (!frame.classList.contains('region-map-expanded') && frame.requestFullscreen) {
                try {
                    await frame.requestFullscreen();
                } catch {
                    frame.classList.toggle('region-map-expanded');
                    syncFullscreen();
                }
            } else {
                frame.classList.toggle('region-map-expanded');
                syncFullscreen();
            }
        }
    }, { signal });
    document.addEventListener('fullscreenchange', syncFullscreen, { signal });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && frame.classList.contains('region-map-expanded')) {
            frame.classList.remove('region-map-expanded');
            syncFullscreen();
        }
    }, { signal });
}

function initPreview(frame) {
    const container = frame.querySelector('[data-property-map]');
    const point = [Number(container.dataset.latitude), Number(container.dataset.longitude)];
    const map = createMap(container, {
        zoomControl: false, keyboard: false, dragging: false, scrollWheelZoom: false,
        touchZoom: false, doubleClickZoom: false, boxZoom: false, tapHold: false,
    }).setView(point, 16);
    L.marker(point, { icon: markerIcon, alt: 'Lokasi properti', keyboard: false }).addTo(map);
    setupBasemap(map, frame, true);
}

async function initEditor(frame, signal) {
    const container = frame.querySelector('[data-property-map]');
    const fields = frame.closest('[data-location-editor]');
    const inputs = [...fields.querySelectorAll('[data-coordinate]')];
    const map = createMap(container, { scrollWheelZoom: false }).setView([-2.31, 115.53], 10);
    const readPoint = () => {
        const values = inputs.map(input => input.value.trim());
        const [lat, lng] = values.map(Number);
        return values.every(Boolean) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180 ? [lat, lng] : null;
    };
    let marker;
    const updateMarker = () => {
        const point = readPoint();
        if (point) {
            if (marker) marker.setLatLng(point);
            else marker = L.marker(point, { icon: markerIcon, alt: 'Titik properti yang dipilih', keyboard: false }).addTo(map);
        } else {
            marker?.remove();
            marker = null;
        }
    };
    const observer = new ResizeObserver(() => map.invalidateSize({ pan: false }));
    observer.observe(container);
    signal.addEventListener('abort', () => observer.disconnect(), { once: true });
    fields.addEventListener('input', event => {
        if (event.target.matches('[data-coordinate]')) updateMarker();
    }, { signal });
    map.on('click', ({ latlng }) => {
        [latlng.lat, latlng.lng].forEach((coordinate, index) => {
            inputs[index].value = coordinate.toFixed(6);
            inputs[index].dispatchEvent(new Event('input', { bubbles: true }));
        });
    });
    updateMarker();
    setupBasemap(map, frame);
    if (marker) map.setView(marker.getLatLng(), 15);

    try {
        const data = await loadBoundary('regency', frame.dataset.boundaryUrl);
        if (signal.aborted) return;
        const accent = getComputedStyle(frame).getPropertyValue('--admin-accent').trim();
        const boundary = L.geoJSON(data, { ...boundaryOptions, style: { color: accent, weight: 2, fill: false } }).addTo(map);
        if (!marker) map.fitBounds(boundary.getBounds(), { padding: [12, 12] });
    } catch {
        if (signal.aborted) return;
        const status = frame.querySelector('[data-map-status]');
        status.textContent = 'Batas Balangan gagal dimuat. Koordinat tetap dapat diisi.';
        status.hidden = false;
    }
}

function initializePageMaps() {
    const root = document.querySelector('main');
    if (root === initializedPage) return;
    initializedPage = root;
    pageLifecycle = new AbortController();
    const preview = document.querySelector('[data-map-preview]');
    const editor = document.querySelector('[data-map-editor]');
    if (preview || editor) {
        previewObserver = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            previewObserver.disconnect();
            if (preview) initPreview(preview);
            else initEditor(editor, pageLifecycle.signal);
        }, { rootMargin: '160px' });
        previewObserver.observe(preview ?? editor);
    }

    const explorer = document.querySelector('[data-explorer]');
    if (explorer) initExplorer(explorer).catch(() => {
        if (!explorer.isConnected) return;
        const status = explorer.querySelector('[data-map-status]');
        status.textContent = 'Peta tidak dapat dimuat. Daftar properti masih dapat digunakan.';
        status.hidden = false;
    });
}

document.addEventListener('livewire:navigating', () => {
    pageLifecycle?.abort();
    previewObserver?.disconnect();
    for (const map of pageMaps) map.remove();
    pageMaps.clear();
    initializedPage = null;
});
document.addEventListener('livewire:navigated', initializePageMaps);
initializePageMaps();
