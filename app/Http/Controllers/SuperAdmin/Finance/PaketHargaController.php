<?php

namespace App\Http\Controllers\SuperAdmin\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HargaKoin;
use App\Models\HargaPembayaran;

class PaketHargaController extends Controller
{
    /**
     * Tampilkan daftar paket harga koin & pembayaran
     */
    public function index()
    {
        // pastikan nama variabel sesuai dengan yang dipakai di blade
        $hargaKoins = HargaKoin::all();
        $hargaPembayarans = HargaPembayaran::all();

        return view('superadmin.finance.paketharga.index', compact('hargaKoins', 'hargaPembayarans'));
    }

    /**
     * Form edit harga (koin/pembayaran)
     *
     * @param string $type  'koin' atau 'pembayaran'
     * @param int    $id
     */
    public function edit($type, $id)
    {
        if ($type === 'koin') {
            $data = HargaKoin::findOrFail($id);
            $hargaKoins = HargaKoin::all();
            return view('superadmin.finance.paketharga.edit', compact('data', 'type', 'hargaKoins'));
        } elseif ($type === 'pembayaran') {
            $data = HargaPembayaran::findOrFail($id);
            $hargaPembayarans = HargaPembayaran::all();
            return view('superadmin.finance.paketharga.edit', compact('data', 'type', 'hargaPembayarans'));
        } else {
            abort(404);
        }
    }

    /**
     * Update harga (koin/pembayaran)
     */
    public function updateAll(Request $request)
    {
        // Update harga koin
        if ($request->has('koin')) {
            foreach ($request->koin as $id => $harga) {
                $koin = HargaKoin::find($id);
                if ($koin) {
                    $koin->harga = $harga;
                    $koin->save();
                }
            }
        }

        // Update harga pembayaran
        if ($request->has('pembayaran')) {
            foreach ($request->pembayaran as $id => $harga) {
                $pembayaran = HargaPembayaran::find($id);
                if ($pembayaran) {
                    $pembayaran->harga = $harga;
                    $pembayaran->save();
                }
            }
        }

        return response()->json(['success' => true]);
    }
}
