<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\ProposalLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
// --- TAMBAHAN WAJIB ---
use App\Models\MasterIndikator;
use App\Models\PenilaianProposal;
use Illuminate\Support\Facades\DB; // <-- TAMBAHAN IMPORT DB
// --- AKHIR TAMBAHAN ---


class ProposalController extends Controller
{
    /**
     * Menampilkan daftar proposal sesuai peran admin, filter, dan segmentasi aktif/riwayat.
     */
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $viewType = $request->query('view', 'aktif');

        $proposalsQuery = Proposal::with(['pengusul', 'assigner'])->latest();

        // ------------------------------------------------------------------
        // 1. DEFINISI VARIABEL FILTER (Untuk dikirim ke View)
        // ------------------------------------------------------------------
        $kategoriList = ['Rehab/Pembangunan', 'Operasional', 'Sarpras']; 
        $currentKategori = $request->input('kategori');
        $currentTahun = $request->input('tahun');
        $statusSeleksiList = ['Menunggu', 'Lolos', 'Tidak Lolos', 'Perlu Revisi'];

        // --- PERBAIKAN LOGIKA TAHUN: Ambil Semua Tahun Unik dari DB ---
        $years = Proposal::select(DB::raw('YEAR(tanggal_pengajuan) as year'))
                         ->distinct()
                         ->orderBy('year', 'desc')
                         ->pluck('year')
                         ->toArray();
        // ---------------------------------------------------------------

        // ------------------------------------------------------------------
        // 2. APLIKASI FILTER (Kategori, Tahun, Search, Status)
        // ------------------------------------------------------------------
        if ($request->filled('kategori')) {
            $proposalsQuery->where('kategori', $request->kategori);
        }
        if ($request->filled('tahun')) {
            $proposalsQuery->whereYear('tanggal_pengajuan', $request->tahun);
        }
        if ($request->filled('status_verifikasi')) {
            $proposalsQuery->where('status_verifikasi', $request->status_verifikasi);
        }
        if ($request->filled('status_seleksi')) {
            $proposalsQuery->where('status_seleksi', $request->status_seleksi);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $proposalsQuery->where(function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhereHas('pengusul', function ($q) use ($search) {
                          $q->where('nama', 'like', "%{$search}%");
                      });
            });
        }

        // ------------------------------------------------------------------
        // 3. FILTER BERDASARKAN PERAN ADMIN & SEGMENTASI
        // ------------------------------------------------------------------
        if ($admin->role === 'Verifikator') {
            $proposalsQuery->where('subdit', $admin->subdit);

            if ($viewType === 'aktif') {
                 // Verifikator melihat yang menunggu verifikasi atau dikembalikan pimpinan
                 $proposalsQuery->where(function ($query) {
                     $query->whereIn('status_verifikasi', ['Menunggu', 'Tidak Lengkap'])
                           ->orWhere('status_seleksi', 'Perlu Revisi'); // Ditambah kondisi ini
                 });
            } else { // Riwayat
                 // Riwayat verifikator adalah yg sudah dia proses (Lengkap) atau yg final
                 $proposalsQuery->where(function ($query) {
                     $query->where('status_verifikasi', 'Lengkap')
                           ->orWhereIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
                 });
            }
        }

        elseif ($admin->role === 'Pimpinan') {
            if ($viewType === 'aktif') {
                // Pimpinan melihat yang sudah lengkap dan status seleksi masih menunggu
                $proposalsQuery->where('status_verifikasi', 'Lengkap')
                              ->where('status_seleksi', 'Menunggu');
            } else { // Riwayat
                // Riwayat pimpinan adalah semua yg sudah dia putuskan
                $proposalsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos', 'Perlu Revisi']);
            }
        }

        elseif ($admin->role === 'Provinsi') {
            $proposalsQuery->whereHas('pengusul', function ($query) use ($admin) {
                $query->where('provinsi', $admin->provinsi);
            });
        }

        elseif ($admin->role === 'Pusat') {
            // Admin Pusat melihat semua status, tetapi disegmentasi berdasarkan viewType

            if ($viewType === 'aktif') {
                // Tugas Aktif Admin Pusat: Proposal yang MASIH dalam proses
                $proposalsQuery->whereNotIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
                
                // Tambahan: Jika perlu, Admin Pusat hanya melihat yang sudah didisposisi (punya subdit)
                // Jika ingin melihat SEMUA (termasuk yang belum didisposisi), hapus baris di bawah:
                // $proposalsQuery->whereNotNull('subdit'); 

            } else { // Riwayat
                // Riwayat Admin Pusat: Proposal yang sudah SELESAI/FINAL
                $proposalsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            }
        }

        $proposals = $proposalsQuery->paginate(10);

        // Kirimkan semua variabel yang dibutuhkan oleh view
        return view('admin.proposals.index', compact('proposals', 'viewType',
                             'kategoriList', 'currentKategori', 'currentTahun', 'years', 'statusSeleksiList'));
    }

    /**
     * Tampilkan detail proposal.
     * (METHOD INI SUDAH BENAR)
     */
    public function show(Proposal $proposal)
    {
        // Load relasi dasar
        $proposal->load('revisis', 'lpjs', 'logs.user', 'pengusul');
        $admin = Auth::guard('admin')->user();

        // Ambil daftar subdit
        $daftarSubditList = defined('App\Models\Proposal::SEMUA_SUBDIT') ? Proposal::SEMUA_SUBDIT : ['Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 'Kelembagaan', 'Penyuluhan'];

        // --- LOGIKA UNTUK MENGAMBIL INDIKATOR ---
        $daftarIndikator = collect(); // Default koleksi kosong

        // Selalu ambil daftar indikator
        $masterList = MasterIndikator::where('jenis_bantuan', $proposal->kategori)
                                     ->orderBy('id')
                                     ->get();

        // Ambil Nilai yang sudah tersimpan
        $nilaiExisting = PenilaianProposal::where('proposal_id', $proposal->id)
                                         ->pluck('nilai', 'master_indikator_id');

        // Gabungkan keduanya
        $daftarIndikator = $masterList->map(function ($indikator) use ($nilaiExisting) {
            $indikator->nama_indikator = $indikator->nama_indikator ?? $indikator->nama;
            $indikator->nilai_existing = $nilaiExisting->get($indikator->id) ?? 0;
            return $indikator;
        });
        // --- AKHIR LOGIKA BARU ---

        // Kirim semua data ke view
        return view('admin.proposals.show', compact('proposal', 'daftarSubditList', 'daftarIndikator'));
    }


    /**
     * Memproses pembaruan data proposal dari berbagai form aksi.
     * (METHOD INI DIEDIT DENGAN ELSEIF)
     */
    public function update(Request $request, Proposal $proposal)
    {
        $admin = Auth::guard('admin')->user();
        $successMessage = 'Data proposal berhasil diperbarui.'; // Default message

        $logData = [
            'proposal_id' => $proposal->id,
            'user_id' => $admin->id,
            'notes' => null,
        ];

        // ------------------------------------------------------------------
        // LOGIKA PENUGASAN (Admin Pusat)
        // ------------------------------------------------------------------
        if ($admin->role == 'Pusat' && $request->has('subdit')) {
            
            // 1. Definisikan daftar Subdit (seharusnya sudah ada di dalam ProposalController)
            $daftarSubdit = defined('App\Models\Proposal::SEMUA_SUBDIT') ? Proposal::SEMUA_SUBDIT : ['Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 'Kelembagaan', 'Penyuluhan'];

            // 2. Lakukan Validasi data input dari Request
            $validated = $request->validate([
                'subdit' => ['required', Rule::in($daftarSubdit)],
            ]);
            
            // 3. Tambahkan ID Admin yang melakukan penugasan
            $validated['assigned_by_admin_id'] = $admin->id;

            // 4. Update data proposal di database
            $proposal->update($validated); 
            
            // WAJIB: Refresh model setelah update agar nilai Subdit yang baru terbawa saat redirect
            $proposal->refresh(); 

            // 5. Buat log linimasa
            ProposalLog::create(array_merge($logData, [
                'action' => 'Disposisi Subdit',
                'notes' => 'Proposal ditugaskan ke Verifikator Subdit ' . $validated['subdit'] . '.',
            ]));
            
            // 6. Atur pesan sukses
            $successMessage = 'Proposal berhasil ditugaskan ke Subdit ' . $validated['subdit'] . '.';
        }

        // ------------------------------------------------------------------
        // LOGIKA BARU: VERIFIKATOR HANYA SIMPAN DATA OPSIONAL (Form 1)
        // KONDISI: Verifikator, ada data opsional, dan TIDAK ada status_verifikasi
        // ------------------------------------------------------------------
        elseif ($admin->role == 'Verifikator' && $request->hasAny(['kontak', 'ukuran_pura', 'biaya']) && !$request->has('status_verifikasi')) {

            $validated = $request->validate([
                'kontak' => 'nullable|string|max:255',
                'ukuran_pura' => 'nullable|numeric|min:0',
                'biaya' => 'nullable|numeric|min:0',
            ]);

            // Ambil data yang divalidasi dan pastikan null jika kosong
            $updateData = $validated;
            $updateData['kontak'] = $request->filled('kontak') ? $validated['kontak'] : null;
            $updateData['ukuran_pura'] = $request->filled('ukuran_pura') ? $validated['ukuran_pura'] : null;
            $updateData['biaya'] = $request->filled('biaya') ? $validated['biaya'] : null;

            $proposal->update($updateData);

            ProposalLog::create(array_merge($logData, [
                'action' => 'Data Proposal Diperbarui',
                'notes' => 'Verifikator memperbarui data kontak, ukuran pura, atau biaya.',
            ]));

            $successMessage = 'Data proposal (kontak/ukuran/biaya) berhasil diperbarui.';
        }


        // ------------------------------------------------------------------
        // LOGIKA VERIFIKATOR ASLI (Simpan Status Verifikasi - Form 2)
        // KONDISI: Verifikator DAN ADA status_verifikasi
        // ------------------------------------------------------------------
        elseif ($admin->role == 'Verifikator' && $request->has('status_verifikasi')) { 
            
            // Perlu ditambahkan validasi data opsional lagi agar ikut terupdate saat status berubah
            $validated = $request->validate([
                'kontak' => 'nullable|string|max:255', 
                'ukuran_pura' => 'nullable|numeric|min:0', 
                'biaya' => 'nullable|numeric|min:0', 
                'status_verifikasi' => ['required', Rule::in(['Lengkap', 'Tidak Lengkap'])],
                'catatan_verifikasi' => Rule::requiredIf($request->status_verifikasi == 'Tidak Lengkap'),
            ], [
                'catatan_verifikasi.required' => 'Catatan verifikasi wajib diisi jika status "Tidak Lengkap".'
            ]);

            $statusVerif = $validated['status_verifikasi'];
            $updateData = $validated;
            $logAction = 'Diverifikasi: ' . $statusVerif;
            $logNotes = $validated['catatan_verifikasi'] ?? 'Status diverifikasi ' . $statusVerif; 

            // Logika Tindak Lanjut/Lengkap
            if ($statusVerif == 'Lengkap') {
                $updateData['status_seleksi'] = 'Menunggu';
                $logNotes = 'Status diverifikasi Lengkap, dialihkan ke Pimpinan.';
            } elseif ($statusVerif == 'Tidak Lengkap') {
                $updateData['status_seleksi'] = 'Menunggu'; // Reset seleksi agar bisa diverifikasi ulang
                $logNotes = 'Status diverifikasi Tidak Lengkap, dikembalikan ke Pengusul. Catatan: ' . ($validated['catatan_verifikasi'] ?? 'Tidak ada catatan.');

                if ($proposal->status_seleksi == 'Perlu Revisi') {
                    $logAction = 'Tindak Lanjut Revisi Pimpinan: Form Revisi Diaktifkan';
                    $logNotes = 'Verifikator menindaklanjuti instruksi Pimpinan. Form revisi diaktifkan untuk Pengusul.';
                    $successMessage = 'Tindak lanjut revisi pimpinan berhasil. Formulir revisi telah diaktifkan untuk Pengusul.';
                }
            } else {
                 $logNotes = 'Status verifikasi diubah.'; // Fallback
            }

            // Atasi nilai null jika input dikosongkan (diperlukan karena form Aksi Verifikator menggabungkan input data opsional)
            $updateData['kontak'] = $request->filled('kontak') ? $validated['kontak'] : null;
            $updateData['ukuran_pura'] = $request->filled('ukuran_pura') ? $validated['ukuran_pura'] : null;
            $updateData['biaya'] = $request->filled('biaya') ? $validated['biaya'] : null;

            $proposal->update($updateData);

            ProposalLog::create(array_merge($logData, [
                'action' => $logAction,
                'notes' => $logNotes,
            ]));

            // Atur pesan sukses jika belum diatur oleh logika 'Perlu Revisi'
            if (!isset($successMessage) || $successMessage == 'Data proposal berhasil diperbarui.') {
                 $successMessage = 'Data proposal dan status verifikasi berhasil disimpan menjadi ' . $statusVerif . '.';
            }
        }

        // ------------------------------------------------------------------
        // LOGIKA PIMPINAN
        // ------------------------------------------------------------------
        elseif ($admin->role == 'Pimpinan' && $request->has('status_seleksi')) { 
             $validated = $request->validate([
                 'status_seleksi' => ['required', Rule::in(['Lolos', 'Tidak Lolos', 'Perlu Revisi'])],
                 'catatan_seleksi' => Rule::requiredIf(in_array($request->status_seleksi, ['Tidak Lolos', 'Perlu Revisi'])),
             ], [
                 'catatan_seleksi.required' => 'Catatan seleksi wajib diisi jika status Tidak Lolos atau Perlu Revisi.'
             ]);

            $newStatusSeleksi = $validated['status_seleksi'];
            $updateData = $validated;
            $logAction = 'Seleksi: ' . $newStatusSeleksi; // Default log action

            if ($newStatusSeleksi == 'Perlu Revisi') {
                $logAction = 'Seleksi: Instruksi Revisi (Dikembalikan ke Verifikator)';
            } elseif ($newStatusSeleksi == 'Tidak Lolos') {
                $logAction = 'Seleksi: Ditolak Permanen';
            }
            
            // Pastikan tidak menimpa status_verifikasi (walaupun tidak ada di $validated)
            unset($updateData['status_verifikasi']); 

            $proposal->update($updateData);

            // LOGIK LINIMASA: Catat Seleksi
            ProposalLog::create(array_merge($logData, [
                'action' => $logAction,
                'notes' => $validated['catatan_seleksi'] ?? $logAction,
            ]));

            if ($newStatusSeleksi == 'Perlu Revisi') {
                // Log internal
                ProposalLog::create(array_merge($logData, [
                   'action' => 'Instruksi Tindak Lanjut Verifikator',
                   'notes' => 'Tugas dialihkan ke Verifikator untuk meninjau instruksi Pimpinan dan mengaktifkan form revisi.',
                ]));
                $successMessage = 'Keputusan seleksi berhasil disimpan sebagai ' . $newStatusSeleksi . '. Tugas diteruskan ke Verifikator.';
            } else {
                $successMessage = 'Keputusan seleksi berhasil disimpan sebagai ' . $newStatusSeleksi . '.';
            }
        }
         // ------------------------------------------------------------------
         // Handle jika tidak ada aksi yang cocok (Redirect ke show dengan pesan sukses default)
         // ------------------------------------------------------------------
         else {
             $successMessage = 'Tidak ada aksi yang valid dilakukan.';
         }


        return redirect()->route('admin.proposals.show', $proposal)->with('success', $successMessage);
    }

    /**
     * Menangani permintaan unduh file proposal.
     */
    public function download(Proposal $proposal)
    {
        if (!Storage::exists($proposal->file_proposal)) {
            abort(404, 'File tidak ditemukan.');
        }
        return Storage::download($proposal->file_proposal);
    }

    /**
     * Menghapus data proposal beserta file terkait.
     */
    public function destroy(Proposal $proposal)
    {
        if (Auth::guard('admin')->user()->role !== 'Pusat') {
            abort(403, 'Akses Ditolak.');
        }

        // Hapus file utama
        Storage::delete($proposal->file_proposal);

        // Hapus file revisi
        foreach ($proposal->revisis as $revisi) {
             if($revisi->file_revisi) Storage::delete($revisi->file_revisi);
        }

        // Hapus file LPJ
        foreach ($proposal->lpjs as $lpj) {
             if($lpj->file_lpj) Storage::delete($lpj->file_lpj);
        }

        // Hapus relasi (log, penilaian, dll akan cascade jika diatur di DB/Model)
        $proposal->logs()->delete();
        $proposal->penilaian()->delete(); // Pastikan relasi penilaian ada
        $proposal->revisis()->delete();
        $proposal->lpjs()->delete();

        // Hapus proposal itu sendiri
        $proposal->delete();

        return redirect()->route('admin.proposals.index')
                         ->with('success', 'Proposal berhasil dihapus secara permanen.');
    }
}