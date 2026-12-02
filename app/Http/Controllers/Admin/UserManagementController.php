<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Daftar subdit yang sudah ada di kolom ENUM database
    private $subditList = ['Tinggi', 'Menengah', 'Dasar', 'Pemberdayaan', 'Kelembagaan', 'Penyuluhan'];

    // DAFTAR PROVINSI
    private $provinsiList = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Jambi', 'Sumatera Selatan',
        'Bengkulu', 'Lampung', 'Kepulauan Bangka Belitung', 'Kepulauan Riau',
        'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
        'Banten', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur', 'Kalimantan Barat',
        'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara',
        'Gorontalo', 'Sulawesi Barat', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat'
    ];

    /**
     * Menampilkan daftar pengguna admin dengan filter.
     */
    public function index(Request $request)
    {
        // 1. Mulai query, mengecualikan 'Pusat' (sebaiknya dikelola terpisah)
        $query = Admin::where('role', '!=', 'Pusat');

        // --- LOGIKA FILTER ---

        // 2. Filter Berdasarkan Peran (Role)
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // 3. Filter Berdasarkan Status Aktif
        if ($request->filled('is_active')) {
            // Nilai dari form adalah string '1' atau '0', konversi ke integer
            $query->where('is_active', (int) $request->is_active);
        }

        // 4. Cari Berdasarkan Nama atau Email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // 5. Ambil data yang sudah difilter
        $users = $query->get();

        return view('admin.user_management.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat pengguna baru.
     */
    public function create()
    {
        // Mengirim daftar subdit dan provinsi ke view
        return view('admin.user_management.create', [
            'daftarSubditList' => $this->subditList,
            'daftarProvinsi' => $this->provinsiList,
        ]);
    }

    /**
     * Menyimpan pengguna baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Definisikan aturan validasi dasar
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6',
            'role' => 'required|in:Pimpinan,Verifikator,Provinsi,Pusat',
        ];

        // 2. Tambahkan validasi kondisional
        if ($request->role === 'Verifikator') {
            $rules['subdit'] = ['required', Rule::in($this->subditList)];
        } elseif ($request->role === 'Provinsi') {
            $rules['provinsi'] = ['required', Rule::in($this->provinsiList)];
        }

        $request->validate($rules);

        // 3. Persiapan data dasar
        $data = [
            'nama' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
        ];

        // 4. Tangani Subdit dan Provinsi kondisional
        $data['subdit'] = null;
        $data['provinsi'] = null;

        if ($request->role === 'Verifikator') {
            $data['subdit'] = $request->subdit;
        } elseif ($request->role === 'Provinsi') {
            $data['provinsi'] = $request->provinsi;
        }

        Admin::create($data);

        return redirect()->route('admin.user-management.index')->with('success', 'User berhasil dibuat');
    }

    /**
     * Menampilkan form untuk mengedit pengguna.
     */
    public function edit(Admin $admin)
    {
        // Mengirim daftar subdit dan provinsi ke view
        return view('admin.user_management.edit', [
            'user' => $admin,
            'subditList' => $this->subditList,
            'daftarProvinsi' => $this->provinsiList,
        ]);
    }

    /**
     * Mengupdate data pengguna.
     */
    public function update(Request $request, Admin $admin)
    {
        // 1. Definisikan aturan validasi UPDATE
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('admins')->ignore($admin->id),
            ],
            'password' => 'nullable|min:6',
            'role' => 'required|in:Pimpinan,Verifikator,Provinsi,Pusat',
        ];

        // 2. Tambahkan validasi kondisional
        if ($request->role === 'Verifikator') {
            $rules['subdit'] = ['required', Rule::in($this->subditList)];
        } elseif ($request->role === 'Provinsi') {
            $rules['provinsi'] = ['required', Rule::in($this->provinsiList)];
        }

        $request->validate($rules);

        // 3. Siapkan Data Update
        $data = [
            'nama' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // 4. Update Password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // 5. Tangani Subdit dan Provinsi kondisional (dihapus jika peran tidak sesuai)
        $data['subdit'] = null;
        $data['provinsi'] = null;

        if ($request->role === 'Verifikator') {
            $data['subdit'] = $request->subdit;
        } elseif ($request->role === 'Provinsi') {
            $data['provinsi'] = $request->provinsi;
        }

        // 6. Lakukan Update
        $admin->update($data);

        return redirect()->route('admin.user-management.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Mengubah status aktif/nonaktif pengguna.
     */
    public function toggleActive($id)
    {
        $user = Admin::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'Status user diperbarui');
    }

    /**
     * Mengubah peran pengguna (metode ini bisa digantikan oleh update()).
     */
    public function changeRole(Request $request, $id)
    {
        $user = Admin::findOrFail($id);

        $rules = [
            'role' => 'required|in:Pimpinan,Verifikator,Provinsi,Pusat',
        ];

        $request->validate($rules);

        $user->role = $request->role;

        // Bersihkan kolom kondisional saat ganti role dari index (jika ada)
        $user->subdit = null;
        $user->provinsi = null;

        $user->save();

        return back()->with('success', 'Peran user diperbarui');
    }
}