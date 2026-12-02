<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lpj;
use App\Models\Proposal; // Pastikan Model Proposal diimpor
use App\Models\ProposalLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon; 
use Illuminate\Support\Facades\DB; // <-- TAMBAHAN: Import DB facade

class LpjManagementController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $viewType = $request->query('view', 'aktif');
        $lpjsQuery = Lpj::with('proposal.pengusul')->latest();

        // ------------------------------------------------------------------
        // 1. DEFINISI VARIABEL FILTER (Untuk dikirim ke view)
        // ------------------------------------------------------------------
        $kategoriList = ['Rehab/Pembangunan', 'Operasional', 'Sarpras'];
        
        // --- PERBAIKAN LOGIKA TAHUN: Ambil Semua Tahun Unik dari DB ---
        $years = Proposal::select(DB::raw('YEAR(tanggal_pengajuan) as year'))
                         ->distinct()
                         ->orderBy('year', 'desc')
                         ->pluck('year')
                         ->toArray();
        // ---------------------------------------------------------------
        
        $currentKategori = $request->input('kategori');
        $currentTahun = $request->input('tahun');

        // ------------------------------------------------------------------
        // 2. APLIKASI FILTER (Kategori & Tahun)
        // ------------------------------------------------------------------
        if ($request->filled('kategori')) {
            $lpjsQuery->whereHas('proposal', fn($q) => $q->where('kategori', $request->kategori));
        }
        if ($request->filled('tahun')) {
            $lpjsQuery->whereHas('proposal', fn($q) => $q->whereYear('tanggal_pengajuan', $request->tahun));
        }
        // ------------------------------------------------------------------


        // Terapkan filter berdasarkan peran dan tipe tampilan
        if ($admin->role === 'Verifikator') {
            $lpjsQuery->whereHas('proposal', fn($q) => $q->where('subdit', $admin->subdit));
            if ($viewType === 'riwayat') {
                // Riwayat: Sudah final dari Pimpinan (Lolos/Tidak Lolos)
                $lpjsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            } else {
                // Tugas Aktif: Menunggu Verifikasi AWAL ATAU dikembalikan Pimpinan untuk ditindaklanjuti
                $lpjsQuery->where(function ($query) {
                    $query->where('status_verifikasi', 'Menunggu')
                          ->orWhere('status_seleksi', 'Perlu Revisi');
                });
            }
        }
        elseif ($admin->role === 'Pimpinan') {
            if ($viewType === 'riwayat') {
                // Riwayat Pimpinan: Semua yang sudah dia putuskan
                $lpjsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos', 'Perlu Revisi']);
            } elseif ($viewType === 'dikembalikan') {
                // (View dikembalikan mungkin harusnya melihat status seleksi Perlu Revisi)
                $lpjsQuery->where('status_seleksi', 'Perlu Revisi');
            } else { // Tugas Aktif
                // Tugas Aktif Pimpinan: Menunggu keputusan (sudah lengkap verifikasi)
                $lpjsQuery->where('status_verifikasi', 'Lengkap')->where('status_seleksi', 'Menunggu');
            }
        }
        elseif ($admin->role === 'Provinsi') {
            $lpjsQuery->whereHas('proposal.pengusul', fn($q) => $q->where('provinsi', $admin->provinsi));
            if ($viewType === 'riwayat') {
                // Riwayat: Proposal yang status akhirnya sudah Lolos atau Tidak Lolos
                $lpjsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            } else { // Tugas Aktif
                // Tugas Aktif: Proposal yang masih dalam proses
                $lpjsQuery->whereNotIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            }
        }
        elseif ($admin->role === 'Pusat') {
            if ($viewType === 'riwayat') {
                // Riwayat: Proposal yang status akhirnya sudah Lolos atau Tidak Lolos
                $lpjsQuery->whereIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            } else { // Tugas Aktif
                // Tugas Aktif: Proposal yang status seleksinya masih Menunggu atau Perlu Revisi (belum final)
                $lpjsQuery->whereNotIn('status_seleksi', ['Lolos', 'Tidak Lolos']);
            }
        }

        // Terapkan filter dari form (status_verifikasi/search)
        if ($request->filled('status_verifikasi')) {
            $lpjsQuery->where('status_verifikasi', $request->status_verifikasi);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $lpjsQuery->whereHas('proposal', function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhereHas('pengusul', fn($q) => $q->where('nama', 'like', "%{$search}%"));
            });
        }

        $lpjs = $lpjsQuery->paginate(15);

        // KIRIMKAN SEMUA VARIABEL FILTER KE VIEW
        return view('admin.lpj.index', compact('lpjs', 'viewType', 'kategoriList', 'currentKategori', 'currentTahun', 'years'));
    }

    public function show(Lpj $lpj)
    {
        $this->authorizeLpjAccess($lpj);
        return view('admin.lpj.show', compact('lpj'));
    }

    public function update(Request $request, Lpj $lpj)
    {
        $admin = Auth::guard('admin')->user();
        $logData = [
            'proposal_id' => $lpj->proposal->id,
            'user_id' => Auth::guard('admin')->id(),
            'notes' => null,
        ];

        // ------------------------------------------------------------------
        // AKSI VERIFIKATOR (Status Verifikasi LPJ)
        // ------------------------------------------------------------------
        if ($admin->role === 'Verifikator' && $request->has('status_verifikasi')) {
            $this->authorizeLpjAccess($lpj);
            $validated = $request->validate([
                'status_verifikasi' => ['required', Rule::in(['Lengkap', 'Perlu Revisi'])],
                'catatan' => 'nullable|string',
            ]);

            // Jika LPJ dinyatakan Lengkap, reset status seleksi LPJ agar bisa diseleksi Pimpinan lagi
            if ($validated['status_verifikasi'] === 'Lengkap') {
                 $validated['status_seleksi'] = 'Menunggu';
            }

            // Jika LPJ Perlu Revisi, kita pastikan status seleksi di-reset
            if ($validated['status_verifikasi'] === 'Perlu Revisi') {
                $validated['status_seleksi'] = 'Menunggu';
            }

            $lpj->update($validated);

            // Perlu refresh model setelah update
            $lpj->refresh();

            // LOGIK LINIMASA: Catat Verifikasi LPJ
            $action = 'LPJ Diverifikasi: ' . $validated['status_verifikasi'];
            ProposalLog::create(array_merge($logData, [
                'action' => $action,
                'notes' => $validated['catatan'] ?? $action,
            ]));

            return redirect()->route('admin.lpj.show', $lpj)->with('success', 'Status verifikasi LPJ berhasil diperbarui.');
        }

        // ------------------------------------------------------------------
        // AKSI PIMPINAN (Status Seleksi LPJ Final)
        // ------------------------------------------------------------------
        if ($admin->role === 'Pimpinan' && $request->has('status_seleksi')) {
            $this->authorizeLpjAccess($lpj);
            $validated = $request->validate([
                'status_seleksi' => ['required', Rule::in(['Lolos', 'Tidak Lolos', 'Perlu Revisi'])],
                'catatan' => 'nullable|string',
            ]);

            $newStatusSeleksi = $validated['status_seleksi'];

            if ($newStatusSeleksi !== 'Lolos') {
                // KASUS DITOLAK/PERLU REVISI
                // Tambahkan catatan default yang lebih jelas
                if (empty($validated['catatan'])) {
                    $validated['catatan'] = $newStatusSeleksi === 'Perlu Revisi'
                                             ? 'LPJ dikembalikan ke Verifikator untuk ditindaklanjuti. Harap tunggu pembaruan status LPJ.'
                                             : 'LPJ ditolak secara final oleh Pimpinan. Proses selesai.';
                }
            }

            $lpj->update($validated); // HANYA MENGUPDATE status_seleksi DAN catatan

            // Perlu refresh model setelah update
            $lpj->refresh();

            // LOGIK LINIMASA 1: Catat Keputusan Final Pimpinan
            $action = 'Keputusan Seleksi LPJ: ' . $newStatusSeleksi;
            ProposalLog::create(array_merge($logData, [
                'action' => $action,
                'notes' => $validated['catatan'] ?? $action,
            ]));

            // LOGIK LINIMASA 2: Catat Tindak Lanjut Internal (Jika Ditolak/Perlu Revisi)
            if ($newStatusSeleksi !== 'Lolos') {
                ProposalLog::create(array_merge($logData, [
                    'action' => 'LPJ Dikembalikan ke Verifikator',
                    'notes' => 'Menunggu Verifikator Subdit untuk meninjau dan meneruskan rincian revisi ke Pengusul.',
                ]));
            }

            return redirect()->route('admin.lpj.show', $lpj)->with('success', 'Keputusan seleksi LPJ berhasil disimpan.');
        }

        return redirect()->route('admin.lpj.index')->with('error', 'Anda tidak memiliki wewenang untuk melakukan aksi ini.');
    }

    public function download(Lpj $lpj)
    {
        $this->authorizeLpjAccess($lpj);
        if (!Storage::exists($lpj->file_lpj)) {
            abort(404, 'File LPJ tidak ditemukan.');
        }
        return Storage::download($lpj->file_lpj);
    }

    protected function authorizeLpjAccess(Lpj $lpj)
    {
        $admin = Auth::guard('admin')->user();
        // Memuat relasi proposal dan pengusul (jika belum dimuat)
        $lpj->loadMissing('proposal.pengusul');
        $proposal = $lpj->proposal;

        $canAccess = match($admin->role) {
            'Pusat', 'Pimpinan' => true,
            'Verifikator' => $admin->subdit === $proposal->subdit,
            'Provinsi' => $admin->provinsi === $proposal->pengusul->provinsi,
            default => false,
        };

        if (!$canAccess) {
            abort(403, 'ANDA TIDAK MEMILIKI HAK AKSES.');
        }
    }
}