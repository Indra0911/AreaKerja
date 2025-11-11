<?php
namespace App\Http\Controllers\SuperAdmin\DataPelamar;

use App\Models\User;
use App\Models\Skill;
use App\Models\Pelamar;
use Illuminate\Http\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\AlamatPelamar;
use App\Models\PengalamanKerja;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\RiwayatPendidikan;
use App\Models\SocialMediaPelamar;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PengalamanOrganisasi;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KandidatController extends Controller
{
    /**
     * Tampilkan daftar kandidat
     */
    public function index(Request $request)
{
    $query = Pelamar::with([
        'user',
        'alamatPelamar',
        'riwayatPendidikan',
        'skill',
    ])->where('kategori', 'kandidat aktif'); // hanya kandidat aktif

    // 🔍 Pencarian nama pelamar atau nama user
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nama_pelamar', 'like', "%{$search}%")
              ->orWhereHas('user', function ($userQuery) use ($search) {
                  // Ubah 'name' sesuai kolom nama di tabel users Kakak
                  $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
              });
        });
    }

    // 🔎 Filter berdasarkan kota (opsional)
    if ($request->filled('kota')) {
        $query->whereHas('alamatPelamar', function ($q) use ($request) {
            $q->whereRaw('LOWER(kota) = ?', [strtolower($request->kota)]);
        });
    }

    // Ambil data dengan pagination biar ringan
    $kandidats = $query->paginate(10);

    // 🔁 Daftar kota unik dari kandidat aktif
    $kotaList = AlamatPelamar::whereHas('pelamar', function ($q) {
            $q->where('kategori', 'kandidat aktif');
        })
        ->selectRaw('LOWER(kota) as kota')
        ->distinct()
        ->pluck('kota')
        ->map(fn ($kota) => Str::title($kota))
        ->sort()
        ->values();

    return view('superadmin.datapelamar.kandidat.index', compact('kandidats', 'kotaList'));
}


    /**
     * Form tambah kandidat
     */
    public function create()
    {
        // Hanya ambil kandidat aktif sebagai referensi
        $kandidats = Pelamar::where('kategori', 'kandidat aktif')->get();
        return view('superadmin.datapelamar.kandidat.create', compact('kandidats'));
    }

    /**
     * Simpan kandidat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            // Data User
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            
            // Data Pelamar
            'nama_pelamar' => 'required|string|max:255',
            'deskripsi_diri' => 'nullable|string', // Tambahkan validasi untuk deskripsi_diri
            'gender' => 'required|in:laki-laki,perempuan', // Sesuai enum di database (huruf kecil)
            'teleponPelamar' => 'nullable|string|max:13',
            'tanggal_lahir' => 'nullable|date',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
            // Data Alamat
            'alamat' => 'nullable|array',
            'alamat.label' => 'nullable|string|max:100',
            'alamat.provinsi' => 'nullable|string|max:100',
            'alamat.kota' => 'nullable|string|max:100',
            'alamat.kecamatan' => 'nullable|string|max:100',
            'alamat.desa' => 'nullable|string|max:100',
            'alamat.kode_pos' => 'nullable|string|max:10',
            'alamat.detail' => 'nullable|string',
            
            // Data Pendidikan
            'pendidikan' => 'nullable|array',
            'pendidikan.*.pendidikan' => 'nullable|string|max:100',
            'pendidikan.*.jurusan' => 'nullable|string|max:100',
            'pendidikan.*.asal_pendidikan' => 'nullable|string|max:100',
            'pendidikan.*.tahun_awal' => 'nullable|string|max:4',
            'pendidikan.*.tahun_akhir' => 'nullable|string|max:4',
             
            // Data Organisasi
            'organisasi' => 'nullable|array',
            'organisasi.*.nama_organisasi' => 'nullable|string|max:100', // Sesuai field di database
            'organisasi.*.jabatan' => 'nullable|string|max:100',
            'organisasi.*.tahun_awal' => 'nullable|string|max:4',
            'organisasi.*.tahun_akhir' => 'nullable|string|max:4',
            
            // Data Pengalaman Kerja
            'pengalaman_kerja.*.nullable|array',
            'pengalaman_kerja.*.posisi_pekerjaan' => 'nullable|string|max:100', // Sesuai field di database
            'pengalaman_kerja.*.jabatan_pekerjaan' => 'nullable|string|max:100', // Sesuai field di database
            'pengalaman_kerja.*.nama_perusahaan' => 'nullable|string|max:100', // Sesuai field di database
            'pengalaman_kerja.*.tahun_awal' => 'nullable|string|max:4',
            'pengalaman_kerja.*.tahun_akhir' => 'nullable|string|max:4',
            'pengalaman_kerja.*.deskripsi' => 'nullable|string',
            
            // Data Skills
            'skills' => 'nullable|array',
            'skills.*.skill' => 'nullable|string|max:100',
            'skills.*.experience_level' => 'nullable|in:Pemula,Menengah,Ahli',
            
            // Data Media Sosial
            'media_sosial' => 'nullable|array',
            'media_sosial.instagram' => 'nullable|string|max:100',
            'media_sosial.linkedin' => 'nullable|string|max:100',
            'media_sosial.website' => 'nullable|url|max:255',
            'media_sosial.twitter' => 'nullable|string|max:100',
        ]);

        try {
            DB::beginTransaction();
            
            // Handle upload foto
            $imgPath = null;
            if ($request->hasFile('img_profile')) {
                $imgPath = $request->file('img_profile')->store('profile_images', 'public');
            }
            
            // Buat user
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'pelamar',
            ]);
            
            // Buat pelamar dengan kategori 'kandidat aktif'
            $pelamar = Pelamar::create([
                'user_id' => $user->id,
                'nama_pelamar' => $request->nama_pelamar,
                'deskripsi_diri' => $request->deskripsi_diri,
                'gender' => $request->gender,
                'teleponPelamar' => $request->teleponPelamar,
                'tanggal_lahir' => $request->tanggal_lahir,
                'img_profile' => $imgPath,
                'kategori' => 'kandidat aktif', // Diubah menjadi kandidat aktif
            ]);
            
            // Simpan alamat
            if ($request->filled('alamat')) {
                AlamatPelamar::create([
                    'pelamar_id' => $pelamar->id,
                    'label' => $request->alamat['label'] ?? 'Alamat Utama',
                    'provinsi' => $request->alamat['provinsi'],
                    'kota' => $request->alamat['kota'],
                    'kecamatan' => $request->alamat['kecamatan'],
                    'desa' => $request->alamat['desa'],
                    'kode_pos' => $request->alamat['kode_pos'],
                    'detail' => $request->alamat['detail'],
                ]);
            }
            
            // Simpan pendidikan
            if ($request->filled('pendidikan')) {
                foreach ($request->pendidikan as $pendidikan) {
                    if (!empty($pendidikan['pendidikan'])) {
                        RiwayatPendidikan::create([
                            'pelamar_id' => $pelamar->id,
                            'pendidikan' => $pendidikan['pendidikan'] ?? null,
                            'jurusan' => $pendidikan['jurusan'] ?? null,
                            'asal_pendidikan' => $pendidikan['asal_pendidikan'] ?? null,
                            'tahun_awal' => $pendidikan['tahun_awal'] ?? null,
                            'tahun_akhir' => $pendidikan['tahun_akhir'] ?? null,
                        ]);                        
                    }
                }
            }
            
            // Simpan organisasi
            if ($request->filled('organisasi')) {
                foreach ($request->organisasi as $organisasi) {
                    if (!empty($organisasi['nama_organisasi'])) { // Sesuai field di database
                        PengalamanOrganisasi::create([
                            'pelamar_id' => $pelamar->id,
                            'nama_organisasi' => $organisasi['nama_organisasi'] ?? null,
                            'jabatan' => $organisasi['jabatan'] ?? null,   // kasih fallback biar aman
                            'tahun_awal' => $organisasi['tahun_awal'] ?? null,
                            'tahun_akhir' => $organisasi['tahun_akhir'] ?? null,
                            'deskripsi' => $organisasi['deskripsi'] ?? null,
                        ]);                        
                    }
                }
            }
            
            // Simpan pengalaman kerja
            if ($request->filled('pengalaman_kerja')) {
                foreach ($request->pengalaman_kerja as $kerja) {
                    if (!empty($kerja['posisi_pekerjaan'])) { // Sesuai field di database
                        PengalamanKerja::create([
                            'pelamar_id' => $pelamar->id,
                            'posisi_pekerjaan' => $kerja['posisi_pekerjaan'], // Sesuai field di database
                            'jabatan_pekerjaan' => $kerja['jabatan_pekerjaan'] ?? null, // Sesuai field di database
                            'nama_perusahaan' => $kerja['nama_perusahaan'] ?? null, // Sesuai field di database
                            'tahun_awal' => $kerja['tahun_awal'] ?? null,
                            'tahun_akhir' => $kerja['tahun_akhir'] ?? null,
                            'deskripsi' => $kerja['deskripsi'] ?? null,
                        ]);
                    }
                }
            }
            
            // Simpan skills
            if ($request->filled('skills')) {
                foreach ($request->skills as $skill) {
                    if (!empty($skill['skill'])) {
                        Skill::create([
                            'pelamar_id' => $pelamar->id,
                            'skill' => $skill['skill'] ?? null,
                            'experience_level' => $skill['experience_level'] ?? null,
                        ]);
                    }
                }
            }
            
            // Simpan media sosial
            if ($request->filled('media_sosial')) {
                $mediaSosial = $request->media_sosial;
                if (!empty(array_filter($mediaSosial))) {
                    SocialMediaPelamar::create([
                        'pelamar_id' => $pelamar->id,
                        'instagram' => $mediaSosial['instagram'] ?? null,
                        'linkedin' => $mediaSosial['linkedin'] ?? null,
                        'website' => $mediaSosial['website'] ?? null,
                        'twitter' => $mediaSosial['twitter'] ?? null,
                    ]);
                }
            }
            
            DB::commit();
            
            return redirect()
            ->route('sa.datapelamar.kandidat.index')
            ->withSuccess('Kandidat berhasil ditambahkan.');
        
        } catch (\Exception $e) {
            DB::rollBack();
            
            if (!empty($imgPath)) {
                Storage::disk('public')->delete($imgPath);
            }
            
            dd($e->getMessage(), $e->getTraceAsString());
        }
    }

    /**
     * Detail kandidat
     */
    public function show($id)
    {
        $kandidat = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->where('kategori', 'kandidat aktif')->findOrFail($id); // Filter kandidat aktif
        
        return view('superadmin.datapelamar.kandidat.detail', compact('kandidat'));
    }
 
    /**
     * Form edit kandidat
     */
    public function edit($id)
    {
        $kandidat = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->where('kategori', 'kandidat aktif')->findOrFail($id); // Filter kandidat aktif
        
        return view('superadmin.datapelamar.kandidat.edit', compact('kandidat'));
    }

    /**
     * Update kandidat
     */
    public function update(Request $request, $id)
    {
        $pelamar = Pelamar::where('kategori', 'kandidat aktif')->findOrFail($id); // Filter kandidat aktif
        $user = $pelamar->user;
     
        $request->validate([
            // Data User
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            
            // Data Pelamar
            'nama_pelamar' => 'required|string|max:255',
            'deskripsi_diri' => 'nullable|string', // Tambahkan validasi untuk deskripsi_diri
            'gender' => 'required|in:laki-laki,perempuan',
            'teleponPelamar' => 'nullable|string|max:13',
            'tanggal_lahir' => 'nullable|date',
            'img_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
            // Data Alamat
            'alamat' => 'nullable|array',
            'alamat.label' => 'nullable|string|max:100',
            'alamat.provinsi' => 'nullable|string|max:100',
            'alamat.kota' => 'nullable|string|max:100',
            'alamat.kecamatan' => 'nullable|string|max:100',
            'alamat.desa' => 'nullable|string|max:100',
            'alamat.kode_pos' => 'nullable|string|max:10',
            'alamat.detail' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // ============ FOTO PROFIL ============
            if ($request->hasFile('img_profile')) {
                if ($pelamar->img_profile) {
                    Storage::disk('public')->delete($pelamar->img_profile);
                }
                $imgPath = $request->file('img_profile')->store('profile_images', 'public');
                $pelamar->img_profile = $imgPath;
            }

            // ============ USER ============
            $userData = [
                'username' => $request->username,
                'email'    => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $user->update($userData);

            // ============ PELAMAR ============
            $pelamar->update([
                'nama_pelamar'   => $request->nama_pelamar,
                'deskripsi_diri' => $request->deskripsi_diri,
                'gender'         => $request->gender,
                'teleponPelamar' => $request->teleponPelamar,
                'tanggal_lahir'  => $request->tanggal_lahir,
                // Tetap pertahankan kategori sebagai kandidat aktif
                'kategori'       => 'kandidat aktif', 
            ]);

            // ============ ALAMAT ============
            if ($request->filled('alamat')) {
                $pelamar->alamatPelamar()->delete();
                AlamatPelamar::create([
                    'pelamar_id' => $pelamar->id,
                    'label'      => $request->alamat['label'] ?? 'Alamat Utama',
                    'provinsi'   => $request->alamat['provinsi'],
                    'kota'       => $request->alamat['kota'],
                    'kecamatan'  => $request->alamat['kecamatan'],
                    'desa'       => $request->alamat['desa'],
                    'kode_pos'   => $request->alamat['kode_pos'],
                    'detail'     => $request->alamat['detail'],
                ]);
            }

            // ============ PENGALAMAN KERJA ============
            if ($request->filled('pengalaman_kerja')) {
                $pelamar->pengalamanKerja()->delete();
                foreach ($request->pengalaman_kerja as $kerja) {
                    if (!empty($kerja['jabatan_pekerjaan']) || !empty($kerja['nama_perusahaan'])) {
                        $pelamar->pengalamanKerja()->create([
                            'jabatan_pekerjaan' => $kerja['jabatan_pekerjaan'] ?? null,
                            'nama_perusahaan'   => $kerja['nama_perusahaan'] ?? null,
                            'posisi_pekerjaan'  => $kerja['posisi_pekerjaan'] ?? null,
                            'tahun_awal'        => $kerja['tahun_awal'] ?? null,
                            'tahun_akhir'       => $kerja['tahun_akhir'] ?? null,
                            'deskripsi'         => $kerja['deskripsi'] ?? null,
                        ]);
                    }
                }
            }

            // ============ PENGALAMAN ORGANISASI ============
            if ($request->filled('organisasi')) {
                $pelamar->pengalamanOrganisasi()->delete();
                foreach ($request->organisasi as $org) {
                    $pelamar->pengalamanOrganisasi()->create([
                        'nama_organisasi' => $org['nama_organisasi'],
                        'jabatan'         => $org['jabatan'],
                        'tahun_awal'      => $org['tahun_awal'],
                        'tahun_akhir'     => $org['tahun_akhir'] ?? null,
                        'deskripsi'       => $org['deskripsi'] ?? null,
                    ]);
                }
            }

            // ============ RIWAYAT PENDIDIKAN ============
            if ($request->filled('pendidikan')) {
                $pelamar->riwayatPendidikan()->delete();
                foreach ($request->pendidikan as $pend) {
                    $pelamar->riwayatPendidikan()->create([
                        'pendidikan'      => $pend['pendidikan'],
                        'jurusan'         => $pend['jurusan'],
                        'asal_pendidikan' => $pend['asal_pendidikan'],
                        'tahun_awal'      => $pend['tahun_awal'],
                        'tahun_akhir'     => $pend['tahun_akhir'] ?? null,
                    ]);
                }
            }

            // ============ SKILLS ============
            if ($request->filled('skills')) {
                $pelamar->skill()->delete();
                foreach ($request->skills as $skill) {
                    $pelamar->skill()->create([
                        'skill'            => $skill['skill'],
                        'experience_level' => $skill['experience_level'] ?? null,
                    ]);
                }
            }

            if ($request->filled('media_sosial')) {
                $pelamar->socialMediaPelamar()->updateOrCreate(
                    ['pelamar_id' => $pelamar->id],
                    [
                        'instagram' => $request->media_sosial['instagram'] ?? null,
                        'linkedin'  => $request->media_sosial['linkedin'] ?? null,
                        'website'   => $request->media_sosial['website'] ?? null,
                        'twitter'   => $request->media_sosial['twitter'] ?? null,
                    ]
                );
            }
        
            DB::commit();
            return redirect()->route('sa.datapelamar.kandidat.index')
                ->with('success', 'Kandidat berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back() 
                ->withInput()
                ->with('error', 'Gagal memperbarui kandidat: ' . $e->getMessage());
        }
    }

    /**
     * Hapus kandidat
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $pelamar = Pelamar::where('kategori', 'kandidat aktif')->with('user')->findOrFail($id); // Filter kandidat aktif
            
            // Hapus foto profil
            if ($pelamar->img_profile) {
                Storage::disk('public')->delete($pelamar->img_profile);
            }
            
            // Hapus semua relasi
            $pelamar->alamatPelamar()->delete();
            $pelamar->riwayatPendidikan()->delete();
            $pelamar->pengalamanOrganisasi()->delete();
            $pelamar->pengalamanKerja()->delete();
            $pelamar->skill()->delete();
            $pelamar->socialMediaPelamar()->delete();
            
            // Hapus user dan pelamar
            $pelamar->user()->delete();
            $pelamar->delete();
            
            DB::commit();
            
            return redirect()->route('sa.datapelamar.kandidat.index')
                ->with('success', 'Kandidat berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Gagal menghapus kandidat: ' . $e->getMessage());
        }
    }

    public function cetakCV($id, $preview = false)
    {
        $kandidat = Pelamar::with([
            'user', 
            'alamatPelamar', 
            'riwayatPendidikan', 
            'pengalamanOrganisasi', 
            'pengalamanKerja', 
            'skill', 
            'socialMediaPelamar'
        ])->findOrFail($id);
        
        // Ambil gambar profil
        if ($kandidat->img_profile && Storage::disk('public')->exists($kandidat->img_profile)) {
            $fotoPath = Storage::disk('public')->url($kandidat->img_profile);
        } else {
            $fotoPath = asset('img/default-user.png');
        }

        // Set ukuran F4
        $pdf = PDF::loadView('superadmin.datapelamar.kandidat.cv', compact('kandidat', 'fotoPath'))
            ->setPaper([0, 0, 595, 935]);

        // Jika untuk preview → tampilkan di browser (stream)
        if (request()->has('preview')) {
            return $pdf->stream('CV_'.$kandidat->nama_pelamar.'.pdf');
        }

        // Jika bukan preview → unduh
        return $pdf->download('CV_'.$kandidat->nama_pelamar.'.pdf');
    }

   

}

 