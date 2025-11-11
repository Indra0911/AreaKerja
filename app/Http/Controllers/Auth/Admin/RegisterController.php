<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi Admin
     */
    public function showAdminForm()
    {
        return view('auth.admin.register');
    }

    /**
     * Proses registrasi Admin
     */
    public function registerAdmin(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'no_tlp'   => 'nullable|string|max:20|unique:users,no_tlp',
            'password' => 'required|string|min:6',
        ], [
            'username.unique' => 'Nama pengguna sudah digunakan, silakan pilih yang lain.',
            'email.unique'    => 'Email sudah terdaftar.',
            'no_tlp.unique'   => 'Nomor telepon sudah terdaftar.',
        ]);

        // Simpan data user baru
        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'no_tlp'   => $request->no_tlp,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('admin.register')
            ->with('success', 'Akun Admin berhasil dibuat. Silakan login.');
    }
}
