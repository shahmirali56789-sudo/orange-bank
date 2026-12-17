<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Profile page dikhana
    public function index()
    {
        return view('customer.profile.index');
    }

    // Profile update karna
    public function update(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        auth()->user()->update([
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Profile updated successfully! ✅');
    }

    // Transaction PIN set karna
    public function setPin(Request $request)
    {
        $request->validate([
            'transaction_pin' => 'required|string|size:4',
        ]);

        // PIN ko hash karke save karna (Security ke liye)
        auth()->user()->update([
            'transaction_pin' => Hash::make($request->transaction_pin),
        ]);

        return back()->with('success', 'Transaction PIN set successfully! 🔒');
    }
}