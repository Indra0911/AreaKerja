<?php

namespace App\Http\Controllers\Admin\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Pelamar;
use Illuminate\Http\Request;

class CalonKandidatController extends Controller
{
    public function index(Request $request)
   
    {
        $query = Pelamar::with([
            'alamatPelamar', 
            'riwayatPendidikan', 
            'skill', 
            'user'
            ])->where('kategori', 'calon kandidat');
    
        // 🔍 Fitur pencarian: nama pelamar atau nama lengkap user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pelamar', 'like', "%{$search}%")
                ->orWhereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('username', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                });

            });
        }
    
        $pelamars = $query->paginate(10);
    
        return view('admin.pelamar.calonkandidat.index', compact('pelamars'));
    }
}
