<?php

namespace App\Http\Controllers;
use App\Mail\TransactionMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Withdrawal;
use App\Services\LedgerService;
use Exception;

class AdminWithdrawalController extends Controller
{
   

    public function index()
    {
        $withdrawals = Withdrawal::with(['user', 'account'])->latest()->get();
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function approve($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        
        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Already processed.');
        }

        try {
            // Balance se paisa kato
            LedgerService::debit($withdrawal->account, (float)$withdrawal->amount, 'withdrawal', 'Admin Approved Withdrawal: ' . $withdrawal->reference);
            
            $withdrawal->update(['status' => 'approved']);
            
            return back()->with('success', 'Withdrawal Approved & Balance Deducted!');
        } catch (Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function reject($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->update(['status' => 'rejected']);
        return back()->with('success', 'Withdrawal Rejected.');
    }
}