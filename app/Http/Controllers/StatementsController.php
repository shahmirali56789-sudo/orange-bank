<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class StatementsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Transaction::where('user_id', $user->id);

        // Filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('reference', 'like', "%$s%")
                  ->orWhere('description', 'like', "%$s%");
            });
        }

        $transactions = $query->latest()->get();

        // Summary (premium touch)
        $totalIn  = $transactions->whereIn('type', ['deposit', 'transfer_in', 'interest'])->sum('amount');
        $totalOut = $transactions->whereIn('type', ['withdrawal', 'transfer_out', 'bill_payment', 'fee'])->sum('amount');

        return view('customer.statements.index', compact('transactions', 'totalIn', 'totalOut'));
    }
}