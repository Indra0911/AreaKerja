<?php

namespace App\Http\Controllers\SuperAdmin\DataPerusahaan;

use App\Models\User;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use App\Models\AlamatPerusahaan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PerusahaanController extends Controller
{
    /** ===========================
     *  INDEX
     *  =========================== */
    public function index(Request $request)
    {
        $search = $request->input('search');
    
        $perusahaans = Perusahaan::with(['user', 'alamats'])
            ->when($search, function ($query, $search) {
                return $query->where('namaPerusahaan', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('username', 'like', '%' . $search . '%')
                          ->orWhere('email', 'like', '%' . $search . '%');
                    });
            })
            ->whereNotNull('namaPerusahaan') // Ensure namaPerusahaan is not null
            ->latest()
            ->paginate(10);
    
        return view('superadmin.dataperusahaan.perusahaan.index', compact('perusahaans'));
    }

    /** ===========================
     *  CREATE
     *  =========================== */
    public function create()
    {
        return view('superadmin.dataperusahaan.perusahaan.create');
    }

    /** ===========================
     *  STORE
     *  =========================== */
    public function store(Request $request)
    {
        // Validasi user
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
 
        // Validasi perusahaan
        $request->validate([
            'namaPerusahaan' => 'required|string|max:255',
            'legalitas' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:600',
            'visi' => 'nullable|string|max:255',
            'misi' => 'nullable|string|max:600',
            'teleponPerusahaan' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Buat user baru
        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        // Upload logo
        $imgProfile = 'blank.png';
        if ($request->hasFile('img_profile')) {
            $imgProfile = $request->file('img_profile')->store('profile_compeny', 'public');
        }

        // Simpan perusahaan + email-nya juga
        $perusahaan = new Perusahaan();
        $perusahaan->user_id = $user->id;
        $perusahaan->namaPerusahaan = $request->namaPerusahaan;
        $perusahaan->legalitas = $request->legalitas;
        $perusahaan->deskripsi = $request->deskripsi;
        $perusahaan->visi = $request->visi;
        $perusahaan->misi = $request->misi;
        $perusahaan->teleponPerusahaan = $request->teleponPerusahaan;
        $perusahaan->whatsapp = $request->whatsapp;
        $perusahaan->img_profile = $imgProfile;
        $perusahaan->save();

        // Alamat
        AlamatPerusahaan::create([
            'perusahaan_id' => $perusahaan->id,
            'label' => $request->alamat_label,
            'desa' => $request->alamat_desa,
            'kecamatan' => $request->alamat_kecamatan,
            'kota' => $request->alamat_kota,
            'provinsi' => $request->alamat_provinsi,
            'kode_pos' => $request->alamat_kode_pos,
            'detail' => $request->alamat_detail,
            'utama' => true,
        ]);

        return redirect()->route('sa.dtcompeny.perusahaan.index')
            ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    /** ===========================
     *  SHOW
     *  =========================== */
    // In your show method
    public function show($id)
{
    $perusahaan = Perusahaan::with(['user', 'alamats', 'lowongans'])->find($id);


    if (!$perusahaan) {
        return redirect()->route('sa.dtcompeny.perusahaan.index')
            ->with('error', 'Data perusahaan tidak ditemukan.');
    }

    return view('superadmin.dataperusahaan.perusahaan.detail', compact('perusahaan'));
}

    

   
    /** ===========================
     *  EDIT
     *  =========================== */
    public function edit($id)
    {
        $perusahaan = Perusahaan::with('user', 'alamats')->findOrFail($id);
        return view('superadmin.dataperusahaan.perusahaan.edit', compact('perusahaan'));
    }

    /** ===========================
     *  UPDATE
     *  =========================== */
    public function update(Request $request, $id)
    {
        $perusahaan = Perusahaan::findOrFail($id);
        $user = $perusahaan->user;

        // Validasi user
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        // Validasi perusahaan
        $request->validate([
            'namaPerusahaan' => 'required|string|max:255',
            'legalitas' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:600',
            'visi' => 'nullable|string|max:255',
            'misi' => 'nullable|string|max:600',
            'teleponPerusahaan' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update user
        $user->username = $request->username;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Upload logo baru
        if ($request->hasFile('img_profile')) {
            if ($perusahaan->img_profile && $perusahaan->img_profile != 'blank.png') {
                Storage::disk('public')->delete($perusahaan->img_profile);
            }
            $perusahaan->img_profile = $request->file('img_profile')->store('profile_compeny', 'public');
        }

        // Update data perusahaan (email ikut disimpan)
        $perusahaan->namaPerusahaan = $request->namaPerusahaan;
        $perusahaan->legalitas = $request->legalitas;
        $perusahaan->deskripsi = $request->deskripsi;
        $perusahaan->visi = $request->visi;
        $perusahaan->misi = $request->misi;
        $perusahaan->teleponPerusahaan = $request->teleponPerusahaan;
        $perusahaan->whatsapp = $request->whatsapp;
        $perusahaan->save();

        // Update alamat utama
        $alamatUtama = AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)
                                      ->where('utama', true)
                                      ->first();

        if ($alamatUtama) {
            $alamatUtama->update([
                'label' => $request->alamat_label,
                'desa' => $request->alamat_desa,
                'kecamatan' => $request->alamat_kecamatan,
                'kota' => $request->alamat_kota,
                'provinsi' => $request->alamat_provinsi,
                'kode_pos' => $request->alamat_kode_pos,
                'detail' => $request->alamat_detail,
            ]);
        } else {
            AlamatPerusahaan::create([
                'perusahaan_id' => $perusahaan->id,
                'label' => $request->alamat_label,
                'desa' => $request->alamat_desa,
                'kecamatan' => $request->alamat_kecamatan,
                'kota' => $request->alamat_kota,
                'provinsi' => $request->alamat_provinsi,
                'kode_pos' => $request->alamat_kode_pos,
                'detail' => $request->alamat_detail,
                'utama' => true,
            ]);
        }

        return redirect()->route('sa.dtcompeny.perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }
 
    /** ===========================
     *  DESTROY
     *  =========================== */
    public function destroy($id)
    {
        $perusahaan = Perusahaan::findOrFail($id);

        if ($perusahaan->img_profile && $perusahaan->img_profile != 'blank.png') {
            Storage::disk('public')->delete($perusahaan->img_profile);
        }

        AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->delete();

        if ($perusahaan->user) {
            $perusahaan->user->delete();
        }

        $perusahaan->delete();

        return redirect()->route('sa.dtcompeny.perusahaan.index')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }
}
