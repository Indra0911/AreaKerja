<?php

namespace App\Http\Controllers\Auth\Publik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Form register Pelamar
    public function showPelamarForm()
    {
        return view('auth.publik.register.pelamar');
    }

    // Form register Perusahaan
    public function showPerusahaanForm()
    {
        return view('auth.publik.register.perusahaan');
    }

    // Proses register Pelamar
    public function registerPelamar(Request $request)
    {
        $request->validate([
            'username'  => 'required|string|max:255|unique:users,username',
            'email'     => 'required|string|email|max:255|unique:users,email',
            'no_tlp'    => 'nullable|string|max:20|unique:users,no_tlp',
            'password'  => 'required|string|min:6',

        ], [
            'username.unique' => 'Nama pengguna sudah digunakan, silakan pilih yang lain.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_tlp.unique' => 'Nomor telepon sudah terdaftar.',
            'password.min' => 'Password minimal harus 6 karakter.',
        ]);

        User::create([
            'username' => strtolower($request->username),
            'email'     => $request->email,
            'no_tlp'    => $request->no_tlp,
            'password'  => Hash::make($request->password),
            'role'      => 'pelamar',
        ]);

        return redirect()->route('publik.register.pelamar')
            ->with('success', 'Akun Pelamar berhasil dibuat. Silakan login.');
    }

    // Proses register Perusahaan
    public function registerPerusahaan(Request $request)
    {
        $request->validate([
            'username'  => 'required|string|max:255|unique:users,username',
            'email'     => 'required|string|email|max:255|unique:users,email',
            'no_tlp'    => 'nullable|string|max:20|unique:users,no_tlp',
            'password' => 'required|string|min:6',

        ], [
            'username.unique' => 'Nama perusahaan sudah digunakan, silakan pilih yang lain.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_tlp.unique' => 'Nomor telepon sudah terdaftar.',
            'password.min' => 'Password minimal harus 6 karakter.',
             


        ]);

        User::create([
            'username' => strtolower($request->username),
            'email'     => $request->email,
            'no_tlp'    => $request->no_tlp,
            'password'  => Hash::make($request->password),
            'role'      => 'perusahaan',
        ]);

        return redirect()->route('publik.register.perusahaan')
            ->with('success', 'Akun Perusahaan berhasil dibuat. Silakan login.');
    }
}
