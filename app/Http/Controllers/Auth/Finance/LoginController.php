<?php

namespace App\Http\Controllers\Auth\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.finance.login');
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

        // Auth attempt
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'finance') {
                return redirect()->intended(route('finance.dashboard'));
            }

            return redirect()->intended(route('finance.dashboard'));
        }

        return back()->withErrors([
            'password' => 'Kata Sandi Yang Anda Masukan Salah.',
        ])->onlyInput('Password');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('finance.login');
    }
}
