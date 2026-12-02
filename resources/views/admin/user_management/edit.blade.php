{{-- filepath: resources/views/admin/user_management/edit.blade.php --}}
@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-user-edit me-2"></i> Edit Pengguna
    </h1>
    <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulir Edit User: {{ $user->nama }}</h6>
    </div>
    <div class="card-body">

        {{-- Form untuk Update Data Pengguna --}}
        <form action="{{ route('admin.user-management.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->nama) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                       placeholder="Biarkan kosong jika tidak ingin mengubah password">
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
                            <option value="Pimpinan" {{ old('role', $user->role) == 'Pimpinan' ? 'selected' : '' }}>Pimpinan</option>
                            <option value="Verifikator" {{ old('role', $user->role) == 'Verifikator' ? 'selected' : '' }}>Verifikator</option>
                            <option value="Provinsi" {{ old('role', $user->role) == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                            {{-- Role Pusat diasumsikan tidak diubah di sini --}}
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- ELEMEN FORM TAMBAHAN UNTUK SUBDIT (Verifikator) --}}
                    <div class="mb-3" id="subditField" style="display: none;">
                        <label for="subditSelect" class="form-label">Subdit/Cabang</label>
                        <select name="subdit" id="subditSelect" class="form-select @error('subdit') is-invalid @enderror">
                            <option value="">Pilih Subdit</option>

                            {{-- Loop Subdit List (subditList harus dikirim dari Controller) --}}
                            @foreach($subditList as $subdit)
                                <option value="{{ $subdit }}" {{ old('subdit', $user->subdit) == $subdit ? 'selected' : '' }}>{{ $subdit }}</option>
                            @endforeach
                        </select>
                        @error('subdit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- ELEMEN FORM TAMBAHAN UNTUK PROVINSI (Provinsi) --}}
                    <div class="mb-3" id="provinsiField" style="display: none;">
                        <label for="provinsiSelect" class="form-label">Provinsi</label>
                        <select name="provinsi" id="provinsiSelect" class="form-select @error('provinsi') is-invalid @enderror">
                            <option value="">Pilih Provinsi</option>

                            {{-- Loop Provinsi List (daftarProvinsi harus dikirim dari Controller) --}}
                            @foreach($daftarProvinsi as $provinsi)
                                <option value="{{ $provinsi }}" {{ old('provinsi', $user->provinsi) == $provinsi ? 'selected' : '' }}>{{ $provinsi }}</option>
                            @endforeach
                        </select>
                        @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('admin.user-management.index') }}" class="btn btn-secondary me-2">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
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

            // 1. Reset/Sembunyikan semua
            subditField.style.display = 'none';
            subditSelect.removeAttribute('required');
            provinsiField.style.display = 'none';
            provinsiSelect.removeAttribute('required');

            // 2. Tampilkan dan atur required berdasarkan peran
            if (role === 'Verifikator') {
                provinsiSelect.value = ""; // Pastikan Provinsi direset jika beralih ke Verifikator

                subditField.style.display = 'block';
                // Atur required jika field Subdit belum terisi
                if (!subditSelect.value) {
                    subditSelect.setAttribute('required', 'required');
                }
            } else if (role === 'Provinsi') { // Logika untuk Provinsi
                subditSelect.value = ""; // Pastikan Subdit direset jika beralih ke Provinsi

                provinsiField.style.display = 'block';
                // Atur required jika field Provinsi belum terisi
                if (!provinsiSelect.value) {
                    provinsiSelect.setAttribute('required', 'required');
                }
            }

            // 3. Pertahankan tampilan field jika ada error validasi setelah submit
            if ("{{ $errors->has('subdit') }}" && role === 'Verifikator') {
                subditField.style.display = 'block';
            }
            if ("{{ $errors->has('provinsi') }}" && role === 'Provinsi') {
                provinsiField.style.display = 'block';
            }
        }

        // Jalankan saat halaman dimuat (untuk inisialisasi awal dan saat ada error validasi)
        toggleConditionalFields();

        // Jalankan saat pilihan peran berubah
        roleSelect.addEventListener('change', toggleConditionalFields);
    });
</script>
@endpush