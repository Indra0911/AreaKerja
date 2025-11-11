<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Superadmin;
use App\Models\Pelamar;
use App\Models\Perusahaan;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $superadmin = Superadmin::where('user_id', Auth::id())->first();
        
        // Hitung data untuk dashboard
        $pelamarCount = Pelamar::count();
        $perusahaanCount = Perusahaan::count();
        $adminCount = User::where('role', 'admin')->count();
        $superAdminCount = User::where('role', 'superadmin')->count();
        
        // Hitung persentase perubahan
        $pelamarGrowth = $this->calculateGrowth(Pelamar::class);
        $perusahaanGrowth = $this->calculateGrowth(Perusahaan::class);
        $adminGrowth = $this->calculateGrowth(User::class, 'admin');
        $superAdminGrowth = $this->calculateGrowth(User::class, 'superadmin');
        
        // Ambil data pelamar dan perusahaan baru (7 hari terakhir) dengan eager loading
        $pelamarBaru = Pelamar::with(['user' => function($query) {
                $query->select('id', 'email');
            }])
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $perusahaanBaru = Perusahaan::with(['user' => function($query) {
                $query->select('id', 'email');
            }])
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Statistik kategori pelamar
        $kategoriStats = [
            'pelamar' => Pelamar::where('kategori', 'pelamar')->count(),
            'calon kandidat' => Pelamar::where('kategori', 'calon kandidat')->count(),
            'kandidat aktif' => Pelamar::where('kategori', 'kandidat aktif')->count(),
            'kandidat nonaktif' => Pelamar::where('kategori', 'kandidat nonaktif')->count(),
        ];
        
        // Statistik status pengguna
        $userStats = [
            'aktif' => User::where('status', 'aktif')->count(),
            'nonaktif' => User::where('status', 'nonaktif')->count(),
        ];
        
        return view('superadmin.dashboard', compact(
            'superadmin',
            'pelamarCount',
            'perusahaanCount',
            'adminCount',
            'superAdminCount',
            'pelamarGrowth',
            'perusahaanGrowth',
            'adminGrowth',
            'superAdminGrowth',
            'pelamarBaru',
            'perusahaanBaru',
            'kategoriStats',
            'userStats'
        ));
    }
    
    /**
     * Menghitung pertumbuhan data dibanding bulan lalu
     */
    private function calculateGrowth($model, $role = null)
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        
        $query = $model::query();
        
        if ($role) {
            $query->where('role', $role);
        }
        
        $currentCount = (clone $query)->where('created_at', '>=', $currentMonth)->count();
        $lastCount = (clone $query)->whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        
        if ($lastCount == 0) {
            return $currentCount > 0 ? 100 : 0;
        }
        
        $growth = (($currentCount - $lastCount) / $lastCount) * 100;
        
        return round($growth, 1);
    }
}