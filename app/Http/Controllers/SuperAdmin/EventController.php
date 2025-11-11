<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\KegiatanEvent;

class EventController extends Controller
{
    /**
     * Tampilkan semua event
     */
    public function index(Request $request)
    {
        $query = Event::query();

        // Pencarian berdasarkan title
        if ($request->q) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        // Urutkan berdasarkan tanggal & jam mulai
        $events = $query->orderBy('tgl_mulai', 'asc')
                        ->orderBy('jam_mulai', 'asc')
                        ->get();

        return view('superadmin.event.index', compact('events'));
    }

    /**
     * Form tambah event
     */
    public function create()
    {
        return view('superadmin.event.create');
    }

    /**
     * Simpan event baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'tgl_mulai' => 'required|date',
            'jam_mulai' => 'required',
            'tgl_akhir' => 'nullable|date|after_or_equal:tgl_mulai',
            'jam_akhir' => 'nullable',
            'penutupan_pendaftaran' => 'nullable|date',
            'lokasi'    => 'nullable|string|max:255',
            'kuota'     => 'nullable|integer',
            'pendaftaran' => 'nullable|string|max:255',
            'link_form'   => 'nullable|string|max:255',
            'status'      => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('image', 'kegiatan_waktu', 'kegiatan_nama');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event = Event::create($data);

        // Simpan daftar kegiatan
        if ($request->has('kegiatan_waktu')) {
            foreach ($request->kegiatan_waktu as $i => $waktu) {
                if (!empty($waktu) && !empty($request->kegiatan_nama[$i])) {
                    $event->kegiatan()->create([
                        'waktu'    => $waktu,
                        'kegiatan' => $request->kegiatan_nama[$i],
                    ]);
                }
            }
        }

        return redirect()->route('sa.event.index')->with('success', 'Event berhasil ditambahkan.');
    }

    /**
     * Detail event
     */
    public function show($id)
    {
        $event = Event::with('kegiatan')->findOrFail($id);

        return view('superadmin.event.show', compact('event'));
    }

    /**
     * Form edit event
     */
    public function edit($id)
    {
        $event = Event::with('kegiatan')->findOrFail($id);

        return view('superadmin.event.edit', compact('event'));
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'nullable|string',
            'tgl_mulai' => 'required|date',
            'jam_mulai' => 'required',
            'tgl_akhir' => 'nullable|date|after_or_equal:tgl_mulai',
            'jam_akhir' => 'nullable',
            'penutupan_pendaftaran' => 'nullable|date',
            'lokasi'    => 'nullable|string|max:255',
            'kuota'     => 'nullable|integer',
            'pendaftaran' => 'nullable|string|max:255',
            'link_form'   => 'nullable|string|max:255',
            'status'      => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('image', 'kegiatan_waktu', 'kegiatan_nama');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        // Hapus kegiatan lama
        $event->kegiatan()->delete();

        // Tambahkan kegiatan baru
        if ($request->has('kegiatan_waktu')) {
            foreach ($request->kegiatan_waktu as $i => $waktu) {
                if (!empty($waktu) && !empty($request->kegiatan_nama[$i])) {
                    $event->kegiatan()->create([
                        'waktu'    => $waktu,
                        'kegiatan' => $request->kegiatan_nama[$i],
                    ]);
                }
            }
        }

        return redirect()->route('sa.event.show', $event->id)->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Hapus event
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        // Hapus kegiatan juga
        $event->kegiatan()->delete();
        $event->delete();

        return redirect()->route('sa.event.index')->with('success', 'Event berhasil dihapus.');
    }
}
