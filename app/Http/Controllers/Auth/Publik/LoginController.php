<?php

namespace App\Http\Controllers\Auth\Publik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.publik.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Cek apakah user ada di database
        $user = User::where('username', $request->username)->first();
        if (!$user) {
            return back()->with('need_register', true);
        }


        // Auth attempt pakai name
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'pelamar') {
                return redirect()->intended(route('publik.home'));
            } elseif ($user->role === 'perusahaan') {
                return redirect()->intended(route('perusahaan.dashboard'));
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'password' => 'Kata Sandi Yang Anda Masukan Salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('publik.home'));
    }
}
