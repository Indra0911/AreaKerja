<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\User;
use App\Models\Admin;
use App\Models\Finance;
use App\Models\Pelamar;
use App\Models\Perusahaan;
use App\Models\Superadmin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AlamatPelamar;
use App\Models\AlamatPerusahaan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $tab = $request->tab ?? 'admin';
    
    // Tentukan role berdasarkan tab
    if ($tab == 'admin') {
        $roles = ['superadmin', 'admin', 'finance'];
        $kotaList = collect(); // Tidak ada filter kota di tab admin
    } else {
        $roles = ['perusahaan', 'pelamar'];

        // Ambil semua kota unik dari dua sumber
        $kotaPelamar = AlamatPelamar::whereHas('pelamar')
            ->selectRaw('LOWER(kota) as kota')
            ->distinct()
            ->pluck('kota');

        $kotaPerusahaan = AlamatPerusahaan::whereHas('perusahaan')
            ->selectRaw('LOWER(kota) as kota')
            ->distinct()
            ->pluck('kota');

        $kotaList = $kotaPelamar->merge($kotaPerusahaan)
            ->unique()
            ->map(fn($kota) => Str::title($kota))
            ->sort()
            ->values();
    }

    // Query user utama
    $query = User::whereIn('role', $roles)
        ->with(['admin', 'finance', 'pelamar.alamatPelamar', 'perusahaan.alamats', 'superadmin']);

    // 🔍 Filter pencarian (jika ada)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('username', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhereHas('pelamar', function ($pel) use ($search) {
                  $pel->where('nama_pelamar', 'like', "%{$search}%");
              });
        });
    }

    // 🏙️ Filter berdasarkan kota (hanya untuk tab company)
    if ($tab == 'company' && $request->filled('kota')) {
        $selectedKota = strtolower($request->kota);

        $query->where(function ($q) use ($selectedKota) {
            $q->whereHas('pelamar.alamatPelamar', function ($alamat) use ($selectedKota) {
                $alamat->whereRaw('LOWER(kota) = ?', [$selectedKota]);
            })
            ->orWhereHas('perusahaan.alamats', function ($alamat) use ($selectedKota) {
                $alamat->whereRaw('LOWER(kota) = ?', [$selectedKota]);
            });
        });
    }

    $users = $query->latest()->paginate(10);

    return view('superadmin.user.index', compact('users', 'kotaList'));
}

    


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = new User(); // objek kosong, ->exists = false
        return view('superadmin.user.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'nama_lengkap' => 'required|string|max:255',
            'role' => 'required|in:superadmin,admin,finance,perusahaan,pelamar',
            'provinsi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'detail_alamat' => 'required|string|max:255',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Upload gambar jika ada
        $imagePath = null;
        if ($request->hasFile('img_profile')) {
            $image = $request->file('img_profile');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('profile_images', $imageName, 'public');
        }

        // Gunakan transaksi untuk memastikan semua data tersimpan
        DB::beginTransaction();
        try {
            // Buat user baru
            $user = User::create([
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Buat record berdasarkan role
            $this->createRoleRecord($user, $request, $imagePath);

            DB::commit();
            return redirect()->route('sa.user.index')
                ->with('success', 'User berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            // Hapus gambar jika sudah terupload
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            return back()->withInput()
                ->with('error', 'Gagal membuat user: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $user = User::findOrFail($id);
    return view('superadmin.user.view', compact('user'));
}

    /** 
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Load relasi berdasarkan role
        switch ($user->role) {
            case 'admin':
                $user->load('admin');
                break;
            case 'finance':
                $user->load('finance');
                break;
            case 'pelamar':
                $user->load(['pelamar.alamatPelamar']);
                break;
            case 'perusahaan':
                $user->load(['perusahaan.alamats']);
                break;
            case 'superadmin':
                $user->load('superadmin');
                break;
        }

        return view('superadmin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'required|unique:users,username,' . $user->id,
            'nama_lengkap' => 'required|string|max:255',
            'role' => 'required|in:superadmin,admin,finance,perusahaan,pelamar',
            'provinsi' => 'required|string|max:255',
            'kota' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'detail_alamat' => 'required|string|max:255',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Gunakan transaksi untuk memastikan semua data tersimpan
        DB::beginTransaction();
        try {
            // Handle password jika diubah
            if ($request->filled('password')) {
                $request->validate([
                    'password' => 'min:8',
                ]);
                $user->password = Hash::make($request->password);
            }

            // Handle gambar jika diubah
            $imagePath = $user->getRoleRecord()->img_profile; // default gambar lama
            if ($request->hasFile('img_profile')) {
                // Hapus gambar lama
                if ($user->getRoleRecord()->img_profile) {
                    Storage::disk('public')->delete($user->getRoleRecord()->img_profile);
                }
            
                $image = $request->file('img_profile');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('profile_images', $imageName, 'public');
            }

            // Update user
            $user->email = $request->email;
            $user->username = $request->username;
            $user->role = $request->role;
            $user->save();

            // Update role record
            $this->updateRoleRecord($user, $request, $imagePath);

            DB::commit();
            return redirect()->route('sa.user.index')
                ->with('success', 'User berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    try {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus user: ' . $e->getMessage()
        ]);
    }
}


    /**
     * Helper method untuk membuat record berdasarkan role
     */
    private function createRoleRecord(User $user, Request $request, $imagePath)
    {
        switch ($request->role) {
            case 'admin':
                Admin::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                    'akses_kota' => $request->akses_kota ?? null,
                ]);
                break;

            case 'finance':
                Finance::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                ]);
                break;

            case 'pelamar':
                $pelamar = Pelamar::create([
                    'user_id' => $user->id,
                    'nama_pelamar' => $request->nama_lengkap,
                    'img_profile' => $imagePath,
                ]);
                
                // Buat alamat pelamar
                AlamatPelamar::create([
                    'pelamar_id' => $pelamar->id,
                    'label' => 'Alamat Utama', // Default label
                    'desa' => $request->desa ?? null,
                    'kecamatan' => $request->kecamatan,
                    'kota' => $request->kota,
                    'provinsi' => $request->provinsi,
                    'kode_pos' => $request->kode_pos,
                    'detail' => $request->detail_alamat,
                ]);
                break;

            case 'perusahaan':
                $perusahaan = Perusahaan::create([
                    'user_id' => $user->id,
                    'namaPerusahaan' => $request->nama_lengkap,
                    'img_profile' => $imagePath,
                ]);
                
                // Buat alamat perusahaan
                AlamatPerusahaan::create([
                    'perusahaan_id' => $perusahaan->id,
                    'label' => 'Kantor Utama', // Default label
                    'desa' => $request->desa ?? null,
                    'kecamatan' => $request->kecamatan,
                    'kota' => $request->kota,
                    'provinsi' => $request->provinsi,
                    'kode_pos' => $request->kode_pos,
                    'detail' => $request->detail_alamat,
                    'utama' => true, // Set sebagai alamat utama
                ]);
                break;

            case 'superadmin':
                Superadmin::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                ]);
                break;
        }
    }

    /**
     * Helper method untuk update record berdasarkan role
     */
    private function updateRoleRecord(User $user, Request $request, $imagePath)
    {
        $roleRecord = $user->getRoleRecord();
        
        switch ($user->role) {
            case 'admin':
                $roleRecord->update([
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                    'akses_kota' => $request->akses_kota ?? null,
                ]);
                break;

            case 'finance':
                $roleRecord->update([
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                ]);
                break;

            case 'pelamar':
                $roleRecord->update([
                    'nama_pelamar' => $request->nama_lengkap,
                    'img_profile' => $imagePath,
                ]);
                
                // Update atau buat alamat pelamar
                $alamatPelamar = AlamatPelamar::where('pelamar_id', $roleRecord->id)->first();
                
                if ($alamatPelamar) {
                    // Update alamat yang sudah ada
                    $alamatPelamar->update([
                        'desa' => $request->desa ?? null,
                        'kecamatan' => $request->kecamatan,
                        'kota' => $request->kota,
                        'provinsi' => $request->provinsi,
                        'kode_pos' => $request->kode_pos,
                        'detail' => $request->detail_alamat,
                    ]);
                } else {
                    AlamatPelamar::create([
                        'pelamar_id' => $roleRecord->id,
                        'label' => 'Alamat Utama',
                        'desa' => $request->desa ?? null,
                        'kecamatan' => $request->kecamatan,
                        'kota' => $request->kota,
                        'provinsi' => $request->provinsi,
                        'kode_pos' => $request->kode_pos,
                        'detail' => $request->detail_alamat,
                    ]);
                }
                
                break;

            case 'perusahaan':
                $roleRecord->update([
                    'namaPerusahaan' => $request->nama_lengkap,
                    'img_profile' => $imagePath,
                ]);
                
                // Update atau buat alamat perusahaan
                $alamatPerusahaan = AlamatPerusahaan::where('perusahaan_id', $roleRecord->id)->first();
                
                if ($alamatPerusahaan) {
                    // Update alamat yang sudah ada
                    $alamatPerusahaan->update([
                        'desa' => $request->desa ?? null,
                        'kecamatan' => $request->kecamatan,
                        'kota' => $request->kota,
                        'provinsi' => $request->provinsi,
                        'kode_pos' => $request->kode_pos,
                        'detail' => $request->detail_alamat,
                    ]);
                } else {
                    // Buat alamat baru jika belum ada
                    AlamatPerusahaan::create([
                        'perusahaan_id' => $roleRecord->id,
                        'label' => 'Kantor Utama',
                        'desa' => $request->desa ?? null,
                        'kecamatan' => $request->kecamatan,
                        'kota' => $request->kota,
                        'provinsi' => $request->provinsi,
                        'kode_pos' => $request->kode_pos,
                        'detail' => $request->detail_alamat,
                        'utama' => true,
                    ]);
                }
                break;

            case 'superadmin':
                $roleRecord->update([
                    'nama_lengkap' => $request->nama_lengkap,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kecamatan' => $request->kecamatan,
                    'desa' => $request->desa ?? null,
                    'kode_pos' => $request->kode_pos,
                    'detail_alamat' => $request->detail_alamat,
                    'img_profile' => $imagePath,
                ]);
                break;
        }
    }
}