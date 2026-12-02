@extends('layouts.admin')

@section('title', 'Manajemen Laporan & Export')

@section('content')
    {{-- PHP Config (Membuat dummy data jika tidak ada) --}}
    @php
        // Asumsi data ini dikirim dari controller
        $statusSeleksiList = $statusSeleksiList ?? ['Menunggu', 'Lolos', 'Tidak Lolos', 'Perlu Revisi']; 
        $kategoriList = $kategoriList ?? ['Rehab/Pembangunan', 'Operasional', 'Sarpras'];
        $subditList = $subditList ?? ['Tinggi', 'Menengah', 'Dasar'];
        $provinsiList = $provinsiList ?? ['DKI Jakarta', 'Jawa Barat', 'Nusa Tenggara Timur'];
        $currentYear = date('Y');
        $years = range($currentYear, $currentYear - 5);
        $filters = $filters ?? []; // Pastikan $filters ada
    @endphp

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1 class="fw-bold fs-3 text-kemenag"><i class="fas fa-file-export me-2"></i> Ekspor Laporan</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i> <b>Filter rentang waktu bermasalah.</b> Pastikan Tanggal Akhir setelah Tanggal Mulai.
        </div>
    @endif
    
    <div class="card shadow-lg mb-4 border-0">
        <div class="card-header bg-kemenag text-white py-3">
            <h5 class="mb-0"><i class="fas fa-search me-2"></i> Filter Data Proposal</h5>
        </div>
        <div class="card-body">
            
            <form method="GET" action="{{ route('admin.reports.export') }}" class="row g-3">
                
                {{-- BARIS 1: Rentang Waktu, Status Seleksi, Status Verifikasi --}}
                <div class="col-12 col-md-4">
                    <label for="start_date" class="form-label small fw-bold">Rentang Tanggal Pengajuan</label>
                    <div class="input-group input-group-sm">
                        <input type="date" name="start_date" id="start_date" class="form-control" placeholder="Tanggal Mulai" value="{{ $filters['start_date'] ?? '' }}">
                        <span class="input-group-text"><i class="fas fa-arrow-right"></i></span>
                        <input type="date" name="end_date" id="end_date" class="form-control" placeholder="Tanggal Akhir" value="{{ $filters['end_date'] ?? '' }}">
                    </div>
                </div>
                
                {{-- Status Seleksi --}}
                <div class="col-12 col-md-4">
                    <label for="status_seleksi" class="form-label small fw-bold">Status Seleksi</label>
                    <select name="status_seleksi" id="status_seleksi" class="form-select form-select-sm">
                        <option value="">Semua Status Seleksi</option>
                        @foreach ($statusSeleksiList as $status)
                            <option value="{{ $status }}" {{ ($filters['status_seleksi'] ?? '') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status Verifikasi --}}
                <div class="col-12 col-md-4">
                    <label for="status_verifikasi" class="form-label small fw-bold">Status Verifikasi</label>
                    <select name="status_verifikasi" class="form-select form-select-sm">
                        <option value="">Semua Status Verifikasi</option>
                        <option value="Menunggu" {{ ($filters['status_verifikasi'] ?? '') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Lengkap" {{ ($filters['status_verifikasi'] ?? '') == 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                        <option value="Perlu Revisi" {{ ($filters['status_verifikasi'] ?? '') == 'Perlu Revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                    </select>
                </div>
                
                <hr class="mt-4 mb-3">

                {{-- BARIS 2: Tahun, Kategori, Subdit, Provinsi --}}
                <div class="col-6 col-md-3">
                    <label for="tahun" class="form-label small fw-bold">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" {{ ($filters['tahun'] ?? '') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-6 col-md-3">
                    <label for="kategori" class="form-label small fw-bold">Kategori Proposal</label>
                    <select name="kategori" id="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $kategori)
                            <option value="{{ $kategori }}" {{ ($filters['kategori'] ?? '') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-6 col-md-3">
                    <label for="subdit" class="form-label small fw-bold">Subdit Ditugaskan</label>
                    <select name="subdit" id="subdit" class="form-select form-select-sm">
                        <option value="">Semua Subdit</option>
                        @foreach ($subditList as $subdit)
                            <option value="{{ $subdit }}" {{ ($filters['subdit'] ?? '') == $subdit ? 'selected' : '' }}>
                                {{ $subdit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label for="provinsi" class="form-label small fw-bold">Provinsi Pengusul</label>
                    <select name="provinsi" id="provinsi" class="form-select form-select-sm">
                        <option value="">Semua Provinsi</option>
                        @foreach ($provinsiList as $provinsi)
                            <option value="{{ $provinsi }}" {{ ($filters['provinsi'] ?? '') == $provinsi ? 'selected' : '' }}>
                                {{ $provinsi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BARIS 3: Tombol Aksi --}}
                <div class="col-12 mt-4">
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-kemenag btn-lg shadow-sm">
                            <i class="fas fa-file-excel me-2"></i> Ekspor Data ke Excel
                        </button>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="fas fa-sync-alt me-2"></i> Reset Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="alert alert-info mt-4 shadow-sm border-0">
        <p class="mb-0"><i class="fas fa-info-circle me-2"></i><b>Perhatian:</b> Fungsi ekspor akan menggunakan filter di atas untuk menarik data dari database. Admin Provinsi akan otomatis difilter berdasarkan wilayahnya.</p>
    </div>
@endsection

@push('styles')
<style>
    /* Definisi Warna Kemenag */
    :root {
        --kemenag-green: #0d422a; 
        --kemenag-light-green: #1a7138;
    }

    /* Utilitas Warna Kemenag */
    .bg-kemenag { background-color: var(--kemenag-green) !important; }
    .text-kemenag { color: var(--kemenag-green) !important; }
    
    /* Tombol Kemenag */
    .btn-kemenag { background-color: var(--kemenag-light-green); border-color: var(--kemenag-light-green); color: white; }
    .btn-kemenag:hover { background-color: var(--kemenag-green); border-color: var(--kemenag-green); color: white; }

    /* Input/Select Filter Custom Style */
    .form-select.form-select-sm,
    .form-control.form-control-sm {
        border-radius: 8px !important; 
        border: 1px solid #ccc;
        transition: all 0.2s ease-in-out; 
    }
    /* Mengatasi focus state agar konsisten dengan warna Kemenag */
    .form-select.form-select-sm:focus,
    .form-control.form-control-sm:focus {
        box-shadow: 0 0 0 0.15rem rgba(13, 66, 42, 0.25) !important; 
        border-color: #0d422a;
    }
    
    /* Gaya untuk input-group date */
    .input-group-text {
        background-color: #f8f9fa;
        color: #6c757d;
    }
    
    /* Tombol export yang lebih besar dan menonjol */
    .btn-lg {
        padding: 10px 20px;
        font-size: 1.1rem;
        border-radius: 10px;
    }
    
    /* Responsiveness untuk input date */
    @media (max-width: 768px) {
        .input-group-sm .form-control {
            font-size: 0.8rem;
            padding: 0.5rem;
        }
        .btn-lg {
            width: 100%;
            margin-top: 10px;
        }
        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>
@endpush