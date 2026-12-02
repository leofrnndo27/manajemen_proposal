@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
{{-- Pustaka Ikon Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

{{-- Blok CSS Kustom untuk Desain Baru --}}
<style>
    /* Memberi gradien halus pada background halaman */
    body {
        background: linear-gradient(to top, #e9f1ee, #f4f7f6);
    }

    /* KARTU PROFIL UTAMA */
    .profile-card {
        background: #ffffff;
        border-radius: 24px;
        box-shadow: 0 15px 40px -15px rgba(0, 0, 0, 0.1);
        overflow: hidden; /* Penting untuk header */
        position: relative;
        max-width: 500px;
        margin: auto;
    }

    /* Header berwarna di bagian atas kartu */
    .profile-header {
        background-image: linear-gradient(to right, #15803d, #166534);
        height: 120px;
    }

    /* Foto profil yang "mengambang" di antara header dan body */
    .profile-avatar {
        position: relative;
        margin-top: -70px; /* Menarik foto ke atas */
        text-align: center;
    }
    .profile-avatar img {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 6px solid #ffffff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        object-fit: cover;
        background-color: #fff;
    }

    /* Konten utama kartu */
    .profile-body {
        padding: 1.5rem 2rem 2rem 2rem;
    }

    /* Kustomisasi input fields */
    .form-group-custom label {
        color: #555;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .form-control-custom {
        display: block;
        width: 100%;
        padding: 0.75rem 0;
        font-size: 1rem;
        font-weight: 400;
        color: #212529;
        background-color: transparent;
        border: none; /* Hilangkan border */
        border-bottom: 2px solid #e9ecef; /* Hanya garis bawah */
        transition: border-color .15s ease-in-out;
    }
    {{-- Aturan untuk mode non-edit --}}
    .profile-form:not(.is-editing) .form-control-custom {
        pointer-events: none;
        border-bottom-color: transparent;
    }
    {{-- Aturan untuk mode edit --}}
    .profile-form.is-editing .form-control-custom {
        border-bottom-color: #166534; /* Warna hijau saat edit */
    }
    .form-control-custom:focus {
        outline: none;
        box-shadow: none;
    }

    /* Nama dan Jabatan */
    .profile-name {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-top: 1rem;
    }
    .profile-email {
        color: #7f8c8d;
        font-size: 1.1rem;
    }

    /* Tombol dengan gaya baru */
    .btn-custom {
        border-radius: 50px;
        font-weight: 600;
        padding: 12px 30px;
        transition: all 0.3s ease;
    }
    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 14px rgba(50,50,93,.1), 0 3px 6px rgba(0,0,0,.08);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold" style="color:#0d422a; letter-spacing:1px;">Profil Admin</h1>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- KARTU PROFIL DESAIN BARU --}}
<div class="profile-card">
    <div class="profile-header"></div>
    @php $admin = Auth::guard('admin')->user(); @endphp

    <form id="profile-form" class="profile-form" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="profile-avatar">
            <img src="{{ $admin->foto ? asset('storage/' . $admin->foto) : asset('assets/image/default-user.png') }}" alt="Foto Admin">
            <div class="mt-2" id="foto-upload-section" style="display:none;">
                <label for="foto" style="cursor:pointer;"><span class="badge bg-success">Ganti Foto <i class="fas fa-camera ms-1"></i></span></label>
                <input type="file" name="foto" id="foto" accept="image/*" class="d-none">
            </div>
            <span id="foto-filename" class="text-muted d-block mt-1" style="font-size:0.8rem;"></span>
        </div>

        <div class="profile-body">
            <div class="text-center mb-4">
                {{-- Input Nama --}}
                <input type="text" name="nama" id="nama" class="form-control-custom text-center profile-name" value="{{ old('nama', $admin->nama) }}" required readonly>
                {{-- Input Email --}}
                <input type="email" name="email" id="email" class="form-control-custom text-center profile-email" value="{{ old('email', $admin->email) }}" required readonly>
            </div>

            <div class="form-group-custom mb-3">
                <label for="kontak"><i class="fas fa-phone fa-fw me-2 text-success"></i>No. Telepon</label>
                <input type="text" name="kontak" id="kontak" class="form-control-custom" value="{{ old('kontak', $admin->kontak) }}" readonly>
            </div>
            <div class="form-group-custom mb-3">
                <label for="jabatan"><i class="fas fa-briefcase fa-fw me-2 text-success"></i>Jabatan</label>
                <input type="text" name="jabatan" id="jabatan" class="form-control-custom" value="{{ old('jabatan', $admin->jabatan) }}" readonly>
            </div>
            <div class="form-group-custom mb-3">
                <label><i class="fas fa-user-shield fa-fw me-2 text-success"></i>Role</label>
                <input type="text" class="form-control-custom" value="{{ $admin->role }}" disabled>
            </div>

            {{-- Field Password (Muncul saat edit) --}}
            <div id="password-fields" style="display:none;">
                <hr class="my-4">
                <div class="form-group-custom mb-3">
                    <label for="password"><i class="fas fa-key fa-fw me-2 text-success"></i>Password Baru</label>
                    <input type="password" name="password" id="password" class="form-control-custom" placeholder="Masukkan password baru">
                </div>
                <div class="form-group-custom mb-3">
                    <label for="password_confirmation"><i class="fas fa-key fa-fw me-2 text-success"></i>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-custom" placeholder="Ketik ulang password baru">
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-5 d-flex justify-content-center gap-3">
                <button type="button" id="editBtn" class="btn btn-outline-success btn-custom">Edit Profil</button>
                <button type="submit" id="saveBtn" class="btn btn-success btn-custom" style="display:none;" onclick="confirmSaveProfile(event)">Simpan Perubahan</button>
                <button type="button" id="cancelBtn" class="btn btn-secondary btn-custom" style="display:none;">Batal</button>
            </div>
        </div>
    </form>
</div>

{{-- Skrip JavaScript --}}
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const profileForm = document.getElementById('profile-form');
    const editableInputs = ['nama', 'email', 'kontak', 'jabatan'];

    {{-- Fungsi untuk mengaktifkan/menonaktifkan mode edit --}}
    function setEditMode(edit) {
        // Toggle class pada form untuk mengontrol style via CSS
        profileForm.classList.toggle('is-editing', edit);

        // Atur status readonly pada input yang bisa diedit
        editableInputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) input.readOnly = !edit;
        });

        // Tampilkan/sembunyikan tombol dan field lainnya
        document.getElementById('editBtn').style.display = edit ? 'none' : 'inline-block';
        document.getElementById('saveBtn').style.display = edit ? 'inline-block' : 'none';
        document.getElementById('cancelBtn').style.display = edit ? 'inline-block' : 'none';
        document.getElementById('password-fields').style.display = edit ? 'block' : 'none';
        document.getElementById('foto-upload-section').style.display = edit ? 'block' : 'none';
    }

    {{-- Event Listener Tombol Edit --}}
    document.getElementById('editBtn').onclick = () => setEditMode(true);
    {{-- Event Listener Tombol Batal --}}
    document.getElementById('cancelBtn').onclick = () => {
        document.getElementById('foto').value = '';
        profileForm.reset(); {{-- Reset form ke nilai awal --}}
        setEditMode(false);
    };

    {{-- Tampilkan nama file yang dipilih --}}
    document.getElementById('foto').addEventListener('change', function() {
        document.getElementById('foto-filename').textContent = this.files.length ? this.files[0].name : '';
    });

    {{-- Fungsi untuk konfirmasi penyimpanan dengan SweetAlert --}}
    function confirmSaveProfile(event) {
        event.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Perubahan',
            text: "Apakah Anda yakin ingin menyimpan perubahan profil?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#166534',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                profileForm.submit();
            }
        });
    }

    {{-- Inisialisasi halaman saat pertama kali dimuat (Non-edit mode) --}}
    document.addEventListener('DOMContentLoaded', () => setEditMode(false));
</script>
@endsection