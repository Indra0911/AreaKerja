<?php

namespace App\Http\Controllers\Admin\DataPerusahaan\Perusahaan;

use App\Models\User;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use App\Models\AlamatPerusahaan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PerusahaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perusahaans = Perusahaan::with('user')
            ->when($search, function ($query, $search) {
                return $query->where('namaPerusahaan', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('username', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            })
            ->latest()
            ->paginate(10);


        return view('admin.dataperusahaan.perusahaan.index', compact('perusahaans'));
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $perusahaan = Perusahaan::with(['user', 'alamats', 'lowongans'])->findOrFail($id);
        return view('admin.dataperusahaan.perusahaan.show', compact('perusahaan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $perusahaan = Perusahaan::with('user', 'alamats')->findOrFail($id);
        return view('admin.dataperusahaan.perusahaan.edit', compact('perusahaan'));
    }

    public function bekukan(Request $request, $id)
    {
        $perusahaan = Perusahaan::with('user')->where('user_id', $id)->firstOrFail();

        $request->validate([
            'alasan_freeze_akun' => 'required|string|max:255'
        ]);

        $user = $perusahaan->user;
        $user->status = 'nonaktif';
        $user->alasan_freeze_akun = $request->alasan_freeze_akun;
        $user->save();

        return redirect()->route('admin.dataperusahaan.perusahaan.index')
            ->with('success', 'Akun perusahaan berhasil dibekukan.');
    }
}
