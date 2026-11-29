<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    lat: { type: Number, required: true },
    lng: { type: Number, required: true },
    zoom: { type: Number, default: 12 },
    visible: { type: Boolean, default: false },
});

const el = ref(null);
let map;
let starting = false;

// Load Leaflet and tiles only once the Contact section is actually shown (desktop: panel active;
// mobile: scrolled into view), so the first page load stays light.
async function init() {
    if (map || starting || !el.value) return;
    starting = true;
    const L = (await import('leaflet')).default;
    await import('leaflet/dist/leaflet.css');

    map = L.map(el.value, { scrollWheelZoom: false, attributionControl: true }).setView([props.lat, props.lng], props.zoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);
    map.attributionControl.setPrefix(false); // drop the "Leaflet" credit; the OSM credit is required and stays
    L.circleMarker([props.lat, props.lng], { radius: 7, color: '#ffffff', weight: 2, fillColor: '#111111', fillOpacity: 1 }).addTo(map);
}

onMounted(() => props.visible && init());

// Leaflet measures its container on init; re-measure after the panel fade-in finishes.
watch(
    () => props.visible,
    (v) => {
        if (!v) return;
        if (!map) init();
        setTimeout(() => map?.invalidateSize(), 320);
    },
);

onBeforeUnmount(() => map?.remove());
</script>

<template>
    <div ref="el" class="osm-map h-full w-full bg-stone-200" role="region" aria-label="Map of Amsterdam"></div>
</template>

<style scoped>
.osm-map :deep(.leaflet-tile-pane) {
    filter: grayscale(1) contrast(0.95) brightness(1.03);
}

.osm-map :deep(.leaflet-control-attribution) {
    background: rgba(245, 245, 244, 0.7);
    color: #a8a29e;
    font-size: 9px;
    line-height: 1.4;
    padding: 0 5px;
    border-top-left-radius: 6px;
}

.osm-map :deep(.leaflet-control-attribution a) {
    color: #a8a29e;
}
</style>
