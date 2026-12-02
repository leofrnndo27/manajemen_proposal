<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin; // Pastikan Anda mengimpor model Admin

class ProfileController extends Controller
{
    /**
     * Menampilkan form edit profil admin.
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        /** @var \App\Models\Admin $admin */
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin')); 
    }

    /**
     * Memperbarui data profil admin.
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        /** @var \App\Models\Admin $admin */ // Tambahkan type hint ini untuk mengatasi IntelliSense
        $admin = Auth::guard('admin')->user();
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'kontak' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        // Logika upload dan hapus foto lama
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($admin->foto && Storage::exists($admin->foto)) {
                Storage::delete($admin->foto);
            }
            // Simpan foto baru
            $validated['foto'] = $request->file('foto')->store('admin_foto', 'public');
        }

        // Logika update password
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            // Hapus field password jika kosong agar tidak menimpa password lama
            unset($validated['password']);
        }

        // Melakukan update pada model Admin
        $admin->update($validated);
        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}