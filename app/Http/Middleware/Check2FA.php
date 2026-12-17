<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Check2FA
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Agar user login hai, aur usne 2FA enable kiya hua hai
        if ($user && $user->google2fa_enabled) {
            // Check karein ke is session mein 2FA already verify toh nahi ho gaya
            if (!session('2fa_verified')) {
                // User ko logout kar dein ya 2FA verify page par bhej dein
                // Behtar hai ke hum session mein user ID save karein, logout karein, aur 2FA login page par bhej dein
                
                // Simple approach: Ek specific route par redirect karein jahan wo OTP dale
                // Lekin usse pehle humein ye ensure karna hoga ke password sahi tha.
                // Isliye, hum session mein flag set karenge ke "password sahi hai, ab 2FA chahiye"
                
                // Filhal ke liye, hum ek temporary route use karenge:
                return redirect()->route('2fa.login.form');
            }
        }

            return $next($request);
    }
}