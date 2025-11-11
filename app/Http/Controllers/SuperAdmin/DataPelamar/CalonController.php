<?php

namespace App\Http\Controllers\Superadmin\Datapelamar;

use App\Http\Controllers\Controller;
use App\Models\Pelamar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CalonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
   
    {
        $query = Pelamar::with(['alamatPelamar', 'riwayatPendidikan', 'skill', 'user'])
                        ->where('kategori', 'calon kandidat');
    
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
    
        return view('superadmin.datapelamar.calonkandidat.index', compact('pelamars'));
    }
    



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('superadmin.datapelamar.calonkandidat.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelamar' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'mulai_pelatihan' => 'required|date',
            'selesai_pelatihan' => 'required|date|after_or_equal:mulai_pelatihan',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();
            
            // Handle upload foto
            $imgPath = null;
            if ($request->hasFile('img_profile')) {
                $imgPath = $request->file('img_profile')->store('profile_images', 'public');
            }
            
            // Generate username dari nama pelamar
            $username = strtolower(str_replace(' ', '', $request->nama_pelamar)) . rand(100, 999);
            
            // Generate email dari username
            $email = $username . '@example.com';
            
            // Generate password random
            $password = 'password123'; // Atau gunakan Str::random(8)
            
            // Buat user terlebih dahulu
            $user = User::create([
                'username' => $username,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'pelamar',
                'verified' => true,
            ]);
            
            // Buat pelamar dengan kategori 'calon kandidat' dan hubungkan ke user
            Pelamar::create([
                'user_id' => $user->id,
                'nama_pelamar' => $request->nama_pelamar,
                'divisi' => $request->divisi,
                'mulai_pelatihan' => $request->mulai_pelatihan,
                'selesai_pelatihan' => $request->selesai_pelatihan,
                'img_profile' => $imgPath,
                'kategori' => 'calon kandidat',
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('sa.cadat.index')
                ->with('success', 'Calon kandidat berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // hapus foto kalau sudah sempat terupload
            if (!empty($imgPath)) {
                Storage::disk('public')->delete($imgPath);
            }
            
            return back()
                ->withInput()
                ->with('error', 'Gagal menambah calon kandidat: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $cadat = Pelamar::with('user')
            ->where('kategori', 'calon kandidat')
            ->findOrFail($id);
            
        return view('superadmin.datapelamar.calonkandidat.penentu', compact('cadat'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cadat = Pelamar::with('user')
            ->where('kategori', 'calon kandidat')
            ->findOrFail($id);
            
        return view('superadmin.datapelamar.calonkandidat.edit', compact('cadat'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $cadat = Pelamar::with('user')
            ->where('kategori', 'calon kandidat')
            ->findOrFail($id);
        
        $request->validate([
            // Data User
            'username' => 'required|string|max:255|unique:users,username,' . $cadat->user->id,
            'email' => 'required|email|unique:users,email,' . $cadat->user->id,
            'password' => 'nullable|string|min:6',
            
            // Data Pelamar
            'nama_pelamar' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'mulai_pelatihan' => 'required|date',
            'selesai_pelatihan' => 'required|date|after_or_equal:mulai_pelatihan',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();
            
            // Handle upload foto
            if ($request->hasFile('img_profile')) {
                if ($cadat->img_profile) {
                    Storage::disk('public')->delete($cadat->img_profile);
                }
                $imgPath = $request->file('img_profile')->store('profile_images', 'public');
                $cadat->img_profile = $imgPath;
            }
            
            // Update data user
            $userData = [
                'username' => $request->username,
                'email' => $request->email,
            ];
            
            // Update password jika diisi
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            
            $cadat->user->update($userData);
            
            // Update pelamar
            $cadat->update([
                'nama_pelamar' => $request->nama_pelamar,
                'divisi' => $request->divisi,
                'mulai_pelatihan' => $request->mulai_pelatihan,
                'selesai_pelatihan' => $request->selesai_pelatihan,
            ]);
            
            DB::commit();
            
            return redirect()
                ->route('sa.cadat.show', $cadat->id)
                ->with('success', 'Data calon kandidat berhasil diperbarui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui calon kandidat: ' . $e->getMessage());
        }
    }

    /**
     * Update status calon kandidat (lulus/gugur)
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $id)
    {
        $cadat = Pelamar::with('user')
            ->where('kategori', 'calon kandidat')
            ->findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:lulus,gugur',
        ]);
        
        try {
            // Update kategori berdasarkan status
            $kategori = $request->status == 'lulus' ? 'kandidat aktif' : 'pelamar';
            
            $cadat->update([
                'kategori' => $kategori,
            ]);
            
            $message = $request->status == 'lulus' ? 'Calon kandidat dinyatakan lulus.' : 'Calon kandidat dinyatakan gugur.';
            
            return redirect()
                ->route('sa.cadat.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal mengubah status calon kandidat: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $cadat = Pelamar::with('user')
                ->where('kategori', 'calon kandidat')
                ->findOrFail($id);
            
            // Hapus foto profil
            if ($cadat->img_profile) {
                Storage::disk('public')->delete($cadat->img_profile);
            }
            
            // Hapus user terlebih dahulu (akan otomatis cascade delete ke pelamar jika ada constraint)
            $cadat->user->delete();
            
            // Hapus pelamar 
            $cadat->delete();
            
            DB::commit();
            
            return redirect()
                ->route('sa.cadat.index')
                ->with('success', 'Data calon kandidat berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Gagal menghapus calon kandidat: ' . $e->getMessage());
        }
    }
}