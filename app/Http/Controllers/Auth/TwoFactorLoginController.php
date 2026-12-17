<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FALaravel\Google2FA;

class TwoFactorLoginController extends Controller
{
    // 1. 2FA OTP form dikhana
    public function show2FALoginForm()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.2fa.login');
    }

    // 2. 2FA OTP verify karna aur user ko login karwana
    public function verify2FALogin(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('2fa_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find($userId);

        if (!$user || !$user->google2fa_enabled) {
            return redirect()->route('login');
        }

        $google2fa = new \PragmaRX\Google2FA\Google2FA();
$valid = $google2fa->verifyKey($user->google2fa_secret, $request->otp);

        if ($valid) {
            Auth::login($user, $request->filled('remember'));
            session()->forget('2fa_user_id');

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['otp' => 'Galat OTP. Dobara koshish karein.']);
    }
}