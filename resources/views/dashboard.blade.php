@extends('layouts.main')

@section('title', 'Dashboard — WebGIS Bencana Nasional')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-speedometer2 text-danger me-2"></i>
            Dashboard Bencana Nasional 2024
        </h4>
        <small class="text-muted">Sumber: BPS — Jumlah Kejadian Bencana Menurut Provinsi</small>
    </div>
    <a href="{{ route('map') }}" class="btn btn-danger">
        <i class="bi bi-map me-1"></i> Lihat Peta
    </a>
</div>

{{-- ── Card Statistik ─────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-danger h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($totalBencana) }}</div>
                    <div class="small">Total Kejadian 2024</div>
                </div>
                <i class="bi bi-exclamation-triangle-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-primary h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($totalBanjir) }}</div>
                    <div class="small">Kejadian Banjir</div>
                </div>
                <i class="bi bi-water fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-warning h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ number_format($totalKarhutla) }}</div>
                    <div class="small">Kebakaran Hutan & Lahan</div>
                </div>
                <i class="bi bi-fire fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white bg-success h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-2 fw-bold">{{ $totalTitik }}</div>
                    <div class="small">Titik Diinput</div>
                </div>
                <i class="bi bi-geo-alt-fill fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- ── Card CRUD ────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-geo-alt text-danger fs-2 mb-2"></i>
                <div class="fs-3 fw-bold text-danger">{{ $totalTitik }}</div>
                <div class="text-muted small mb-2">Titik Kejadian</div>
                <a href="{{ route('disaster-points.index') }}"
                   class="btn btn-sm btn-outline-danger">Kelola</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-signpost-2 text-success fs-2 mb-2"></i>
                <div class="fs-3 fw-bold text-success">{{ $totalJalur }}</div>
                <div class="text-muted small mb-2">Jalur Evakuasi</div>
                <a href="{{ route('evacuation-routes.index') }}"
                   class="btn btn-sm btn-outline-success">Kelola</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-layers text-warning fs-2 mb-2"></i>
                <div class="fs-3 fw-bold text-warning">{{ $totalArea }}</div>
                <div class="text-muted small mb-2">Area Terdampak</div>
                <a href="{{ route('affected-areas.index') }}"
                   class="btn btn-sm btn-outline-warning">Kelola</a>
            </div>
        </div>
    </div>
</div>

{{-- ── Grafik ───────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-bar-chart me-2 text-danger"></i>
                10 Provinsi Kejadian Terbanyak
            </div>
            <div class="card-body">
                <canvas id="chartBar" height="220"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-pie-chart me-2 text-danger"></i>
                Distribusi per Jenis Bencana
            </div>
            <div class="card-body">
                <canvas id="chartPie" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-0">
                <i class="bi bi-globe-asia-australia me-2 text-danger"></i>
                Sebaran Bencana per Pulau
            </div>
            <div class="card-body">
                <canvas id="chartPulau" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end mb-3">
    <button id="btnExport" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-download me-1"></i> Export PNG
    </button>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<script>
const top10   = @json($top10Provinsi);
const perJenis= @json($perJenis);
const perPulau= @json($perPulau);

new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: top10.map(p => p.nama_provinsi),
        datasets: [{ label: 'Kejadian', data: top10.map(p => p.total),
                     backgroundColor: '#e74c3c', borderRadius: 4 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } },
               scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('chartPie'), {
    type: 'doughnut',
    data: {
        labels: ['Banjir','Cuaca Ekstrem','Erupsi','Gelombang/Abrasi',
                 'Gempa','Karhutla','Kekeringan','Longsor','Tsunami'],
        datasets: [{ data: [
            perJenis.banjir, perJenis.cuaca_ekstrem, perJenis.erupsi_gunung_api,
            perJenis.gelombang_pasang_abrasi, perJenis.gempa_bumi,
            perJenis.kebakaran_hutan_lahan, perJenis.kekeringan,
            perJenis.tanah_longsor, perJenis.tsunami
        ], backgroundColor: [
            '#3498db','#9b59b6','#e74c3c','#1abc9c',
            '#e67e22','#c0392b','#f39c12','#795548','#2980b9'
        ]}]
    },
    options: { responsive: true, plugins: { legend: { position: 'right' } } }
});

new Chart(document.getElementById('chartPulau'), {
    type: 'bar',
    data: {
        labels: Object.keys(perPulau),
        datasets: [{ label: 'Kejadian', data: Object.values(perPulau),
                     backgroundColor: '#3498db', borderRadius: 4 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } },
               scales: { y: { beginAtZero: true } } }
});

document.getElementById('btnExport').addEventListener('click', function() {
    html2canvas(document.body).then(canvas => {
        const link = document.createElement('a');
        link.download = 'dashboard-bencana-2024.png';
        link.href = canvas.toDataURL();
        link.click();
    });
});
</script>
@endpush
