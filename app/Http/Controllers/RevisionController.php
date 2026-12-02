<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Revisi;
use App\Models\ProposalLog; // Import untuk Linimasa
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon; // Opsional, tapi now() sudah cukup

class RevisionController extends Controller
{
    public function store(Request $request, Proposal $proposal)
    {
        // Guard clause: Memastikan status verifikasi yang benar (Perlu revisi)
        if ($proposal->status_verifikasi !== 'Tidak Lengkap') {
            return back()->with('error', 'Proposal ini tidak sedang dalam status memerlukan revisi.');
        }

        $validated = $request->validate([
            'file_revisi' => 'required|file|mimes:pdf|max:10240', // Maks 10MB
            'catatan' => 'nullable|string',
        ]);

        // Cari record revisi lama (terakhir) untuk dihapus filenya
        $oldRevisi = Revisi::where('proposal_id', $proposal->id)->latest('tanggal')->first();

        $filePath = $request->file('file_revisi')->store('revisions');

        // Menyimpan data revisi baru dengan waktu saat ini
        Revisi::create([
            'proposal_id' => $proposal->id,
            'file_revisi' => $filePath,
            'tanggal' => now(), // Menyimpan waktu lengkap saat ini
            'catatan' => $validated['catatan'],
        ]);

        // Mengubah status proposal menjadi "Menunggu" untuk verifikasi ulang
        $proposal->update(['status_verifikasi' => 'Menunggu']);

        // Menghapus file revisi lama di storage (jika ada)
        if ($oldRevisi && $oldRevisi->file_revisi) {
            Storage::delete($oldRevisi->file_revisi);
        }

        // LOGIK LINIMASA: Catat Pengunggahan Revisi oleh pengusul
        ProposalLog::create([
            'proposal_id' => $proposal->id,
            'user_id' => null, // Dilakukan oleh pengusul non-sistem
            'action' => 'Revisi Diunggah',
            'notes' => $validated['catatan'] ?? 'File revisi telah diunggah dan dikirim kembali untuk diverifikasi.',
        ]);

        return back()->with('success', 'File revisi berhasil diunggah. Proposal Anda telah dikirim kembali untuk diverifikasi.');
    }
}