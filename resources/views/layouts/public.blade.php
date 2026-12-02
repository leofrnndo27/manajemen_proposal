<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bimas Hindu') - Pengajuan Proposal</title>

    {{-- ASET CSS EKSTERNAL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        html, body { height: 100%; }
        body {
            background-color: #E9ECEF;
            font-family: 'Poppins', sans-serif;
            color: #495057;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1 0 auto; }
        {{-- Styling Header Utama --}}
        .header {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-bottom: 3px solid #0D4A2B;
        }
        .header img { height: 40px; }
        .header span {
            font-weight: 700;
            font-size: 2rem;
            color: #0D4A2B;
        }
        {{-- Styling Footer --}}
        .footer {
            background-color: #0D4A2B; color: white; padding: 1.5rem 0;
            flex-shrink: 0;
        }
        {{-- Styling Navbar Publik --}}
        .public-navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .public-navbar .nav-link.active {
            color: #0D4A2B !important;
            font-weight: 500;
        }
    </style>

    {{-- Tempat untuk CSS tambahan dari halaman anak --}}
    @stack('styles')
</head>
<body>

    <header class="header d-flex align-items-center">
        <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag" class="me-3">
        <span>Bimas Hindu</span>
    </header>

    {{-- NAVBAR PUBLIK --}}
    <nav class="navbar navbar-expand-lg public-navbar sticky-top">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        {{-- Asumsi Anda mengarahkan route 'home' ke halaman statistik --}}
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Statistik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('proposal.create') ? 'active' : '' }}" href="{{ route('proposal.create') }}">Ajukan Proposal & Cek Status</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="">
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} Direktorat Jenderal Bimbingan Masyarakat Hindu. Hak Cipta Dilindungi.</small>
        </div>
    </footer>

    {{-- ASET JAVASCRIPT EKSTERNAL (Harus di akhir body) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- STACK UNTUK JAVASCRIPT TAMBAHAN dari halaman anak --}}
    @stack('scripts')

    {{-- PENTING: Memuat VITE/REACT di akhir Body untuk memastikan DOM sudah siap --}}
    @viteReactRefresh
    @vite('resources/js/app.jsx')

</body>
</html>