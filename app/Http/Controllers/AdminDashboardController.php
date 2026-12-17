<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\BankAccount;

class AdminDashboardController extends Controller
{
  

    public function index()
    {
        $stats = [
            'total_users' => User::where('role_id', 1)->count(), // 1 = customer
            'total_accounts' => BankAccount::count(),
            'pending_deposits' => Deposit::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'total_balance' => BankAccount::sum('available_balance'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}