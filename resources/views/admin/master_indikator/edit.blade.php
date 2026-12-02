@extends('layouts.admin')

@section('title', 'Edit Master Indikator')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1><i class="fas fa-edit me-2 text-kemenag"></i> Edit Master Indikator</h1>
        <a href="{{ route('admin.master-indikator.index') }}" class="btn btn-outline-secondary d-flex align-items-center btn-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            {{-- Form untuk Update Data Indikator --}}
            <form action="{{ route('admin.master-indikator.update', $indikator) }}" method="POST">
                @csrf
                @method('PUT') {{-- Menggunakan metode PUT untuk update --}}

                <div class="mb-3">
                    <label for="jenis_bantuan" class="form-label fw-bold">Jenis Bantuan <span class="text-danger">*</span></label>
                    {{-- Asumsi $jenisBantuanList dikirim dari Controller --}}
                    <select name="jenis_bantuan" id="jenis_bantuan" class="form-select @error('jenis_bantuan') is-invalid @enderror" required>
                        <option value="" disabled>-- Pilih Jenis Bantuan --</option>
                        @foreach ($jenisBantuanList as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_bantuan', $indikator->jenis_bantuan) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                    @error('jenis_bantuan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_indikator" class="form-label fw-bold">Nama Indikator <span class="text-danger">*</span></label>
                    <input type="text" name="nama_indikator" id="nama_indikator" class="form-control @error('nama_indikator') is-invalid @enderror" value="{{ old('nama_indikator', $indikator->nama_indikator) }}" placeholder="Contoh: Kelayakan Lokasi" required>
                    @error('nama_indikator')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bobot" class="form-label fw-bold">Bobot Penilaian (%) <span class="text-danger">*</span></label>
                    <input type="number" name="bobot" id="bobot" class="form-control @error('bobot') is-invalid @enderror" value="{{ old('bobot', $indikator->bobot) }}" min="0" max="100" required>
                    <small class="form-text text-muted">Masukkan angka antara 0 - 100.</small>
                    @error('bobot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-kemenag mt-2"><i class="fas fa-sync-alt me-1"></i> Perbarui Indikator</button>
                </div>
            </form>
        </div>
    </div>
@endsection