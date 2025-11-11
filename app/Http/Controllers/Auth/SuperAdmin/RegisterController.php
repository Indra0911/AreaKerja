<?php

namespace App\Http\Controllers\Auth\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi Admin
     */
    public function showSuperAdminForm()
    {
        return view('auth.superadmin.register');
    }

    /**
     * Proses registrasi Admin
     */
    public function registerSuperAdmin(Request $request)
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
            'password'   => 'Kata sandi harus memiliki minimal 6 karakter.',
        ]);

        // Simpan data user baru
        User::create([
            'username' => strtolower($request->username),
            'email'    => $request->email,
            'no_tlp'   => $request->no_tlp,
            'password' => Hash::make($request->password),
            'role'     => 'superadmin',
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('superadmin.register')
            ->with('success', 'Akun Super Admin berhasil dibuat. Silakan login.');
    }
}
