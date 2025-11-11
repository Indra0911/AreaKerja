<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Superadmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman profil superadmin.
     */
    public function index()
    {
        $superadmin = Superadmin::where('user_id', Auth::id())->first();

        return view('superadmin.profil.index', compact('superadmin'));
    }


    public function edit($id)
    {
        $superadmin = Superadmin::findOrFail($id);

        return view('superadmin.profil.edit', compact('superadmin'));
    }

    /**
     * Update profil superadmin.
     */
    public function update(Request $request, $id)
    {
        $superadmin = Superadmin::findOrFail($id);

        // validasi input
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:150',
            'email'         => 'required|email',
            'provinsi'      => 'nullable|string|max:100',
            'kota'          => 'nullable|string|max:100',
            'kecamatan'     => 'nullable|string|max:100',
            'desa'          => 'nullable|string|max:100',
            'kode_pos'      => 'nullable|string|max:10',
            'detail_alamat' => 'nullable|string|max:255',
            'img_profile'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'removePhoto'   => 'nullable|boolean', // <-- tambah validasi untuk remove
        ]);

        // update email di tabel users
        $user = $superadmin->user;
        $user->email = $validated['email'];
        $user->save();

        // jika klik remove foto
        if ($request->removePhoto == 1 && $superadmin->img_profile) {
            if (Storage::exists('public/' . $superadmin->img_profile)) {
                Storage::delete('public/' . $superadmin->img_profile);
            }
            $validated['img_profile'] = null; // kosongkan kolom img_profile
        }

        // handle upload foto baru
        if ($request->hasFile('img_profile')) {
            // hapus foto lama jika ada
            if ($superadmin->img_profile && Storage::exists('public/' . $superadmin->img_profile)) {
                Storage::delete('public/' . $superadmin->img_profile);
            }

            $path = $request->file('img_profile')->store('profile', 'public');
            $validated['img_profile'] = $path;
        }

        // update data superadmin (kecuali email karena sudah di update di tabel users)
        unset($validated['email']);
        $superadmin->update($validated);

        return redirect()->route('sa.profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function removePhoto($id)
    {
        $superadmin = Superadmin::findOrFail($id);

        // Hapus file lama
        if ($superadmin->img_profile && Storage::exists('public/' . $superadmin->img_profile)) {
            Storage::delete('public/' . $superadmin->img_profile);
        }

        // Set null di database
        $superadmin->img_profile = null;
        $superadmin->save();

        return redirect()->back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
