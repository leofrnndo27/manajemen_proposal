@extends('layouts.admin')

@section('title', 'Manajemen Proposal')

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1 class="fw-bold fs-3 text-kemenag"><i class="fas fa-list-alt me-2"></i> Manajemen Proposal</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        // Helper untuk mendapatkan data filter
        $kategoriList = ['Rehab/Pembangunan', 'Operasional', 'Sarpras'];
        $currentYear = date('Y');
        $years = range($currentYear, $currentYear - 5); // 5 tahun terakhir
        $currentView = request('view', 'aktif');
        $currentKategori = request('kategori');
        $currentTahun = request('tahun');
        $statusSeleksiList = ['Menunggu', 'Lolos', 'Tidak Lolos', 'Perlu Revisi'];
    @endphp

    {{-- AREA TAB/SEGMENTASI --}}
    <ul class="nav nav-tabs mb-4 border-0">
        <li class="nav-item">
            <a class="nav-link {{ $currentView === 'aktif' ? 'active bg-kemenag text-white border-kemenag' : 'text-kemenag-outline' }}"
            href="{{ route('admin.proposals.index', ['view' => 'aktif', 'kategori' => $currentKategori, 'tahun' => $currentTahun]) }}">
            <i class="fas fa-tasks me-1"></i> Tugas Aktif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $currentView === 'riwayat' ? 'active bg-kemenag text-white border-kemenag' : 'text-kemenag-outline' }}"
            href="{{ route('admin.proposals.index', ['view' => 'riwayat', 'kategori' => $currentKategori, 'tahun' => $currentTahun]) }}">
            <i class="fas fa-history me-1"></i> Riwayat
            </a>
        </li>
    </ul>

    {{-- FORM FILTER LANJUTAN (Menggunakan Card Sederhana) --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-kemenag text-white py-3">
            <h6 class="mb-0"><i class="fas fa-filter me-2"></i> Filter Data Proposal</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.proposals.index') }}" class="row g-3">
                <input type="hidden" name="view" value="{{ $currentView }}">

                {{-- Filter Kategori --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="kategori" class="form-label small fw-bold">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($kategoriList as $kategori)
                            <option value="{{ $kategori }}" {{ $currentKategori == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tahun --}}
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="tahun" class="form-label small fw-bold">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}" {{ $currentTahun == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status Verifikasi --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="status_verifikasi" class="form-label small fw-bold">Status Verifikasi</label>
                    <select name="status_verifikasi" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status_verifikasi') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Lengkap" {{ request('status_verifikasi') == 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                        <option value="Tidak Lengkap" {{ request('status_verifikasi') == 'Tidak Lengkap' ? 'selected' : '' }}>Tidak Lengkap</option>
                    </select>
                </div>

                {{-- Filter Status Seleksi --}}
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="status_seleksi" class="form-label small fw-bold">Status Seleksi</label>
                    <select name="status_seleksi" id="status_seleksi" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach ($statusSeleksiList as $status)
                            <option value="{{ $status }}" {{ request('status_seleksi') == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Pencarian Judul/Pengusul --}}
                <div class="col-12 col-md-6 col-lg-4">
                    <label for="search" class="form-label small fw-bold">Cari Judul / Pengusul</label>
                    <div class="input-group input-group-sm">
                           <span class="input-group-text"><i class="fas fa-search"></i></span>
                           <input type="text" name="search" id="search" class="form-control" placeholder="Judul / Nama Pengusul..." value="{{ request('search') }}">
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="col-6 col-md-3 col-lg-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-kemenag btn-sm w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
                <div class="col-6 col-md-3 col-lg-1 d-flex align-items-end">
                    <a href="{{ route('admin.proposals.index', ['view' => $currentView]) }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-sync-alt"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    {{-- AKHIR FORM FILTER --}}

    {{-- AREA TABEL PROPOSAL --}}
    <div class="card shadow-lg border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-kemenag fw-bold">Daftar Proposal ({{ $currentView === 'aktif' ? 'Tugas Aktif' : 'Riwayat' }})</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{-- MIN-WIDTH DITINGKATKAN DAN LEBAR KOLOM DITETAPKAN DI HEADER --}}
                <table class="table table-hover align-middle table-striped" style="min-width: 1500px;">
                    <thead class="bg-kemenag text-white">
                        <tr>
                            <th style="width: 8%;">No. Tiket</th>
                            <th style="width: 10%;">Judul</th>
                            <th style="width: 10%;">Kategori</th>
                            <th style="width: 12%;">Subdit</th> {{-- LEBAR DITINGKATKAN --}}
                            <th style="width: 10%;">Pengusul</th>
                            <th style="width: 10%;">Provinsi</th>
                            <th style="width: 10%;">Tgl. Pengajuan</th>
                            <th style="width: 10%;">Status Verifikasi</th>
                            <th style="width: 8%;">Status Seleksi</th>
                            <th style="width: 10%;">Aksi</th> {{-- LEBAR DITINGKATKAN --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proposals as $proposal)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.proposals.show', $proposal) }}" class="fw-bold text-decoration-none text-kemenag">
                                        {{ $proposal->nomor_tiket }}
                                    </a>
                                </td>
                                <td>
                                    <strong>{{ Str::limit($proposal->judul, 45) }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $proposal->kategori }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $proposal->subdit ?? 'Belum Ditugaskan' }}</span>
                                </td>
                                <td>{{ $proposal->pengusul->nama ?? 'N/A' }}</td>
                                <td>{{ $proposal->pengusul->provinsi ?? 'N/A' }}</td>
                                <td>
                                    <small class="text-muted">{{ $proposal->tanggal_pengajuan->format('d M Y') }}</small>
                                </td>
                                <td>
                                    @php
                                        $status = $proposal->status_verifikasi;
                                        $badgeClass = match($status) {
                                            'Lengkap' => 'bg-success',
                                            'Tidak Lengkap' => 'bg-danger',
                                            'Menunggu' => 'bg-warning text-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                                </td>
                                <td>
                                    @php
                                        $status = $proposal->status_seleksi;
                                        $badgeClass = match($status) {
                                            'Lolos' => 'bg-success',
                                            'Tidak Lolos' => 'bg-danger',
                                            'Perlu Revisi' => 'bg-info',
                                            'Menunggu' => 'bg-warning text-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.proposals.show', $proposal) }}" class="btn btn-sm btn-outline-kemenag" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if (Auth::guard('admin')->user()->role == 'Pusat')
                                        <button type="button" class="btn btn-sm btn-danger ms-1" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $proposal->id }}" title="Hapus Permanen">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            {{-- Modal Konfirmasi Hapus --}}
                            <div class="modal fade" id="modalHapus{{ $proposal->id }}" tabindex="-1" aria-labelledby="modalHapusLabel{{ $proposal->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger" id="modalHapusLabel{{ $proposal->id }}"><i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Anda yakin ingin menghapus proposal <strong>{{ $proposal->judul }}</strong> secara permanen?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('admin.proposals.destroy', $proposal) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="10" class="text-center py-4">Tidak ada data proposal yang sesuai dengan filter Anda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $proposals->withQueryString()->links() }}
            </div>
        </div>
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
    .border-kemenag { border-color: var(--kemenag-green) !important; }

    /* Tombol Kemenag */
    .btn-kemenag { background-color: var(--kemenag-light-green); border-color: var(--kemenag-light-green); color: white; }
    .btn-kemenag:hover { background-color: var(--kemenag-green); border-color: var(--kemenag-green); color: white; }
    .btn-kemenag-outline { color: var(--kemenag-green); border-color: var(--kemenag-green); }
    .btn-kemenag-outline:hover { background-color: var(--kemenag-green); color: white; }

    /* Navigasi Tab */
    .nav-tabs .nav-link.active {
        border: 1px solid var(--kemenag-green) !important;
        background-color: var(--kemenag-green) !important;
        color: white !important;
    }
    .nav-tabs .nav-link:not(.active) {
        border-bottom: 2px solid #ccc;
        color: #6c757d;
    }
    .nav-tabs .text-kemenag-outline {
        color: var(--kemenag-green) !important;
        border: 1px solid transparent;
    }
    .nav-tabs .text-kemenag-outline:hover {
        border: 1px solid #dee2e6;
        border-bottom-color: transparent;
    }

    /* Tabel Styling */
    .table thead th {
        border: none;
        letter-spacing: 0.5px;
        font-weight: 600;
        vertical-align: middle; /* Memastikan header di tengah vertikal */
    }
    .table-hover tbody tr:hover td {
        background-color: #e6f1ec; /* Hijau muda saat hover */
        cursor: pointer;
    }

    /* Input/Select Filter Custom Style */
    .form-select.form-select-sm,
    .form-control.form-control-sm {
        border-radius: 8px !important;
        border: 1px solid #ccc;
        transition: all 0.2s ease-in-out;
    }

    .form-select.form-select-sm:focus,
    .form-control.form-control-sm:focus {
        box-shadow: 0 0 0 0.15rem rgba(13, 66, 42, 0.25) !important;
        border-color: #0d422a;
    }
</style>
@endpush