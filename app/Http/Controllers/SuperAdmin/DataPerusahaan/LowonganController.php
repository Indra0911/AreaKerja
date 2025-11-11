<?php

namespace App\Http\Controllers\SuperAdmin\DataPerusahaan;

use App\Http\Controllers\Controller;
use App\Models\LowonganPerusahaan;
use App\Models\PaketLowongan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create($perusahaan_id = null)
    {
        $perusahaans = Perusahaan::all();
        $pakets = PaketLowongan::all();
        
        $selectedPerusahaan = $perusahaan_id ? Perusahaan::find($perusahaan_id) : null;
        
        return view('superadmin.dataperusahaan.perusahaan.lowongan.create', 
            compact('perusahaans', 'pakets', 'selectedPerusahaan', 'perusahaan_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'perusahaan_id' => 'required|exists:perusahaans,id',
                'paket_id'      => 'nullable|exists:paket_lowongans,id',
                'nama'          => 'required|string|max:255',
                'slug'          => 'nullable|string|max:255|unique:lowongan_perusahaans,slug',
                'jenis'         => 'required|string|in:fulltime,parttime,freelance,internship',
                'rekomendasi'   => 'boolean',
                'gaji_awal'     => 'required|numeric',
                'gaji_akhir'    => 'required|numeric|gte:gaji_awal',
                'label_gaji'    => 'required|string|max:50',
                'deskripsi'     => 'required|string',
                'alamat'        => 'required|string|max:255',

                'pendidikan'    => 'required|string',
                'jurusan'       => 'nullable|string|max:255',
                'gender'        => 'required|array',
                'gender.*'      => 'in:Laki-Laki,Perempuan',
                'umur_min'      => 'required|integer|min:17',
                'umur_max'      => 'required|integer|gte:umur_min',
                'batas_lamaran' => 'required|date',
            ]);

            // Generate slug otomatis kalau kosong
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['nama']) . '-' . uniqid();
            }

            // Ubah array gender ke string
            $validated['gender'] = implode(', ', $request->input('gender'));

            LowonganPerusahaan::create($validated);

            return redirect()->route('sa.dtcompeny.perusahaan.detail', ['id' => $request->perusahaan_id])
                ->with('success', 'Lowongan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lowongan = LowonganPerusahaan::findOrFail($id);
        $perusahaans = Perusahaan::all();
        $pakets = PaketLowongan::all();
        return view('superadmin.dataperusahaan.perusahaan.lowongan.edit', compact('lowongan', 'perusahaans', 'pakets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $lowongan = LowonganPerusahaan::findOrFail($id);

            $validated = $request->validate([
                'perusahaan_id' => 'required|exists:perusahaans,id',
                'paket_id'      => 'nullable|exists:paket_lowongans,id',
                'nama'          => 'required|string|max:255',
                'slug'          => 'nullable|string|max:255|unique:lowongan_perusahaans,slug,' . $lowongan->id,
                'jenis'         => 'required|string|in:fulltime,parttime,freelance,internship',
                'rekomendasi'   => 'boolean',
                'gaji_awal'     => 'required|numeric',
                'gaji_akhir'    => 'required|numeric|gte:gaji_awal',
                'label_gaji'    => 'required|string|max:50',
                'deskripsi'     => 'required|string',
                'alamat'        => 'required|string|max:255',

                'pendidikan'    => 'required|string',
                'jurusan'       => 'nullable|string|max:255',
                'gender'        => 'required|array',
                'gender.*'      => 'in:Laki-Laki,Perempuan',

                'umur_min'      => 'required|integer|min:17',
                'umur_max'      => 'required|integer|gte:umur_min',
                'batas_lamaran' => 'required|date',
            ]);

            // Kalau slug kosong, generate otomatis
            if (empty($validated['slug'])) {
                $validated['slug'] = Str::slug($validated['nama']) . '-' . uniqid();
            }

            // Ubah array gender ke string
            $validated['gender'] = implode(', ', $request->input('gender'));

            $lowongan->update($validated);

            return redirect()->route('sa.dtcompeny.perusahaan.lowongan.detail', ['id' => $request->perusahaan_id])
                ->with('success', 'Lowongan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Cari lowongan berdasarkan ID dengan relasi perusahaan dan paket
        $lowongan = LowonganPerusahaan::with(['perusahaan', 'paket'])
                    ->findOrFail($id);
        
        // Tampilkan view detail lowongan dengan data lowongan
        return view('superadmin.dataperusahaan.perusahaan.lowongan.detail', compact('lowongan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $lowongan = LowonganPerusahaan::findOrFail($id);
            $perusahaan_id = $lowongan->perusahaan_id;
            $lowongan->delete();

            return redirect()->route('sa.dtcompeny.perusahaan.detail', ['id' => $perusahaan_id])
                ->with('success', 'Lowongan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

   /**
     * Toggle rekomendasi status
     */
    public function toggleRecommend($id, Request $request)
    {
        $lowongan = LowonganPerusahaan::findOrFail($id);
        
        $action = $request->input('action');
        
        if ($action === 'add') {
            $lowongan->rekomendasi = true;
            $message = "Lowongan berhasil ditambahkan ke rekomendasi!";
        } else {
            $lowongan->rekomendasi = false;
            $message = "Lowongan berhasil dihapus dari rekomendasi!";
        }
        
        $lowongan->save();
        
        return redirect()->route('sa.dtcompeny.lowongan.show', $id)
            ->with('success', $message);
    }
}