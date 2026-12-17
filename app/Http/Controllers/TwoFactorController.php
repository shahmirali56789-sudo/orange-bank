<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function enable2FA()
    {
        $user = Auth::user();

        if ($user->google2fa_enabled) {
            return redirect()->route('dashboard')->with('success', '2FA pehle se enabled hai.');
        }

        // Dhyan dein: yahan $this->google2fa-> use ho raha hai
        $secretKey = $this->google2fa->generateSecretKey();

        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            'Orange Bank',
            $user->email,
            $secretKey
        );

        session(['2fa_secret' => $secretKey]);

        return view('auth.2fa.enable', compact('qrCodeUrl'));
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $user = Auth::user();
        $secretKey = session('2fa_secret');

        $valid = $this->google2fa->verifyKey($secretKey, $request->otp);

        if ($valid) {
            $user->update([
                'google2fa_secret' => $secretKey,
                'google2fa_enabled' => true,
            ]);

            session()->forget('2fa_secret');

            return redirect()->route('dashboard')->with('success', '2FA kamiyabi se enable ho gaya hai!');
        }

        return back()->withErrors(['otp' => 'Galat OTP. Dobara koshish karein.']);
    }
}