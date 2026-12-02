<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Models\Pengusul; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\ProposalExport; 
use App\Http\Controllers\ProposalSubmissionController; 
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB; // <-- TAMBAHAN: Import DB facade

class ReportController extends Controller
{
    /**
     * Menampilkan form filter laporan.
     */
    public function index(Request $request)
    {
        // 1. DEFINISI VARIABEL FILTER
        $kategoriList = ProposalSubmissionController::KATEGORI_LIST;
        // Tambahkan 'Menunggu' dan 'Perlu Revisi' di list seleksi agar konsisten
        $statusSeleksiList = ['Menunggu', 'Lolos', 'Tidak Lolos', 'Perlu Revisi'];
        
        // --- PERBAIKAN LOGIKA TAHUN: Ambil Semua Tahun Unik dari DB ---
        $years = Proposal::select(DB::raw('YEAR(tanggal_pengajuan) as year'))
                         ->distinct()
                         ->orderBy('year', 'desc')
                         ->pluck('year')
                         ->toArray();
        // -------------------------------------------------------------

        // 2. AMBIL DAFTAR NILAI UNTUK FILTER DROPDOWN
        // Ambil daftar subdit dari konstanta Model Proposal
        $subditList = Proposal::SEMUA_SUBDIT ?? [];
        // Ambil semua provinsi unik dari tabel pengusul yang sudah pernah mengajukan proposal
        $provinsiList = Pengusul::distinct('provinsi')->pluck('provinsi')->sort()->toArray();

        // Ambil nilai filter yang terakhir kali diisi
        $filters = $request->only(['kategori', 'tahun', 'status_seleksi', 'status_verifikasi', 'start_date', 'end_date', 'subdit', 'provinsi']);

        return view('admin.reports.index', compact(
            'kategoriList',
            'statusSeleksiList',
            'years',
            'subditList',
            'provinsiList',
            'filters'
        ));
    }

    /**
     * Memproses permintaan filter dan memicu unduhan Excel.
     */
    public function export(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'kategori' => 'nullable|string',
            'status_seleksi' => 'nullable|string',
            'status_verifikasi' => 'nullable|string',
            'tahun' => 'nullable|integer',
            'subdit' => 'nullable|string',
            'provinsi' => 'nullable|string',
        ]);

        $proposalsQuery = Proposal::with('pengusul', 'penilaian', 'logs')->latest();

        // Terapkan Filter Rentang Waktu (Tanggal Pengajuan)
        if ($request->filled('start_date')) {
            $proposalsQuery->whereDate('tanggal_pengajuan', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $proposalsQuery->whereDate('tanggal_pengajuan', '<=', $request->end_date);
        }

        // Terapkan Filter Tahun
        if ($request->filled('tahun')) {
            $proposalsQuery->whereYear('tanggal_pengajuan', $request->tahun);
        }

        // Terapkan Filter Kategori
        if ($request->filled('kategori')) {
            $proposalsQuery->where('kategori', $request->kategori);
        }

        // Terapkan Filter Status Seleksi
        if ($request->filled('status_seleksi')) {
            $proposalsQuery->where('status_seleksi', $request->status_seleksi);
        }

        // Terapkan Filter Status Verifikasi
        if ($request->filled('status_verifikasi')) {
            $proposalsQuery->where('status_verifikasi', $request->status_verifikasi);
        }

        // Terapkan Filter SUBDIT
        if ($request->filled('subdit')) {
            $proposalsQuery->where('subdit', $request->subdit);
        }

        // Terapkan Filter PROVINSI (Melalui relasi pengusul)
        if ($request->filled('provinsi')) {
            $provinsiFilter = $request->provinsi;
            $proposalsQuery->whereHas('pengusul', function ($query) use ($provinsiFilter) {
                $query->where('provinsi', $provinsiFilter);
            });
        }

        // Terapkan Filter Otorisasi (Admin Provinsi hanya melihat provinsinya)
        $admin = Auth::guard('admin')->user();
        if ($admin && $admin->role === 'Provinsi' && !empty($admin->provinsi)) {
            $proposalsQuery->whereHas('pengusul', fn($q) => $q->where('provinsi', $admin->provinsi));
        }


        // Pemicu Unduhan Excel
        $filename = 'Laporan_Proposal_' . now()->format('Ymd_His') . '.xlsx';

        // Menggunakan ProposalExport dan mengirimkan query Builder
        return Excel::download(new ProposalExport($proposalsQuery), $filename);
    }
}