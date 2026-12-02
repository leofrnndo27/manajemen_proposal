@extends('layouts.public')

{{-- Saya menggunakan layout dasar yang sudah ada, ini file utama untuk tampilan publik. --}}
@section('title', 'Status Proposal: ' . $proposal->nomor_tiket)

@section('content')
    {{-- BLOK STYLE KHUSUS HALAMAN INI --}}
    <style>
        :root {
            /* Saya pastikan variabel warna konsisten dan jelas */
            --main-green: #0d422a; /* Hijau Utama Kemenag */
            --light-green: #e6f1ec;
            --dark-blue: #1d4ed8;
            --dark-red: #b91c1c;
        }

        .py-5 {
            padding-top: 1rem !important;
            padding-bottom: 3rem !important;
        }

        /* UTILITY CLASSES */
        .text-kemenag { color: var(--main-green) !important; }
        .bg-kemenag { background-color: var(--main-green) !important; }

        /* CARD UTAMA PROPOSAL */
        .proposal-card {
            border: 1px solid #e0e0e0;
            border-radius: 1.5rem !important;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }
        .proposal-header {
            background: var(--main-green);
            color: #fff;
            border-radius: 1.25rem 1.25rem 0 0 !important;
            padding: 1.2rem 1.5rem;
        }

        /* BADGE STATUS */
        .status-badge {
            padding: 0.4rem 1.1rem;
            border-radius: 0.5rem;
            font-weight: 700;
            font-size: 1rem;
            display: inline-block;
        }
        /* Warna untuk status yang berbeda */
        .badge-verif-wait, .badge-seleksi-wait, .badge-seleksi-revisi { background: #ffc107; color: #343a40; } /* Kuning/Menunggu */
        .badge-verif-complete { background: #d1fae5; color: var(--main-green); border: 1px solid var(--main-green);} /* Hijau Muda/Lengkap */
        .badge-verif-fail { background: var(--dark-red); color: #fff; } /* Merah Tua/Tidak Lengkap */
        .badge-seleksi-lolos { background: #28a744; color: #fff; } /* Hijau Terang/Lolos */
        .badge-seleksi-fail { background: #dc3545; color: #fff; } /* Merah Terang/Tidak Lolos */
        .badge-lpj-info { background: #17a2b8; color: #fff; } /* Biru/Informasi LPJ */

        /* ALERT KHUSUS */
        .revised-alert { background: #fee2e2 !important; border: 1px solid var(--dark-red); color: var(--dark-red) !important; }
        .revised-alert .alert-heading { color: var(--dark-red) !important; }
        .lpj-alert { background: #e3f2fd !important; border: 1px solid #90caf9; color: #1e88e5 !important; }
        .bg-danger-subtle { background: #fce7e7 !important; color: #b91c1c; }
        .bg-success-subtle-lpj { background: #e6f1ec !important; color: var(--main-green); border: 1px solid var(--main-green);}

        /* ======================================================= */
        /* PEMBATAS LEBAR INDUK KONTEN (content-limiter) */
        /* ======================================================= */
        .content-limiter {
            /* Batasi lebar konten di dalam card-body. Ini adalah 'tabel keseluruhan' yang Anda maksud */
            max-width: 1200px;
            margin: 0 auto; /* Pusatkan konten di tengah card */
        }

        /* PERUBAHAN UKURAN TABEL INDIKATOR (Tabel Anak) */
        .table-indicator { table-layout: fixed; width: 100%; }
        .table-indicator th:nth-child(1),
        .table-indicator td:nth-child(1) { width: 45%; } /* Indikator: 45% */
        .table-indicator th:nth-child(2),
        .table-indicator td:nth-child(2) { width: 25%; } /* Bobot: 25% */
        .table-indicator th:nth-child(3),
        .table-indicator td:nth-child(3) { width: 30%; } /* Nilai: 30% */


        /* STEPPER (Progress Bar) */
        .stepper-wrapper { display: flex; justify-content: space-between; position: relative; padding: 0 5px; margin-bottom: 2rem;}
        .stepper-wrapper::before { content: ''; position: absolute; top: 20px; left: 0; right: 0; height: 4px; background: #e5e7eb; z-index: 1; margin: 0 15px;}
        .stepper-item { display: flex; flex-direction: column; align-items: center; flex: 1; min-width: 50px; position: relative; z-index: 2; text-align: center;}
        .stepper-counter { width: 40px; height: 40px; border-radius: 50%; background: #e5e7eb; color: #6b7280; display: flex; justify-content: center; align-items: center; font-weight: 700; margin-bottom: 8px; border: 4px solid #fff; box-shadow: 0 0 0 1px #e5e7eb;}
        .stepper-item.completed .stepper-counter { background: var(--main-green); color: #fff; box-shadow: 0 0 0 1px var(--main-green);}
        .stepper-title { 
            font-size: 0.65rem; 
            font-weight: 600; 
            word-break: break-word; /* Memungkinkan teks panjang terpotong jika perlu */
        } 
        .stepper-item.completed:not(:last-child)::after { content: ''; position: absolute; top: 20px; left: 10%; width: 100%; height: 4px; background: var(--main-green); z-index: -1; transform: translateX(50%);}
        
        /* Penyesuaian: Mengurangi margin horizontal pada stepper di desktop agar tidak terlalu penuh */
        @media (min-width: 992px) {
            .stepper-wrapper::before { margin: 0 40px; }
        }

        /* TIMELINE (Riwayat Aksi) */
        .timeline-container { padding-left: 20px; }
        .timeline-item { position: relative; border-left: 2px solid #e5e7eb; padding-left: 25px; margin-bottom: 20px;}
        .timeline-item:last-child { border-left: none; margin-bottom: 0;}
        .timeline-point { position: absolute; top: 0; left: -1px; transform: translate(-50%, 0); width: 15px; height: 15px; border-radius: 50%; border: 3px solid #fff; z-index: 5;}
        .timeline-content { border: 1px solid #eee; background: #fcfcfc; border-radius: 8px; padding: 12px 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);}
        .timeline-content .alert { margin-top: 10px; padding: 8px; background: #f5f5f5; border: 1px solid #e0e0e0;}

        /* MEDIA QUERY MOBILE */
        @media (max-width: 768px) {
            .content-limiter { max-width: 100%; margin: 0; } /* Di HP, gunakan lebar penuh */
            .proposal-header { font-size: 1.1rem; padding: 1rem 1rem;}
            
            /* PERBAIKAN STEPPER */
            .stepper-item {
                min-width: 15%; /* Beri ruang minimum */
            }
            .stepper-title { 
                font-size: 0.45rem; /* Kurangi ukuran font agar teks lebih muat */
                line-height: 1.1; /* Jaga jarak antar baris */
                padding: 0 1px;
            }
            .stepper-counter { width: 30px; height: 30px; font-size: 0.9rem; }
            .stepper-wrapper::before { top: 15px; }
            .stepper-item.completed:not(:last-child)::after { top: 15px; }
            /* AKHIR PERBAIKAN STEPPER */
            
            .timeline-container { padding-left: 10px; }
            .timeline-item { padding-left: 18px; }
            
            /* Memastikan tabel indikator tetap terlihat baik di HP */
            .table-indicator th:nth-child(1),
            .table-indicator td:nth-child(1) { width: 40%; }
            .table-indicator th:nth-child(2),
            .table-indicator td:nth-child(2) { width: 30%; }
            .table-indicator th:nth-child(3),
            .table-indicator td:nth-child(3) { width: 30%; }
        }
    </style>


<main class="py-5">
        {{-- CONTAINER LUAR (Membatasi Lebar Maksimal di Desktop) --}}
        <div class="container main-container mx-auto">
    {{-- BLOK LOGIKA BUSINESS (PHP BLADE) --}}
    @php
        // Mengubah semua status menjadi huruf kecil untuk perbandingan yang mudah
        $verif = strtolower($proposal->status_verifikasi);
        $seleksi = strtolower($proposal->status_seleksi);

        // --- LOGIKA REVISI PROPOSAL ---
        // Mencari objek revisi terbaru (penting: pastikan relasi 'revisis' sudah di-load)
        $lastRevision = $proposal->revisis->sortByDesc('tanggal')->first();
        $isWaitingForReverification = $lastRevision && $verif == 'menunggu';

        // Mencari log unggah revisi proposal terbaru untuk mendapatkan waktu yang lebih akurat
        $lastRevisionLog = $proposal->logs
            ->filter(fn($log) => str_contains($log->action, 'Revisi Diunggah') || str_contains($log->action, 'Unggah Revisi'))
            ->sortByDesc('created_at')
            ->first();

        $revisionDisplayTime = $lastRevisionLog
            ? $lastRevisionLog->created_at
            : ($lastRevision ? $lastRevision->tanggal : null);
        // --- END LOGIKA REVISI PROPOSAL ---


        // --- LOGIKA LPJ (Laporan Pertanggungjawaban) ---
        // Mencari LPJ terbaru berdasarkan created_at (lebih akurat)
        $latestLpj = $proposal->lpjs->sortByDesc('created_at')->first();

        $lpj_verif = $latestLpj ? strtolower($latestLpj->status_verifikasi) : '';
        $lpj_seleksi = $latestLpj ? strtolower($latestLpj->status_seleksi) : '';

        // Variabel untuk menahan form unggah LPJ saat Pimpinan meminta revisi TAPI Verifikator belum menindaklanjuti.
        $isWaitingForVerifikatorTindakLanjut = $lpj_seleksi == 'perlu revisi' && $lpj_verif !== 'perlu revisi' && $lpj_verif !== 'tidak lengkap';
        // --- END LOGIKA LPJ ---
    @endphp

    {{-- JUDUL DAN TOMBOL CEK TIKET LAIN --}}
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h1 class="fw-bold text-kemenag fs-3 mb-0">Status Proposal Anda</h1>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            <i class="fas fa-search me-1"></i> Cek Tiket Lain
        </a>
    </div>

    {{-- BLOK NOTIFIKASI (ALERT) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Notifikasi Error/Validasi Unggah --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="fw-bold"><i class="fas fa-times-circle me-1"></i> Gagal Mengunggah File!</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- CARD UTAMA: DETAIL PROPOSAL --}}
    <div class="card mb-4 proposal-card shadow-sm">
        <div class="card-header proposal-header">
            {{-- Judul Proposal --}}
            <h4 class="mb-0">{{ $proposal->judul }}</h4>
        </div>
        <div class="card-body">
            {{-- CONTAINER PEMBATAS LEBAR KONTEN (INDUK) --}}
            <div class="content-limiter">
                {{-- BLOK INFORMASI UMUM PROPOSAL --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-ticket-alt me-1"></i> Nomor Tiket:</strong> <span class="text-kemenag fw-bold">{{ $proposal->nomor_tiket }}</span></p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-tag me-1"></i> Kategori:</strong> {{ $proposal->kategori }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-calendar-alt me-1"></i> Tanggal Pengajuan:</strong> {{ $proposal->tanggal_pengajuan->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-user-tie me-1"></i> Ditugaskan ke:</strong> {{ $proposal->subdit ?? 'Pusat' }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-phone me-1"></i> Kontak Admin:</strong> {{ $proposal->kontak ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-user me-1"></i> Kontak Pengusul:</strong> {{ $proposal->pengusul->kontak ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-ruler-combined me-1"></i> Ukuran Pura (m²):</strong> {{ $proposal->ukuran_pura ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 col-12">
                        <p class="mb-1"><strong><i class="fas fa-money-bill-wave me-1"></i> Biaya Pengajuan:</strong> Rp{{ $proposal->biaya ? number_format($proposal->biaya,0,',','.') : '-' }}</p>
                    </div>
                </div>

                <hr class="my-3">

                {{-- TABEL INDIKATOR PENILAIAN --}}
                <h6 class="fw-bold mb-2"><i class="fas fa-list-alt me-1 text-secondary"></i> Indikator Penilaian Proposal</h6>

                {{-- Saya menggunakan variabel $daftarIndikator yang diasumsikan dikirim dari Controller --}}
                @if(isset($daftarIndikator) && $daftarIndikator->count())
                    <div class="table-responsive">
                        {{-- class="table-indicator" digunakan untuk mengatur lebar kolom spesifik --}}
                        <table class="table table-bordered table-sm align-middle mb-0 table-indicator">
                            <thead class="table-light">
                                <tr>
                                    <th>Indikator Penilaian</th>
                                    <th class="text-center">Bobot (%)</th>
                                    <th class="text-center">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Loop untuk menampilkan data indikator --}}
                                @foreach($daftarIndikator as $indikator)
                                    <tr>
                                        <td>{{ $indikator->nama_indikator }}</td>
                                        <td class="text-center">{{ $indikator->bobot }}</td>
                                        {{-- Menggunakan null-coalescing untuk menghindari error jika nilai kosong --}}
                                        <td class="text-center">{{ $indikator->nilai_existing ?? 0 }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Tampilkan pesan jika tidak ada indikator yang terdaftar --}}
                    <div class="alert alert-light border mb-0">
                        Belum ada master indikator penilaian yang diatur untuk jenis bantuan ini.
                    </div>
                @endif

                <hr class="my-4">

                {{-- STEPPER: PROGRESS BAR --}}
            
                @php

                // --- DEFINISI VARIABEL YANG HILANG (WAJIB DITAMBAHKAN) ---
                    $verif = strtolower($proposal->status_verifikasi);
                    $seleksi = strtolower($proposal->status_seleksi);
                    // --------------------------------------------------------

                    // --- LOGIKA PENENTUAN CURRENT STEP (Direvisi) ---
                    $currentStep = 1;
                    $latestLpjProgress = $proposal->lpjs->sortByDesc('created_at')->first();
                    $latestLpjVerifStatus = $latestLpjProgress ? strtolower($latestLpjProgress->status_verifikasi) : '';
                    $latestLpjSeleksiStatus = $latestLpjProgress ? strtolower($latestLpjProgress->status_seleksi) : '';

                                        // Step 1: Pengajuan (Default)
                    $currentStep = 1; 
                    // Catatan: Variabel lain (lpj, verif, seleksi) sudah diambil dari model di atas blok ini.

                    // Step 2: Disposisi
                    if ($proposal->subdit) { 
                        $currentStep = 2; 
                    }

                    // Step 3: Verifikasi Adm 
                    // Hanya set currentStep ke 3 jika status sudah diputuskan (lengkap atau tidak lengkap)
                    if ($verif == 'lengkap' || $verif == 'tidak lengkap') { 
                        $currentStep = 3; 
                    }

                    // Step 4: Keputusan Seleksi
                    if ($verif == 'lengkap' && in_array($seleksi, ['lolos', 'tidak lolos', 'perlu revisi'])) { 
                        $currentStep = 4; 
                    }

                    // Step 5 & 6 (LPJ) tetap sama
                    if ($seleksi == 'lolos' && $latestLpjProgress) { 
                        $currentStep = 5; 
                        if ($latestLpjSeleksiStatus == 'lolos') { 
                            $currentStep = 6;
                        }
                    }
                    
                    // Daftar langkah/tahapan (Tetap sama)
                    $steps = [
                        1 => ['title' => 'Pengajuan', 'detail' => 'Proposal diterima sistem.'],
                        2 => ['title' => 'Disposisi', 'detail' => 'Ditugaskan ke verifikator.'],
                        3 => ['title' => 'Verifikasi Adm', 'detail' => 'Cek kelengkapan dokumen.'],
                        4 => ['title' => 'Keputusan Seleksi', 'detail' => 'Penilaian dan hasil seleksi.'],
                        5 => ['title' => 'Pelaksanaan & LPJ', 'detail' => 'Kegiatan & Unggah LPJ.'],
                        6 => ['title' => 'Selesai (Final)', 'detail' => 'LPJ diverifikasi final.'],
                    ];
                @endphp

                {{-- Visualisasi Stepper --}}
                <h5 class="mb-4 text-center text-kemenag fw-bold">PROGRESS STATUS PROPOSAL</h5>
                <div class="stepper-wrapper">
                    @foreach ($steps as $key => $step)

                            @php
                                // Tentukan apakah alur GAGAL pada langkah ini
                                $isFailed =
                                    ($key == 3 && $verif == 'tidak lengkap') || // Gagal di Verifikasi (Step 3)
                                    ($key == 4 && $seleksi == 'tidak lolos') || // Gagal di Seleksi (Step 4)
                                    ($key == 5 && $latestLpjSeleksiStatus == 'tidak lolos'); // Gagal di LPJ (Step 5)

                                // KONDISI BARU UNTUK IS COMPLETED:
                                // Langkah 1 selalu selesai (true)
                                // Langkah 2 selesai jika subdit ada
                                // Langkah 3 selesai jika verifikasi == lengkap
                                $isCompleted = match($key) {
                                    1 => true, // Langkah 1 selalu completed setelah pengajuan.
                                    2 => (bool)$proposal->subdit, // Langkah 2 completed jika subdit terisi.
                                    3 => $verif == 'lengkap', // Langkah 3 completed jika verif lengkap.
                                    4 => $verif == 'lengkap' && $seleksi == 'lolos', // Langkah 4 completed jika lolos.
                                    5 => $seleksi == 'lolos' && $latestLpjProgress, // Langkah 5 completed jika LPJ diunggah.
                                    6 => $latestLpjSeleksiStatus == 'lolos', // Langkah 6 completed jika LPJ lolos final.
                                    default => false,
                                };

                                // Periksa ulang: Langkah yang Gagal (isFailed) tidak boleh dianggap Completed
                                if ($isFailed) {
                                    $isCompleted = false;
                                }

                                // Aktif adalah langkah saat ini, dan tidak gagal
                                // Kita ganti logika isActive menjadi: belum completed, bukan failed, dan merupakan langkah terdepan.
                                $isActive = ($key == $currentStep && $key < 6 && !$isFailed && !$isCompleted);

                                // Tentukan kelas final
                                $finalClass = '';
                                if ($isCompleted) { // Jika sudah completed (berdasarkan logika baru di atas)
                                    $finalClass = 'completed';
                                } elseif ($isActive) {
                                    $finalClass = 'active';
                                } elseif ($isFailed) {
                                    $finalClass = 'failed';
                                }
                            @endphp
                

                        <div class="stepper-item {{ $finalClass }}">
                            <div class="stepper-counter">
                                {{-- LOGIKA Ikon di dalam lingkaran --}}
                                @if($finalClass == 'completed')
                                    <i class="fas fa-check"></i> {{-- Tanda centang jika sudah selesai --}}
                                @elseif($finalClass == 'failed')
                                    <i class="fas fa-times"></i> {{-- Tanda X jika gagal --}}
                                @else
                                    {{ $key }} {{-- Angka langkah --}}
                                @endif
                            </div>
                            <div class="stepper-title">{{ $step['title'] }}</div>
                        </div>
                    @endforeach
                </div>

                <hr class="mt-5">

                {{-- BLOK STATUS DETAIL & FORM AKSI PENGUSUL --}}
                <h5 class="fw-bold mb-3">Detail Status dan Aksi</h5>
                <div class="row mb-3 g-3">
                    <div class="col-md-6">
                        <p class="mb-1 fw-bold">Status Verifikasi:</p>
                        {{-- Penentuan warna badge Verifikasi --}}
                        <span class="status-badge
                            @if($verif == 'menunggu') badge-verif-wait
                            @elseif($verif == 'lengkap') badge-verif-complete
                            @elseif($verif == 'tidak lengkap') badge-verif-fail
                            @else badge-verif-wait @endif">
                            {{ $proposal->status_verifikasi }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 fw-bold">Status Seleksi Final:</p>
                        {{-- Penentuan warna badge Seleksi --}}
                        <span class="status-badge
                            @if($seleksi == 'lolos') badge-seleksi-lolos
                            @elseif($seleksi == 'tidak lolos') badge-seleksi-fail
                            @elseif($seleksi == 'perlu revisi') badge-seleksi-revisi
                            @else badge-seleksi-wait @endif">
                            {{ $proposal->status_seleksi }}
                        </span>
                    </div>
                </div>

                {{-- AREA NOTIFIKASI DAN AKSI UNTUK PENGUSUL (Revisi Proposal/LPJ) --}}

                {{-- KONDISI 0: Revisi Proposal sedang menunggu verifikasi ulang --}}
                @if($isWaitingForReverification)
                    <div class="alert alert-info mt-4 shadow-sm">
                        <h5 class="alert-heading fw-bold"><i class="fas fa-clock me-2"></i> REVISI SEDANG DIPROSES</h5>
                        <p class="mb-2">Anda telah berhasil mengunggah file revisi proposal terakhir pada
                            <strong>{{ $revisionDisplayTime ? $revisionDisplayTime->format('d F Y H:i') : 'waktu tidak diketahui' }}</strong>.
                        </p>
                        <p class="mb-0">Saat ini, proposal Anda sedang dalam antrian untuk diverifikasi ulang oleh tim admin. Harap tunggu pembaruan status berikutnya.</p>
                    </div>

                {{-- KONDISI 2: Perlu revisi Proposal dari Verifikator (FORM UNGGAH MUNCUL) --}}
                @elseif($verif == 'tidak lengkap')
                    <div class="alert revised-alert mt-4 shadow-sm">
                        <h5 class="alert-heading fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> PERLU REVISI PROPOSAL!</h5>
                        <p class="mb-2">Catatan dari admin: <strong>{{ $proposal->catatan_verifikasi ?? 'Tidak ada catatan spesifik.' }}</strong></p>
                        <hr>
                        <p>Silakan unggah file proposal yang sudah diperbaiki melalui form di bawah ini.</p>
                        <form action="{{ route('revision.store', $proposal) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <div class="mb-3">
                                <label for="file_revisi" class="form-label small fw-bold">Unggah File Revisi Terbaru (PDF, max 10MB)</label>
                                <input type="file" name="file_revisi" required accept="application/pdf" id="file_revisi" class="form-control form-control-sm @error('file_revisi') is-invalid @enderror" required>
                                @error('file_revisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="catatan" class="form-label small fw-bold">Catatan (Opsional)</label>
                                <textarea name="catatan" id="catatan" rows="2" class="form-control form-control-sm @error('catatan') is-invalid @enderror" placeholder="Contoh: File sudah diperbarui sesuai catatan verifikator.">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn bg-kemenag text-white">Unggah Revisi</button>
                        </form>
                    </div>

                {{-- KONDISI 1: Perlu revisi Proposal dari Pimpinan/Seleksi (hanya notifikasi, menunggu Verifikator) --}}
                @elseif($seleksi == 'perlu revisi')
                    <div class="alert revised-alert mt-4 shadow-sm">
                        <h5 class="alert-heading fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> PROPOSAL PERLU TINDAK LANJUT SELEKSI!</h5>
                        <p class="mb-2">Proposal Anda telah diperiksa oleh Pimpinan dan membutuhkan revisi. Harap tunggu Verifikator untuk meninjau dan menyampaikan rincian revisi final kepada Anda. <b>Saat ini, form unggah revisi belum dapat diakses oleh Pengusul.</b></p>
                        <p>Catatan Pimpinan: <strong>{{ $proposal->catatan_seleksi ?? 'Tidak ada catatan spesifik.' }}</strong></p>
                    </div>

                {{-- KONDISI 3: PROPOSAL LOLOS SELEKSI (LOGIKA LPJ) --}}
                @elseif($seleksi == 'lolos')
                    <div class="alert lpj-alert mt-4 shadow-sm">
                        <h5 class="alert-heading fw-bold"><i class="fas fa-file-invoice me-2"></i> Informasi Laporan Pertanggungjawaban (LPJ)</h5>

                        @if($latestLpj)
                            {{-- LPJ SUDAH DIUNGGAH --}}
                            <hr>
                            <div class="row g-2 mb-3">
                                <div class="col-12">
                                    <p class="mb-1"><strong>Terakhir Unggah:</strong> {{ $latestLpj->tanggal->format('d F Y H:i') }}</p>
                                </div>

                                {{-- STATUS VERIFIKASI LPJ --}}
                                <div class="col-md-6 col-12">
                                    <p class="mb-1 fw-bold">Status Verifikasi LPJ (Kelengkapan):</p>
                                    <span class="status-badge
                                            @if($lpj_verif == 'menunggu') badge-verif-wait
                                            @elseif($lpj_verif == 'lengkap') badge-verif-complete
                                            @elseif($lpj_verif == 'perlu revisi' || $lpj_verif == 'tidak lengkap') badge-verif-fail
                                            @endif
                                            ">{{ $latestLpj->status_verifikasi }}</span>
                                </div>

                                {{-- STATUS SELEKSI FINAL LPJ --}}
                                <div class="col-md-6 col-12">
                                    <p class="mb-1 fw-bold">Status Seleksi Final LPJ:</p>
                                    <span class="status-badge
                                            @if($lpj_seleksi == 'menunggu') badge-verif-wait
                                            @elseif($lpj_seleksi == 'lolos') badge-seleksi-lolos
                                            @elseif($lpj_seleksi == 'tidak lolos') badge-seleksi-fail
                                            @elseif($lpj_seleksi == 'perlu revisi') badge-seleksi-revisi
                                            @endif
                                            ">{{ $latestLpj->status_seleksi }}</span>
                                </div>
                            </div>

                            @if($latestLpj->catatan)
                                <p class="mt-3 mb-2">Catatan Admin/Pimpinan: <strong>{{ $latestLpj->catatan }}</strong></p>
                            @endif

                            {{-- KONDISI 3.1: LPJ Menunggu Verifikator tindak lanjut keputusan Pimpinan --}}
                            @if($isWaitingForVerifikatorTindakLanjut)
                                <hr>
                                <div class="alert revised-alert border-danger text-dark fw-bold mt-3">
                                    <i class="fas fa-exclamation-triangle me-1"></i> LPJ Anda memerlukan revisi berdasarkan Keputusan Pimpinan. Saat ini LPJ sedang ditinjau ulang oleh Verifikator untuk diteruskan rincian revisinya kepada Anda. Form unggah revisi akan muncul setelah Verifikator memperbarui status.
                                </div>

                            {{-- KONDISI 3.2: LPJ PERLU REVISI (Menampilkan alert merah dan form) -> OLEH VERIFIKATOR --}}
                            @elseif($lpj_verif == 'perlu revisi' || $lpj_verif == 'tidak lengkap')
                                <div class="alert bg-danger-subtle border-danger text-dark fw-bold mt-3">
                                    LPJ Anda memerlukan perbaikan. Silakan unggah kembali file yang sudah direvisi.
                                </div>
                                <form action="{{ route('lpj.store', $proposal) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="file_lpj" class="form-label small fw-bold">File Revisi LPJ (PDF, max 10MB)</label>
                                        <input type="file" name="file_lpj" id="file_lpj" accept="application/pdf" class="form-control form-control-sm @error('file_lpj') is-invalid @enderror" required>
                                        @error('file_lpj')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-warning text-dark">Unggah Revisi LPJ</button>
                                </form>

                            {{-- KONDISI 3.3: LPJ SEDANG MENUNGGU --}}
                            @elseif($lpj_verif == 'menunggu' && $lpj_seleksi == 'menunggu')
                                <div class="alert alert-info fw-bold mt-3">
                                    <i class="fas fa-clock me-1"></i> LPJ Anda berhasil diunggah dan <b>sedang dalam proses verifikasi</b>. Harap tunggu pembaruan status berikutnya.
                                </div>

                            {{-- KONDISI 3.4: LPJ SELESAI (Final) --}}
                            @elseif($lpj_verif == 'lengkap' && $lpj_seleksi == 'lolos')
                                <div class="alert bg-success-subtle-lpj text-success fw-bold mt-3">
                                    <i class="fas fa-check-circle me-1"></i> LPJ Anda telah <b>SELESAI dan LOLOS Seleksi Final</b>. Proses telah final.
                                </div>
                            @endif

                        {{-- KONDISI 3.5: BELUM ADA LPJ (Form Unggah LPJ Awal) --}}
                        @else
                            <hr>
                            <p class="mb-2">Proposal telah <b>Lolos Seleksi</b>. Tahap selanjutnya adalah pelaksanaan kegiatan dan <b>Unggah LPJ</b>.</p>
                            <form action="{{ route('lpj.store', $proposal) }}" method="POST" enctype="multipart/form-data" class="mt-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="file_lpj" class="form-label small fw-bold">File LPJ (PDF, max 10MB)</label>
                                    <input type="file" name="file_lpj" accept="application/pdf" id="file_lpj" class="form-control form-control-sm @error('file_lpj') is-invalid @enderror" required>
                                    @error('file_lpj')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn bg-kemenag text-white">Unggah LPJ</button>
                            </form>
                        @endif
                    </div>
                @endif

                <hr class="my-4">

                {{-- TIMELINE: RIWAYAT PROSES --}}
                <h5 class="fw-bold mb-3 text-kemenag">Linimasa Proses <small class="text-muted">(Riwayat Aksi)</small></h5>
                <div class="timeline-container">
                    @forelse($proposal->logs->sortByDesc('created_at') as $log)
                        @php
                            // Logika untuk menentukan warna Timeline Point berdasarkan Aksi
                            $logClass = strtolower($log->action ?? '');
                            $pointClass = 'bg-secondary';
                            if (str_contains($logClass, 'lengkap') || str_contains($logClass, 'lolos')) {
                                $pointClass = 'bg-success';
                            } elseif (str_contains($logClass, 'revisi') || str_contains($logClass, 'tidak lengkap')) {
                                $pointClass = 'bg-danger';
                            } elseif (str_contains($logClass, 'disposisi') || str_contains($logClass, 'unggah')) {
                                $pointClass = 'bg-kemenag';
                            }
                        @endphp
                        <div class="timeline-item position-relative">
                            <span class="timeline-point position-absolute top-0 start-0 translate-middle-x rounded-circle {{ $pointClass }}"></span>
                            <div class="timeline-content p-3 border rounded shadow-sm">
                                <small class="text-muted d-block"><i class="fas fa-clock me-1"></i> {{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d M Y H:i') }})</small>
                                <p class="font-weight-bold mb-1 fw-bold text-dark">{{ $log->action }}</p>
                                @if($log->user)
                                    <small class="text-secondary d-block">
                                        Oleh: <strong class="text-kemenag">{{ $log->user->name }}</strong>
                                        ({{ ucfirst($log->user->role) }})
                                    </small>
                                @else
                                    <small class="text-secondary d-block">Oleh: Pengusul</small>
                                @endif
                                @if($log->notes)
                                    {{-- Menampilkan catatan/notes dari aksi log --}}
                                    <p class="text-sm mt-2 mb-0 font-italic alert alert-light p-2 border-0 shadow-sm">{{ $log->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada riwayat aksi selain pengajuan awal.</p>
                    @endforelse
                </div>
            </div> {{-- END content-limiter --}}
        </div>
    </div>
</main>
@endsection