<?php

namespace App\Http\Controllers\Auth\Publik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ResetSandiController extends Controller
{
    // Form input email
    public function showEmailForm() {
        return view('auth.lupa-sandi-email');
    }

    // Kirim OTP ke email
    public function sendOtp(Request $request) {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otp = rand(100000, 999999);
        $expiredAt = Carbon::now()->addMinutes(10);

        PasswordVerification::updateOrCreate(
            ['email' => $request->email],
            ['otp' => $otp, 'expired_at' => $expiredAt]
        );

        Mail::raw("Kode OTP Anda: $otp", function($message) use ($request) {
            $message->to($request->email)
                    ->subject('Kode OTP Reset Password');
        });

        return redirect()->route('verify.otp.form')->with('email', $request->email);
    }

    // Form input OTP
    public function showOtpForm(Request $request) {
        return view('auth.lupa-sandi-otp', ['email' => session('email')]);
    }

    // Verifikasi OTP
    public function verifyOtp(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $record = PasswordVerification::where('email', $request->email)
                    ->where('otp', $request->otp)
                    ->where('expired_at', '>', Carbon::now())
                    ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'OTP tidak valid atau sudah kadaluarsa']);
        }

        return redirect()->route('reset.password.form', ['email' => $request->email]);
    }

    // Form reset password
    public function showResetForm(Request $request) {
        return view('auth.reset-password', ['email' => $request->email]);
    }

    // Reset password
    public function resetPassword(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        PasswordVerification::where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diubah');
    }
}
