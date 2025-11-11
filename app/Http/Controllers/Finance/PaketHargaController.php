<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\HargaKoin;
use App\Models\HargaPembayaran;
use Illuminate\Http\Request;

class PaketHargaController extends Controller
{
    public function index()
    {
        $hargaKoins = HargaKoin::all();
        $hargaPembayarans = HargaPembayaran::all();

        return view('finance.paketharga.index', compact('hargaKoins', 'hargaPembayarans'));
    }

    // Mass Update Harga Koin
    public function updateKoin(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|array',
            'data.*.id' => 'required|exists:harga_koins,id',
            'data.*.nama' => 'required|string|max:255',
            'data.*.harga' => 'required|numeric',
        ]);

        foreach ($validated['data'] as $item) {
            HargaKoin::where('id', $item['id'])->update([
                'nama' => $item['nama'],
                'harga' => $item['harga'],
            ]);
        }

        return redirect()->route('finance.paketharga.index')->with('success', 'Harga koin berhasil diperbarui!');
    }

    // Mass Update Harga Pembayaran
    public function updatePembayaran(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|array',
            'data.*.id' => 'required|exists:harga_pembayarans,id',
            'data.*.nama' => 'required|string|max:255',
            'data.*.harga' => 'required|numeric',
        ]);

        foreach ($validated['data'] as $item) {
            HargaPembayaran::where('id', $item['id'])->update([
                'nama' => $item['nama'],
                'harga' => $item['harga'],
            ]);
        }

        return redirect()->route('finance.paketharga.index')->with('success', 'Harga pembayaran berhasil diperbarui!');
    }
}
