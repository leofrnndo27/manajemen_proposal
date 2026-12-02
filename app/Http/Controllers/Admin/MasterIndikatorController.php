<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MasterIndikator; // Pastikan Model sudah dibuat
use Illuminate\Validation\Rule;

class MasterIndikatorController extends Controller
{
    /**
     * Helper untuk mendapatkan daftar jenis bantuan.
     * Daftar hardcode sebagai contoh.
     */
    private function getJenisBantuanList()
    {
        // Sesuaikan daftar ini dengan kebutuhan aplikasi
        return ['Rehab/Pembangunan', 'Operasional', 'Sarpras'];
    }

    /**
     * Menampilkan halaman daftar master indikator.
     */
    public function index()
    {
        // Ambil dan urutkan semua indikator
        $indikators = MasterIndikator::orderBy('jenis_bantuan')->orderBy('nama_indikator')->get();

        // Kelompokkan berdasarkan jenis bantuan untuk tampilan
        $groupedIndikators = $indikators->groupBy('jenis_bantuan');

        return view('admin.master_indikator.index', compact('groupedIndikators'));
    }

    /**
     * Menampilkan form untuk membuat indikator baru.
     */
    public function create()
    {
        $jenisBantuanList = $this->getJenisBantuanList();
        return view('admin.master_indikator.create', compact('jenisBantuanList'));
    }

    /**
     * Menyimpan indikator baru ke database.
     */
    public function store(Request $request)
    {
        $jenisBantuanList = $this->getJenisBantuanList();

        $request->validate([
            'nama_indikator' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:1|max:100',
            'jenis_bantuan' => ['required', 'string', Rule::in($jenisBantuanList)],
        ]);

        // Catatan: Perlu ditambahkan validasi agar total bobot per jenis_bantuan tidak lebih dari 100%

        MasterIndikator::create([
            'nama_indikator' => $request->nama_indikator,
            'bobot' => $request->bobot,
            'jenis_bantuan' => $request->jenis_bantuan,
        ]);

        return redirect()->route('admin.master-indikator.index')->with('success', 'Master Indikator berhasil ditambahkan.');
    }

    /**
     * Menampilkan form untuk mengedit indikator.
     */
    public function edit(MasterIndikator $indikator) // Menggunakan route model binding
    {
        $jenisBantuanList = $this->getJenisBantuanList();
        return view('admin.master_indikator.edit', compact('indikator', 'jenisBantuanList'));
    }

    /**
     * Mengupdate indikator di database.
     */
    public function update(Request $request, MasterIndikator $indikator)
    {
        $jenisBantuanList = $this->getJenisBantuanList();

        $request->validate([
            'nama_indikator' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:1|max:100',
            'jenis_bantuan' => ['required', 'string', Rule::in($jenisBantuanList)],
        ]);

        // Catatan: Perlu ditambahkan validasi total bobot

        $indikator->update($request->all());

        return redirect()->route('admin.master-indikator.index')->with('success', 'Master Indikator berhasil diperbarui.');
    }

    /**
     * Menghapus indikator dari database.
     */
    public function destroy(MasterIndikator $indikator)
    {
        // Catatan: Sebaiknya periksa dulu keterkaitan data sebelum dihapus permanen

        $indikator->delete();
        return redirect()->route('admin.master-indikator.index')->with('success', 'Master Indikator berhasil dihapus.');
    }
}