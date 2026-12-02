@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php use Carbon\Carbon; @endphp

    {{-- HEADER DASHBOARD --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h1 class="fw-bold mb-2" style="color:#0d422a; letter-spacing:1px;">Dashboard</h1>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <span class="badge bg-light text-dark">
                    <i class="fas fa-calendar-alt me-1"></i>
                    {{ Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
                <span class="badge" style="background-color: #e8f5e8; color: #166534;">
                    <i class="fas fa-user me-1"></i>
                    {{ Auth::guard('admin')->user()->role }}
                </span>
                @if(Auth::guard('admin')->user()->provinsi)
                <span class="badge bg-warning text-dark">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    {{ Auth::guard('admin')->user()->provinsi }}
                </span>
                @endif
            </div>
        </div>
        <div class="mt-2 mt-md-0">
            <button class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
        </div>
    </div>

    {{-- KARTU SELAMAT DATANG (Pusat/Pimpinan/Verifikator/Provinsi) --}}
    <div class="card mb-4 border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, #f8fffe 0%, #124d33 100%); border-left: 4px solid #166534;">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="card-title fw-bold mb-2" style="color:#0d422a; font-size:1.8rem;">
                        Selamat Datang, <span style="color:#166534;">{{ Auth::guard('admin')->user()->nama }}</span>!
                    </h2>
                    <p class="card-text text-muted mb-3" style="font-size:1rem;">
                        Anda login sebagai <span class="badge bg-success">{{ Auth::guard('admin')->user()->role }}</span>
                        @if(Auth::guard('admin')->user()->provinsi)
                            untuk wilayah <span class="fw-bold text-dark">{{ Auth::guard('admin')->user()->provinsi }}</span>
                        @endif
                    </p>

                    @if (!empty($summary))
                        {{-- Kartu Ringkasan Aktivitas --}}
                        <div class="alert alert-light border-0 mt-3 py-3" style="background-color: rgba(22, 101, 52, 0.08); border-radius: 10px;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class=""></i>
                                </div>
                                <div>
                                    <h6 class="mb-1" style="color: #0d422a;">Ringkasan Aktivitas</h6>
                                    <p class="mb-0 text-dark">Saat ini terdapat <strong class="text-success">{{ $summary['count'] }}</strong> {{ $summary['action'] }}.</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                {{-- Ilustrasi Ikon di Kanan --}}
                <div class="col-md-4 text-center d-none d-md-block">
                    <div style="font-size: 5rem; color: #e8f5e8;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- LOGIKA DISPLAY BERDASARKAN PERAN --}}
    @if (Auth::guard('admin')->user()->role == 'Pusat')
        {{-- BLOK STATISTIK PUSAT --}}
        <div class="row g-3 mb-4">
            {{-- Kartu Menunggu Verifikasi --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #ffc107;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-warning bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-hourglass-half text-warning fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Menunggu Verifikasi</h6>
                        <p class="fs-3 fw-bold text-warning mb-0">{{ $additionalStats['menunggu_verifikasi'] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Menunggu Seleksi --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #17a2b8;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-info bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-clipboard-check text-info fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Menunggu Seleksi</h6>
                        <p class="fs-3 fw-bold text-info mb-0">{{ $additionalStats['menunggu_seleksi'] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu LPJ Menunggu --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #6c757d;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-secondary bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-file-invoice-dollar text-secondary fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">LPJ Menunggu</h6>
                        <p class="fs-3 fw-bold text-secondary mb-0">{{ $additionalStats['lpj_menunggu'] ?? 0 }}</p>
                        <small class="text-muted">Dokumen</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Menunggu Penugasan (Disposisi) --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #0d6efd;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class=""></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Menunggu Penugasan</h6>
                        <p class="fs-3 fw-bold text-primary mb-0">{{ $summary['count'] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Blok Grafik Tren Pengajuan --}}
            <div class="col-lg-8">
                @if ($chartData)
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-chart-line text-success me-2"></i>
                                Tren Pengajuan Proposal (7 Hari Terakhir)
                            </h5>
                            <span class="badge bg-success">Nasional</span>
                        </div>
                        <div class="card-body pt-0">
                            <canvas id="proposalChart" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                @endif
            </div>
            {{-- Blok Aktivitas Terbaru --}}
            <div class="col-lg-4">
                @if ($recentActivities && $recentActivities->count() > 0)
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-history text-primary me-2"></i>
                                Aktivitas Terbaru
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach ($recentActivities as $activity)
                                    <a href="{{ route('admin.proposals.show', $activity) }}" class="list-group-item list-group-item-action border-0 py-3">
                                        <div class="d-flex w-100 justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <strong class="text-dark d-block">{{ Str::limit($activity->judul, 25) }}</strong>
                                                <small class="text-muted d-block mt-1">
                                                    <i class="fas fa-user me-1"></i>{{ $activity->pengusul->nama ?? 'N/A' }}
                                                </small>
                                                <div class="d-flex align-items-center mt-1">
                                                    <span class="badge bg-light text-dark me-2 small">{{ $activity->status_verifikasi }}</span>
                                                    <i class="fas fa-arrow-right text-muted me-2 small"></i>
                                                    <span class="badge bg-light text-dark small">{{ $activity->status_seleksi }}</span>
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $activity->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    @elseif (Auth::guard('admin')->user()->role == 'Pimpinan')
        {{-- BLOK STATISTIK PIMPINAN --}}
        <div class="row g-3 mb-4">
            {{-- Kartu Proposal Lengkap (Siap Seleksi) --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #28a745;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-success bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-check-double text-success fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Proposal Lengkap</h6>
                        <p class="fs-3 fw-bold text-success mb-0">{{ $additionalStats['menunggu_seleksi'] ?? 0 }}</p>
                        <small class="text-muted">Siap Diputuskan</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Dalam Verifikasi --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #ffc107;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-warning bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-search text-warning fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Dalam Verifikasi</h6>
                        <p class="fs-3 fw-bold text-warning mb-0">{{ $additionalStats['menunggu_verifikasi'] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu LPJ Menunggu --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #17a2b8;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-info bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-file-alt text-info fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">LPJ Menunggu</h6>
                        <p class="fs-3 fw-bold text-info mb-0">{{ $additionalStats['lpj_menunggu'] ?? 0 }}</p>
                        <small class="text-muted">Dokumen</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Blok Grafik Tren Pengajuan --}}
            <div class="col-lg-8">
                @if ($chartData)
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-chart-line text-success me-2"></i>
                                Tren Pengajuan Proposal (7 Hari Terakhir)
                            </h5>
                            <span class="badge bg-success">Nasional</span>
                        </div>
                        <div class="card-body pt-0">
                            <canvas id="proposalChart" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                @endif
            </div>
            {{-- Blok Aktivitas Terbaru --}}
            <div class="col-lg-4">
                @if ($recentActivities && $recentActivities->count() > 0)
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="fas fa-history text-primary me-2"></i>
                                Aktivitas Terbaru
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @foreach ($recentActivities as $activity)
                                    <a href="{{ route('admin.proposals.show', $activity) }}" class="list-group-item list-group-item-action border-0 py-3">
                                        <div class="d-flex w-100 justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <strong class="text-dark d-block">{{ Str::limit($activity->judul, 25) }}</strong>
                                                <small class="text-muted d-block mt-1">
                                                    <i class="fas fa-user me-1"></i>{{ $activity->pengusul->nama ?? 'N/A' }}
                                                </small>
                                                <div class="d-flex align-items-center mt-1">
                                                    <span class="badge bg-light text-dark me-2 small">{{ $activity->status_verifikasi }}</span>
                                                    <i class="fas fa-arrow-right text-muted me-2 small"></i>
                                                    <span class="badge bg-light text-dark small">{{ $activity->status_seleksi }}</span>
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $activity->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    @elseif (Auth::guard('admin')->user()->role == 'Verifikator')
        {{-- BLOK STATISTIK VERIFIKATOR --}}
        <div class="row g-3 mb-4">
            {{-- Kartu Kinerja Mingguan --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #28a745;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-success bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-check-circle text-success fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Diverifikasi (7 Hari)</h6>
                        <p class="fs-2 fw-bold text-success mb-0">{{ $additionalStats['kinerja_mingguan'] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Rata-rata Waktu Verifikasi --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #0d6efd;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-primary bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-clock text-primary fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Rata-rata Waktu</h6>
                        <p class="fs-2 fw-bold text-primary mb-0">{{ $additionalStats['avg_waktu_verifikasi'] ?? 'N/A' }}</p>
                        <small class="text-muted">Hari</small>
                    </div>
                </div>
            </div>
        </div>

        @if ($tugasMendesak && $tugasMendesak->count() > 0)
            {{-- Kartu Tugas Mendesak --}}
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                        Tugas Mendesak (Paling Lama Menunggu)
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach ($tugasMendesak as $proposal)
                            <a href="{{ route('admin.proposals.show', $proposal) }}" class="list-group-item list-group-item-action border-0 py-3">
                                <div class="d-flex w-100 justify-content-between align-items-start">
                                    <div class="flex-grow-1 me-3">
                                        <strong class="text-dark d-block">{{ $proposal->judul }}</strong>
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-user me-1"></i>oleh {{ $proposal->pengusul->nama ?? 'N/A' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>Diajukan pada {{ $proposal->tanggal_pengajuan->translatedFormat('d F Y') }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-danger bg-opacity-10 text-danger fw-bold">
                                            {{ Carbon::parse($proposal->created_at)->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

    @elseif (Auth::guard('admin')->user()->role == 'Provinsi' && $regionalStats)
        {{-- BLOK STATISTIK PROVINSI --}}
        <div class="row g-3 mb-4">
            {{-- Kartu Menunggu Verifikasi --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #ffc107;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-warning bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-hourglass-half text-warning fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Menunggu Verifikasi</h6>
                        <p class="fs-3 fw-bold text-warning mb-0">{{ $regionalStats['status_chart_data']['data'][0] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Lengkap --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #17a2b8;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-info bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-check-circle text-info fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Lengkap</h6>
                        <p class="fs-3 fw-bold text-info mb-0">{{ $regionalStats['status_chart_data']['data'][1] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Lolos Seleksi --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #28a745;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-success bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-award text-success fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Lolos Seleksi</h6>
                        <p class="fs-3 fw-bold text-success mb-0">{{ $regionalStats['status_chart_data']['data'][3] ?? 0 }}</p>
                        <small class="text-muted">Proposal</small>
                    </div>
                </div>
            </div>
            {{-- Kartu Total Proposal Regional --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="border-top: 3px solid #6c757d;">
                    <div class="card-body p-3 text-center">
                        <div class="rounded-circle bg-secondary bg-opacity-15 d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-chart-bar text-secondary fs-5"></i>
                        </div>
                        <h6 class="card-title text-muted mb-1">Total Proposal</h6>
                        <p class="fs-3 fw-bold text-secondary mb-0">{{ $summary['count'] ?? 0 }}</p>
                        <small class="text-muted">Wilayah {{ Auth::guard('admin')->user()->provinsi }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 d-flex align-items-center">
                    <i class="fas fa-chart-pie text-success me-2"></i>
                    Distribusi Status Proposal - {{ Auth::guard('admin')->user()->provinsi }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <canvas id="statusChart" style="max-height: 350px;"></canvas>
                    </div>
                    <div class="col-md-4">
                        <div class="ps-3">
                            <h6 class="text-muted mb-3">Ringkasan Status</h6>
                            @php
                                $statusLabels = ['Menunggu Verifikasi', 'Lengkap', 'Tidak Lengkap', 'Lolos', 'Tidak Lolos'];
                                $statusColors = ['warning', 'info', 'danger', 'success', 'secondary'];
                            @endphp
                            @foreach($statusLabels as $index => $label)
                                @if(isset($regionalStats['status_chart_data']['data'][$index]) && $regionalStats['status_chart_data']['data'][$index] > 0)
                                <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background-color: rgba(var(--bs-{{ $statusColors[$index] }}), 0.1);">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-{{ $statusColors[$index] }} me-2">{{ $regionalStats['status_chart_data']['data'][$index] }}</span>
                                        <span class="small">{{ $label }}</span>
                                    </div>
                                    <small class="text-muted">
                                        {{ number_format(($regionalStats['status_chart_data']['data'][$index] / array_sum($regionalStats['status_chart_data']['data'])) * 100, 1) }}%
                                    </small>
                                </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    {{-- Efek lift/bayangan saat hover pada kartu --}}
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15) !important;
    }
    .card {
        border-radius: 12px;
    }
    .badge {
        font-weight: 500;
    }
</style>
@endpush

@push('scripts')
{{-- Skrip untuk Grafik Tren (Pusat & Pimpinan) --}}
@if ($chartData && in_array(Auth::guard('admin')->user()->role, ['Pusat', 'Pimpinan']))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('proposalChart').getContext('2d');
            const chartData = @json($chartData);

            const primaryColor = '#166534';
            {{-- Membuat efek gradien area di bawah garis --}}
            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(22, 101, 52, 0.3)');
            gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Jumlah Proposal Masuk',
                        data: chartData.data,
                        borderColor: primaryColor,
                        backgroundColor: gradient,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            padding: 12,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            // PERBAIKAN: Batasi nilai maksimum sumbu Y secara eksplisit
                            max: 5, // <-- Menghilangkan ruang kosong vertikal jika data sangat kecil
                            ticks: {
                                stepSize: 1, // Memastikan langkah jelas (0, 1, 2, 3...)
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endif

{{-- Skrip untuk Grafik Donut Status (Admin Provinsi) --}}
@if(Auth::guard('admin')->user()->role == 'Provinsi' && $regionalStats)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($regionalStats['status_chart_data']);

        const pieColors = [
            '#ffc107', // Menunggu - Kuning
            '#17a2b8', // Lengkap - Biru
            '#dc3545', // Tidak Lengkap - Merah
            '#28a745', // Lolos - Hijau
            '#6c757d', // Tidak Lolos - Abu-abu
        ];

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [{
                    data: statusData.data,
                    backgroundColor: pieColors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '55%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush