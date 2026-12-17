<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KycController extends Controller
{
    // 1. KYC Form dikhana
    public function index()
    {
        $user = Auth::user();
        return view('customer.kyc', compact('user'));
    }

    // 2. KYC Form Submit karna (Images Upload)
    public function store(Request $request)
    {
        // Validation: Sirf images allow karein, max size 2MB
        $request->validate([
            'cnic_front' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'cnic_back'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();

        // Agar pehle se approved hai, toh wapas bhej dein
        if ($user->kyc_status === 'approved') {
            return back()->with('error', 'Aapki KYC pehle hi approve ho chuki hai.');
        }

        // Purani images delete karein (agar dobara upload kar raha ho)
        if ($user->cnic_front_image) {
            \Storage::delete('public/' . $user->cnic_front_image);
        }
        if ($user->cnic_back_image) {
            \Storage::delete('public/' . $user->cnic_back_image);
        }

        // Nayi images save karein
        $frontPath = $request->file('cnic_front')->store('cnic_images', 'public');
        $backPath  = $request->file('cnic_back')->store('cnic_images', 'public');

        // Database mein update karein
        $user->update([
            'cnic_front_image' => $frontPath,
            'cnic_back_image'  => $backPath,
            'kyc_status'       => 'pending', // Admin baad mein isko 'approved' karega
        ]);

        return back()->with('success', 'Aapki KYC documents submit ho gaye hain. Admin jald hi verify karega!');
    }
}