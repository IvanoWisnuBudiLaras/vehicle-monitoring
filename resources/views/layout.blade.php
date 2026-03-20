<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekawan Fleet - Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .nav-link { font-weight: 500; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <i class="bi bi-truck-flatbed me-2"></i>
                <span class="fw-bold">SEKAWAN FLEET</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>

                    {{-- Bungkus semua yang butuh data User dengan @auth --}}
                    @auth
                        @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('booking*') ? 'active' : '' }}" href="/booking">
                                <i class="bi bi-plus-circle"></i> Input Pemesanan
                            </a>
                        </li>
                        @endif

                        @if(Auth::user()->role == 'approver')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('approval*') ? 'active' : '' }}" href="/approval">
                                <i class="bi bi-check2-square"></i> Persetujuan
                            </a>
                        </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-center">
                    {{-- Hanya tampilkan Badge Role dan Tombol Logout jika User sudah Login --}}
                    @auth
                        <li class="nav-item me-3">
                            <span class="badge bg-primary px-3 py-2">
                                <i class="bi bi-person-fill"></i> {{ strtoupper(Auth::user()->role) }}
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="/logout" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right"></i> Logout ({{ Auth::user()->name }})
                                </button>
                            </form>
                        </li>
                    @else
                        {{-- Jika belum login, tampilkan tombol Login --}}
                        <li class="nav-item">
                            <a href="/login" class="btn btn-primary btn-sm px-4">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </main>

    <footer class="text-center py-4 mt-auto border-top bg-white">
        <div class="container">
            <span class="text-muted small">© 2026 PT SEKAWAN MEDIA INFORMATIKA - Vehicle Monitoring System</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')

</body>
</html>