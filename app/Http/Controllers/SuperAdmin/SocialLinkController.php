<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialLink;
use App\Models\HeaderImg;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SocialLinkController extends Controller
{
    /**
     * Tampilkan halaman pengaturan sosial media dan header image.
     */
    public function index()
    {
        $socialLinks = SocialLink::all()->keyBy('nama');
        $headers = HeaderImg::all()->keyBy('halaman');

        return view('superadmin.sosial.index', compact('socialLinks', 'headers'));
    }

    /**
     * Simpan atau update sosial media.
     */
    public function storeSocial(Request $request)
    {
        // Debug: Log request data
        Log::info('Social Media Request Data', $request->all());
        
        $request->validate([
            'nama' => 'array',
            'nama.*' => 'string|in:Facebook,Twitter,Instagram,LinkedIn',
            'link' => 'array',
            'link.*' => 'nullable|string|max:255',
        ]);
        

        try {
            foreach ($request->nama as $key => $nama) {
                // Cari data berdasarkan nama
                $socialLink = SocialLink::where('nama', $nama)->first();
                
                if ($socialLink) {
                    // Update data yang sudah ada
                    $socialLink->link = $request->link[$key];
                    $socialLink->save();
                    Log::info("Updated social link for platform: {$nama}");
                } else {
                    // Buat baru jika belum ada
                    SocialLink::create([
                        'nama' => $nama,
                        'link' => $request->link[$key]
                    ]);
                    Log::info("Created new social link for platform: {$nama}");
                }
            }

            return redirect()->back()->with('success', 'Data sosial media berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error saving social media: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus sosial media.
     */
    public function destroySocial($id)
    {
        try {
            $link = SocialLink::findOrFail($id);
            $link->delete();

            return redirect()->back()->with('success', 'Data sosial media berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting social media: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    /**
     * Simpan atau update gambar header.
     */
    public function storeHeader(Request $request)
    {
        $request->validate([
            'halaman' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            // Cari data berdasarkan halaman
            $header = HeaderImg::where('halaman', $request->halaman)->first();

            // Upload file baru kalau ada
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $path = $file->store('headers', 'public');

                // Hapus gambar lama jika ada
                if ($header && $header->image) {
                    Storage::disk('public')->delete($header->image);
                }

                $imagePath = $path;
            } else {
                $imagePath = $header ? $header->image : null;
            }

            if ($header) {
                // Update data yang sudah ada
                $header->image = $imagePath;
                $header->is_active = $request->has('is_active') ? 1 : 0;
                $header->save();
            } else {
                // Buat baru jika belum ada
                HeaderImg::create([
                    'halaman' => $request->halaman,
                    'image' => $imagePath,
                    'is_active' => $request->has('is_active') ? 1 : 0,
                ]);
            }

            return redirect()->back()->with('success', 'Gambar header berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error saving header image: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan gambar.');
        }
    }

    /**
     * Hapus gambar header.
     */
    public function destroyHeader($id)
    {
        try {
            $header = HeaderImg::findOrFail($id);

            if ($header->image) {
                Storage::disk('public')->delete($header->image);
            }

            $header->delete();

            return redirect()->back()->with('success', 'Gambar header berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting header image: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus gambar.');
        }
    }
}