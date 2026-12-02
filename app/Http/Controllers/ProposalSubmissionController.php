<?php

namespace App\Http\Controllers;

use App\Models\Pengusul;
use App\Models\Proposal;
use App\Models\ProposalLog; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Config; // Import untuk akses config
use Illuminate\Support\Carbon;

class ProposalSubmissionController extends Controller
{
    // Definisikan konstanta kategori di sini
    public const KATEGORI_LIST = ['Rehab/Pembangunan', 'Operasional', 'Sarpras']; // FIX: Tambahkan ini

    /**
     * Menampilkan halaman utama yang berisi form gabungan.
     */
    public function create()
    {
        $provinces = Config::get('provinces.list');
        $kategoriList = self::KATEGORI_LIST; // FIX: Ambil dari konstanta
        
        return view('home', compact('provinces', 'kategoriList')); // <-- FIX: Pass kategoriList
    }

    /**
     * Menyimpan data proposal.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|numeric|digits:16',
            'nama' => 'required|string|max:255',
            'kontak' => 'required|string|max:255',
            'provinsi' => ['required', Rule::in(Config::get('provinces.list'))],
            'kategori' => ['required', Rule::in(self::KATEGORI_LIST)],
            'judul' => 'required|string|max:255',
            'file_proposal' => 'required|file|mimes:pdf|max:10240',
        ]);

        $pengusul = Pengusul::updateOrCreate(
            ['nik' => $validated['nik']],
            [
                'nama' => $validated['nama'],
                'kontak' => $validated['kontak'],
                'provinsi' => $validated['provinsi']
            ]
        );
        
        // Menyimpan file di storage non-publik untuk keamanan
        $filePath = $request->file('file_proposal')->store('proposals');

        $proposal = Proposal::create([
            'nik_pengusul' => $pengusul->nik,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'], // <-- FIX: Simpan kategori
            'file_proposal' => $filePath,
            'nomor_tiket' => 'TIKET-' . strtoupper(Str::random(8)),
            'tanggal_pengajuan' => now(),
            'status_verifikasi' => 'Menunggu', // Pastikan status awal di-set
            'status_seleksi' => 'Menunggu',    // Pastikan status awal di-set
        ]);

        // LOGIK LINIMASA: Catat Pengajuan Awal
        ProposalLog::create([
            'proposal_id' => $proposal->id,
            'user_id' => null, // Dilakukan oleh pengusul non-sistem
            'action' => 'Diajukan',
            'notes' => "Proposal baru berhasil diajukan dengan nomor tiket {$proposal->nomor_tiket}. Silahkan menunggu untuk proses Disposisi Subdit",
        ]);

        return redirect()->route('proposal.success')->with('nomor_tiket', $proposal->nomor_tiket);
    }
}