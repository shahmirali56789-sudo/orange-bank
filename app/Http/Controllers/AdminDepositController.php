<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Services\LedgerService;
use App\Mail\TransactionMail; // 1. Email class ko yahan load kiya
use Illuminate\Support\Facades\Mail; // 2. Mail facade ko load kiya
use Exception;

class AdminDepositController extends Controller
{
    public function index()
    {
        $deposits = Deposit::with(['user', 'account'])->latest()->get();
        return view('admin.deposits.index', compact('deposits'));
    }

    public function approve($id)
    {
        $deposit = Deposit::findOrFail($id);
        
        // Check karo ke already toh approve nahi ho gaya
        if ($deposit->status !== 'pending') {
            return back()->with('error', 'Already processed.');
        }

        try {
            // 3. Balance update karo aur transaction record wapis lo
            $transaction = LedgerService::credit(
                $deposit->account, 
                (float)$deposit->amount, 
                'deposit', 
                'Admin Approved Deposit: ' . $deposit->reference
            );
            
            // 4. Ab us transaction ko email me daal kar bhej do!
            Mail::to($deposit->user->email)->send(new TransactionMail($transaction));
            
            // 5. Status ko 'approved' kar do
            $deposit->update(['status' => 'approved']);
            
            return back()->with('success', 'Deposit Approved & Email Sent Successfully! 📧');
        } catch (Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $deposit = Deposit::findOrFail($id);
        $deposit->update(['status' => 'rejected']);
        return back()->with('success', 'Deposit Rejected.');
    }
}