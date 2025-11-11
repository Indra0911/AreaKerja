<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GantiSandiController extends Controller
{
    /**
     * Menampilkan halaman form ganti password
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('superadmin.pengaturan');
    }

    /**
     * Memproses permintaan ganti password
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed|min:8',
        ]);
        
        if (!Hash::check($request->old_password, Auth::user()->password)) {
            return back()->withErrors(['old_password' => 'Kata sandi lama tidak sesuai']);
        }
        
        

        // Update password
        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('sa.pengaturan.index')
            ->with('success', 'Password berhasil diperbarui');
    }
}