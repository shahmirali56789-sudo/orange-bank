<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminKycController extends Controller
{
    // 1. Pending KYC users ki list dikhana
    public function index()
    {
        // Sirf wo users lao jinki kyc_status 'pending' hai
        $users = User::where('kyc_status', 'pending')->get();
        
        return view('admin.kyc', compact('users'));
    }

    // 2. KYC Approve karna
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['kyc_status' => 'approved']);

        return back()->with('success', $user->full_name . ' ki KYC approve kar di gayi hai!');
    }

    // 3. KYC Reject karna
    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update(['kyc_status' => 'rejected']);

        return back()->with('error', $user->full_name . ' ki KYC reject kar di gayi hai.');
    }
}