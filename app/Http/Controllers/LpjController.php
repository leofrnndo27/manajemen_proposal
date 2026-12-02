<?php

namespace App\Http\Controllers;

use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\ProposalLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class LpjController extends Controller
{
    public function store(Request $request, Proposal $proposal)
    {
        // Pastikan proposal sudah lolos seleksi sebelum mengunggah LPJ
        if ($proposal->status_seleksi !== 'Lolos') {
            return back()->with('error', 'Proposal ini belum lolos seleksi.');
        }

        $validated = $request->validate([
            'file_lpj' => 'required|file|mimes:pdf|max:10240', // Maksimal 10MB
        ]);

        // Cari LPJ lama (record terakhir) untuk dihapus filenya
        $oldLpj = $proposal->lpjs->sortByDesc('created_at')->first();

        $filePath = $request->file('file_lpj')->store('lpj');

        // Buat record LPJ baru (Ini adalah LPJ ke-N, bukan update record lama)
        Lpj::create([
            'proposal_id' => $proposal->id,
            'file_lpj' => $filePath,
            'tanggal' => now(), // Menyimpan waktu unggah
            // Set kedua status ke 'Menunggu' pada record baru
            'status_verifikasi' => 'Menunggu',
            'status_seleksi' => 'Menunggu',
            'catatan' => null, // Catatan selalu dimulai kosong
        ]);

        // Hapus file LPJ lama di storage, karena sudah diganti dengan file baru
        if ($oldLpj && $oldLpj->file_lpj) {
            Storage::delete($oldLpj->file_lpj);
        }

        // Tentukan catatan Log
        $actionNote = $oldLpj ? 'Laporan Pertanggungjawaban (Revisi) berhasil diunggah dan menunggu verifikasi.' : 'Laporan Pertanggungjawaban berhasil diunggah dan menunggu verifikasi.';

        // LOGIK LINIMASA: Catat Pengunggahan LPJ oleh pengusul
        ProposalLog::create([
            'proposal_id' => $proposal->id,
            'user_id' => null, // Dilakukan oleh pengusul
            'action' => 'LPJ Diunggah',
            'notes' => $actionNote,
        ]);

        // Refresh model proposal secara keseluruhan untuk memastikan view status.show mendapatkan data terbaru
        $proposal->refresh();

        return redirect()->route('status.show', $proposal)
                         ->with('success', 'File LPJ berhasil diunggah dan sedang menunggu pemeriksaan.');
    }
}