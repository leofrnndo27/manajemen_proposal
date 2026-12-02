<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;
// --- TAMBAHAN WAJIB ---
use App\Models\MasterIndikator;
use App\Models\PenilaianProposal;
// --- AKHIR TAMBAHAN ---

class StatusCheckController extends Controller
{
    /**
     * Menangani form cek status.
     */
    public function checkStatus(Request $request)
    {
        $request->validate(['nomor_tiket' => 'required|string|exists:proposals,nomor_tiket'], [
            'nomor_tiket.exists' => 'Nomor tiket tidak ditemukan. Pastikan Anda memasukkannya dengan benar.'
        ]);

        return redirect()->route('status.show', $request->nomor_tiket);
    }

    /**
     * Menampilkan halaman status publik.
     */
    public function show(Proposal $proposal)
    {
        // 🚨 PERBAIKAN AKURASI STEPPER: 
        // Wajib me-refresh model untuk memastikan nilai 'subdit' (Disposisi) terbaru terbaca,
        // karena pembaruan dilakukan di Controller lain (ProposalController).
        $proposal->refresh(); 

        // Load relasi dasar
        $proposal->load('revisis', 'lpjs', 'logs.user', 'pengusul');

        // --- LOGIKA MENGAMBIL INDIKATOR ---
        $daftarIndikator = collect(); // Default koleksi kosong

        // Ambil master indikator berdasarkan 'kategori' proposal
        $masterList = MasterIndikator::where('jenis_bantuan', $proposal->kategori)
                                    ->orderBy('id')
                                    ->get();

        // Ambil Nilai yang sudah tersimpan untuk proposal ini
        $nilaiExisting = PenilaianProposal::where('proposal_id', $proposal->id)
                                             ->pluck('nilai', 'master_indikator_id');

        // Gabungkan keduanya
        $daftarIndikator = $masterList->map(function ($indikator) use ($nilaiExisting) {
            
            // Tambahkan nilai existing dari tabel penilaian (default 0 jika belum dinilai)
            $indikator->nilai_existing = $nilaiExisting->get($indikator->id) ?? 0;
            return $indikator;
        });
        // --- AKHIR DARI LOGIKA ---

        return view('status.show', compact('proposal', 'daftarIndikator')); 
    }
}