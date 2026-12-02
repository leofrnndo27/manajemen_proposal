<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Bimas Hindu</title>
    {{-- ASET CSS EKSTERNAL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        {{-- Styling Dasar Body --}}
        body {
            background-color: #E9ECEF;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        {{-- Styling Header Aplikasi --}}
        .header {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            /* Mempertahankan border-bottom yang sesuai */
            border-bottom: 3px solid #0e4b24;
        }
        .header img { height: 40px; }
        .header span {
            font-weight: 700;
            font-size: 2rem;
            /* Mempertahankan warna yang sama di header */
            color: #0e4b24;
        }

        .main-content {
            flex: 1;
        }

        {{-- Styling Footer --}}
        .footer {
            background-color: #0D4A2B;
            color: white;
            padding: 1.5rem 0;
            margin-top: auto;
        }
        {{-- Styling Navbar Admin --}}
        .admin-navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        /* --- PENYESUAIAN INTERAKTIF PADA NAVBAR MENU (DESKTOP) --- */
        .admin-navbar .nav-link {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            padding-top: 0.75rem; /* Padding Desktop */
            padding-bottom: 0.75rem; /* Padding Desktop */
            margin-right: 0.5rem; 
            color: #495057; 
        }
        .admin-navbar .nav-link:hover {
            background-color: #f8f9fa;
            border-left-color: #0e4b24;
            color: #0e4b24;
        }
        .admin-navbar .nav-link.active {
            border-left-color: #0e4b24;
            color: #0e4b24 !important;
            font-weight: 600; 
            background-color: #f8f9fa; 
        }
        .dropdown-item:active {
            background-color: #0D4A2B;
        }
        /* CSS Tambahan untuk Linimasa (jika dibutuhkan) */
        .bg-success { background-color: #28a745 !important; }
        .bg-primary { background-color: #007bff !important; }

        /* Warna Kemenag Global */
        :root {
            --kemenag-green: #0d422a;
            --kemenag-light-green: #1a7138;
        }
        .bg-kemenag { background-color: var(--kemenag-green) !important; }
        .text-kemenag { color: var(--kemenag-green) !important; }
        .btn-kemenag { background-color: var(--kemenag-light-green); border-color: var(--kemenag-light-green); color: white; }
        .btn-kemenag:hover { background-color: var(--kemenag-green); border-color: var(--kemenag-green); color: white; }
        .btn-outline-kemenag { color: var(--kemenag-green); border-color: var(--kemenag-green); }
        .btn-outline-kemenag:hover { background-color: var(--kemenag-green); color: white; }

        /* --- PERBAIKAN TAMPILAN MOBILE (HP) --- */
        @media (max-width: 991.98px) {
            
            /* [1] Membuat Menu Navigasi Lebih Padat di Mobile */
            .admin-navbar .nav-link {
                padding-top: 0.5rem; /* Kurangi padding vertikal */
                padding-bottom: 0.5rem;
                font-size: 0.95rem; /* Perkecil ukuran font */
            }

            /* [2] Perbaikan Tampilan Dropdown User di Mobile */
            .dropdown {
                margin-top: 0.5rem;
                padding-top: 0.5rem;
                border-top: 1px solid #f8f9fa; /* Pembatas atas */
            }

            .navbar-collapse {
                padding-top: 1rem;
            }
            
        }

    </style>
    @stack('styles')
</head>
<body>

    <header class="header d-flex align-items-center">
        <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag" class="me-3">
        <span>Bimas Hindu</span>
    </header>

    <nav class="navbar navbar-expand-lg admin-navbar sticky-top">
        <div class="container">
            {{-- Nama Panel Admin --}}
            <span class="navbar-brand fw-bold" style="color: #0e4b24 !important;">Admin Panel</span>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt fa-fw me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.proposals.*') ? 'active' : '' }}" href="{{ route('admin.proposals.index') }}">
                            <i class="fas fa-file-alt fa-fw me-1"></i> Manajemen Proposal
                        </a>
                    </li>

                    @if (in_array(Auth::guard('admin')->user()->role, ['Pusat', 'Pimpinan', 'Verifikator', 'Provinsi']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.lpj.*') ? 'active' : '' }}" href="{{ route('admin.lpj.index') }}">
                                <i class="fas fa-file-invoice fa-fw me-1"></i> Manajemen LPJ
                            </a>
                        </li>
                    @endif

                    {{-- MENU MANAJEMEN USER (Hanya untuk Role Pusat) --}}
                    @if (Auth::guard('admin')->user()->role === 'Pusat')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.user-management.*') ? 'active' : '' }}" href="{{ route('admin.user-management.index') }}">
                                <i class="fas fa-users-cog fa-fw me-1"></i> Manajemen User
                            </a>
                        </li>

                        {{-- MENU BARU: MASTER INDIKATOR --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.master-indikator.*') ? 'active' : '' }}" href="{{ route('admin.master-indikator.index') }}">
                                <i class="fas fa-clipboard-list fa-fw me-1"></i> Master Indikator
                            </a>
                        </li>
                    @endif
                    
                    @if (in_array(Auth::guard('admin')->user()->role, ['Pusat', 'Pimpinan', 'Verifikator', 'Provinsi']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reports.index') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                                <i class="fas fa-chart-bar fa-fw me-1"></i> Laporan & Export
                            </a>
                        </li>
                    @endif
                </ul>

                {{-- DROPDOWN USER --}}
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-2 fs-5"></i>
                        <strong>{{ Auth::guard('admin')->user()->nama }}</strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <h6 class="dropdown-header">Role: {{ Auth::guard('admin')->user()->role }}</h6>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="fas fa-user fa-fw me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt fa-fw me-2"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
                {{-- AKHIR DROPDOWN --}}
            </div>
        </div>
    </nav>

    <main class="main-content container py-4">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} Direktorat Jenderal Bimbingan Masyarakat Hindu. Hak Cipta Dilindungi.</small>
        </div>
    </footer>

    {{-- JAVASCRIPT UTAMA --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>