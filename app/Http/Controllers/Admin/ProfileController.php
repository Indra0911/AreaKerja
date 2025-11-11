<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil superadmin.
     */
    public function index()
    {
        $admin = admin::where('user_id', Auth::id())->first();

        return view('admin.profile.index', compact('admin'));
    }


    public function edit($id)
    {
        $admin = admin::findOrFail($id);

        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update profil superadmin.
     */
    public function update(Request $request, $id)
    {
        $admin = admin::findOrFail($id);

        // validasi input
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:150',
            'username'      => 'required|string|max:150',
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
        $user = $admin->user;
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        $user->save();

        // jika klik remove foto
        if ($request->removePhoto == 1 && $admin->img_profile) {
            if (Storage::exists('public/' . $admin->img_profile)) {
                Storage::delete('public/' . $admin->img_profile);
            }
            $validated['img_profile'] = null; // kosongkan kolom img_profile
        }

        // handle upload foto baru
        if ($request->hasFile('img_profile')) {
            // hapus foto lama jika ada
            if ($admin->img_profile && Storage::exists('public/' . $admin->img_profile)) {
                Storage::delete('public/' . $admin->img_profile);
            }

            $path = $request->file('img_profile')->store('profile', 'public');
            $validated['img_profile'] = $path;
        }

        // update data superadmin (kecuali email karena sudah di update di tabel users)
        unset($validated['email']);
        $admin->update($validated);

        return redirect()->route('admin.profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function removePhoto($id)
    {
        $admin = admin::findOrFail($id);

        // Hapus file lama
        if ($admin->img_profile && Storage::exists('public/' . $admin->img_profile)) {
            Storage::delete('public/' . $admin->img_profile);
        }

        // Set null di database
        $admin->img_profile = null;
        $admin->save();

        return redirect()->back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
