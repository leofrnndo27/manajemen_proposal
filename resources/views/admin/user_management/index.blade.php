{{-- filepath: resources/views/admin/user_management/index.blade.php --}}
@extends('layouts.admin')

@section('content')

{{-- JUDUL DAN TOMBOL TAMBAH --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-users me-2"></i> Manajemen Pengguna Admin
    </h1>
    {{-- Konsistensi Warna Hijau Tua --}}
    <a href="{{ route('admin.user-management.create') }}" class="btn text-white" style="background-color: #0D4A2B; border-color: #0D4A2B;">
        <i class="fas fa-user-plus me-1"></i> Tambah User Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- KOTAK FILTER DATA --}}
<div class="card mb-4 shadow">
    <div class="card-header text-white" style="background-color: #0D4A2B !important;">
        <i class="fas fa-filter me-2"></i> Filter Data Pengguna
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user-management.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                {{-- Filter Peran --}}
                <div class="col-md-3">
                    <label for="filter_role" class="form-label">Peran (Role)</label>
                    <select name="role" id="filter_role" class="form-select">
                        <option value="">Semua Peran</option>
                        <option value="Pimpinan" {{ request('role') == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                        <option value="Verifikator" {{ request('role') == 'Verifikator' ? 'selected' : '' }}>Verifikator</option>
                        <option value="Provinsi" {{ request('role') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                    </select>
                </div>

                {{-- Filter Status Aktif --}}
                <div class="col-md-3">
                    <label for="filter_status" class="form-label">Status Aktif</label>
                    <select name="is_active" id="filter_status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Cari Nama/Email --}}
                <div class="col-md-4">
                    <label for="search" class="form-label">Cari Nama / Email</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Nama atau Email..." value="{{ request('search') }}">
                </div>

                {{-- Tombol Aksi Filter --}}
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                    <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary mt-2"><i class="fas fa-redo"></i> Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- DAFTAR PENGGUNA --}}
<div class="card shadow">
    {{-- Mengubah header card menjadi lebih sederhana/clear --}}
    <div class="card-header py-3 bg-light border-bottom border-secondary">
        <h6 class="m-0 font-weight-bold text-dark">Data Pengguna Terdaftar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            {{-- Menggunakan table-striped untuk kejelasan baris --}}
            <table class="table table-striped align-middle" id="usersTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="width: 20%;" class="text-nowrap">Nama & Email</th>
                        <th style="width: 15%;">Peran</th>
                        <th style="width: 20%;" class="text-nowrap">Subdit / Provinsi</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 20%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->nama }}</strong>
                            <br><small class="text-muted">{{ $user->email }}</small>
                        </td>
                        <td>
                            {{-- Tampilan Peran dengan Badge --}}
                            @php
                                $roleClass = match($user->role) {
                                    'Pusat' => 'danger',
                                    'Pimpinan' => 'primary',
                                    'Verifikator' => 'warning text-dark',
                                    'Provinsi' => 'info',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $roleClass }}">{{ $user->role }}</span>
                        </td>
                        <td>
                            @if ($user->role == 'Verifikator' && $user->subdit)
                                <span class="badge bg-dark">{{ $user->subdit }}</span>
                            @elseif ($user->role == 'Provinsi' && $user->provinsi)
                                <span class="badge bg-dark">{{ $user->provinsi }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            {{-- Status Aktif/Nonaktif --}}
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.user-management.edit', $user->id) }}" class="btn btn-sm btn-warning text-dark me-1" data-bs-toggle="tooltip" title="Edit Data">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- Form Toggle Status (Aktif/Nonaktif) --}}
                            <form action="{{ route('admin.user-management.toggleActive', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                        data-bs-toggle="tooltip" title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                    <i class="fas fa-toggle-on"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-exclamation-circle me-2"></i> Tidak ada data pengguna yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    {{-- Inisialisasi Tooltip Bootstrap (diperlukan untuk ikon Aksi) --}}
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush