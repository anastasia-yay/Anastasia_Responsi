@extends('layouts.main')

@section('title', 'Tambah Titik Kejadian Bencana')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>
<style>
    #map-input { height: 350px; border-radius: 8px; border: 1px solid #dee2e6; }
</style>
@endpush

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-plus-circle text-danger me-2"></i>
        Tambah Titik Kejadian Bencana
    </h4>
    <small class="text-muted">Klik pada peta untuk menentukan lokasi kejadian</small>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-map me-2 text-danger"></i>Pilih Lokasi di Peta
            </div>
            <div class="card-body">
                <div id="map-input"></div>
                <div id="koordinat-info" class="mt-2 small text-muted">
                    Belum ada titik dipilih
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-form me-2 text-danger"></i>Informasi Kejadian
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ route('disaster-points.store') }}"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- Input tersembunyi untuk geometri --}}
                    <input type="hidden" name="geom" id="geom">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kejadian <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kejadian"
                               class="form-control @error('nama_kejadian') is-invalid @enderror"
                               value="{{ old('nama_kejadian') }}"
                               placeholder="Contoh: Banjir Bandang Sentani"
                               required>
                        @error('nama_kejadian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Bencana <span class="text-danger">*</span></label>
                            <select name="jenis_bencana"
                                    class="form-select @error('jenis_bencana') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih --</option>
                                @foreach($jenis as $key => $warna)
                                    <option value="{{ $key }}"
                                            {{ old('jenis_bencana') == $key ? 'selected' : '' }}>
                                        {{ str_replace('_', ' ', ucfirst($key)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Provinsi <span class="text-danger">*</span></label>
                            <select name="province_id"
                                    class="form-select @error('province_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih --</option>
                                @foreach($provinces as $prov)
                                    <option value="{{ $prov->id }}"
                                            {{ old('province_id') == $prov->id ? 'selected' : '' }}>
                                        {{ $prov->nama_provinsi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_kejadian"
                                   class="form-control"
                                   value="{{ old('tanggal_kejadian') }}"
                                   required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jumlah Korban</label>
                            <input type="number" name="jumlah_korban"
                                   class="form-control"
                                   value="{{ old('jumlah_korban', 0) }}"
                                   min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kerugian (Juta Rp)</label>
                            <input type="number" name="kerugian_juta"
                                   class="form-control"
                                   value="{{ old('kerugian_juta', 0) }}"
                                   min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Keterangan singkat kejadian...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Kejadian</label>
                        <input type="file" name="foto"
                               class="form-control"
                               accept="image/jpg,image/jpeg,image/png">
                        <small class="text-muted">Format: JPG, PNG. Maks 2MB</small>
                    </div>

                    @if($errors->has('geom'))
                        <div class="alert alert-danger py-2 small">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Lokasi belum dipilih. Klik pada peta untuk menentukan lokasi.
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger"
                                onclick="return checkGeom()">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                        <a href="{{ route('disaster-points.index') }}"
                           class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
<script>
const map = L.map('map-input').setView([-2.5, 117.0], 5);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);

let marker = null;

// Klik peta untuk menempatkan marker
map.on('click', function(e) {
    const lat = e.latlng.lat;
    const lng = e.latlng.lng;

    // Hapus marker lama
    if (marker) map.removeLayer(marker);

    // Buat marker baru
    marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    // Update input geom
    setGeom(lat, lng);

    // Marker bisa di-drag
    marker.on('dragend', function() {
        const pos = marker.getLatLng();
        setGeom(pos.lat, pos.lng);
    });
});

function setGeom(lat, lng) {
    const wkt = `POINT(${lng} ${lat})`;
    document.getElementById('geom').value = wkt;
    document.getElementById('koordinat-info').innerHTML =
        `<i class="bi bi-geo-alt-fill text-danger me-1"></i>
         Lat: <b>${lat.toFixed(6)}</b>, Lng: <b>${lng.toFixed(6)}</b>`;
}

function checkGeom() {
    if (!document.getElementById('geom').value) {
        alert('Silakan klik pada peta untuk menentukan lokasi kejadian');
        return false;
    }
    return true;
}
</script>
@endpush
