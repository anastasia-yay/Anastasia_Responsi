<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WebGIS Bencana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #c0392b 0%, #922b21 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .card { border: none; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); }
        .logo-icon { font-size: 2.5rem; color: #c0392b; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">

                <div class="text-center mb-4">
                    <div class="logo-icon mb-2">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                    <h4 class="fw-bold">WebGIS Bencana Nasional</h4>
                    <p class="text-muted small">Sistem Informasi Geospasial Kebencanaan Indonesia</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success py-2 small">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i>Email
                        </label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="admin@webgis.id"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-lock me-1"></i>Password
                        </label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="••••••••"
                               required>
                    </div>

                    <div class="mb-4 d-flex align-items-center justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="remember" id="remember">
                            <label class="form-check-label small" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}"
                           class="small text-danger">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

                <hr class="my-3">

                {{-- Tombol Register --}}
                <div class="text-center">
                    <p class="text-muted small mb-2">Belum punya akun?</p>
                    <a href="{{ route('register') }}"
                       class="btn btn-outline-danger w-100 fw-semibold">
                        <i class="bi bi-person-plus me-1"></i> Daftar Akun Baru
                    </a>
                </div>

            </div>
            <p class="text-center text-white-50 small mt-3">
                © 2024 WebGIS Bencana Nasional
            </p>
        </div>
    </div>
</div>
</body>
</html>
