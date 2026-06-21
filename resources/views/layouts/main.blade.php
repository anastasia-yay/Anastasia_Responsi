<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WebGIS Bencana Nasional')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')

    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .sidebar {
            min-height: calc(100vh - 56px);
            background: #fff;
            border-right: 1px solid #dee2e6;
            padding-top: 1rem;
        }
        .sidebar .nav-link {
            color: #495057;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            margin: 2px 8px;
            font-size: 0.9rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #fff2f2;
            color: #c0392b;
            font-weight: 600;
        }
        .sidebar .nav-link i { width: 20px; }
        .main-content { padding: 1.5rem; }
    </style>
</head>
<body>

{{-- Navbar Atas --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-danger px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        <i class="bi bi-shield-exclamation me-2"></i>
        WebGIS Bencana
    </a>

    <button class="navbar-toggler ms-auto" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
                <span class="nav-link text-white-50 small">
                    <i class="bi bi-person-circle me-1"></i>
                    {{ Auth::user()->name ?? 'Guest' }}
                </span>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>

{{-- Konten Utama dengan Sidebar --}}
<div class="container-fluid p-0">
    <div class="row g-0">

        {{-- Sidebar --}}
        <div class="col-md-2 sidebar d-none d-md-block">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('map') ? 'active' : '' }}"
                       href="{{ route('map') }}">
                        <i class="bi bi-map me-2"></i>Peta Bencana
                    </a>
                </li>

                <li class="nav-item mt-2 px-3">
                    <small class="text-muted fw-semibold">KELOLA DATA</small>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('disaster-points.*') ? 'active' : '' }}"
                       href="{{ route('disaster-points.index') }}">
                        <i class="bi bi-geo-alt me-2"></i>Titik Kejadian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('evacuation-routes.*') ? 'active' : '' }}"
                       href="{{ route('evacuation-routes.index') }}">
                        <i class="bi bi-signpost-2 me-2"></i>Jalur Evakuasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('affected-areas.*') ? 'active' : '' }}"
                       href="{{ route('affected-areas.index') }}">
                        <i class="bi bi-layers me-2"></i>Area Terdampak
                    </a>
                </li>

                <li class="nav-item mt-2 px-3">
                    <small class="text-muted fw-semibold">STATISTIK</small>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-bar-chart me-2"></i>Statistik Provinsi
                    </a>
                </li>
            </ul>
        </div>

        {{-- Konten Halaman --}}
        <div class="col-md-10 main-content">

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
