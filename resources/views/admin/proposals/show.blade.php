@extends('layouts.admin')

@section('title', 'Detail Proposal')

@section('content')
    @php
        // --- IMPORT CLASS ---
        use App\Models\Proposal; // Import kelas Proposal
        use Carbon\Carbon; // Import Carbon untuk manipulasi waktu

        // --- DEFINISI FUNGSI HELPER UNTUK TAMPILAN STATUS ---
        if (!function_exists('getStatusColorClass')) {
            function getStatusColorClass($status) {
                return match($status) {
                    'Lengkap', 'Lolos' => 'bg-success',
                    'Tidak Lengkap', 'Perlu Revisi', 'Tidak Lolos' => 'bg-danger',
                    'Menunggu', 'Menunggu Tindak Lanjut' => 'bg-warning',
                    'Disposisi Subdit' => 'bg-info',
                    default => 'bg-secondary',
                };
            }
        }
        if (!function_exists('getTimelineColorClass')) {
            function getTimelineColorClass($status) {
                return match($status) {
                    'Disposisi Subdit', 'Diverifikasi: Lengkap', 'Seleksi: Lolos' => 'text-success',
                    'Diverifikasi: Tidak Lengkap', 'Seleksi: Perlu Revisi', 'Seleksi: Tidak Lolos' => 'text-danger',
                    default => 'text-info',
                };
            }
        }

        // --- DEFINISI VARIABEL PERAN & KONDISI ---
        $role = Auth::guard('admin')->user()->role;
        $isProvinsi = $role == 'Provinsi';
        $detailCol = $isProvinsi ? 'col-12' : 'col-12 col-lg-7';
        $actionCol = $isProvinsi ? '' : 'col-12 col-lg-5';
        $currentSeleksi = $proposal->status_seleksi;
        $isReadyForPim = $proposal->status_verifikasi == 'Lengkap' && $currentSeleksi == 'Menunggu';
        $isPimIntervenedForReview = $currentSeleksi == 'Perlu Revisi';
        $isPusatUnassigned = $role == 'Pusat' && $currentSeleksi == 'Menunggu' && $proposal->subdit === null;
        $isVerifikatorTaskActive = $role == 'Verifikator' && ( in_array($proposal->status_verifikasi, ['Menunggu', 'Tidak Lengkap']) || ($proposal->status_seleksi == 'Perlu Revisi' && $proposal->status_verifikasi == 'Lengkap') ); // Verifikator aktif jika menunggu, tidak lengkap, ATAU perlu revisi dari pimpinan
        $isPimpinanTaskActive = $role == 'Pimpinan' && $isReadyForPim;
        $isActionable = !$isProvinsi;
        // Daftar Subdit (Menggunakan konstanta Model)
        $daftarSubditList = defined('App\Models\Proposal::SEMUA_SUBDIT') ? Proposal::SEMUA_SUBDIT : ['Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 'Kelembagaan', 'Penyuluhan'];

        ob_start();

        // KETERANGAN STATUS FINAL (LOLOS)
        if ($currentSeleksi == 'Lolos') {
            echo '<div class="alert border-success border-2 bg-light-success py-3">';
            echo '    <h4 class="fw-bold text-success mb-1"><i class="fas fa-certificate me-2"></i> KEPUTUSAN FINAL: LOLOS!</h4>';
            echo '    <hr class="my-2 border-success border-opacity-50">';
            echo '    <p class="mb-0">Proposal ini telah melalui semua tahapan verifikasi dan seleksi, dan disetujui oleh Pimpinan.</p>';
            echo '</div>';
        }
        // KETERANGAN STATUS FINAL (TIDAK LOLOS)
        elseif ($currentSeleksi == 'Tidak Lolos') {
            echo '<div class="alert border-danger border-2 bg-light-danger py-3">';
            echo '    <h4 class="fw-bold text-danger mb-1"><i class="fas fa-ban me-2"></i> DITOLAK PERMANEN</h4>';
            echo '    <hr class="my-2 border-danger border-opacity-50">';
            echo '    <p class="mb-0">Keputusan seleksi <b>TIDAK LOLOS</b>. Proposal ini ditolak secara final oleh Pimpinan.</p>';
            echo '</div>';
        }

        // =================================================================
        // --- BLOK 1: AKSI ADMIN PUSAT (DISPOSISI SUBDIT) ---
        // =================================================================
        elseif ($isPusatUnassigned) {
            echo '<p class="text-info fw-bold mb-3"><i class="fas fa-share-square me-2"></i> TUGASKAN KE VERIFIKATOR</p>';

            // --- FORM HANYA UNTUK PENUGASAN ---
            echo '<form action="'.route('admin.proposals.update', $proposal).'" method="POST">';
            echo csrf_field() . method_field('PATCH');
            echo '<label class="form-label fw-bold mb-3">Pilih Subdit Verifikator</label>';

            // Dropdown Subdit (Wajib)
            echo '<div class="mb-3"><label for="subdit_pilihan" class="form-label fw-bold visually-hidden">Pilih Subdit</label>';
            echo '<select class="form-select shadow-sm" id="subdit_pilihan" name="subdit" required>';
            echo '<option value="" disabled '. ( !$proposal->subdit ? 'selected' : '' ) .'>-- Pilih salah satu Subdit --</option>';
            foreach ($daftarSubditList as $subdit) {
                $isSelected = $proposal->subdit == $subdit ? 'selected' : '';
                echo '<option value="'.$subdit.'" '.$isSelected.'>'.$subdit.'</option>';
            }
            echo '</select>';
            if ($errors->has('subdit')) { echo '<div class="text-danger small mt-1">'.$errors->first('subdit').'</div>'; }
            echo '</div>';

            echo '<button type="submit" class="btn btn-kemenag w-100 mt-2"><i class="fas fa-paper-plane me-1"></i> Tugaskan ke Subdit</button>';
            echo '</form>';
        }

        // =================================================================
        // --- BLOK 2: AKSI VERIFIKATOR (VERIFIKASI & UPDATE DATA) ---
        // =================================================================
        elseif ($isVerifikatorTaskActive || ($role == 'Verifikator' && $isPimIntervenedForReview)) {
            echo '<p class="text-warning fw-bold mb-3"><i class="fas fa-clipboard-list me-2"></i> VERIFIKASI DOKUMEN & DATA</p>';

            // Tampilkan notif jika ini tindak lanjut dari Pimpinan
            if ($isPimIntervenedForReview && $role == 'Verifikator') {
                echo '<div class="alert alert-warning mb-3"><p class="mb-0 fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> TINDAK LANJUT DARI PIMPINAN!</p><small>Proposal dikembalikan Pimpinan (<b>Perlu Revisi</b>). Harap isikan data yang diminta (jika ada perubahan) dan kembalikan ke Pengusul dengan status <b>Tidak Lengkap</b> jika revisi Pengusul diperlukan.</small></div>';
            }

            // --- FORM 1: SIMPAN DATA OPSIONAL (KONTAK, UKURAN, BIAYA) ---
            echo '<form action="'.route('admin.proposals.update', $proposal).'" method="POST">';
            echo csrf_field() . method_field('PATCH');

            echo '<p class="fw-bold mb-2">Input/Update Data Proposal (Opsional)</p>';

            // --- Input Kontak (TIDAK WAJIB) ---
            echo '<div class="mb-3"><label for="kontak" class="form-label fw-bold">Kontak Admin (Telepon/Email)</label>';
            echo '<input type="text" name="kontak" id="kontak" class="form-control" value="'.e(old('kontak', $proposal->kontak ?? '')).'" placeholder="Kontak admin">';
            if ($errors->has('kontak')) { echo '<div class="text-danger small mt-1">'.$errors->first('kontak').'</div>'; }
            echo '</div>';

            // --- Input Ukuran Pura (TIDAK WAJIB) ---
            echo '<div class="mb-3"><label for="ukuran_pura" class="form-label fw-bold">Ukuran Pura (m²)</label>';
            echo '<input type="number" name="ukuran_pura" id="ukuran_pura" class="form-control" value="'.e(old('ukuran_pura', $proposal->ukuran_pura ?? '')).'" placeholder="Contoh: 100">';
            if ($errors->has('ukuran_pura')) { echo '<div class="text-danger small mt-1">'.$errors->first('ukuran_pura').'</div>'; }
            echo '</div>';

            // --- Input Biaya (TIDAK WAJIB) ---
            echo '<div class="mb-3"><label for="biaya" class="form-label fw-bold">Biaya (Rp)</label>';
            echo '<input type="number" name="biaya" id="biaya" class="form-control" value="'.e(old('biaya', $proposal->biaya ?? '')).'" placeholder="Contoh: 50000000">';
            if ($errors->has('biaya')) { echo '<div class="text-danger small mt-1">'.$errors->first('biaya').'</div>'; }
            echo '</div>';

            echo '<button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i> Simpan Data Proposal</button>';
            echo '</form>'; // --- AKHIR FORM 1 ---

            echo '<hr class="my-4">'; // Pemisah

            // --- FORM 2: KEPUTUSAN VERIFIKASI DOKUMEN ---
            echo '<form action="'.route('admin.proposals.update', $proposal).'" method="POST">';
            echo csrf_field() . method_field('PATCH');

            // --- TAMBAHAN PENTING: HIDDEN INPUT UNTUK DATA PROPOSAL OPSIONAL ---
            // Ini memastikan nilai kontak, ukuran_pura, dan biaya yang terakhir tersimpan di DB
            // tidak ditimpa menjadi NULL saat Verifikator mengubah status.
            echo '<input type="hidden" name="kontak" value="'.e($proposal->kontak ?? '').'">';
            echo '<input type="hidden" name="ukuran_pura" value="'.e($proposal->ukuran_pura ?? '').'">';
            echo '<input type="hidden" name="biaya" value="'.e($proposal->biaya ?? '').'">';
            // --- AKHIR TAMBAHAN HIDDEN INPUT ---

            // --- FOKUS VERIFIKATOR (STATUS WAJIB) ---
            echo '<p class="fw-bold mb-3">Keputusan Verifikasi Dokumen</p>';
            echo '<div class="mb-3"><label for="status_verifikasi" class="form-label fw-bold">Update Status Verifikasi</label><select name="status_verifikasi" id="status_verifikasi" class="form-select" required>';
            // Logika default selected
            $selectedLengkap = old('status_verifikasi', $proposal->status_verifikasi) == 'Lengkap' ? 'selected' : '';
            $selectedTidakLengkap = old('status_verifikasi', $proposal->status_verifikasi) == 'Tidak Lengkap' ? 'selected' : '';
            // Jika Pimpinan 'Perlu Revisi', default harus 'Tidak Lengkap'
            if ($isPimIntervenedForReview && $role == 'Verifikator') {
                $selectedLengkap = ''; // Reset lengkap
                $selectedTidakLengkap = 'selected'; // Force tidak lengkap
            }
            echo '<option value="Lengkap" '.$selectedLengkap.'>Lengkap (Lanjut ke Pimpinan)</option>';
            echo '<option value="Tidak Lengkap" '.$selectedTidakLengkap.'>Tidak Lengkap (Kembalikan ke Pengusul)</option>';
            echo '</select></div>';
            echo '<div class="mb-3"><label for="catatan_verifikasi" class="form-label">Catatan Verifikasi (Wajib jika Tidak Lengkap)</label><textarea name="catatan_verifikasi" id="catatan_verifikasi" class="form-control" rows="3">'.e(old('catatan_verifikasi', $proposal->catatan_verifikasi ?? '')).'</textarea></div>';
            echo '<button type="submit" class="btn btn-success w-100"><i class="fas fa-check-double me-1"></i> Simpan Keputusan Verifikasi</button>';
            echo '</form>'; // --- AKHIR FORM 2 ---
        }

        // =================================================================
        // --- BLOK 3: AKSI PIMPINAN (INPUT NILAI & KEPUTUSAN FINAL) ---
        // =================================================================
        elseif ($isPimpinanTaskActive) {
            // --- 1. FORM INPUT NILAI (SKOR) ---
            echo '<p class="text-danger fw-bold mb-3"><i class="fas fa-calculator me-2"></i> 1. INPUT NILAI PROPOSAL</p>';
            echo '<form action="'.route('admin.proposals.penilaian.update', $proposal).'" method="POST" id="skorForm">';
            echo csrf_field() . method_field('PATCH');
            echo '<table class="table table-bordered">';
            echo '<thead><tr>';
            echo '<th>Indikator Penilaian</th>';
            echo '<th class="text-center" style="width: 15%;">Bobot</th>';
            echo '<th class="text-center" style="width: 20%;">Nilai</th>';
            echo '</tr></thead>';
            echo '<tbody>';
            // $daftarIndikator HARUS DIKIRIM DARI CONTROLLER
            if(isset($daftarIndikator) && $daftarIndikator->count()) {
                foreach($daftarIndikator as $indikator) {
                    echo '<tr>';
                    echo '<td>'.e($indikator->nama_indikator).'</td>';
                    echo '<td class="text-center">('.e($indikator->bobot).'%)</td>';
                    echo '<td><input type="number" name="nilai['.$indikator->id.']" class="form-control text-center" value="'.e($indikator->nilai_existing ?? 0).'" min="0" max="100" required></td>';
                    echo '</tr>';
                }
            } else {
                 echo '<tr><td colspan="3" class="text-center text-muted">Belum ada master indikator untuk jenis bantuan ini.</td></tr>';
            }
            echo '</tbody>';
            echo '</table>';
            // Nonaktifkan tombol simpan nilai jika tidak ada indikator
            echo '<button type="submit" class="btn btn-primary w-100 mb-3" '. ( !isset($daftarIndikator) || !$daftarIndikator->count() ? 'disabled' : '' ) .'><i class="fas fa-save me-1"></i> Simpan Nilai</button>';
            echo '</form>';

            echo '<hr class="my-4">'; // Pemisah

            // --- 2. FORM KEPUTUSAN FINAL ---
            echo '<p class="text-danger fw-bold mb-3"><i class="fas fa-gavel me-2"></i> 2. KEPUTUSAN FINAL PIMPINAN</p>';
            echo '<div class="alert alert-info">Proposal sudah diverifikasi <b>Lengkap</b> dan siap untuk seleksi final.</div>';
            echo '<form action="'.route('admin.proposals.update', $proposal).'" method="POST">';
            echo csrf_field() . method_field('PATCH');
            echo '<div class="mb-3"><label for="status_seleksi_list" class="form-label fw-bold">Pilih Keputusan Final</label><div class="list-group border rounded shadow-sm" id="status_seleksi_list">';
            $options = ['Lolos' => 'Lolos (Diterima)', 'Perlu Revisi' => 'Perlu Revisi (Kembalikan ke Verifikator)', 'Tidak Lolos' => 'Tidak Lolos (Ditolak Permanen)'];
            foreach ($options as $value => $label) {
                $isChecked = $proposal->status_seleksi == $value ? 'checked' : '';
                $statusClass = match ($value) { 'Lolos' => 'list-group-item-success', 'Perlu Revisi' => 'list-group-item-warning', 'Tidak Lolos' => 'list-group-item-danger', default => '' };
                echo '<label class="list-group-item list-group-item-action py-3 '.$statusClass.'">';
                echo '<input class="form-check-input me-3" type="radio" name="status_seleksi" value="'.$value.'" id="seleksi_'.$value.'" '.$isChecked.' required>';
                echo '<strong>'.$label.'</strong>';
                echo '</label>';
            }
            echo '</div></div>';
            echo '<div class="mb-3"><label for="catatan_seleksi" class="form-label">Catatan Seleksi (Wajib jika Perlu Revisi/Tidak Lolos)</label><textarea name="catatan_seleksi" id="catatan_seleksi" class="form-control" rows="3" placeholder="Masukkan alasan keputusan...">'.e(old('catatan_seleksi', $proposal->catatan_seleksi ?? '')).'</textarea></div>';
            echo '<button type="submit" class="btn btn-danger w-100"><i class="fas fa-bolt me-1"></i> Simpan Keputusan Final</button>';
            echo '</form>';
        }

        // BLOK NON-AKSI (Default)
        else {
            $statusPair = $proposal->status_verifikasi . ' / ' . $proposal->status_seleksi;
            $messageTitle = 'Aksi Tidak Tersedia Saat Ini';
            $messageDetail = "Proposal sedang berada di tahap internal atau proses telah selesai.";

             if ($proposal->status_seleksi == 'Lolos' || $proposal->status_seleksi == 'Tidak Lolos') {
                 $messageTitle = 'PROSES TELAH SELESAI';
                 $messageDetail = "Keputusan final telah dibuat (<b>".$proposal->status_seleksi."</b>). Tidak ada aksi lebih lanjut.";
             } elseif ($isPimIntervenedForReview && $role != 'Verifikator') { // Jika pimpinan revisi, TAPI BUKAN verifikator yg lihat
                 $messageTitle = 'MENUNGGU TINDAK LANJUT VERIFIKATOR';
                 $messageDetail = "Proposal dikembalikan Pimpinan. Tunggu Verifikator meninjau dan mengembalikan ke Pengusul.";
             } elseif ($role != 'Pusat' && $proposal->subdit === null && $currentSeleksi == 'Menunggu') { // Belum ditugaskan, tapi bukan admin pusat yg lihat
                 $messageTitle = 'MENUNGGU PENUGASAN';
                 $messageDetail = "Proposal sedang menunggu ditugaskan ke Subdit oleh Admin Pusat.";
             } elseif ($role != 'Verifikator' && $isVerifikatorTaskActive) { // Tugas verifikator, tapi bukan verifikator yg lihat
                 $messageTitle = 'SEDANG DIVERIFIKASI';
                 $messageDetail = "Proposal sedang dalam proses verifikasi oleh Verifikator Subdit terkait.";
             } elseif ($role != 'Pimpinan' && $isPimpinanTaskActive) { // Tugas pimpinan, tapi bukan pimpinan yg lihat
                 $messageTitle = 'MENUNGGU KEPUTUSAN PIMPINAN';
                 $messageDetail = "Proposal sudah lengkap dan sedang menunggu keputusan final dari Pimpinan.";
             }

            echo '<div class="alert border-secondary border-2 bg-light-grey py-3">';
            echo '    <h5 class="fw-bold text-secondary mb-2"><i class="fas fa-lock me-2"></i> '.$messageTitle.'</h5>';
            echo '    <p class="mb-0">'.$messageDetail.'</p>';
            echo '    <small class="text-muted d-block mt-1">Status saat ini: <b>'.$statusPair.'</b></small>';
            echo '</div>';
        }

        $actionFormContent = ob_get_clean();
    @endphp

    {{-- =================================================================== --}}
    {{-- --- BAGIAN UTAMA (HEADER, DETAIL, TAB, TIMELINE) --- --}}
    {{-- =================================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h1><i class="fas fa-lightbulb me-2 text-kemenag"></i> Detail Proposal</h1>
        <a href="{{ route('admin.proposals.index') }}" class="btn btn-outline-secondary d-flex align-items-center btn-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
     @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Oops! Terjadi kesalahan validasi:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="row">
        {{-- Kolom Aksi (Desktop) --}}
        @if($isActionable)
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

        {{-- Kolom Detail Proposal --}}
        <div class="{{ $detailCol }} order-lg-1">
            {{-- Status Bar yang Sticky --}}
            <div class="card shadow-lg mb-4 sticky-top-status border-0 bg-success-subtle">
                <div class="card-body py-3 d-flex flex-column flex-sm-row justify-content-between align-items-center">
                    <h5 class="mb-2 mb-sm-0 text-kemenag fw-bold">Status Proposal Saat Ini:</h5>
                    <div>
                        <span class="badge {{ getStatusColorClass($proposal->status_verifikasi) }} text-white p-2 me-2">
                            Verifikasi: {{ $proposal->status_verifikasi }}
                        </span>
                        <span class="badge {{ getStatusColorClass($proposal->status_seleksi) }} text-white p-2">
                            Seleksi: {{ $proposal->status_seleksi }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header p-0 bg-white">
                    {{-- Navigasi Tab --}}
                    <ul class="nav nav-tabs flex-nowrap overflow-auto" id="proposalDetailTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button" role="tab" aria-controls="detail" aria-selected="true">
                                <i class="fas fa-info-circle me-1"></i> Detail Umum
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="revisi-tab" data-bs-toggle="tab" data-bs-target="#revisi" type="button" role="tab" aria-controls="revisi" aria-selected="false">
                                <i class="fas fa-history me-1"></i> Riwayat Revisi
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="proposalDetailTabsContent">
                        {{-- Tab Detail Umum --}}
                        <div class="tab-pane fade show active" id="detail" role="tabpanel" aria-labelledby="detail-tab">
                            <h5 class="card-title text-kemenag">{{ $proposal->judul }}</h5>
                            <hr>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="mb-2"><strong><i class="fas fa-tag me-1 text-secondary"></i> Kategori:</strong> {{ $proposal->kategori }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-ticket-alt me-1 text-secondary"></i> Nomor Tiket:</strong> {{ $proposal->nomor_tiket }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-calendar-alt me-1 text-secondary"></i> Tgl. Pengajuan:</strong> {{ $proposal->tanggal_pengajuan->format('d F Y') }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-building me-1 text-secondary"></i> Subdit Ditugaskan:</strong> {{ $proposal->subdit ?? 'Belum Ditugaskan' }}</p>
                                </div>
                                <div class="col-sm-6 border-start ps-md-4 mt-3 mt-sm-0">
                                    <p class="mb-2"><strong><i class="fas fa-user me-1 text-secondary"></i> Nama Pengusul:</strong> {{ $proposal->pengusul->nama ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-id-card me-1 text-secondary"></i> NIK Pengusul:</strong> {{ $proposal->pengusul->nik ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-map-marker-alt me-1 text-secondary"></i> Provinsi:</strong> {{ $proposal->pengusul->provinsi ?? 'N/A' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-phone me-1 text-secondary"></i> Kontak Pengusul:</strong> {{ $proposal->pengusul->kontak ?? '-' }}</p>
                                    <hr class="my-2">
                                    <p class="mb-2"><strong><i class="fas fa-phone me-1 text-secondary"></i> Kontak Admin (untuk pertanyaan):</strong> {{ $proposal->kontak ?? '-' }}</p>
                                    <p class="mb-2"><strong><i class="fas fa-ruler-combined me-1 text-secondary"></i> Ukuran Pura (m²):</strong>
                                        @if($proposal->ukuran_pura)
                                            {{ $proposal->ukuran_pura }} m<sup>2</sup>
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <p class="mb-2"><strong><i class="fas fa-money-bill-wave me-1 text-secondary"></i> Biaya (Rp):</strong> {{ $proposal->biaya ? number_format($proposal->biaya,0,',','.') : '-' }}</p>
                                    <p class="mb-2 text-sm"><strong>Catatan Verifikasi:</strong> <span class="alert alert-light border p-1 d-inline-block">{{ $proposal->catatan_verifikasi ?? 'Tidak ada.' }}</span></p>
                                    <p class="mb-2 text-sm"><strong>Catatan Seleksi:</strong> <span class="alert alert-light border p-1 d-inline-block">{{ $proposal->catatan_seleksi ?? 'Tidak ada.' }}</span></p>
                                </div>
                            </div>
                            <a href="{{ route('admin.proposals.download', $proposal) }}" class="btn btn-outline-kemenag btn-sm mt-3 w-100 w-sm-auto">
                                <i class="fas fa-download me-1"></i> Unduh File Proposal
                            </a>
                            <hr class="my-3">

                            {{-- TAMPILAN INDIKATOR DI DETAIL --}}
                            <h6 class="fw-bold mb-2"><i class="fas fa-list-alt me-1 text-secondary"></i> Indikator Penilaian Proposal</h6>
                            @if(isset($daftarIndikator) && $daftarIndikator->count())
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Indikator Penilaian</th>
                                            <th>Bobot (%)</th>
                                            <th>Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daftarIndikator as $indikator)
                                            <tr>
                                                <td>{{ $indikator->nama_indikator }}</td>
                                                <td>{{ $indikator->bobot }}</td>
                                                <td>{{ $indikator->nilai_existing ?? 0 }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="alert alert-light border">Belum ada master indikator penilaian yang diatur untuk jenis bantuan ini.</div>
                            @endif
                        </div>
                        {{-- Tab Riwayat Revisi --}}
                        <div class="tab-pane fade" id="revisi" role="tabpanel" aria-labelledby="revisi-tab">
                            @if ($proposal->revisis->isNotEmpty())
                                <ul class="list-group list-group-flush border rounded">
                                    @foreach ($proposal->revisis->sortByDesc('tanggal') as $revisi)
                                        <li class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                                            <div>
                                                <strong class="text-dark">Revisi Ke-{{ $loop->count - $loop->index }}</strong>
                                                <small class="text-muted d-block"><i class="fas fa-calendar-check me-1"></i> Diunggah {{ $revisi->tanggal->format('d M Y') }}</small>
                                                @if($revisi->catatan)
                                                    <p class="text-sm mt-1 mb-0 fst-italic text-secondary">Catatan: {{ $revisi->catatan }}</p>
                                                @endif
                                            </div>
                                            <a href="{{ route('admin.revisions.download', $revisi) }}" class="btn btn-sm btn-outline-kemenag mt-2 mt-sm-0">
                                                <i class="fas fa-download me-1"></i> Unduh File
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="alert alert-light border mb-0"><i class="fas fa-info-circle me-1"></i> Belum ada riwayat revisi file proposal.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Aksi (Mobile) --}}
            @if($isActionable)
                <div class="card border-0 shadow-sm mb-4 d-lg-none">
                    <div class="card-header bg-kemenag text-white py-3">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i> Form Aksi</h4>
                    </div>
                    <div class="card-body">
                        {!! $actionFormContent !!}
                    </div>
                </div>
            @endif

            {{-- Linimasa Proses --}}
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-header bg-kemenag text-white py-3 d-flex justify-content-between align-items-center"
                    style="cursor: pointer;"
                    data-bs-toggle="collapse"
                    data-bs-target="#timelineBody"
                    aria-expanded="true"
                    aria-controls="timelineBody">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i> Linimasa Proses</h5>
                    <i class="fas fa-chevron-down toggle-icon"></i>
                </div>
                <div class="collapse show" id="timelineBody">
                    <div class="card-body">
                        <div class="timeline-container">
                            @forelse($proposal->logs->sortByDesc('created_at') as $log)
                                <div class="timeline-item mb-4 position-relative">
                                    {{-- Penentuan warna titik timeline --}}
                                    @php
                                        $logAction = $log->action ?? '';
                                        $pointClass = 'bg-secondary'; // Default
                                        if (str_contains($logAction, 'Lengkap') || str_contains($logAction, 'Lolos')) {
                                            $pointClass = 'bg-success';
                                        } elseif (str_contains($logAction, 'Revisi') || str_contains($logAction, 'Tidak Lengkap') || str_contains($logAction, 'Tidak Lolos')) {
                                            $pointClass = 'bg-danger';
                                        } elseif (str_contains($logAction, 'Disposisi') || str_contains($logAction, 'Diunggah') || str_contains($logAction, 'Diajukan') || str_contains($logAction, 'Dibuat')) {
                                            $pointClass = 'bg-info'; // Warna biru untuk aksi inisial/transfer
                                        } elseif (str_contains($logAction, 'Menunggu')) {
                                            $pointClass = 'bg-warning'; // Warna kuning untuk menunggu
                                        }
                                    @endphp
                                    <span class="timeline-point position-absolute top-0 start-0 translate-middle-x rounded-circle {{ $pointClass }}" style="width: 15px; height: 15px; margin-left: -7px; border: 2px solid white;"></span>
                                    <div class="timeline-content p-3 border rounded mb-3 bg-light ms-3 shadow-sm">
                                        <p class="fw-bold mb-1 {{ getTimelineColorClass($log->action) }}">{{ $log->action }}</p>
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-clock me-1"></i> {{ Carbon::parse($log->created_at)->diffForHumans() }} ({{ Carbon::parse($log->created_at)->format('d M Y H:i') }})
                                        </small>
                                        @if($log->user)
                                            <small class="text-secondary d-block">
                                                Oleh: <strong class="fw-bold text-dark">{{ $log->user->name ?? 'N/A' }}</strong>
                                                ({{ ucfirst($log->user->role ?? 'N/A') }})
                                            </small>
                                        @else
                                            <small class="text-secondary d-block">Oleh: Pengusul</small>
                                        @endif
                                        @if($log->notes)
                                            <p class="text-sm mt-2 mb-0 alert alert-info p-2 border-0">
                                                <i class="fas fa-info-circle me-1"></i> Catatan: {{ $log->notes }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-light border mb-0">Belum ada riwayat aksi terkait proposal ini.</div>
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
    /* Variabel Warna Kemenag */
     :root {
         --kemenag-green: #0d422a;
         --kemenag-light-green: #1a7138;
     }
     .bg-kemenag { background-color: var(--kemenag-green) !important; }
     .text-kemenag { color: var(--kemenag-green) !important; }
     .btn-kemenag { background-color: var(--kemenag-light-green); border-color: var(--kemenag-light-green); color: white; }
     .btn-kemenag:hover { background-color: var(--kemenag-green); border-color: var(--kemenag-green); color: white; }
     .btn-outline-kemenag { color: var(--kemenag-green); border-color: var(--kemenag-green); }
     .btn-outline-kemenag:hover { background-color: var(--kemenag-green); color: white; }
     .bg-success-subtle { background-color: #d1e7dd !important; }

    /* Styling Timeline */
    .timeline-container { padding-left: 20px; border-left: 2px solid #eee; }
    .timeline-item { position: relative; margin-left: 10px; padding-bottom: 20px; }
    .timeline-item:last-child { padding-bottom: 0; }

    .timeline-point {
        left: 0; top: 0; z-index: 10;
        border: 2px solid var(--bs-body-bg, #fff) !important;
     }
    /* Hover collapse */
    .card-header[data-bs-toggle="collapse"]:hover {
        background-color: var(--kemenag-light-green) !important;
     }

    /* Sticky Status Bar (Desktop) */
    .sticky-top-status {
        position: -webkit-sticky; /* Safari */
        position: sticky;
        top: 70px; /* Sesuaikan dengan tinggi navbar Anda */
        z-index: 1010; /* Di bawah navbar sticky, di atas konten lain */
     }
    /* Sticky Action Form (Desktop) */
     .sticky-top-action {
        position: -webkit-sticky; /* Safari */
        position: sticky;
        top: 140px; /* Sesuaikan agar di bawah status */
        z-index: 1000;
     }

    /* Reset sticky di layar kecil */
     @media (max-width: 991.98px) {
        .sticky-top-status, .sticky-top-action {
            position: static;
        }
     }
    /* Styling Tab */
    .nav-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
     }
     .nav-tabs .nav-item {
        flex-shrink: 0;
     }
    /* List group colors */
     .list-group-item-success.list-group-item-action { background-color: #e3f4e9; }
     .list-group-item-warning.list-group-item-action { background-color: #fff3cd; }
     .list-group-item-danger.list-group-item-action { background-color: #f8d7da; }
     .list-group-item-action:hover {
        opacity: 0.9;
     }

    /* TAMBAHAN UNTUK LPJ/PROPOSAL SHOW */
     .bg-light-grey { background-color: #f7f7f7 !important; }
     .bg-light-warning { background-color: #fff3e0 !important; }
     .bg-light-info { background-color: #e0f7fa !important; }
     .bg-light-success { background-color: #e6f1ec !important; }
     .bg-light-danger { background-color: #f8d7da !important; }

</style>
@endpush