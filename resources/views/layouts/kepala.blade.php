<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Kepala Sekolah - PPDB Online')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Main CSS File -->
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
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
        }
        .sidebar .nav-link {
            color: var(--contrast-color);
            opacity: 0.8;
            font-family: var(--nav-font);
            font-weight: 500;
            padding: 12px 20px;
            margin: 2px 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            color: var(--contrast-color);
            opacity: 1;
            background: color-mix(in srgb, var(--contrast-color), transparent 80%);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: var(--contrast-color);
            background: color-mix(in srgb, var(--contrast-color), transparent 80%);
            opacity: 1;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--heading-color);
            font-family: var(--heading-font);
        }
        
        .card {
            background-color: var(--surface-color);
            border: 1px solid color-mix(in srgb, var(--default-color), transparent 85%);
            border-radius: 15px;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        
        .page-title-box {
            background: var(--surface-color);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0px 2px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stats-card {
            background: var(--accent-color);
            color: var(--contrast-color);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }
        
        .text-primary { color: var(--accent-color) !important; }
        .bg-primary { background-color: var(--accent-color) !important; }
        .btn-primary { 
            background: var(--accent-color);
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            color: var(--contrast-color);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: color-mix(in srgb, var(--accent-color), transparent 15%);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .border-left-primary { border-left: 4px solid var(--accent-color) !important; }
        .border-left-success { border-left: 4px solid #059652 !important; }
        .border-left-warning { border-left: 4px solid #f39c12 !important; }
        .border-left-info { border-left: 4px solid #3498db !important; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 style="color: var(--contrast-color); font-family: var(--heading-font); font-weight: 700;">SMK BAKTI NUSANTARA 666</h5>
                        <small style="color: var(--contrast-color); opacity: 0.8;">Dashboard Kepala Sekolah</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}" href="{{ route('kepala.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard Eksekutif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kepala.reports') ? 'active' : '' }}" href="{{ route('kepala.reports') }}">
                                <i class="fas fa-chart-bar me-2"></i> Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reports.index') }}">
                                <i class="fas fa-file-alt me-2"></i> Ringkasan Laporan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('kepala.pendaftar') ? 'active' : '' }}" href="{{ route('kepala.pendaftar') }}">
                                <i class="fas fa-users me-2"></i> Data Pendaftar
                            </a>
                        </li>
                    </ul>
                    
                    <hr style="border-color: color-mix(in srgb, var(--contrast-color), transparent 70%);">
                    
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center" style="color: var(--contrast-color);">
                            <i class="fas fa-user-tie me-2"></i>
                            <strong>{{ auth()->user()->name }}</strong>
                        </div>
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                           class="btn btn-outline-light btn-sm ms-2"
                           title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                @yield('content')
            </main>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>