<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Keuangan - PPDB Online')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    
    <style>
        body {
            font-family: var(--default-font);
            color: var(--default-color);
            background-color: var(--background-color);
        }
        
        .sidebar {
            min-height: 100vh;
            background: var(--accent-color);
        }
        .sidebar .nav-link {
            color: var(--contrast-color);
            opacity: 0.8;
            font-family: var(--nav-font);
        }
        .sidebar .nav-link:hover {
            color: var(--contrast-color);
            opacity: 1;
        }
        .sidebar .nav-link.active {
            color: var(--contrast-color);
            background: color-mix(in srgb, var(--contrast-color), transparent 80%);
            opacity: 1;
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--heading-color);
            font-family: var(--heading-font);
        }
        
        .card {
            background-color: var(--surface-color);
            border: 1px solid color-mix(in srgb, var(--default-color), transparent 85%);
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        .text-primary { color: var(--accent-color) !important; }
        .bg-primary { background-color: var(--accent-color) !important; }
        .border-left-primary { border-left: 4px solid var(--accent-color) !important; }
        .border-left-success { border-left: 4px solid #059652 !important; }
        .border-left-warning { border-left: 4px solid #f39c12 !important; }
        .border-left-info { border-left: 4px solid #3498db !important; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 style="color: var(--contrast-color); font-family: var(--heading-font); font-weight: 700;">SMK BAKTI NUSANTARA 666</h5>
                        <small style="color: var(--contrast-color); opacity: 0.8;">Dashboard Keuangan</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('keuangan.dashboard') }}">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('keuangan.payments') }}">
                                <i class="bi bi-credit-card"></i> Verifikasi Pembayaran
                            </a>
                        </li>
                    </ul>
                    
                    <hr class="text-white">
                    
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center" style="color: var(--contrast-color);">
                            <i class="bi bi-person-circle me-2"></i>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-outline-light btn-sm" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page-title', 'Dashboard Keuangan')</h1>
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>