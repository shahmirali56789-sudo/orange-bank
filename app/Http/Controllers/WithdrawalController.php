<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = auth()->user()->withdrawals()->latest()->get();
        return view('customer.withdrawals.index', compact('withdrawals'));
    }

    public function create()
    {
        return view('customer.withdrawals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'required|in:bank_transfer,atm,cash',
        ]);

        $user = auth()->user();
        $account = $user->primaryAccount;

        if ((float)$account->available_balance < $request->amount) {
            return back()->withErrors(['amount' => 'Insufficient balance.']);
        }

        // Withdrawal request create karo (Pending state me)
        Withdrawal::create([
            'reference' => LedgerService::generateRef('WDR'),
            'user_id' => $user->id,
            'account_id' => $account->id,
            'amount' => $request->amount,
            'method' => $request->method,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.withdrawals.index')->with('success', 'Withdrawal request submitted. Admin will process it soon.');
    }
}