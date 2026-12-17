<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\LedgerService;
use Illuminate\Http\Request;

class BillPaymentController extends Controller
{
    public function index()
    {
        $bills = Transaction::where('user_id', auth()->id())
            ->where('type', 'bill_payment')
            ->latest()
            ->get();
        return view('customer.bills.index', compact('bills'));
    }

    public function create()
    {
        return view('customer.bills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bill_type' => 'required|in:electricity,gas,water,internet,phone',
            'consumer_number' => 'required|string|max:50',
            'amount' => 'required|numeric|min:1',
        ]);

        $user = auth()->user();
        $account = $user->primaryAccount;
        $amount = (float) $request->amount;
        $currentBalance = (float) $account->available_balance;

        if ($currentBalance < $amount) {
            return back()->withErrors(['amount' => "Insufficient balance! You have: $$currentBalance"]);
        }

        try {
            // Balance se paisa kato
            LedgerService::debit($account, $amount, 'bill_payment', ucfirst($request->bill_type) . " Bill - " . $request->consumer_number);
            
            return redirect()->route('customer.bills.index')->with('success', 'Bill paid successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }
    }
}