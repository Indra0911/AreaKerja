<?php

namespace App\Http\Controllers\Auth\Finance;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;


class RegisterController extends Controller
{
    public function showAdminForm()
    {
        return view('auth.finance.register');
    }

    /**
     * Proses registrasi Admin
     */
    public function registerFinance(Request $request)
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
            'username' => strtolower($request->username),
            'email'    => $request->email,
            'no_tlp'   => $request->no_tlp,
            'password' => Hash::make($request->password),
            'role'     => 'finance',
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('finance.register')
            ->with('success', 'Akun Admin berhasil dibuat. Silakan login.');
    }
}
