<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Models\AlamatPerusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PerusahaanProfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** =========================
     *  HALAMAN PROFIL PERUSAHAAN
     *  ========================= */
    public function index()
    {
        $user = Auth::user();

        $perusahaan = Perusahaan::firstOrCreate(
            ['user_id' => $user->id],
            ['namaPerusahaan' => null, 'img_profile' => 'blank.png']
        );

        $alamats = $perusahaan->alamats()->orderByDesc('utama')->get();

        return view('perusahaan.profil.index', compact('perusahaan', 'alamats'));
    }

    /** Form edit profil perusahaan */
    public function edit()
    {
        $perusahaan = Perusahaan::where('user_id', Auth::id())->firstOrFail();
        $user = Auth::user();

        return view('perusahaan.profil.edit', compact('perusahaan', 'user'));
    }

    /** Update data profil perusahaan */
    public function update(Request $request)
    {
        $request->validate([
            'namaPerusahaan'    => 'nullable|string|max:255',
            'jenisPerusahaan'   => 'nullable|string|max:255',
            'websitePerusahaan' => 'nullable|string|max:255',
            'teleponPerusahaan' => 'nullable|string|max:255',
            'whatsapp'          => 'nullable|string|max:255',
            'legalitas'         => 'nullable|string|max:255',
            'deskripsi'         => 'nullable|string|max:600',
            'visi'              => 'nullable|string|max:255',
            'misi'              => 'nullable|string|max:600',
            'email'             => 'nullable|email|max:255',
            'img_profile'       => 'nullable|image|max:2048',
            'remove_img'        => 'nullable|boolean',
        ]);

        $authUser = Auth::user();
        $perusahaan = Perusahaan::where('user_id', $authUser->id)->firstOrFail();
        $data = $request->except(['img_profile', 'remove_img', 'email']);

        // Hapus foto profil jika diminta
        if ($request->boolean('remove_img')) {
            if ($perusahaan->img_profile && $perusahaan->img_profile !== 'blank.png') {
                Storage::disk('public')->delete($perusahaan->img_profile);
            }
            $data['img_profile'] = 'blank.png';
        }

        // Upload foto profil baru
        if ($request->hasFile('img_profile')) {
            $path = $request->file('img_profile')->store('perusahaan', 'public');
            $data['img_profile'] = $path;
        }

        // Update perusahaan
        $perusahaan->update($data);

        // Update email user
        if ($request->filled('email') && $request->email !== $authUser->email) {
            $user = User::find($authUser->id);
            if ($user) {
                $user->email = $request->email;
                $user->save();
            } 
        }

        return redirect()->route('perusahaan.profil.index')
                         ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /** =========================
     *  ALAMAT PERUSAHAAN
     *  ========================= */

    /** Daftar alamat perusahaan */
    public function alamatIndex()
    {
        $perusahaan = Perusahaan::where('user_id', Auth::id())->firstOrFail();
        $alamats = $perusahaan->alamats()->orderByDesc('utama')->get();

        return view('perusahaan.profil.alamat', compact('perusahaan', 'alamats'));
    }

    /** Form tambah alamat */
    public function alamatCreate()
    {
        return view('perusahaan.profil.tambah');
    }

    /** Simpan alamat baru */
    public function alamatStore(Request $request)
    {
        $request->validate([
            'label'     => 'nullable|string|max:255',
            'desa'      => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kota'      => 'nullable|string|max:255',
            'provinsi'  => 'nullable|string|max:255',
            'kode_pos'  => 'nullable|string|max:255',
            'detail'    => 'nullable|string|max:255',
            'utama'     => 'nullable|boolean',
        ]);

        $perusahaan = Perusahaan::where('user_id', Auth::id())->firstOrFail();

        $data = $request->all();
        $data['perusahaan_id'] = $perusahaan->id;

        // Hitung jumlah alamat perusahaan
        $jumlahAlamat = $perusahaan->alamats()->count();

        // Jika belum ada alamat, otomatis jadikan utama
        if ($jumlahAlamat < 1) {
            $data['utama'] = 1;
        } else {
            $data['utama'] = !empty($data['utama']) ? 1 : 0;
        }

        // Pastikan hanya satu alamat utama
        if ($data['utama']) {
            AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->update(['utama' => 0]);
        }

        AlamatPerusahaan::create($data);

        return redirect()->route('perusahaan.profil.alamat.index')
                         ->with('success', 'Alamat perusahaan berhasil ditambahkan.');
    }

    /** Form edit alamat (edit1) */
    public function alamatEdit1($id)
    {
        $perusahaan = Perusahaan::where('user_id', Auth::id())->firstOrFail();
        $alamat = AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->findOrFail($id);

        return view('perusahaan.profil.edit1', compact('alamat'));
    }

    /** Update alamat perusahaan (termasuk jadikan utama) */
    public function alamatUpdate(Request $request, $id)
    {
        $request->validate([
            'label'     => 'nullable|string|max:255',
            'desa'      => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kota'      => 'nullable|string|max:255',
            'provinsi'  => 'nullable|string|max:255',
            'kode_pos'  => 'nullable|string|max:255',
            'detail'    => 'nullable|string|max:255',
            'utama'     => 'nullable|boolean',
        ]);

        $perusahaan = Perusahaan::where('user_id', Auth::id())->firstOrFail();
        $alamat = AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->findOrFail($id);

        $data = $request->all();
        $data['utama'] = !empty($data['utama']) ? 1 : 0;

        // Jika alamat ini dijadikan utama, reset semua alamat lain
        if ($data['utama']) {
            AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->update(['utama' => 0]);
        }

        $alamat->update($data);

        return redirect()->route('perusahaan.profil.alamat.index')
                         ->with('success', 'Alamat perusahaan berhasil diperbarui.');
    }

    /** Hapus alamat */
    public function alamatDestroy($id)
    {
        $alamat = AlamatPerusahaan::whereHas('perusahaan', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($id);

        $alamat->delete();

        return back()->with('success', 'Alamat perusahaan berhasil dihapus.');
    }
}
