<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proposal; 
use App\Models\PenilaianProposal; 
use Illuminate\Support\Facades\Auth;

class ProposalPenilaianController extends Controller
{
    /**
     * Method ini dipanggil oleh Pimpinan untuk menyimpan NILAI.
     * Route: admin.proposals.penilaian.update
     */
    public function update(Request $request, Proposal $proposal)
    {
        // 1. Pastikan hanya Pimpinan yang dapat menyimpan nilai.
        if (Auth::guard('admin')->user()->role != 'Pimpinan') {
            return redirect()->back()->withErrors('Hanya Pimpinan yang dapat menyimpan nilai.');
        }

        // 2. Validasi input dari Pimpinan
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0|max:100', // Validasi setiap nilai
        ], [
            'nilai.*.required' => 'Setiap indikator wajib memiliki nilai.',
            'nilai.*.numeric' => 'Nilai harus berupa angka.',
            'nilai.*.min' => 'Nilai minimal adalah 0.',
            'nilai.*.max' => 'Nilai maksimal adalah 100.',
        ]);

        $pimpinanId = Auth::guard('admin')->id();

        // 3. Simpan setiap nilai ke dalam database
        foreach ($request->nilai as $master_indikator_id => $nilai) {

            // Gunakan updateOrCreate: jika data sudah ada, akan di-update; jika belum ada, dibuat baru.
            PenilaianProposal::updateOrCreate(
                [
                    // Kunci untuk mencari data
                    'proposal_id' => $proposal->id,
                    'master_indikator_id' => $master_indikator_id,
                ],
                [
                    // Data yang akan diisi atau di-update
                    'nilai' => $nilai,
                    'penilai_id' => $pimpinanId, // Catat siapa yang menilai
                ]
            );
        }

        // 4. Catatan: Tambahkan ProposalLog::create di ProposalController@update untuk mencatat keputusan final (setelah nilai disimpan)

        // 5. Kembalikan ke halaman detail proposal
        return redirect()->route('admin.proposals.show', $proposal)->with('success', 'Nilai proposal berhasil disimpan.');
    }
}