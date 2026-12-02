@extends('layouts.admin')

@section('title', 'Manajemen Master Indikator Penilaian')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1><i class="fas fa-list-alt me-2 text-kemenag"></i> Manajemen Master Indikator</h1>
        <a href="{{ route('admin.master-indikator.create') }}" class="btn btn-kemenag">
            <i class="fas fa-plus me-1"></i> Tambah Indikator Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($groupedIndikators->isEmpty())
        <div class="alert alert-light border text-center">
            Belum ada Master Indikator yang ditambahkan. Silakan tambahkan indikator baru.
        </div>
    @else
        {{-- Loop Melalui Jenis Bantuan (Dikelompokkan) --}}
        @foreach ($groupedIndikators as $jenisBantuan => $indikators)
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-kemenag text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-tag me-2"></i> Jenis Bantuan: {{ $jenisBantuan }}</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60%;">Nama Indikator Penilaian</th>
                                    <th class="text-center" style="width: 20%;">Bobot (%)</th>
                                    <th class="text-center" style="width: 20%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($indikators as $indikator)
                                    <tr>
                                        <td>{{ $indikator->nama_indikator }}</td>
                                        <td class="text-center">{{ $indikator->bobot }}%</td>
                                        <td class="text-center">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('admin.master-indikator.edit', $indikator) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            {{-- Form Hapus --}}
                                            <form action="{{ route('admin.master-indikator.destroy', $indikator) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus indikator ini? Ini tidak dapat diurungkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada indikator untuk jenis bantuan ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

@endsection

@push('styles')
<style>
    /* Styling tambahan jika diperlukan */
    .card-header h5 {
        font-size: 1.1rem;
    }
    .table th {
        font-weight: 600;
        white-space: nowrap;
    }
</style>
@endpush