<?php

namespace App\Http\Controllers\Admin\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Pelamar;
use App\Models\User;
use Illuminate\Http\Request;


class KandidatController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->where('kategori', 'kandidat aktif');



        // 🔎 filter pencarian nama
        if ($request->filled('q')) {
            $query->where('nama_pelamar', 'like', '%' . $request->q . '%');
        }

        // Ambil data dengan pagination biar ringan
        $kandidats = $query->paginate(10);

        return view('admin.pelamar.kandidat.index', compact('kandidats'));
    }

    public function show($id)
    {
        $kandidat = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->findOrFail($id);

        return view('admin.pelamar.kandidat.show', compact('kandidat'));
    }

    public function bekukan(Request $request, string $id)
    {
        $kandidat = User::findOrFail($id);
        
        $request->validate([
            'alasan_freeze_akun' => 'required|string|max:255'
        ]);
        
        // Update user status and reason
        $kandidat->alasan_freeze_akun = $request->alasan_freeze_akun;
        $kandidat->status = 'nonaktif';
        $kandidat->save();
        
        return redirect()->route('admin.pelamar.kandidat.index')
                        ->with('success', 'Akun berhasil dibekukan.');
    }
}
