@extends('layouts.admin')

@section('title', 'Periksa LPJ')

@section('content')
    {{-- PHP HELPER FUNCTIONS & CONFIG --}}
    @php
        // --- DEFINISI FUNGSI HANYA JIKA BELUM ADA (Perbaikan Bug) ---
        if (!function_exists('getStatusColorClass')) {
            function getStatusColorClass($status) {
                return match($status) {
                    'Lengkap', 'Lolos' => 'bg-success',
                    'Perlu Revisi', 'Tidak Lengkap' => 'bg-danger',
                    'Menunggu' => 'bg-warning',
                    'Tidak Lolos' => 'bg-dark', 
                    default => 'bg-secondary',
                };
            }
        }
        
        if (!function_exists('getTimelineColorClass')) {
            function getTimelineColorClass($status) {
                return match($status) {
                    'LPJ Diverifikasi: Lengkap', 'Keputusan Seleksi LPJ: Lolos' => 'text-success',
                    'LPJ Dikembalikan ke Verifikator', 'LPJ Diverifikasi: Perlu Revisi', 'Keputusan Seleksi LPJ: Perlu Revisi', 'Keputusan Seleksi LPJ: Tidak Lolos' => 'text-danger',
                    default => 'text-info',
                };
            }
        }
        
        $role = Auth::guard('admin')->user()->role;
        $isFullWidth = in_array($role, ['Pusat', 'Provinsi']);
        $detailCol = $isFullWidth ? 'col-12' : 'col-12 col-lg-7'; 
        $actionCol = $isFullWidth ? '' : 'col-12 col-lg-5'; 

        $isVerifikator = $role == 'Verifikator';
        $isPimpinan = $role == 'Pimpinan';
        $isActionable = in_array($role, ['Verifikator', 'Pimpinan']) && !$isFullWidth;

        // Variabel untuk kondisi LPJ
        $isLengkap = $lpj->status_verifikasi == 'Lengkap';
        $isMenunggu = $lpj->status_verifikasi == 'Menunggu';
        $isPerluRevisiVerif = $lpj->status_verifikasi == 'Perlu Revisi'; 
        $isLolosSeleksi = $lpj->status_seleksi == 'Lolos';
        $isTidakLolosSeleksi = $lpj->status_seleksi == 'Tidak Lolos';
        $isPerluRevisiSeleksi = $lpj->status_seleksi == 'Perlu Revisi';

        // --- LOGIKA KONTEN FORM AKSI (DIMASUKKAN KE VARIABEL) ---
        ob_start();
        
        // =========================================================================
        // BLOK 1: NOTIFIKASI JIKA KEPUTUSAN SUDAH DIBUAT/DALAM ALUR TINDAK LANJUT
        // =========================================================================

        if ($isLolosSeleksi) {
            // NOTIFIKASI: LPJ DITERIMA FINAL
            echo '<div class="alert border-success border-2 bg-light-success py-3">';
            echo '     <h4 class="fw-bold text-success mb-1"><i class="fas fa-certificate me-2"></i> LPJ DITERIMA DAN FINAL!</h4>';
            echo '     <hr class="my-2 border-success border-opacity-50">';
            echo '     <p class="mb-0">Laporan Pertanggungjawaban telah disetujui oleh Pimpinan. Proses LPJ untuk proposal ini telah selesai.</p>';
            echo '</div>';
            
        } elseif ($isTidakLolosSeleksi) {
            // NOTIFIKASI: LPJ DITOLAK PERMANEN
            echo '<div class="alert border-danger border-2 bg-light-danger py-3">';
            echo '     <h4 class="fw-bold text-danger mb-1"><i class="fas fa-times-circle me-2"></i> LPJ DITOLAK PERMANEN!</h4>';
            echo '     <hr class="my-2 border-danger border-opacity-50">';
            echo '     <p class="mb-0">Keputusan seleksi adalah <b>TIDAK LOLOS</b>. Proses LPJ telah selesai.</p>';
            echo '</div>';

        } elseif ($isPerluRevisiSeleksi) {
            // NOTIFIKASI: LPJ DIKEMBALIKAN KE VERIFIKATOR (Keputusan Pimpinan sudah ada)
            // Form aksi akan ditampilkan di Blok 2 di bawah
            echo '<div class="alert border-warning border-2 bg-light-warning py-3">';
            echo '     <h4 class="fw-bold text-warning mb-1"><i class="fas fa-undo-alt me-2"></i> DIKEMBALIKAN KE VERIFIKATOR</h4>';
            echo '     <hr class="my-2 border-warning border-opacity-50">';
            echo '     <p class="mb-0">LPJ ini telah diputuskan Pimpinan untuk <b>Perlu Revisi</b> dan dikembalikan untuk ditindaklanjuti Verifikator.</p>';
            echo '     <small class="text-muted d-block mt-1">Verifikator: Harap ubah status verifikasi menjadi "Perlu Revisi" agar Pengusul dapat mengunggah file.</small>';
            echo '</div>';
        }


        // =========================================================================
        // BLOK 2: FORM AKSI BERDASARKAN PERAN DAN STATUS (HANYA MUNCUL JIKA BELUM FINAL)
        // =========================================================================
        
        // Kita hanya tampilkan form jika BELUM ada keputusan final mutlak (Lolos/Tidak Lolos)
        $keputusanBelumFinalMutlak = !($isLolosSeleksi || $isTidakLolosSeleksi);
        
        if ($keputusanBelumFinalMutlak) {
            
            // --- FORM AKSI VERIFIKATOR ---
            if ($isVerifikator) {
                
                // Kondisi Verifikator: Perlu Aksi (Menunggu, Perlu Revisi Verif, ATAU Perlu Revisi Seleksi dari Pimpinan)
                if ($isMenunggu || $isPerluRevisiVerif || $isPerluRevisiSeleksi) { // <--- KONDISI INI DIPERBAIKI
                    echo '<p class="text-warning fw-bold mb-3"><i class="fas fa-clipboard-list me-2"></i> VERIFIKASI LPJ</p>';
                    echo '<form action="'.route('admin.lpj.update', $lpj).'" method="POST">';
                    echo csrf_field() . method_field('PATCH');
                    echo '<div class="mb-3"><label for="status_verifikasi" class="form-label fw-bold">Update Status Verifikasi</label><select name="status_verifikasi" class="form-select" required><option value="Lengkap" '.($isLengkap ? 'selected' : '').'>Lengkap (Lanjut ke Pimpinan)</option><option value="Perlu Revisi" '.($isPerluRevisiVerif ? 'selected' : '').'>Perlu Revisi (Kembalikan ke Pengusul)</option></select></div>';
                    echo '<div class="mb-3"><label for="catatan" class="form-label">Catatan untuk Pengusul (Wajib jika Perlu Revisi)</label><textarea name="catatan" class="form-control" rows="3" placeholder="Sebutkan poin revisi jika status \'Perlu Revisi\'">'.$lpj->catatan.'</textarea></div>';
                    echo '<button type="submit" class="btn btn-success w-100"><i class="fas fa-check-double me-1"></i> Simpan Status Verifikasi</button>';
                    echo '</form>';
                } else {
                    // Verifikator: LPJ sudah Lengkap dan diserahkan ke Pimpinan (Menunggu Seleksi)
                    echo '<div class="alert border-primary border-2 bg-light-info py-3">';
                    echo '     <h5 class="fw-bold text-primary mb-2"><i class="fas fa-paper-plane me-2"></i> LPJ SEDANG DIPROSES PIMPINAN</h5>';
                    echo '     <p class="mb-0">Verifikasi kelengkapan telah selesai. LPJ kini berada dalam antrian untuk diputuskan oleh Pimpinan.</p>';
                    echo '     <small class="text-muted d-block mt-1">Status Verifikasi Anda: <b>Lengkap</b>. Tidak ada aksi lebih lanjut yang diperlukan saat ini.</small>';
                    echo '</div>';
                }
            
            // --- FORM AKSI PIMPINAN ---
            } elseif ($isPimpinan) {
                
                // Pimpinan HANYA bertindak jika status LPJ sudah LENGKAP dan BELUM ADA keputusan Seleksi
                if ($isLengkap && $lpj->status_seleksi == 'Menunggu') {
                    echo '<p class="text-danger fw-bold mb-3"><i class="fas fa-gavel me-2"></i> KEPUTUSAN FINAL LPJ</p>';
                    echo '<form action="'.route('admin.lpj.update', $lpj).'" method="POST">';
                    echo csrf_field() . method_field('PATCH');
                    
                    // --- BAGIAN DESAIN KEPUTUSAN ---
                    echo '<div class="mb-3">';
                    echo '<label for="status_seleksi_list" class="form-label fw-bold">Pilih Keputusan Final</label>';
                    echo '<div class="list-group border rounded shadow-sm" id="status_seleksi_list">';

                    $options = [
                        'Lolos' => 'Lolos (Diterima)',
                        'Perlu Revisi' => 'Perlu Revisi (Kembalikan ke Verifikator)',
                        'Tidak Lolos' => 'Tidak Lolos (Ditolak Permanen)'
                    ];

                    foreach ($options as $value => $label) {
                        $isChecked = $lpj->status_seleksi == $value ? 'checked' : '';
                        
                        $statusClass = match ($value) {
                            'Lolos' => 'list-group-item-success',
                            'Perlu Revisi' => 'list-group-item-warning',
                            'Tidak Lolos' => 'list-group-item-danger',
                            default => ''
                        };

                        echo '<label class="list-group-item list-group-item-action py-3 '.$statusClass.'">';
                        echo '<input class="form-check-input me-3" type="radio" name="status_seleksi" value="'.$value.'" id="seleksi_'.$value.'" '.$isChecked.' required>';
                        echo '<strong>'.$label.'</strong>';
                        echo '</label>';
                    }

                    echo '</div>'; // Tutup list-group
                    echo '</div>'; // Tutup mb-3
                    // --- AKHIR BAGIAN DESAIN KEPUTUSAN ---

                    echo '<div class="mb-3"><label for="catatan_pimpinan" class="form-label">Catatan Keputusan (Wajib jika Perlu Revisi/Tidak Lolos)</label><textarea name="catatan" id="catatan_pimpinan" class="form-control" rows="3" placeholder="Berikan alasan keputusan jika diperlukan...">'.$lpj->catatan.'</textarea></div>';
                    echo '<button type="submit" class="btn btn-danger w-100"><i class="fas fa-bolt me-1"></i> Simpan Keputusan Final</button>';
                    echo '</form>';
                    
                } else {
                    // Pimpinan: LPJ belum Lengkap (Menunggu Verifikator)
                    echo '<div class="alert border-warning border-2 bg-light-warning py-3">';
                    echo '     <h5 class="fw-bold text-warning mb-2"><i class="fas fa-hourglass-half me-2"></i> Dalam Antrian Seleksi</h5>';
                    echo '     <p class="mb-0">LPJ ini belum dapat diproses oleh Pimpinan karena belum memenuhi syarat: <span class="fw-bold">Status Verifikasi harus lengkap</span>.</p>';
                    echo '     <small class="text-muted d-block mt-1">Harap tunggu Verifikator menyelesaikan peninjauan kelengkapan dokumen.</small>';
                    echo '</div>';
                }
            }
        }
        
        $actionFormContent = ob_get_clean();
    @endphp

    {{-- HEADER HALAMAN & BREADCRUMB --}}
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1><i class="fas fa-file-invoice me-2 text-kemenag"></i> Detail Laporan Pertanggungjawaban</h1>
        <a href="{{ route('admin.lpj.index') }}" class="btn btn-outline-secondary d-flex align-items-center">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        
        {{-- Kolom Kanan: Form Aksi (TAMPIL HANYA DI DESKTOP - Sticky Sidebar) --}}
        @if($isActionable)
            {{-- Menggunakan d-none d-lg-block untuk menyembunyikan di HP --}}
            <div class="{{ $actionCol }} order-lg-2 d-none d-lg-block"> 
                <div class="card border-0 shadow-sm sticky-top-action" style="top: 80px;">
                    <div class="card-header bg-kemenag text-white py-3">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Form Aksi</h4>
                    </div>
                    <div class="card-body">
                        {!! $actionFormContent !!}
                    </div>
                </div>
            </div>
        @endif

        {{-- Kolom Kiri: Detail, Aksi (Mobile), dan Linimasa --}}
        <div class="{{ $detailCol }} order-lg-1">
            
            {{-- STATUS RINGKAS (STICKY) --}}
            <div class="card shadow-lg mb-4 sticky-top-status border-0 bg-success-subtle">
                <div class="card-body py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center">
                    <h5 class="mb-2 mb-sm-0 text-kemenag fw-bold">Status LPJ Saat Ini:</h5>
                    <div>
                        <span class="badge {{ getStatusColorClass($lpj->status_verifikasi) }} text-white p-2 me-2">
                            Verifikasi: {{ $lpj->status_verifikasi }}
                        </span>
                        <span class="badge {{ getStatusColorClass($lpj->status_seleksi) }} text-white p-2">
                            Seleksi: {{ $lpj->status_seleksi }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- TAB GROUP UNTUK DETAIL --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header p-0 bg-white">
                    <ul class="nav nav-tabs flex-nowrap overflow-auto" id="lpjDetailTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="proposal-tab" data-bs-toggle="tab" data-bs-target="#proposal" type="button" role="tab" aria-controls="proposal" aria-selected="true">
                                <i class="fas fa-lightbulb me-1"></i> Detail Proposal
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lpj-tab" data-bs-toggle="tab" data-bs-target="#lpj" type="button" role="tab" aria-controls="lpj" aria-selected="false">
                                <i class="fas fa-file-alt me-1"></i> Detail LPJ
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="lpjDetailTabsContent">
                        
                        {{-- TAB DETAIL PROPOSAL --}}
                        <div class="tab-pane fade show active" id="proposal" role="tabpanel" aria-labelledby="proposal-tab">
                            <h5 class="card-title text-kemenag">{{ $lpj->proposal->judul }}</h5>
                            <hr>
                            {{-- BLOK 1: INFORMASI UMUM & PENGUSUL --}}
                            <div class="row mb-4">
                                <div class="col-sm-6">
                                    <p class="mb-2"><strong><i class="fas fa-tag me-1 text-secondary"></i> Kategori:</strong> {{ $lpj->proposal->kategori }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-ticket-alt me-1 text-secondary"></i> No. Tiket:</strong> {{ $lpj->proposal->nomor_tiket }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-building me-1 text-secondary"></i> Subdit:</strong> {{ $lpj->proposal->subdit ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-money-bill-wave me-1 text-secondary"></i> Biaya:</strong> Rp{{ number_format($lpj->proposal->biaya,0,',','.') ?? '-' }}</p>
                                    {{-- TAMBAHAN: Ukuran Pura --}}
                                    <p class="mb-2"><strong><i class="fas fa-ruler-combined me-1 text-secondary"></i> Ukuran Pura (m²):</strong> {{ $lpj->proposal->ukuran_pura ?? 'N/A' }}</p>
                                </div>
                                <div class="col-sm-6 border-start ps-md-4 mt-3 mt-sm-0">
                                    <p class="mb-2"><strong><i class="fas fa-user me-1 text-secondary"></i> Pengusul:</strong> {{ $lpj->proposal->pengusul->nama }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-id-card me-1 text-secondary"></i> NIK:</strong> {{ $lpj->proposal->pengusul->nik ?? 'Tidak Tersedia' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-map-marker-alt me-1 text-secondary"></i> Provinsi:</strong> {{ $lpj->proposal->pengusul->provinsi }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-phone me-1 text-secondary"></i> Kontak:</strong> {{ $lpj->proposal->pengusul->kontak ?? '-' }}</p>
                                </div>
                            </div>
                            
                            {{-- BLOK 2: INDIKATOR PENILAIAN --}}
                            <h6 class="fw-bold mb-3 mt-3"><i class="fas fa-list-alt me-1 text-secondary"></i> Indikator Penilaian Proposal</h6>
                            @if($lpj->proposal->indikatorPenilaian && $lpj->proposal->indikatorPenilaian->count())
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Indikator Penilaian</th>
                                                <th>Skor</th>
                                                <th>Bobot (%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lpj->proposal->indikatorPenilaian as $indikator)
                                                <tr>
                                                    <td>{{ $indikator->indikator }}</td>
                                                    <td>{{ $indikator->skor }}</td>
                                                    <td>{{ $indikator->bobot }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-light border mb-0">Belum ada indikator penilaian yang diinput.</div>
                            @endif

                        </div>

                        {{-- TAB DETAIL LPJ --}}
                        <div class="tab-pane fade" id="lpj" role="tabpanel" aria-labelledby="lpj-tab">
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="mb-2"><strong><i class="fas fa-calendar-alt me-1 text-secondary"></i> Tgl. Unggah:</strong> {{ $lpj->tanggal->format('d F Y H:i') }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-clipboard-check me-1 text-secondary"></i> Status Verifikasi:</strong> 
                                        <span class="badge {{ getStatusColorClass($lpj->status_verifikasi) }} text-white p-2">{{ $lpj->status_verifikasi }}</span>
                                    </p>
                                    <p class="mb-2"><strong><i class="fas fa-cogs me-1 text-secondary"></i> Status Seleksi:</strong> 
                                        <span class="badge {{ getStatusColorClass($lpj->status_seleksi) }} text-white p-2">{{ $lpj->status_seleksi }}</span>
                                    </p>
                                </div>
                                <div class="col-sm-6 border-start ps-md-4 mt-3 mt-sm-0">
                                    <p class="mb-2"><strong><i class="fas fa-comment-dots me-1 text-secondary"></i> Catatan Verifikasi:</strong></p>
                                    <p class="alert alert-light border p-2 mb-2">{{ $lpj->catatan ?? 'Tidak ada catatan.' }}</p>
                                    <a href="{{ route('admin.lpj.download', $lpj) }}" class="btn btn-kemenag-outline btn-sm mt-2 w-100 w-sm-auto">
                                        <i class="fas fa-download me-1"></i> Unduh File LPJ
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            {{-- *** POSISI BARU: FORM AKSI (TAMPIL HANYA DI HP/TABLET) *** --}}
            @if($isActionable)
                {{-- Menggunakan d-lg-none untuk menyembunyikan di Desktop --}}
                <div class="card border-0 shadow-sm mb-4 d-lg-none">
                    <div class="card-header bg-kemenag text-white py-3">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Form Aksi</h4>
                    </div>
                    <div class="card-body">
                        {!! $actionFormContent !!}
                    </div>
                </div>
            @endif


            {{-- AREA LINIMASA (TIMELINE) --}}
            <div class="card mt-4 border-0 shadow-sm">
                {{-- HEADER INI ADALAH TOMBOL DROPDOWN --}}
                <div class="card-header bg-kemenag text-white py-3 d-flex justify-content-between align-items-center" 
                    style="cursor: pointer;"
                    data-bs-toggle="collapse" 
                    data-bs-target="#timelineLpjBody" 
                    aria-expanded="true" 
                    aria-controls="timelineLpjBody">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Linimasa Proses</h5>
                    <i class="fas fa-chevron-down toggle-icon"></i>
                </div>
                
                {{-- CONTENT INI ADALAH YANG AKAN DI-COLLAPSE --}}
                <div class="collapse show" id="timelineLpjBody">
                    <div class="card-body">
                        <div class="timeline-container">
                            @forelse($lpj->proposal->logs->sortByDesc('created_at') as $log)
                                <div class="timeline-item mb-4 position-relative">
                                    
                                    {{-- Titik Warna --}}
                                    <span class="timeline-point position-absolute top-0 start-0 translate-middle-x rounded-circle {{ getStatusColorClass($log->action) }}" style="width: 15px; height: 15px; margin-left: -8px; border: 2px solid white;"></span> 
                                    
                                    {{-- Garis --}}
                                    <div class="timeline-line position-absolute h-100 border-start border-1 border-secondary opacity-50" style="left: -1px;"></div>

                                    {{-- Konten Log --}}
                                    <div class="timeline-content p-3 border rounded mb-3 bg-light ms-3">
                                        <p class="fw-bold mb-1 {{ getTimelineColorClass($log->action) }}">{{ $log->action }}</p>

                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-clock me-1"></i> {{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d M Y H:i') }})
                                        </small>
                                        
                                        @if($log->user)
                                            <small class="text-secondary d-block">
                                                Oleh: <strong class="fw-bold text-dark">{{ $log->user->name ?? 'Pengusul' }}</strong> 
                                                ({{ ucfirst($log->user->role ?? 'Pengusul') }})
                                            </small>
                                        @else
                                            <small class="text-secondary d-block">Oleh: Pengusul</small>
                                        @endif
                                        
                                        @if($log->notes)
                                            <p class="text-sm mt-2 mb-0 alert alert-info p-2 font-italic border-0">
                                                <i class="fas fa-info-circle me-1"></i> Catatan: {{ $log->notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-light border mb-0">Belum ada riwayat aksi terkait LPJ ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Definisi Warna Kemenag (Hijau Gelap) */
    :root {
        --kemenag-green: #0d422a; 
        --kemenag-light-green: #1a7138;
    }

    /* Utilitas Warna Khusus */
    .bg-kemenag { background-color: var(--kemenag-green) !important; }
    .text-kemenag { color: var(--kemenag-green) !important; }
    .btn-kemenag-outline { color: var(--kemenag-green); border-color: var(--kemenag-green); }
    .btn-kemenag-outline:hover { background-color: var(--kemenag-green); color: white; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    
    /* Tambahan untuk alert pimpinan */
    .bg-light-warning {
        background-color: #fff3e0 !important; /* Warna kuning muda pastel */
    }

    /* Tambahan untuk alert verifikator (sedang diproses pimpinan) */
    .bg-light-info {
        background-color: #e0f7fa !important; /* Biru muda */
    }
    
    /* Tambahan untuk alert verifikator (keputusan sudah ada) */
    .bg-light-success {
        background-color: #e6f1ec !important; /* Hijau muda */
    }

    /* Tambahan untuk alert pimpinan (keputusan ditolak) */
    .bg-light-danger {
        background-color: #f8d7da !important; /* Merah muda */
    }


    /* --- PERBAIKAN BUG SCROLL/TAMPILAN DETAIL PROPOSAL --- */
    /* Menghilangkan batasan tinggi pada tab content agar semua data terlihat */
    #lpjDetailTabsContent #proposal,
    #lpjDetailTabsContent #lpj {
        max-height: none !important; 
        overflow-y: visible !important; 
    }
    /* --------------------------------------------------- */

    /* Timeline Styling */
    .timeline-container { padding-left: 20px; }
    .timeline-item { position: relative; margin-left: 10px; }
    .timeline-item:not(:last-child) .timeline-line { left: -8px; top: 15px; }
    .timeline-point {
        left: 0; top: 0; z-index: 10;
        border: 2px solid var(--bs-body-bg, #fff) !important;
    }
    .card-header[data-bs-toggle="collapse"]:hover {
        background-color: var(--kemenag-light-green) !important; 
    }

    /* ********** RESPONSIVE STICKY ********** */
    /* Sticky Status di bagian atas halaman (selalu sticky) */
    .sticky-top-status {
        position: sticky;
        top: 60px; 
        z-index: 10;
    }
    /* Sticky action form HANYA di layar besar (lg) ke atas */
    .sticky-top-action {
        position: static; 
        top: 120px; 
        z-index: 5;
    }

    /* Media query untuk mengaktifkan sticky di layar >= large (desktop) */
    @media (min-width: 992px) { 
        .sticky-top-action {
            position: sticky;
        }
    }
    
    /* Perbaikan tampilan tab agar mudah di-scroll di HP */
    .nav-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .nav-tabs .nav-item {
        flex-shrink: 0; 
    }

    /* Gaya untuk List Group Radio (Keputusan Pimpinan) */
    .list-group-item-success.list-group-item-action { background-color: #e3f4e9; } /* Hijau muda */
    .list-group-item-warning.list-group-item-action { background-color: #fff3cd; } /* Kuning muda */
    .list-group-item-danger.list-group-item-action { background-color: #f8d7da; } /* Merah muda */
    .list-group-item-action:hover {
        opacity: 0.9;
    }
    
</style>
@endpush