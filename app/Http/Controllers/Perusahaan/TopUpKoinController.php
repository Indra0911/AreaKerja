<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HargaKoin;

class TopUpKoinController extends Controller
{
    public function index()
    {
        $HargaKoins = HargaKoin::all();

        return view('perusahaan.koin.index', compact('HargaKoins'));
    }
}
