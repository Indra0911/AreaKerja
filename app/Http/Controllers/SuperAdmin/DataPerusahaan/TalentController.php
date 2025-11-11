<?php

namespace App\Http\Controllers\SuperAdmin\DataPerusahaan;

use App\Http\Controllers\Controller;
use App\Models\TalentHunter;
use App\Models\Perusahaan;
use App\Models\AlamatPerusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TalentController extends Controller
{
    /** 
     * Display a listing of the talent hunters.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Query dasar dengan relasi lengkap
        $query = TalentHunter::with(['perusahaan.user', 'perusahaan.alamats'])
            ->whereHas('perusahaan'); // Only include TalentHunters with Perusahaan
        
        // Filter pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('perusahaan', function($q) use ($search) {
                $q->where('namaPerusahaan', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('email', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Pagination dengan 10 data per halaman
        $talentHunters = $query->latest()->paginate(10);
        
        return view('superadmin.dataperusahaan.talenthunter.index', compact('talentHunters'));
    }

    /**
     * Show the form for creating a new talent hunter.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('superadmin.dataperusahaan.talenthunter.create');
    }

    /**
     * Store a newly created talent hunter in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input sesuai form
        $request->validate([
            // Data Perusahaan
            'namaPerusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'no_tlp' => 'required|string',
            'deskripsi' => 'nullable|string',
            'pengalaman_kerja' => 'nullable|string',
            
            // Data Talent Hunter
            'posisi' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'gaji_awal' => 'required|numeric|min:0',
            'gaji_akhir' => 'required|numeric|gte:gaji_awal',
        ]);
    
        try {
            DB::beginTransaction();
    
            // 1. Buat User baru
            $user = User::create([
                'username' => $request->email, // Gunakan email sebagai username
                'email' => $request->email,
                'no_tlp' => $request->no_tlp,
                'password' => Hash::make('password123'), // Password default
                'role' => 'perusahaan',
                'verified' => true,
                'status' => 'aktif',
            ]);
    
            // 2. Buat Perusahaan baru - hanya field yang ada di form
            $perusahaan = Perusahaan::create([
                'user_id' => $user->id,
                'namaPerusahaan' => $request->namaPerusahaan,
                'jenisPerusahaan' => 'Talent Hunter', // Default jenis perusahaan
                'teleponPerusahaan' => $request->no_tlp,
                'deskripsi' => $request->deskripsi, // Sesuai dengan form
                'culture' => $request->pengalaman_kerja, // Sesuai dengan form
                'img_profile' => 'blank.png', // Default image
            ]);
    
            // 3. Buat Alamat Perusahaan baru
            AlamatPerusahaan::create([
                'perusahaan_id' => $perusahaan->id,
                'label' => 'Kantor Pusat',
                'desa' => '-',
                'kecamatan' => '-',
                'kota' => '-',
                'provinsi' => '-',
                'kode_pos' => '-',
                'detail' => $request->alamat,
                'utama' => true,
            ]);
    
            // 4. Buat Talent Hunter baru - hanya field yang ada di form
            $talentHunter = TalentHunter::create([
                'perusahaan_id' => $perusahaan->id, // Ensure this is set
                'alamat' => $request->alamat,
                'posisi' => $request->posisi,
                'gender' => $request->gender,
                'gaji_awal' => $request->gaji_awal,
                'gaji_akhir' => $request->gaji_akhir,
            ]);
    
            DB::commit();
    
            return redirect()->route('sa.dtcompeny.talenthunter.index')
                             ->with('success', 'Data Talent Hunter berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log error untuk debugging
            
            
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified talent hunter.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Cari talent hunter berdasarkan ID dengan relasi lengkap
        $talentHunter = TalentHunter::with([
            'perusahaan.user', 
            'perusahaan.alamats'
        ])->findOrFail($id);
        
        return view('superadmin.dataperusahaan.talenthunter.detail', compact('talentHunter'));
    }

    /**
     * Show the form for editing the specified talent hunter.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // Cari talent hunter berdasarkan ID dengan relasi lengkap
        $talentHunter = TalentHunter::with([
            'perusahaan.user', 
            'perusahaan.alamats'
        ])->findOrFail($id);
        
        return view('superadmin.dataperusahaan.talenthunter.edit', compact('talentHunter'));
    }

    /**
     * Update the specified talent hunter in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Cari talent hunter berdasarkan ID
        $talentHunter = TalentHunter::findOrFail($id);
        
        // Validasi input
        $request->validate([
            // Data Perusahaan
            'namaPerusahaan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $talentHunter->perusahaan->user_id,
            'no_tlp' => 'required|string',
            'deskripsi' => 'nullable|string',
            'pengalaman_kerja' => 'nullable|string',
            
            // Data Talent Hunter
            'posisi' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'gaji_awal' => 'required|numeric|min:0',
            'gaji_akhir' => 'required|numeric|gte:gaji_awal',
        ]);

        try {
            DB::beginTransaction();

            // 1. Update User
            $user = User::find($talentHunter->perusahaan->user_id);
            $user->update([
                'username' => $request->email,
                'email' => $request->email,
                'no_tlp' => $request->no_tlp,
            ]);

            // 2. Update Perusahaan
            $perusahaan = Perusahaan::find($talentHunter->perusahaan_id);
            $perusahaan->update([
                'namaPerusahaan' => $request->namaPerusahaan,
                'teleponPerusahaan' => $request->no_tlp,
                'deskripsi' => $request->deskripsi, // Sesuai dengan form
                'culture' => $request->pengalaman_kerja, // Sesuai dengan form
            ]);

            // 3. Update Alamat Perusahaan (alamat utama)
            $alamat = AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)
                                       ->where('utama', true)
                                       ->first();
            
            if ($alamat) {
                $alamat->update([
                    'detail' => $request->alamat,
                ]);
            } else {
                // Jika tidak ada alamat utama, buat baru
                AlamatPerusahaan::create([
                    'perusahaan_id' => $perusahaan->id,
                    'label' => 'Kantor Pusat',
                    'desa' => '-',
                    'kecamatan' => '-',
                    'kota' => '-',
                    'provinsi' => '-',
                    'kode_pos' => '-',
                    'detail' => $request->alamat,
                    'utama' => true,
                ]);
            }

            // 4. Update Talent Hunter
            $talentHunter->update([
                'alamat' => $request->alamat,
                'posisi' => $request->posisi,
                'gender' => $request->gender,
                'gaji_awal' => $request->gaji_awal,
                'gaji_akhir' => $request->gaji_akhir,
            ]);

            DB::commit();

            return redirect()->route('sa.dtcompeny.talenthunter.index')
                             ->with('success', 'Data Talent Hunter berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified talent hunter from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Cari talent hunter berdasarkan ID
            $talentHunter = TalentHunter::findOrFail($id);
            
            // Hapus talent hunter
            $talentHunter->delete();
            
            // Cek apakah perusahaan masih memiliki talent hunter lain
            $hasOtherTalentHunters = TalentHunter::where('perusahaan_id', $talentHunter->perusahaan_id)->exists();
            
            // Jika tidak ada talent hunter lain, hapus juga perusahaan, user, dan alamatnya
            if (!$hasOtherTalentHunters) {
                $perusahaan = Perusahaan::find($talentHunter->perusahaan_id);
                $userId = $perusahaan->user_id;
                
                // Hapus alamat perusahaan
                AlamatPerusahaan::where('perusahaan_id', $perusahaan->id)->delete();
                
                // Hapus perusahaan
                $perusahaan->delete();
                
                // Hapus user
                User::find($userId)->delete();
            }

            DB::commit();

            return redirect()->route('sa.dtcompeny.talenthunter.index')
                             ->with('success', 'Data Talent Hunter berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}