namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Login form dikhana
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Login process
    public function login(Request $request)
    {
        // 1. Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Credentials check karein
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials, $request->filled('remember'))) {
            throw ValidationException::withMessages([
                'email' => ['Ye credentials hamare records se match nahi kar rahe.'],
            ]);
        }

        $user = Auth::user();
        $request->session()->regenerate();

        // 3. Agar 2FA enabled hai, toh 2FA step par bhejein
        if ($user->google2fa_enabled) {
            // Session mein user ID save karein
            session(['2fa_user_id' => $user->id]);
            
            // User ko logout kar dein (temporary)
            Auth::logout();
            
            // 2FA login page par redirect karein
            return redirect()->route('2fa.login.form');
        }

        // 4. Agar 2FA nahi hai, toh seedha dashboard par
        return redirect()->intended(route('dashboard'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}