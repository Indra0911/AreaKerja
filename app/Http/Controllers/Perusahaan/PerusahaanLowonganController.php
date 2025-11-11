<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\LowonganPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PerusahaanLowonganController extends Controller
{
    // 🔹 Dashboard Ringkasan
    public function dashboard()
    {
        $perusahaanId = Auth::user()->perusahaan->id ?? null;
        $lowongans = LowonganPerusahaan::where('perusahaan_id', $perusahaanId)
            ->latest()
            ->take(5)
            ->get();

        return view('perusahaan.dashboard', compact('lowongans'));
    }

    // 🔹 Tampilkan semua lowongan perusahaan
    public function index()
    {
        $perusahaanId = Auth::user()->perusahaan->id ?? null;
        $lowongans = LowonganPerusahaan::where('perusahaan_id', $perusahaanId)
            ->latest()
            ->get();

        return view('perusahaan.lowongan.index', compact('lowongans'));
    }

    // 🔹 Form tambah lowongan
    public function create()
    {
        return view('perusahaan.lowongan.create');
    }

    // 🔹 Simpan lowongan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'gaji_awal' => 'nullable|integer',
            'gaji_akhir' => 'nullable|integer',
            'label_gaji' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'pendidikan' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'gender' => 'nullable|string|max:20',
            'umur_min' => 'nullable|integer',
            'umur_max' => 'nullable|integer',
            'batas_lamaran' => 'nullable|date',
        ]);

        $validated['perusahaan_id'] = Auth::user()->perusahaan->id ?? null;
        $validated['slug'] = Str::slug($validated['nama']) . '-' . time();

        LowonganPerusahaan::create($validated);

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil ditambahkan!');
    }

    // 🔹 Detail lowongan
    public function show($id)
    {
        // Ambil lowongan berdasarkan ID
        $lowongan = LowonganPerusahaan::findOrFail($id);

        // Ambil lowongan lain dari perusahaan yang sama (maks. 4 data)
        $lowonganLainnya = LowonganPerusahaan::where('perusahaan_id', $lowongan->perusahaan_id)
            ->where('id', '!=', $lowongan->id)
            ->latest()
            ->take(4)
            ->get();

        // Kirim dua variabel ke view
        return view('perusahaan.lowongan.detail', compact('lowongan', 'lowonganLainnya'));
    }

    // 🔹 Form edit lowongan
    public function edit($id)
    {
        $lowongan = LowonganPerusahaan::findOrFail($id);
        return view('perusahaan.lowongan.edit', compact('lowongan'));
    }

    // 🔹 Update data lowongan
    public function update(Request $request, $id)
    {
        $lowongan = LowonganPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'gaji_awal' => 'nullable|integer',
            'gaji_akhir' => 'nullable|integer',
            'label_gaji' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'pendidikan' => 'nullable|string|max:50',
            'jurusan' => 'nullable|string|max:100',
            'gender' => 'nullable|string|max:20',
            'umur_min' => 'nullable|integer',
            'umur_max' => 'nullable|integer',
            'batas_lamaran' => 'nullable|date',
        ]);

        $validated['slug'] = Str::slug($validated['nama']);

        $lowongan->update($validated);

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    // 🔹 Hapus lowongan
    public function destroy($id)
    {
        $lowongan = LowonganPerusahaan::findOrFail($id);
        $lowongan->delete();

        return redirect()
            ->route('perusahaan.lowongan.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }

    // 🔹 (Opsional) Fitur pilih lowongan
    public function pilih()
    {
        $perusahaanId = Auth::user()->perusahaan->id ?? null;
        $lowongans = LowonganPerusahaan::where('perusahaan_id', $perusahaanId)->get();

        return view('perusahaan.lowongan.pilih', compact('lowongans'));
    }
}
