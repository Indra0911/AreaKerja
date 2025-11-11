<?php

namespace App\Http\Controllers\Admin\DataPerusahaan\TalentHunter;

use App\Http\Controllers\Controller;
use App\Models\TalentHunter;
use Illuminate\Http\Request;

class TalentHunterController extends Controller
{
    public function index(Request $request)
    {
        // Query dasar dengan relasi lengkap
        $query = TalentHunter::with(['perusahaan.user', 'perusahaan.alamats']);

        // Filter pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('perusahaan', function ($q) use ($search) {
                $q->where('namaPerusahaan', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('email', 'like', '%' . $search . '%');
                    });
            });
        }

        // Pagination dengan 10 data per halaman
        $talentHunters = $query->latest()->paginate(10);

        return view('admin.dataperusahaan.talenthunter.index', compact('talentHunters'));
    }
}
