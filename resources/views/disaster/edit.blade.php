@extends('layouts.main')

@section('title', 'Edit Titik Kejadian Bencana')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map-input { height: 350px; border-radius: 8px; border: 1px solid #dee2e6; }
</style>
@endpush

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-pencil text-warning me-2"></i>
        Edit Kejadian: {{ $disaster->nama_kejadian }}
    </h4>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-map me-2 text-danger"></i>Geser Marker untuk Update Lokasi
            </div>
            <div class="card-body">
                <div id="map-input"></div>
                <div id="koordinat-info" class="mt-2 small text-muted">
                    Lat: <b>{{ $disaster->lat }}</b>,
                    Lng: <b>{{ $disaster->lng }}</b>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-form me-2 text-warning"></i>Edit Informasi
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ route('disaster-points.update', $disaster->id) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="geom" id="geom"
                           value="{{ $disaster->geom_wkt }}">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kejadian</label>
                        <input type="text" name="nama_kejadian"
                               class="form-control"
                               value="{{ old('nama_kejadian', $disaster->nama_kejadian) }}"
                               required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Bencana</label>
                            <select name="jenis_bencana" class="form-select" required>
                                @foreach($jenis as $key => $w)
                                    <option value="{{ $key }}"
                                        {{ $disaster->jenis_bencana == $key ? 'selected' : '' }}>
                                        {{ str_replace('_', ' ', ucfirst($key)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Provinsi</label>
                            <select name="province_id" class="form-select" required>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->id }}"
                                        {{ $disaster->province_id == $prov->id ? 'selected' : '' }}>
                                        {{ $prov->nama_provinsi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal_kejadian"
                                   class="form-control"
                                   value="{{ old('tanggal_kejadian', $disaster->tanggal_kejadian?->format('Y-m-d')) }}"
                                   required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Korban</label>
                            <input type="number" name="jumlah_korban"
                                   class="form-control"
                                   value="{{ old('jumlah_korban', $disaster->jumlah_korban) }}"
                                   min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kerugian (Juta)</label>
                            <input type="number" name="kerugian_juta"
                                   class="form-control"
                                   value="{{ old('kerugian_juta', $disaster->kerugian_juta) }}"
                                   min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $disaster->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ganti Foto</label>
                        @if($disaster->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$disaster->foto) }}"
                                     height="80" class="rounded">
                                <small class="text-muted d-block">Foto saat ini</small>
                            </div>
                        @endif
                        <input type="file" name="foto" class="form-control"
                               accept="image/jpg,image/jpeg,image/png">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-semibold">
                            <i class="bi bi-save me-1"></i> Update
                        </button>
                        <a href="{{ route('disaster-points.index') }}"
                           class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Load posisi marker dari data eksisting
const existLat = {{ $disaster->lat ?? -2.5 }};
const existLng = {{ $disaster->lng ?? 117.0 }};

const map = L.map('map-input').setView([existLat, existLng], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

// Marker eksisting — bisa di-drag
let marker = L.marker([existLat, existLng], { draggable: true }).addTo(map);

marker.on('dragend', function() {
    const pos = marker.getLatLng();
    const wkt = `POINT(${pos.lng} ${pos.lat})`;
    document.getElementById('geom').value = wkt;
    document.getElementById('koordinat-info').innerHTML =
        `Lat: <b>${pos.lat.toFixed(6)}</b>, Lng: <b>${pos.lng.toFixed(6)}</b>`;
});

// Klik peta untuk pindah marker
map.on('click', function(e) {
    marker.setLatLng(e.latlng);
    const wkt = `POINT(${e.latlng.lng} ${e.latlng.lat})`;
    document.getElementById('geom').value = wkt;
});
</script>
@endpush
