{{-- filepath: resources/views/admin/user_management/create.blade.php --}}
@extends('layouts.admin')

@section('content')

{{-- JUDUL HALAMAN & TOMBOL KEMBALI --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-plus me-2"></i> Tambah Pengguna Baru
    </h1>
    <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulir Pendaftaran User</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.user-management.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                <small class="form-text text-muted">Minimal 6 karakter.</small>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <hr class="mb-4">

            <div class="row">
                <div class="col-md-6">
                    {{-- ELEMEN FORM UNTUK PERAN (ROLE) --}}
                    <div class="mb-3">
                        <label for="roleSelect" class="form-label">Peran</label>
                        <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">Pilih Peran</option>
                            <option value="Pimpinan" {{ old('role') == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                            <option value="Verifikator" {{ old('role') == 'Verifikator' ? 'selected' : '' }}>Verifikator</option>
                            <option value="Provinsi" {{ old('role') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                            {{-- Pilihan peran lainnya jika ada --}}
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- ELEMEN FORM TAMBAHAN UNTUK SUBDIT (Hanya Muncul untuk Verifikator) --}}
                    <div class="mb-3" id="subditField" style="display: none;">
                        <label for="subditSelect" class="form-label">Subdit/Cabang</label>
                        <select name="subdit" id="subditSelect" class="form-select @error('subdit') is-invalid @enderror">
                            <option value="">Pilih Subdit</option>

                            @foreach($daftarSubditList as $subdit)
                                <option value="{{ $subdit }}" {{ old('subdit') == $subdit ? 'selected' : '' }}>{{ $subdit }}</option>
                            @endforeach

                        </select>
                        @error('subdit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ELEMEN FORM TAMBAHAN UNTUK PROVINSI (Hanya Muncul untuk Provinsi) --}}
                    <div class="mb-3" id="provinsiField" style="display: none;">
                        <label for="provinsiSelect" class="form-label">Provinsi</label>
                        <select name="provinsi" id="provinsiSelect" class="form-select @error('provinsi') is-invalid @enderror">
                            <option value="">Pilih Provinsi</option>

                            @foreach($daftarProvinsi as $provinsi)
                                <option value="{{ $provinsi }}" {{ old('provinsi') == $provinsi ? 'selected' : '' }}>{{ $provinsi }}</option>
                            @endforeach

                        </select>
                        @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Tombol Simpan/Batal --}}
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- JAVASCRIPT UNTUK LOGIKA KONDISIONAL --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('roleSelect');
        const subditField = document.getElementById('subditField');
        const subditSelect = document.getElementById('subditSelect');
        const provinsiField = document.getElementById('provinsiField');
        const provinsiSelect = document.getElementById('provinsiSelect');

        function toggleConditionalFields() {
            const role = roleSelect.value;

            // Atur default: sembunyikan semua field kondisional dan hapus required/nilai
            subditField.style.display = 'none';
            subditSelect.removeAttribute('required');
            subditSelect.value = "";

            provinsiField.style.display = 'none';
            provinsiSelect.removeAttribute('required');
            provinsiSelect.value = "";

            if (role === 'Verifikator') {
                provinsiSelect.removeAttribute('required'); // Pastikan tidak required
                provinsiSelect.value = ""; // Pastikan Provinsi kosong

                subditField.style.display = 'block';
                subditSelect.setAttribute('required', 'required');

            } else if (role === 'Provinsi') { // Logika untuk Provinsi
                subditSelect.removeAttribute('required'); // Pastikan tidak required
                subditSelect.value = ""; // Pastikan Subdit kosong

                provinsiField.style.display = 'block';
                provinsiSelect.setAttribute('required', 'required');
            }

            // Logika untuk mempertahankan tampilan field jika ada error validasi
            // Ini penting agar user tidak perlu memilih ulang peran setelah submit gagal
            if ("{{ $errors->has('subdit') }}" && role === 'Verifikator') {
                subditField.style.display = 'block';
            }
            if ("{{ $errors->has('provinsi') }}" && role === 'Provinsi') {
                provinsiField.style.display = 'block';
            }
        }

        // Jalankan saat halaman dimuat
        toggleConditionalFields();

        // Jalankan saat pilihan peran berubah
        roleSelect.addEventListener('change', toggleConditionalFields);
    });
</script>
@endpush