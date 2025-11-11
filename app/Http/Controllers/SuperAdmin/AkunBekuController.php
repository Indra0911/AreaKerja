<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelamar;
use App\Models\Perusahaan;
use App\Models\Finance;
use App\Models\Superadmin;
use Illuminate\Http\Request;

class AkunBekuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Search functionality
        if ($request->has('q') && $request->q != '') {
            $searchTerm = $request->q;
            $query->where(function($q) use ($searchTerm) {
                $q->where('username', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%');
            });
        }
        
        $users = $query->latest()->paginate(10);
        
        // Add address information to each user
        $users->getCollection()->transform(function ($user) {
            $user->alamat = $this->getUserAddress($user);
            $user->detail_info = $this->getUserDetailInfo($user);
            return $user;
        });
        
        return view('superadmin.akunfreeze.index', compact('users'));
    }
    
    /**
     * Get user address based on role (only province and city)
     */
    private function getUserAddress($user)
    {
        switch ($user->role) {
            case 'pelamar':
                $pelamar = Pelamar::where('user_id', $user->id)->first();
                if ($pelamar) {
                    $alamatPelamar = $pelamar->alamatPelamar()->first();
                    if ($alamatPelamar) {
                        return $alamatPelamar->kota . ', ' . $alamatPelamar->provinsi;
                    }
                }
                break;
                
            case 'perusahaan':
                $perusahaan = Perusahaan::where('user_id', $user->id)->first();
                if ($perusahaan) {
                    $alamatPerusahaan = $perusahaan->alamats()->first();
                    if ($alamatPerusahaan) {
                        return $alamatPerusahaan->kota . ', ' . $alamatPerusahaan->provinsi;
                    }
                }
                break;
                
            case 'finance':
                $finance = Finance::where('user_id', $user->id)->first();
                if ($finance) {
                    return $finance->kota . ', ' . $finance->provinsi;
                }
                break;
                
            case 'superadmin':
                $superadmin = Superadmin::where('user_id', $user->id)->first();
                if ($superadmin) {
                    return $superadmin->kota . ', ' . $superadmin->provinsi;
                }
                break;
        }
        
        return '-';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        
        // Get address information (only province and city)
        $user->alamat = $this->getUserAddress($user);
        
        // Get additional information based on role
        $user->detail_info = $this->getUserDetailInfo($user);
        
        return view('superadmin.akunfreeze.show', compact('user'));
    }
    
    /**
     * Get user detail information based on role
     */
    private function getUserDetailInfo($user)
    {
        switch ($user->role) {
            case 'pelamar':
                $pelamar = Pelamar::where('user_id', $user->id)->first();
                return $pelamar ? $pelamar : null;
                
            case 'perusahaan':
                $perusahaan = Perusahaan::where('user_id', $user->id)->first();
                return $perusahaan ? $perusahaan : null;
                
            case 'finance':
                $finance = Finance::where('user_id', $user->id)->first();
                return $finance ? $finance : null;
                
            case 'superadmin':
                $superadmin = Superadmin::where('user_id', $user->id)->first();
                return $superadmin ? $superadmin : null;
                
            default:
                return null;
        }
    }
    
    /**
     * Freeze the specified user account.
     */
    public function freeze(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'alasan_freeze_akun' => 'required|string|max:255'
        ]);
        
        // Update user status and reason
        $user->alasan_freeze_akun = $request->alasan_freeze_akun;
        $user->status = 'nonaktif';
        $user->save();
        
        return redirect()->route('sa.akunbeku.index')
                        ->with('success', 'Akun berhasil dibekukan.');
    }
    
    /**
     * Unfreeze the specified user account.
     */
    public function unfreeze(string $id)
    {
        $user = User::findOrFail($id);
        
        // Update user status and clear reason
        $user->alasan_freeze_akun = null;
        $user->status = 'aktif';
        $user->save();
        
        return redirect()->route('sa.akunbeku.index')
                        ->with('success', 'Akun berhasil diaktifkan kembali.');
    }

    /**
     * Remove the specified resource from storage.
     */
    /**
 * Remove the specified resource from storage.
 */
    public function destroy(string $id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Delete related data based on role
            switch ($user->role) {
                case 'pelamar':
                    $pelamar = Pelamar::where('user_id', $user->id)->first();
                    if ($pelamar) {
                        $pelamar->alamatPelamar()->delete();
                        $pelamar->riwayatPendidikan()->delete();
                        $pelamar->pengalamanOrganisasi()->delete();
                        $pelamar->pengalamanKerja()->delete();
                        $pelamar->skill()->delete();
                        if ($pelamar->socialMediaPelamar) {
                            $pelamar->socialMediaPelamar()->delete();
                        }
                        $pelamar->delete();
                    }
                    break;
                    
                case 'perusahaan':
                    $perusahaan = Perusahaan::where('user_id', $user->id)->first();
                    if ($perusahaan) {
                        $perusahaan->alamats()->delete();
                        $perusahaan->lowongans()->delete();
                        $perusahaan->delete();
                    }
                    break;
                    
                case 'finance':
                    $finance = Finance::where('user_id', $user->id)->first();
                    if ($finance) {
                        $finance->delete();
                    }
                    break;
                    
                case 'superadmin':
                    $superadmin = Superadmin::where('user_id', $user->id)->first();
                    if ($superadmin) {
                        $superadmin->delete();
                    }
                    break;
            }
            
            $user->delete();
            
            return redirect()->route('sa.akunbeku.index')
                            ->with('success', 'Akun berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('sa.akunbeku.index')
                            ->with('error', 'Gagal menghapus akun: ' . $e->getMessage());
        }
    }
}