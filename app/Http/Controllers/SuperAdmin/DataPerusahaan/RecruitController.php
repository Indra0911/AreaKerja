<?php

namespace App\Http\Controllers\SuperAdmin\DataPerusahaan;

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

class RecruitController extends Controller
{
    /**
     * Tampilkan daftar recruitment
     */
    public function index(Request $request)
    {
        $query = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'skill',
        ])->where('kategori', 'recruitment'); // hanya recruitment

        // 🔍 Pencarian nama pelamar atau nama user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelamar', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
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
        $recruits = $query->paginate(10);

        // 🔁 Daftar kota unik dari recruitment
        $kotaList = AlamatPelamar::whereHas('pelamar', function ($q) {
                $q->where('kategori', 'recruitment');
            })
            ->selectRaw('LOWER(kota) as kota')
            ->distinct()
            ->pluck('kota')
            ->map(fn ($kota) => Str::title($kota))
            ->sort()
            ->values();

        return view('superadmin.dataperusahaan.recruitment.index', compact('recruits', 'kotaList'));
    }

    /**
     * Detail recruitment
     */
    public function show($id)
    {
        $recruit = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->where('kategori', 'recruitment')->findOrFail($id);
        
        return view('superadmin.dataperusahaan.recruitment.detail', compact('recruit'));
    }
 
    /**
     * Form edit recruitment
     */
    public function edit($id)
    {
        $recruit = Pelamar::with([
            'user',
            'alamatPelamar',
            'riwayatPendidikan',
            'pengalamanOrganisasi',
            'pengalamanKerja',
            'skill',
            'socialMediaPelamar'
        ])->where('kategori', 'recruitment')->findOrFail($id);
        
        return view('superadmin.dataperusahaan.recruitment.edit', compact('recruit'));
    }

    /**
     * Update recruitment
     */
    public function update(Request $request, $id)
    {
        $pelamar = Pelamar::where('kategori', 'recruitment')->findOrFail($id);
        $user = $pelamar->user;
     
        $request->validate([
            // Data User
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            
            // Data Pelamar
            'nama_pelamar' => 'required|string|max:255',
            'deskripsi_diri' => 'nullable|string',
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
                'kategori'       => 'recruitment', 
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
            return redirect()->route('sa.dtcompeny.recruit.index')
                ->with('success', 'Recruitment berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back() 
                ->withInput()
                ->with('error', 'Gagal memperbarui recruitment: ' . $e->getMessage());
        }
    }

    /**
     * Hapus recruitment
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $pelamar = Pelamar::where('kategori', 'recruitment')->with('user')->findOrFail($id);
            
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
            
            return redirect()->route('sa.dtcompeny.recruit.index')
                ->with('success', 'Recruitment berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()->with('error', 'Gagal menghapus recruitment: ' . $e->getMessage());
        }
    }

    /**
     * Cetak CV Recruitment
     */
   
}