<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Periksa apakah pengguna sudah login dan statusnya nonaktif
        if (Auth::check() && Auth::user()->status === 'nonaktif') {
            // Logout pengguna
            Auth::logout();
            
            // Invalidasi sesi
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirect ke halaman login dengan pesan error
            return redirect()->route('superadmin.login')->with('error', 'Akun Anda telah dibekukan. Silakan hubungi administrator.');
        }
        
        return $next($request);
    }
}