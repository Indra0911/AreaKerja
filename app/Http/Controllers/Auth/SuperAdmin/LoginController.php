<?php

namespace App\Http\Controllers\Auth\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function ShowLoginForm()
    {
        return view('auth.superadmin.login');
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
            if ($user->role === 'superadmin') {
                return redirect()->route('sa.dashboard');
            }
        
            return redirect()->intended('/');
        }
        

        return back()->withErrors([
            'password' => 'Kata Sandi Yang Anda Masukan Salah.',
        ])->onlyInput('password');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('superadmin.login');
    }
}
