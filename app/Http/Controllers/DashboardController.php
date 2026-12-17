<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $account = $user->primaryAccount;

        // Latest 5 transactions
        $transactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Chart Data (Last 6 Months)
        $months = [];
        $income = [];
        $expense = [];

        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();
            
            $months[] = $start->format('M'); // Jan, Feb, etc.

            $income[] = (float) Transaction::where('user_id', $user->id)
                ->whereIn('type', ['deposit', 'transfer_in'])
                ->whereBetween('created_at', [$start, $end])
                ->sum('amount');

            $expense[] = (float) Transaction::where('user_id', $user->id)
                ->whereIn('type', ['withdrawal', 'transfer_out', 'bill_payment'])
                ->whereBetween('created_at', [$start, $end])
                ->sum('amount');
        }

        return view('dashboard', compact('user', 'account', 'transactions', 'months', 'income', 'expense'));
    }
}