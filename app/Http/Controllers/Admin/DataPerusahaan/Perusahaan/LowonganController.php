<?php

namespace App\Http\Controllers\Admin\DataPerusahaan\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\LowonganPerusahaan;
use App\Models\PaketLowongan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LowonganController extends Controller
{

    public function show($id)
    {
        $lowongan = LowonganPerusahaan::with(['perusahaan', 'paket'])->findOrFail($id);
        $perusahaan = $lowongan->perusahaan;

        return view('admin.dataperusahaan.perusahaan.showlowongan', compact('lowongan', 'perusahaan'));
    }
}
