{{-- resources/views/map.blade.php --}}
@extends('layouts.main')

@section('title', 'Peta Bencana Nasional')

@push('styles')
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet"
      href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
    #map { height: calc(100vh - 120px); width: 100%; border-radius: 8px; }
    .filter-panel {
        position: absolute; top: 80px; right: 10px;
        z-index: 1000; width: 260px;
        background: white; border-radius: 8px;
        padding: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.15);
    }
    .legend-box {
        position: absolute; bottom: 30px; left: 10px;
        z-index: 1000; background: white;
        padding: 10px 14px; border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15); font-size: 13px;
    }
    .legend-dot {
        width: 12px; height: 12px;
        border-radius: 50%; display: inline-block; margin-right: 6px;
    }
</style>
@endpush

@section('content')
<div class="position-relative">

    {{-- Peta Utama --}}
    <div id="map"></div>

    {{-- Panel Filter --}}
    <div class="filter-panel">
        <h6 class="fw-bold mb-3">
            <i class="bi bi-funnel me-1"></i> Filter Layer
        </h6>

        <div class="mb-2">
            <label class="form-label small fw-semibold">Jenis Bencana</label>
            <select id="filterJenis" class="form-select form-select-sm">
                <option value="">Semua Jenis</option>
                <option value="banjir">Banjir</option>
                <option value="cuaca_ekstrem">Cuaca Ekstrem</option>
                <option value="erupsi_gunung_api">Erupsi Gunung Api</option>
                <option value="gelombang_pasang_abrasi">Gelombang & Abrasi</option>
                <option value="gempa_bumi">Gempa Bumi</option>
                <option value="kebakaran_hutan_lahan">Kebakaran Hutan & Lahan</option>
                <option value="kekeringan">Kekeringan</option>
                <option value="tanah_longsor">Tanah Longsor</option>
                <option value="tsunami">Tsunami</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-semibold">Tahun Kejadian</label>
            <select id="filterTahun" class="form-select form-select-sm">
                <option value="">Semua Tahun</option>
                <option value="2024" selected>2024</option>
                <option value="2023">2023</option>
            </select>
        </div>

        <button id="btnApplyFilter"
                class="btn btn-danger btn-sm w-100 mb-2">
            <i class="bi bi-search me-1"></i> Terapkan Filter
        </button>
        <button id="btnResetFilter"
                class="btn btn-outline-secondary btn-sm w-100">
            Reset
        </button>

        <hr class="my-3">
        <div class="small fw-semibold mb-2">Tampilkan Layer</div>
        <div class="form-check form-switch mb-1">
            <input class="form-check-input" type="checkbox"
                   id="togglePoint" checked>
            <label class="form-check-label small"
                   for="togglePoint">Titik Kejadian</label>
        </div>
        <div class="form-check form-switch mb-1">
            <input class="form-check-input" type="checkbox"
                   id="toggleRoute" checked>
            <label class="form-check-label small"
                   for="toggleRoute">Jalur Evakuasi</label>
        </div>
        <div class="form-check form-switch mb-1">
            <input class="form-check-input" type="checkbox"
                   id="toggleArea" checked>
            <label class="form-check-label small"
                   for="toggleArea">Area Terdampak</label>
        </div>
        <div class="form-check form-switch mb-1">
            <input class="form-check-input" type="checkbox"
                   id="toggleHeatmap">
            <label class="form-check-label small"
                   for="toggleHeatmap">Heatmap</label>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox"
                   id="toggleChoropleth">
            <label class="form-check-label small"
                   for="toggleChoropleth">Choropleth Provinsi</label>
        </div>
    </div>

    {{-- Legenda --}}
    <div class="legend-box">
        <div class="fw-semibold mb-2">Jenis Bencana</div>
        @php
        $legendItems = [
            '#3498db' => 'Banjir',
            '#9b59b6' => 'Cuaca Ekstrem',
            '#e74c3c' => 'Erupsi Gunung Api',
            '#1abc9c' => 'Gelombang & Abrasi',
            '#e67e22' => 'Gempa Bumi',
            '#c0392b' => 'Kebakaran Hutan & Lahan',
            '#f39c12' => 'Kekeringan',
            '#795548' => 'Tanah Longsor',
            '#2980b9' => 'Tsunami',
        ];
        @endphp
        @foreach ($legendItems as $warna => $label)
            <div class="mb-1">
                <span class="legend-dot"
                      style="background:{{ $warna }}"></span>
                {{ $label }}
            </div>
        @endforeach
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>

<script>
// ── Inisialisasi Peta ────────────────────────────────────────────────
const map = L.map('map', {
    center: [-2.5, 117.0],
    zoom: 5,
    zoomControl: true,
});

// ── Basemap ──────────────────────────────────────────────────────────
const osmBase = L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    { attribution: '© OpenStreetMap' }
).addTo(map);

const satellite = L.tileLayer(
    'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
    { attribution: '© ESRI' }
);

// ── Layer Groups ──────────────────────────────────────────────────────
let pointLayer, routeLayer, areaLayer, heatLayer, choroplethLayer;

// ── Fungsi Load Titik Bencana ────────────────────────────────────────
function loadDisasterPoints(jenis = '', tahun = '') {
    if (pointLayer) map.removeLayer(pointLayer);

    let url = '/api/v1/disaster-points?';
    if (jenis) url += `jenis=${jenis}&`;
    if (tahun) url += `tahun=${tahun}&`;

    fetch(url)
        .then(r => r.json())
        .then(data => {
            pointLayer = L.geoJSON(data, {
                pointToLayer: (feature, latlng) => {
                    // CircleMarker berwarna per jenis bencana
                    return L.circleMarker(latlng, {
                        radius      : 8,
                        fillColor   : feature.properties.warna,
                        color       : '#fff',
                        weight      : 1.5,
                        fillOpacity : 0.9,
                    });
                },
                onEachFeature: (feature, layer) => {
                    const p = feature.properties;
                    layer.bindPopup(`
                        <div style="min-width:200px">
                          <h6 class="mb-1">${p.nama}</h6>
                          <span class="badge"
                                style="background:${p.warna}">
                              ${p.jenis.replace(/_/g,' ')}
                          </span>
                          <hr class="my-1">
                          <small>
                            📅 ${p.tanggal}<br>
                            🏠 ${p.provinsi}<br>
                            👤 Korban: ${p.korban}<br>
                            💰 Kerugian: ${p.kerugian}
                          </small>
                          ${p.foto ? `<br><img src="${p.foto}"
                                         width="180"
                                         class="mt-2 rounded">` : ''}
                          <div class="mt-2">
                            <a href="${p.edit_url}"
                               class="btn btn-xs btn-warning">Edit</a>
                          </div>
                        </div>
                    `);
                }
            });

            if (document.getElementById('togglePoint').checked) {
                pointLayer.addTo(map);
            }
        });
}

// ── Fungsi Load Jalur Evakuasi ───────────────────────────────────────
function loadRoutes() {
    if (routeLayer) map.removeLayer(routeLayer);

    fetch('/api/v1/evacuation-routes')
        .then(r => r.json())
        .then(data => {
            routeLayer = L.geoJSON(data, {
                style: f => ({
                    color  : f.properties.warna,
                    weight : 3,
                    opacity: 0.8,
                }),
                onEachFeature: (f, layer) => {
                    const p = f.properties;
                    layer.bindPopup(`
                        <b>${p.nama}</b><br>
                        Status: ${p.status}<br>
                        Panjang: ${p.panjang}<br>
                        Provinsi: ${p.provinsi}
                    `);
                }
            });

            if (document.getElementById('toggleRoute').checked) {
                routeLayer.addTo(map);
            }
        });
}

// ── Fungsi Load Area Terdampak ───────────────────────────────────────
function loadAreas() {
    if (areaLayer) map.removeLayer(areaLayer);

    fetch('/api/v1/affected-areas')
        .then(r => r.json())
        .then(data => {
            areaLayer = L.geoJSON(data, {
                style: f => ({
                    fillColor  : f.properties.warna,
                    fillOpacity: 0.35,
                    color      : f.properties.warna,
                    weight     : 1.5,
                }),
                onEachFeature: (f, layer) => {
                    const p = f.properties;
                    layer.bindPopup(`
                        <b>${p.nama}</b><br>
                        Jenis: ${p.jenis}<br>
                        Risiko: <b>${p.risiko}</b><br>
                        Luas: ${p.luas}<br>
                        Provinsi: ${p.provinsi}
                    `);
                }
            });

            if (document.getElementById('toggleArea').checked) {
                areaLayer.addTo(map);
            }
        });
}

// ── Fungsi Load Heatmap ──────────────────────────────────────────────
function loadHeatmap(jenis = '') {
    if (heatLayer) map.removeLayer(heatLayer);

    const url = jenis
        ? `/api/v1/heatmap?jenis=${jenis}`
        : '/api/v1/heatmap';

    fetch(url)
        .then(r => r.json())
        .then(points => {
            heatLayer = L.heatLayer(points, {
                radius  : 25,
                blur    : 15,
                maxZoom : 10,
                gradient: { 0.4:'blue', 0.65:'lime', 1:'red' }
            });

            if (document.getElementById('toggleHeatmap').checked) {
                heatLayer.addTo(map);
            }
        });
}

// ── Fungsi Load Choropleth ───────────────────────────────────────────
function loadChoropleth(tahun = '2024') {
    if (choroplethLayer) map.removeLayer(choroplethLayer);

    fetch(`/api/v1/choropleth?tahun=${tahun}`)
        .then(r => r.json())
        .then(data => {
            // Cari nilai max untuk gradasi warna
            const totals = data.features.map(f => f.properties.total);
            const maxVal = Math.max(...totals);

            choroplethLayer = L.geoJSON(data, {
                style: f => {
                    const total = f.properties.total;
                    const rasio = total / maxVal;
                    // Gradasi: putih → merah tua
                    const r = Math.round(255 * rasio + 255 * (1 - rasio));
                    const g = Math.round(50  * rasio + 255 * (1 - rasio));
                    const b = Math.round(50  * rasio + 255 * (1 - rasio));
                    return {
                        fillColor  : `rgb(${r},${g},${b})`,
                        fillOpacity: 0.6,
                        color      : '#333',
                        weight     : 1,
                    };
                },
                onEachFeature: (f, layer) => {
                    const p = f.properties;
                    layer.bindTooltip(`
                        <b>${p.nama}</b><br>
                        Total: ${p.total} kejadian<br>
                        Banjir: ${p.banjir} |
                        Karhutla: ${p.karhutla} |
                        Longsor: ${p.longsor}
                    `, { sticky: true });

                    layer.on('click', function () {
                        // Zoom ke provinsi yang diklik
                        map.fitBounds(layer.getBounds());
                    });
                }
            });

            if (document.getElementById('toggleChoropleth').checked) {
                choroplethLayer.addTo(map);
            }
        });
}

// ── Inisialisasi Semua Layer ─────────────────────────────────────────
loadDisasterPoints();
loadRoutes();
loadAreas();
loadHeatmap();
loadChoropleth();

// ── Toggle Switch Layer ──────────────────────────────────────────────
function bindToggle(checkboxId, getLayer) {
    document.getElementById(checkboxId).addEventListener('change', function() {
        const layer = getLayer();
        if (!layer) return;
        this.checked ? layer.addTo(map) : map.removeLayer(layer);
    });
}

bindToggle('togglePoint',      () => pointLayer);
bindToggle('toggleRoute',      () => routeLayer);
bindToggle('toggleArea',       () => areaLayer);
bindToggle('toggleHeatmap',    () => heatLayer);
bindToggle('toggleChoropleth', () => choroplethLayer);

// ── Apply Filter ─────────────────────────────────────────────────────
document.getElementById('btnApplyFilter').addEventListener('click', () => {
    const jenis = document.getElementById('filterJenis').value;
    const tahun = document.getElementById('filterTahun').value;
    loadDisasterPoints(jenis, tahun);
    loadHeatmap(jenis);
    loadChoropleth(tahun || '2024');
});

// ── Reset Filter ─────────────────────────────────────────────────────
document.getElementById('btnResetFilter').addEventListener('click', () => {
    document.getElementById('filterJenis').value = '';
    document.getElementById('filterTahun').value = '2024';
    loadDisasterPoints();
    loadHeatmap();
    loadChoropleth('2024');
});
</script>
@endpush
