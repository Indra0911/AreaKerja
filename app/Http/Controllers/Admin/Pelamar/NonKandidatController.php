<?php

namespace App\Http\Controllers\Admin\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Pelamar;
use App\Models\User;
use Illuminate\Http\Request;

class NonKandidatController extends Controller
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
        ])->where('kategori', 'pelamar'); // Filter hanya pelamar

        // 🔎 filter pencarian nama
        if ($request->filled('q')) {
            $query->where('nama_pelamar', 'like', '%' . $request->q . '%');
        }

        // 🔎 filter kota dari request
        if ($request->filled('kota')) {
            $query->whereHas('alamatPelamar', function ($q) use ($request) {
                $q->whereRaw('LOWER(kota) = ?', [strtolower($request->kota)]);
            });
        }

        // data kandidat
        $kandidats = $query->get();

        return view('admin.pelamar.nonkandidat.index', compact('kandidats'));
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
        ])->where('kategori', 'pelamar')->findOrFail($id); // Filter pelamar

        return view('admin.pelamar.nonkandidat.show', compact('kandidat'));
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

        return redirect()->route('admin.pelamar.nonkandidat.index')
            ->with('success', 'Akun berhasil dibekukan.');
    }
}
