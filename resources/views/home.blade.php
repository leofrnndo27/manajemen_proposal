<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengajuan Proposal') - Bimas Hindu</title>

    {{-- Pemanggilan Eksternal CSS (Bootstrap & Font Awesome) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        /* DEFINISI WARNA TEMA UTAMA */
        :root {
            --primary-green: #0D4A2B;
            --secondary-green: #166534;
        }

        {{-- Pengaturan Dasar Body dan Font --}}
        html, body {
            height: 100%;
        }
        body {
            background-color: #E9ECEF;
            font-family: 'Poppins', sans-serif;
            color: #495057;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        {{-- Styling Header (Logo dan Teks) --}}
        .header {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-bottom: 3px solid var(--primary-green);
        }
        .header img { height: 40px; }
        .header span { font-weight: 700; font-size: 2rem; color: var(--primary-green); }

        /* Styling Card Formulir & Efek Shadow/Animasi */
        .form-card {
            background-color: #ffffff;
            border: 2px solid var(--secondary-green);
            border-radius: 1rem;
            padding: 2.5rem; {{-- Padding default untuk desktop/tablet --}}
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeInUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .form-card:hover{transform:translateY(-5px);box-shadow:0 12px 30px rgba(0,0,0,0.12)}
        .form-card-left{animation-delay:.1s}
        .form-card-right{animation-delay:.2s}
        .form-card h3, .form-card h4 { font-weight: 600; color: var(--primary-green); }
        .form-card .text-muted { font-size: 0.9rem; }

        {{-- Styling Input Group --}}
        .input-group-text {
            background-color: #F8F9FA;
            border-right: 0;
            color: #6c757d;
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }
        .form-control, .form-select {
            border-left: 0;
            padding-left: 0.5rem;
            box-shadow: none !important;
            border-top-right-radius: 0.375rem !important;
            border-bottom-right-radius: 0.375rem !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            z-index: 2;
        }

        {{-- Styling Area Upload File (Drag & Drop) --}}
        .file-upload-wrapper {
            border: 2px dashed #ced4da;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color .3s ease,background-color .3s ease;
        }
        .file-upload-wrapper.dragover{border-color:var(--primary-green);background-color:#f0fff8}
        .file-upload-wrapper:hover { border-color: var(--secondary-green); }
        .file-upload-wrapper input[type="file"] { display: none; }
        .file-upload-wrapper .file-upload-text i { font-size: 2rem; }

        {{-- Styling Tombol Aksi --}}
        .btn-custom-outline {
            border: 1.5px solid #E0E0E0;
            color: #6c757d;
            font-weight: 500;
        }
        .btn-custom-green,
        .btn-custom-check { {{-- Gabungan style Kirim dan Cek Status --}}
            background-color: var(--secondary-green);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(22, 101, 52, 0.3);
            transition: background 0.2s, box-shadow 0.2s;
            border: none;
        }
        .btn-custom-green:hover,
        .btn-custom-check:hover {
            background-color: var(--primary-green) !important;
            color: white !important;
            box-shadow: 0 6px 15px rgba(22, 101, 52, 0.4);
        }
        .btn-custom-green i { transition: transform 0.3s ease; }
        .btn-custom-green:hover i { transform: translateX(5px); }

        {{-- Styling Footer --}}
        .footer {
            background-color: var(--primary-green);
            color: white;
            padding: 1.5rem 0;
            flex-shrink: 0;
        }

        {{-- Styling Gambar Banner di Card --}}
        .form-banner-img {
            border-radius: 0.5rem 0.5rem 0 0; {{-- Cocokkan dengan lengkungan card --}}
            max-height: 200px; {{-- Atur tinggi maksimal banner --}}
            width: 100%; {{-- Pastikan lebar penuh --}}
            object-fit: cover; {{-- Agar gambar ter-crop, tidak penyok --}}
        }

        {{-- MEDIA QUERY UNTUK LAYAR MOBILE (<= 768px) --}}
        @media (max-width: 768px) {
            {{-- Penyesuaian Header agar lebih ringkas di HP --}}
            .header {
                padding: 1rem;
            }
            .header img {
                height: 30px;
            }
            .header span {
                font-size: 1.5rem;
            }

            {{-- Penyesuaian Padding di Main Section --}}
            main.py-5 {
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }

            {{-- Penyesuaian Padding Card di HP --}}
            .form-card {
                padding: 1.5rem;
            }

            {{-- Penyesuaian Ukuran Tombol di HP --}}
            .btn-custom-outline,
            .btn-custom-green {
                font-size: 0.95rem !important;
                padding: 0.75rem 1rem !important;
                min-width: unset !important;
            }

            {{-- Jadikan tombol sejajar dan memenuhi lebar di HP --}}
            .d-flex.align-items-center.gap-3.mt-4 {
                flex-direction: row;
            }
            .d-flex.align-items-center.gap-3.mt-4 > * {
                flex-grow: 1;
            }
        }
        {{-- AKHIR MEDIA QUERY HP --}}
    </style>
</head>
<body>

    <header class="header d-flex align-items-center">
        <img src="{{ asset('assets/image/logo-kemenag.png') }}" alt="Logo Kemenag" class="me-3">
        <span>Bimas Hindu</span>
    </header>

    <main class="py-5">
        <div class="container">

            {{-- ALERT: Pesan Sukses --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- ALERT: Pesan Error (kecuali dari Cek Status) --}}
            @if (session('error') && !request()->routeIs('status.check'))

                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">

                {{-- KOLOM KIRI: FORMULIR PENGAJUAN PROPOSAL --}}
                <div class="col-12 col-lg-8">
                    <div class="form-card form-card-left">
                        <img src="{{ asset('assets/image/hindu4.jpg') }}" alt="Banner Pengajuan" class="form-banner-img img-fluid mb-4">
                        <h3 class="text-center">Formulir Pengajuan Proposal</h3>
                        <p class="text-muted text-center small">Direktorat Jenderal Bimbingan Masyarakat Hindu - Kemenag RI</p>

                        {{-- Menampilkan Error Validasi dari Laravel --}}
                        @if ($errors->any())
                            <div class="alert alert-danger mt-4 py-2">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li><small>{{ $error }}</small></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form Pengajuan Proposal --}}
                        <form id="proposal-form" method="POST" action="{{ route('proposal.store') }}" enctype="multipart/form-data" class="mt-4">
                            @csrf

                            <h4 class="mb-3" style="color: var(--secondary-green); font-weight: 600;">Data Pengusul</h4>
                            <div class="input-group mb-3"><span class="input-group-text"><i class="fas fa-id-card fa-fw"></i></span><input type="text" name="nik" class="form-control" placeholder="NIK (Nomor Induk Kependudukan)" value="{{ old('nik') }}" required></div>
                            <div class="input-group mb-3"><span class="input-group-text"><i class="fas fa-user fa-fw"></i></span><input type="text" name="nama" class="form-control" placeholder="Nama Lengkap Pengaju" value="{{ old('nama') }}" required></div>
                            <div class="input-group mb-3"><span class="input-group-text"><i class="fas fa-phone fa-fw"></i></span><input type="text" name="kontak" class="form-control" placeholder="Kontak (Telepon/Email)" value="{{ old('kontak') }}" required></div>

                            <hr class="my-4">
                            <h4 class="mb-3" style="color: var(--secondary-green); font-weight: 600;">Detail Proposal</h4>

                            {{-- Field Kategori Proposal --}}
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-tags fa-fw"></i></span>
                                <select name="kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori Proposal --</option>
                                    @foreach ($kategoriList as $kategori)
                                        <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Field Provinsi --}}
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt fa-fw"></i></span>
                                <select name="provinsi" class="form-select" required>
                                    <option value="">-- Pilih Provinsi Proposal --</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province }}" {{ old('provinsi') == $province ? 'selected' : '' }}>{{ $province }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="input-group mb-3"><span class="input-group-text"><i class="fas fa-file-alt fa-fw"></i></span><input type="text" name="judul" class="form-control" placeholder="Judul Proposal" value="{{ old('judul') }}" required></div>

                            {{-- Area Drag and Drop File Upload --}}
                            <div class="mb-4">
                                <label for="file-upload-input" class="file-upload-wrapper">
                                    <div class="file-upload-text">
                                        <i class="fas fa-cloud-upload-alt mb-2"></i>
                                        <p class="mb-0"><strong>Unggah File Anda</strong> atau seret dan lepas disini</p>
                                        <small>PDF hingga 10MB</small>
                                    </div>
                                    <input type="file" name="file_proposal" id="file-upload-input" required accept="application/pdf">
                                </label>
                            </div>

                            {{-- Tombol Aksi (Kembali dan Kirim) --}}
                            <div class="d-flex align-items-center gap-3 mt-4">
                                <a href="{{ route('home') }}" class="btn btn-custom-outline px-4 py-3" style="min-width: 160px; font-size: 1rem;">&larr; Kembali</a>
                                <button type="submit" id="submit-btn" class="btn btn-custom-green px-4 py-3" style="min-width: 160px; font-size: 1rem;">
                                    <span class="btn-text">Kirim Proposal</span>
                                    <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: FORM CEK STATUS --}}
                <div class="col-12 col-lg-4">
                    <div class="form-card form-card-right">
                        <h3 class="text-center">Cek Status Proposal</h3>
                        <p class="text-muted text-center small">Direktorat Jenderal Bimbingan Masyarakat Hindu - Kemenag RI</p>

                        {{-- Menampilkan Pesan Error dari Cek Status --}}
                        @if (session('error_check'))
                            <div class="alert alert-danger mt-4 py-2"><small>{{ session('error_check') }}</small></div>
                        @endif

                        {{-- Form Cek Status --}}
                        <form method="POST" action="{{ route('status.check') }}" class="mt-4">
                            @csrf
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-ticket-alt fa-fw"></i></span>
                                <input type="text" name="nomor_tiket" class="form-control" placeholder="Contoh: TIKET-1234ABCD" value="{{ old('nomor_tiket') }}" required>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-custom-check w-100 py-3">
                                    <i class="fas fa-search me-2"></i>
                                    Cek Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </main>

    {{-- Footer Halaman --}}
    <footer class="footer">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} Direktorat Jenderal Bimbingan Masyarakat Hindu. Hak Cipta Dilindungi.</small>
        </div>
    </footer>

    {{-- Pemanggilan Eksternal JavaScript (Bootstrap & Skrip Kustom) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const fileInput = document.getElementById('file-upload-input');
        const fileUploadWrapper = document.querySelector('.file-upload-wrapper');
        const fileUploadText = document.querySelector('.file-upload-text');

        {{-- Fungsi untuk update tampilan feedback upload file --}}
        function updateFileUploadDisplay(file) {
            const maxFileSizeMB = 10;
            const validFileType = 'application/pdf';

            if (file) {
                const fileName = file.name;
                const fileSizeMB = file.size / (1024 * 1024);

                {{-- Cek validasi dasar (hanya untuk feedback UI) --}}
                if (file.type !== validFileType || fileSizeMB > maxFileSizeMB) {
                    fileUploadText.innerHTML = `<i class="fas fa-times-circle text-danger mb-2" style="font-size: 2rem;"></i><p class="mb-0"><strong>${fileName}</strong></p><small class="text-danger">Format harus PDF dan maks ${maxFileSizeMB}MB!</small>`;
                    fileUploadWrapper.style.borderColor = '#dc3545';
                    fileInput.value = ""; {{-- Clear file input jika tidak valid --}}
                } else {
                    fileUploadText.innerHTML = `<i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i><p class="mb-0"><strong>${fileName}</strong></p><small class="text-success">Siap untuk diunggah</small>`;
                    fileUploadWrapper.style.borderColor = '#198754';
                }

            } else {
                {{-- Reset tampilan ke default --}}
                fileUploadText.innerHTML = `<i class="fas fa-cloud-upload-alt mb-2"></i><p class="mb-0"><strong>Unggah File Anda</strong> atau seret dan lepas disini</p><small>PDF hingga 10MB</small>`;
                fileUploadWrapper.style.borderColor = '#ced4da';
            }
        }

        {{-- Event Listener untuk memilih file (klik) --}}
        fileInput.addEventListener('change', function() {
            updateFileUploadDisplay(this.files && this.files.length > 0 ? this.files[0] : null);
        });

        {{-- Event Listener untuk drop file --}}
        fileUploadWrapper.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            if (e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files; {{-- Assign file yang di-drop ke input --}}
                updateFileUploadDisplay(fileInput.files[0]);
            }
        });

        {{-- Event Drag (untuk memberikan efek visual hover) --}}
        fileUploadWrapper.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        fileUploadWrapper.addEventListener('dragleave', function(e) {
            this.classList.remove('dragover');
        });

        {{-- Skrip untuk Disable Tombol saat Submit (Mencegah double click) --}}
        const proposalForm = document.getElementById('proposal-form');
        const submitBtn = document.getElementById('submit-btn');

        proposalForm.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengirim...`;
        });
    </script>
</body>
</html>