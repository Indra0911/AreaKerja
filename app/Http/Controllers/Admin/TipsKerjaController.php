<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TipsKerja;
use Exception;
use Illuminate\Support\Facades\Storage;

class TipsKerjaController extends Controller
{
    /**
     * Tampilkan daftar tips kerja.
     */
    public function index(Request $request)
    {
        $query = TipsKerja::query();

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan judul atau penulis
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('penulis', 'like', "%{$request->search}%");
            });
        }

        // sorting tanggal
        if ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc'); // default terbaru
        }

        $tips = $query->latest()->paginate(10);

        return view('admin.tipskerja.index', [
            'tips'      => $tips,
            'total'     => TipsKerja::count(),
            'published' => TipsKerja::where('status', 'terbit')->count(),
            'draft'     => TipsKerja::where('status', 'belum terbit')->count(),
        ]);
    }

    public function show($id)
    {
        $tips = TipsKerja::findOrFail($id);

        return view('admin.tipskerja.show', compact('tips'));
    }

    /**
     * Tampilkan form buat tips kerja baru.
     */
    public function create()
    {
        return view('admin.tipskerja.create');
    }

    /**
     * Simpan artikel baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'Content' => 'required|string',
            'intro'   => 'nullable|string',
            'penulis' => 'nullable|string|max:255',
            'status'  => 'nullable|in:terbit,belum terbit',
            'image'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('uploads/tips-kerja', 'public')
            : null;

        TipsKerja::create([
            'title'   => $request->title,
            'content' => $request->Content,
            'intro'   => $request->intro,
            'penulis' => $request->penulis ?? auth()->user()->username,
            'image'   => $imagePath,
            'status'  => $request->status ?? 'belum terbit',
        ]);

        return redirect()->route('admin.tipskerja.index')
            ->with('success', 'Tips kerja berhasil disimpan!');
    }

    public function edit($id)
    {
        $tips = TipsKerja::findOrFail($id);

        return view('admin.tipskerja.edit', compact('tips'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'Content' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $tips = TipsKerja::findOrFail($id);

        $data = [
            'title' => $request->title,
            'content' => $request->Content, 
        ];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tips', 'public');
            $data['image'] = $imagePath;
        }

        $tips->update($data);

        return redirect()->route('admin.tipskerja.show', $tips->id)
            ->with('success', 'Tips Kerja berhasil diperbarui!');
    }


    /**
     * Hapus tips kerja (single).
     */
    public function destroy($id)
    {
        $tips = TipsKerja::findOrFail($id);

        if ($tips->image && Storage::disk('public')->exists($tips->image)) {
            Storage::disk('public')->delete($tips->image);
        }

        $tips->delete();

        return redirect()->route('admin.tipskerja.index')
            ->with('success', 'Tips kerja berhasil dihapus!');
    }

    /**
     * Upload gambar dari editor (Quill).
     */
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/tips-kerja', 'public');
            return response()->json(['url' => asset('storage/' . $path)]);
        }

        return response()->json(['error' => 'Tidak ada file diupload'], 400);
    }

    /**
     * Hapus banyak tips kerja sekaligus (destroy multiple).
     */
    public function destroyMultiple(Request $request)
    {
        $ids = explode(",", $request->ids);

        // Hapus gambar juga kalau ada
        $tips = TipsKerja::whereIn('id', $ids)->get();
        foreach ($tips as $tip) {
            if ($tip->image && Storage::disk('public')->exists($tip->image)) {
                Storage::disk('public')->delete($tip->image);
            }
            $tip->delete();
        }

        return redirect()->route('admin.tipskerja.index')
            ->with('success', 'Tips kerja berhasil dihapus.');
    }

    /**
     * Bulk update status tips kerja (Terapkan).
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids'    => 'required|string',
            'status' => 'required|string|in:terbit,belum terbit',
        ]);

        $ids = explode(',', $request->ids);

        TipsKerja::whereIn('id', $ids)->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.tipskerja.index')
            ->with('success', 'Status tips kerja berhasil diperbarui.');
    }
}
