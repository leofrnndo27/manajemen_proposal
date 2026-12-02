@extends('layouts.public')

@section('title', 'Statistik Proposal')


{{-- ============================================= --}}
{{-- CSS KUSTOM UNTUK HALAMAN INI --}}
{{-- ============================================= --}}
@push('styles')
<style>

    .hero-section {
        position: relative;
        /* Tinggi default untuk Desktop */
        padding: 8rem 0 10rem;
        background-color: #333;
        margin-top: -50px;
        overflow: hidden;
    }

    {{-- Gaya untuk Latar Belakang Slider Carousel --}}
    #heroCarousel {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }


    .hero-carousel-img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        object-position: center;
        max-width: 100%; 
        max-height: 100%;
    }


    #heroCarousel .carousel-item {
        height: 100%;
    }


    {{-- Overlay Gelap untuk Teks Hero --}}
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }


    .hero-section .container {
        position: relative;
        z-index: 2;

    }

    {{-- Gaya Statistik Modern di Bawah Hero (Glassmorphism) --}}
    .modern-stats-wrapper {
        position: absolute;
        bottom: -60px;
        left: 42%;
        transform: translateX(-50%);
        z-index: 3;
        width: 100%;
        max-width: 85%;
    }


    {{-- Gaya Kartu Statistik --}}
    .modern-stat-card {
     background: rgba(255, 255, 255, 0.15);
     border: 1px solid rgba(255, 255, 255, 0.2);
     border-radius: 18px;
     box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
     backdrop-filter: blur(8px);
     -webkit-backdrop-filter: blur(8px);
     color: white;
     transition: transform 0.3s ease, box-shadow 0.3s ease;
     height: 100%;
    }
    .modern-stat-card:hover {
     transform: translateY(-8px);
     box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.5);
    }
    .modern-stat-card .card-body {
     padding: 1.5rem;
    }
    .modern-stat-card h5 {
     color: rgba(255, 255, 255, 0.8);
     font-weight: 400;
     font-size: 1rem;
    }
    .modern-stat-card p {
     font-size: 2.2rem !important;
     font-weight: 700;
     line-height: 1;
    }
    .modern-stat-card i {
     font-size: 3rem;
     margin-right: 1rem;
     opacity: 0.9;
    }


    {{-- Warna Ikon Kartu --}}
    .modern-stat-card .text-primary { color: #8ecae6 !important; } {{-- Biru muda --}}
    .modern-stat-card .text-success { color: #2a9d8f !important; } {{-- Hijau toska --}}
    .modern-stat-card .text-info { color: #ffb703 !important; } {{-- Kuning/Emas --}}



    {{-- Sembunyikan Statistik Lama --}}
    .stat-card {
        display: none;
    }


    {{-- Gaya Header Halaman --}}
    .statistik-h1 {
        color: #166534;
        font-weight: 700;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
    }

    {{-- Gaya Kontainer Tabel Statistik Per Provinsi --}}
    .statistik-table-container {
     background-color: #ffffff;
     border-radius: 14px;
     overflow: hidden;
     box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
     font-family: 'Inter', sans-serif;
     margin-top: -50px;
    }
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    {{-- Gaya Header Tabel --}}
    .statistik-table thead {
     background-color: #ffffff;
     color: #333;
    }

    .statistik-table thead th {
     padding: 1.1rem 1.5rem;
     border-bottom: none;
     font-weight: 600;
     font-size: 0.85rem;
     letter-spacing: 0.75px;
     text-transform: uppercase;
     text-align: left;


     border-bottom: 2px solid #e9ecef;
     color: #555;
    }


    {{-- Gaya Baris Ganjil/Genap Tabel --}}
    .statistik-table tbody tr {
     border-bottom: none;
     transition: background-color 0.2s ease-in-out;
    }


    .statistik-table tbody tr:nth-child(even) {
     background-color: #f8f9fa;
    }


    .statistik-table tbody tr:last-child {
     border-bottom: none;
    }


    .statistik-table tbody tr:hover {
     background-color: #e9efee;
    }

    {{-- Gaya Sel Data Tabel --}}
    .statistik-table tbody td {
     vertical-align: middle;
     padding: 1.25rem 1.5rem;
     color: #555;
    }


    .statistik-table tbody td:first-child {
     font-weight: 500;
     color: #222;
    }


    .statistik-table .fw-bold {
     font-weight: 700 !important;
     font-size: 1.05rem;
    }


    .statistik-table .text-primary {
     color: #0d6efd !important;
    }

    .statistik-table .text-success {
     color: #166534 !important;
    }

    .statistik-table .text-center {
     text-align: center;
    }

    #statistik-headline {
        font-size: 1.5rem;
    }


    {{-- Media Queries untuk Tampilan Responsif (Mobile) --}}
    @media (max-width: 991.98px) {
        {{-- Penyesuaian Hero Section di HP --}}
        .hero-section {
            /* Padding bawah dikurangi agar konten naik, gambar terlihat lebih baik */
            padding: 4rem 0 8rem; 
        }
        .hero-section h1 {
            font-size: 2rem;
        }
        .hero-section .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        {{-- Posisi Statistik Modern di HP --}}
        .modern-stats-wrapper {
            bottom: -52px;
            left: 40%;
            transform: translateX(-50%);
            max-width: 95%;
        }
        .modern-stat-card {
            margin-bottom: 1rem;
        }

        {{-- Penyesuaian Tabel di HP --}}
        .statistik-table-container {

            margin-left: 0;
            width: 100%;
        }

        {{-- Margin Header Tabel di HP --}}
        .d-flex.justify-content-between.align-items-center.mb-4.mt-5 h2 {
            margin-left: 0 !important;
            text-align: center;
            width: 100%;
        }
    }
@media (max-width: 1024px) { /* Ini akan menargetkan iPad Pro dan tablet lainnya */
    .hero-section {
        /* Tambahkan min-height yang lebih besar untuk iPad Pro */
        min-height: 700px; /* Coba naikkan nilainya, sesuaikan dengan preferensi Anda */
        /* Anda juga bisa menyesuaikan padding jika diperlukan */
        padding: 6rem 0 10rem;
    }

    /* Pastikan pengaturan carousel item tetap 100% height */
    #heroCarousel,
    #heroCarousel .carousel-inner,
    #heroCarousel .carousel-item {
        height: 100%;
    }

    .hero-carousel-img {
        object-fit: cover;
        /* Hapus atau sesuaikan object-position di sini. 
           Jika Anda punya object-position di max-width: 991.98px, 
           ini akan menimpanya. Jika tidak, center tetap bagus. */
        object-position: center center !important; /* Kembalikan ke tengah atau atur sesuai kebutuhan iPad */
    }

    /* Jika modern-stats-wrapper overlap di iPad, sesuaikan juga */
    .modern-stats-wrapper {
        bottom: -60px; /* Mungkin perlu disesuaikan jika min-height hero berubah */
        left: 45%; /* Centerkan jika sebelumnya ada pergeseran untuk mobile */
        transform: translateX(-50%);
        max-width: 90%; /* Bisa lebih lebar di tablet */
    }
}


@media (max-width: 991.98px) {
    /* ... (CSS yang sudah ada untuk Mobile, tetap dipertahankan) ... */
    /* Pastikan object-position untuk mobile Anda ada di sini dan tidak terganggu oleh breakpoint tablet di atasnya */
    .hero-carousel-img {
        /* object-position khusus mobile, jika Anda masih ingin menggesernya */
        object-position: 50% center !important; 
    }
    .hero-section {
        min-height: 500px; /* Min-height untuk HP */
    }
    /* ... */
}

/* Pastikan CSS default untuk desktop TIDAK memiliki min-height atau padding yang terlalu kecil */
.hero-section {
    position: relative;
    padding: 8rem 0 10rem; /* Default for larger screens */
    min-height: 650px; /* Tambahkan atau sesuaikan min-height default ini */
    /* ... */
}

/* Pastikan ini ada di luar media query agar selalu diterapkan */
.hero-carousel-img {
    height: 100%;
    width: 100%;
    object-fit: cover;
    object-position: 20% center;
    max-width: 100%; 
    max-height: 100%;
}

/* Ini agar carousel inner juga mengikuti height 100% dari parent */
#heroCarousel .carousel-inner {
    height: 100%; 
}
</style>
@endpush


{{-- ============================================= --}}
{{-- BAGIAN KONTEN HALAMAN --}}
{{-- ============================================= --}}
@section('content')

    {{-- ============================================= --}}
    {{-- HERO SECTION DENGAN SLIDER --}}
    {{-- ============================================= --}}
    <section class="hero-section text-white">

        {{-- Slider Otomatis (Carousel) Latar Belakang --}}
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">


                <div class="carousel-item active" data-bs-interval="5000"> {{-- Slide 1 --}}
                    <img src="{{ asset('assets/image/hindu1.jpg') }}" class="d-block w-100 hero-carousel-img" alt="Latar Belakang 1">
                </div>


                <div class="carousel-item" data-bs-interval="5000"> {{-- Slide 2 --}}

                    <img src="{{ asset('assets/image/hindu4.jpg') }}" class="d-block w-100 hero-carousel-img " alt="Latar Belakang 2">
                </div>

                {{-- SLIDE 3 --}}
                <div class="carousel-item" data-bs-interval="5000">
                    <img src="{{ asset('assets/image/hindu5.jpg') }}" class="d-block w-100 hero-carousel-img" alt="Latar Belakang 3">
                </div>

                {{-- Tambahkan 'carousel-item' sesuai kebutuhan --}}

            </div>
        </div>
        {{-- AKHIR SLIDER --}}


        {{-- Konten Teks Hero (Berada di atas slider) --}}
        <div class="container">
            <div class="row align-items-center">

                {{-- Konten Kiri: Teks & Tombol --}}
                <div class="col-lg-7 hero-text-content">
                    
                    {{-- KOMPONEN REACT STATISTIK HEADLINE --}}
                    <div id="statistik-headline"></div>
                    
                    <h1 class="display-4 fw-bold">Data dan Layanan Proposal</h1>
                    <p class="lead fw-normal">Direktorat Jenderal Bimbingan Masyarakat Hindu</p>
                    <p class="mb-4 fs-5" style="max-width: 600px;">
                        Lihat statistik proposal bantuan secara nasional dan per provinsi.
                        Ajukan proposal baru atau cek status pengajuan Anda melalui sistem kami.
                    </p>

                    {{-- Tombol Call-to-Action (CTA) --}}
                    <a href="ajukan-proposal" class="btn btn-warning btn-lg me-0 me-md-2 fw-bold text-dark">
                        <i class="fas fa-file-alt me-2"></i> Ajukan Proposal & Cek Status
                    </a>
                </div>

                {{-- Konten Kanan: Ruang Kosong (untuk Kartu Statistik yang diposisikan absolut) --}}
                <div class="col-lg-5 d-none d-lg-block">
                    {{-- Area untuk .modern-stats-wrapper --}}
                </div>
            </div>
        </div>

        {{-- BAGIAN KARTU STATISTIK NASIONAL (Di atas slider) --}}
        <div class="container modern-stats-wrapper">
            <div class="row g-4">
                {{-- KARTU 1: Total Proposal Masuk --}}
                <div class="col-12 col-md-4">
                    <div class="card modern-stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-list-alt text-primary"></i>
                            <div>
                                <h5 class="card-title">Total Proposal Masuk</h5>
                                <p class="card-text mb-0">{{ $totalProposal }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KARTU 2: Total Proposal Lolos --}}
                <div class="col-12 col-md-4">
                    <div class="card modern-stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-check-circle text-success"></i>
                            <div>
                                <h5 class="card-title">Total Proposal Lolos Seleksi</h5>
                                <p class="card-text mb-0">{{ $totalLolos }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KARTU 3: Total LPJ Diterima --}}
                <div class="col-12 col-md-4">
                    <div class="card modern-stat-card h-100">
                        <div class="card-body d-flex align-items-center">
                            <i class="fas fa-file-invoice text-info"></i>
                            <div>
                                <h5 class="card-title">Total LPJ Diterima</h5>
                                <p class="card-text mb-0">{{ $totalLpj }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


    {{-- ============================================= --}}
    {{-- KONTEN UTAMA DI BAWAH HERO (TABEL STATISTIK) --}}
    {{-- ============================================= --}}
    <div class="container pt-2 mt-2"> 

        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0" style="color: #166534; font-weight: bolder; margin-top: 10px;">Statistik Per Provinsi</h2>
        </div>

        {{-- Tabel Statistik Provinsi --}}
        <div class="statistik-table-container mt-3">
            <div class="table-responsive">
                <table class="table table-borderless statistik-table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">PROVINSI</th>
                            <th class="text-center" style="width: 25%;">JUMLAH PROPOSAL</th>
                            <th class="text-center" style="width: 25%;">JUMLAH LOLOS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($statistikProvinsi as $prov)
                            <tr>
                                <td>{{ $prov->provinsi }}</td>
                                <td class="text-center fw-bold text-primary">{{ $prov->total_proposal }}</td>
                                <td class="text-center fw-bold text-success">{{ $prov->total_lolos }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">Belum ada data statistik provinsi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div> {{-- Akhir .container --}}

@endsection