<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = auth()->user()->deposits()->latest()->get();
        return view('customer.deposits.index', compact('deposits'));
    }

    public function create()
    {
        return view('customer.deposits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'required|in:bank_transfer,cash,card',
        ]);

        $user = auth()->user();
        $account = $user->primaryAccount;

        // Deposit request create karo (Pending state me)
        Deposit::create([
            'reference' => LedgerService::generateRef('DEP'),
            'user_id' => $user->id,
            'account_id' => $account->id,
            'amount' => $request->amount,
            'method' => $request->method,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.deposits.index')->with('success', 'Deposit request submitted. Admin will approve it soon.');
    }
}