<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Bimas Hindu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #1e293b;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding-top: 60px;
            overflow-x: hidden;
        }

        /* --- Background Carousel Fullscreen --- */
        #loginCarousel {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        #loginCarousel .carousel-inner,
        #loginCarousel .carousel-item {
            height: 100%;
        }

        .login-carousel-img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* --- Lapisan Tipis Nuansa Cool (Tidak Terlalu Gelap Seperti Shadow Berat) --- */
        .login-bg-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.25);
            z-index: 1;
            pointer-events: none;
        }

        /* --- Header Fixed --- */
        .header-bar {
            background-color: #ffffff;
            padding: 10px 40px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .header-bar img {
            height: 40px;
            margin-right: 15px;
        }
        .header-bar span {
            font-weight: 700;
            font-size: 2rem;
            color: #0d422a;
        }

        /* --- Login Card --- */
        .login-card {
            position: relative;
            z-index: 2;
            border: 2px solid rgba(255, 255, 255, 0.85);
            background-color: rgba(255, 255, 255, 0.96);
            border-radius: 15px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
            max-width: 450px;
            width: 90%;
            padding: 2.5rem;
            margin-bottom: 20px;
        }

        .login-card .logo {
            width: 80px;
            margin: 0 auto 1rem;
            display: block;
        }

        .login-card h2 {
            font-weight: 700;
            color: #0e4b24;
        }

        .login-card .sub-header {
            font-weight: 600;
            letter-spacing: 2px;
            color: #555;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .form-check-label {
            font-size: 0.9rem;
        }

        .btn-login {
            background-color: #0d422a;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-login:hover {
            background-color: #1a593a;
        }

        .input-group {
            border-radius: 8px;
            overflow: hidden;
            border: 1.5px solid #166534;
            background: #fff;
            transition: border-color 0.2s;
        }
        .input-group:focus-within {
            border-color: #0d422a;
            box-shadow: 0 0 0 2px rgba(22,101,52,0.15);
        }
        .input-group .input-group-text {
            background: #fff;
            border: none;
            color: #888;
            border-radius: 8px 0 0 8px !important;
        }
        .input-group .form-control {
            border: none;
            border-radius: 0 8px 8px 0 !important;
            box-shadow: none !important;
        }

        @media (max-width: 768px) {
            .header-bar {
                display: none;
            }
            body {
                padding-top: 0;
            }
            .login-card {
                padding: 1.5rem;
            }
            .header-bar span {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    {{-- CAROUSEL BACKGROUND (SAMA SEPERTI HALAMAN STATISTIK) --}}
    <div id="loginCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="{{ asset('assets/image/hindu1.jpg') }}" class="d-block w-100 login-carousel-img" alt="Latar Belakang 1">
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="{{ asset('assets/image/hindu4.jpg') }}" class="d-block w-100 login-carousel-img" alt="Latar Belakang 2">
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="{{ asset('assets/image/hindu5.jpg') }}" class="d-block w-100 login-carousel-img" alt="Latar Belakang 3">
            </div>
        </div>
    </div>
    <div class="login-bg-overlay"></div>

    {{-- HEADER BAR --}}
    <div class="header-bar">
        <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag">
        <span>Bimas Hindu</span>
    </div>

    <div class="login-card">
        <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag" class="logo">
        <h2 class="text-center">Bimas Hindu</h2>
        <p class="text-center sub-header">ADMIN LOGIN</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                @foreach ($errors->all() as $error)
                    <small class="d-block">{{ $error }}</small>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-login">LOGIN</button>
            </div>
        </form>
    </div>

    {{-- Wajib memuat Bootstrap JS agar carousel otomatis berpindah slide --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>