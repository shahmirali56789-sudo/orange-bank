<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login Page dikhana
    public function showLogin()
    {
        return view('auth.login');
    }

    // Login Process karna (2FA Check ke sath)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // ==========================================
            // 2FA CHECK: Agar user ne 2FA enable kiya hua hai
            // ==========================================
            if ($user->google2fa_enabled) {
                // 1. User ID session mein save karein (taake baad mein login kara sakein)
                session(['2fa_user_id' => $user->id]);
                
                // 2. User ko temporary logout kar dein (taake wo direct dashboard na ja sake)
                Auth::logout();
                
                // 3. User ko 2FA OTP wale page par bhej dein
                return redirect()->route('2fa.login.form');
            }
            // ==========================================

            // Agar 2FA enabled nahi hai, toh normal dashboard par jayein
            return redirect()->intended('/dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Register Page dikhana
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register Process karna
    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|min:10',
            'cnic' => 'required|string|size:13',
            'date_of_birth' => 'required|date|before:today',
            'address' => 'required|string|min:10',
            'password' => 'required|min:8|confirmed',
        ]);

        // User create karna
        $user = User::create([
            'customer_id' => 'CUST-' .time(), 
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'cnic' => $data['cnic'],
            'date_of_birth' => $data['date_of_birth'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'role_id' => \App\Models\Role::where('name', 'customer')->first()->id,
            'is_active' => true,
        ]);

        // User ka primary Bank Account create karna
        BankAccount::create([
            'account_number' => BankAccount::generateAccountNumber(),
            'user_id' => $user->id,
            'account_type_id' => 1, // 1 = Savings Account
            'currency' => 'USD',
            'status' => 'pending', 
            'is_primary' => true,
        ]);

        // Auto login after register (Naye user ka 2FA abhi enabled nahi hota, isliye ye safe hai)
        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Registration successful! Welcome to Orange Bank.');
    }

    // Logout karna
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully.');
    }
}