<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kasir App') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #ffd4e5 0%, #ffebe5 100%);
            font-family: 'Nunito', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .navbar {
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.1);
            background: linear-gradient(135deg, #ffffff 0%, #fffafb 100%);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #ffe5f0;
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
        }

        .navbar-brand span.fw-bold {
            color: #ff6b9d !important;
            font-size: 1.1rem;
        }

        /* Styling Menu Navigasi */
        .nav-link {
            font-weight: 600;
            color: #666;
            margin: 0 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #ff6b9d;
            background-color: rgba(255, 107, 157, 0.08);
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: #ff6b9d !important;
            background-color: rgba(255, 107, 157, 0.12);
            border-bottom: 3px solid #ff6b9d;
        }

        .nav-link i {
            font-size: 1.1rem;
        }

        /* Tombol Login dan Register di Navbar */
        .btn-outline-primary {
            border: 2px solid #ff6b9d;
            color: #ff6b9d;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: #fff0f7;
            border-color: #ff6b9d;
            color: #ff6b9d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.2);
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #ff5588 0%, #ff7ca3 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
            border-color: transparent;
        }

        /* Dropdown User Profile */
        .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(255, 107, 157, 0.15);
            background: white;
        }

        .dropdown-item {
            color: #333;
            transition: all 0.2s ease;
            border-radius: 6px;
            margin: 5px 8px;
        }

        .dropdown-item:hover {
            background-color: rgba(255, 107, 157, 0.1);
            color: #ff6b9d;
            transform: translateX(4px);
        }

        .dropdown-item .text-danger {
            color: #ff6b9d !important;
        }

        .bg-primary {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%) !important;
        }

        main {
            flex: 1;
        }

        footer {
            background: linear-gradient(135deg, #ffffff 0%, #fffafb 100%);
            border-top: 2px solid #ffe5f0;
            padding: 30px 0;
            margin-top: auto;
            font-size: 0.9rem;
            color: #ff6b9d;
            font-weight: 500;
        }

        footer small {
            color: #999;
        }

        footer strong {
            color: #ff6b9d;
        }

        /* Smooth transition untuk semua elemen */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }

        /* Card/Box Styling */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(255, 107, 157, 0.12);
            background: white;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(255, 107, 157, 0.18);
        }

        .card-header {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            color: #ff6b9d;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .card-text {
            color: #666;
            line-height: 1.6;
        }

        .card-footer {
            background: #fff9fb;
            border-top: 2px solid #ffe5f0;
            padding: 15px 20px;
        }

        /* Table Styling */
        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
            margin-bottom: 0;
        }

        .table thead th {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
            border: none;
            font-weight: 600;
            padding: 15px 20px;
            text-transform: uppercase;
            font-size: 0.85rem;
            border-radius: 10px 10px 0 0;
        }

        .table tbody tr {
            background: white;
            box-shadow: 0 2px 8px rgba(255, 107, 157, 0.08);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: #fff9fb;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.15);
        }

        .table tbody td {
            padding: 15px 20px;
            border: none;
            color: #333;
            vertical-align: middle;
        }

        .table tbody tr td:first-child {
            border-radius: 10px 0 0 10px;
        }

        .table tbody tr td:last-child {
            border-radius: 0 10px 10px 0;
        }

        /* Badge Styling */
        .badge {
            padding: 8px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            color: white;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%) !important;
            color: white;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%) !important;
            color: white;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%) !important;
            color: white;
        }

        .badge.bg-info {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%) !important;
            color: white;
        }

        /* Form Control Styling */
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #ff6b9d;
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.15);
            background-color: white;
        }

        /* Button Styling */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 10px 20px;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.25);
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ff5588 0%, #ff7ca3 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 107, 157, 0.35);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
            color: white;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            border: none;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            color: white;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        .btn-secondary {
            background: #e9ecef;
            border: none;
            color: #666;
        }

        .btn-secondary:hover {
            background: #dee2e6;
            color: #333;
            transform: translateY(-2px);
        }

        .btn-edit {
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.35);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left-color: #ffc107;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left-color: #17a2b8;
        }

        /* Pagination */
        .pagination {
            gap: 5px;
        }

        .pagination .page-link {
            border: 2px solid #ffe5f0;
            color: #ff6b9d;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background: rgba(255, 107, 157, 0.1);
            border-color: #ff6b9d;
            color: #ff6b9d;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #ff6b9d 0%, #ff8fb5 100%);
            border-color: #ff6b9d;
            color: white;
        }

        /* Smooth transition untuk semua elemen */
        * {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @livewireStyles
</head>

<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg navbar-light sticky-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}" wire:navigate>
                    <img src="{{ asset('img/Logo_Divisi _RPL.png') }}" alt="Logo SMK" class="rounded-circle shadow-sm">
                    <img src="{{ asset('img/Logosekolah.png') }}" alt="Logo RPL" class="rounded-circle shadow-sm">

                    <div class="d-flex flex-column ms-2">
                        <span class="fw-bold text-primary" style="line-height: 1.2;">{{ config('app.name') }}</span>
                        <span style="font-size: 0.75rem; color: #6c757d;">SMK Plus Pelita Nusantara</span>
                    </div>
                </a>

                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}" wire:navigate>
                                <i class="bi bi-house-door me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}" href="{{ route('user') }}" wire:navigate>
                                <i class="bi bi-people me-1"></i> Pengguna
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('produk') ? 'active' : '' }}" href="{{ route('produk') }}" wire:navigate>
                                <i class="bi bi-box-seam me-1"></i> Produk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transaksi') ? 'active' : '' }}" href="{{ route('transaksi') }}" wire:navigate>
                                <i class="bi bi-cart3 me-1"></i> Transaksi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}" href="{{ route('laporan') }}" wire:navigate>
                                <i class="bi bi-file-earmark-text me-1"></i> Laporan
                            </a>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="btn btn-outline-primary btn-sm me-2 rounded-pill px-4" href="{{ route('login') }}" wire:navigate>{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-primary btn-sm rounded-pill px-4" href="{{ route('register') }}" wire:navigate>{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2 text-danger"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                {{ $slot }}
            </div>
        </main>

        <footer class="text-center">
            <div class="container">
                <small>&copy; {{ date('Y') }} <strong>Divisi RPL - SMK Plus Pelita Nusantara</strong>. All rights reserved.</small>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>

</html>
