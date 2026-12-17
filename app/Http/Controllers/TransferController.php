<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Transfer;
use App\Services\LedgerService;
use App\Mail\TransactionMail; // 1. Email class load ki
use Illuminate\Support\Facades\Mail; // 2. Mail facade load kiya
use Illuminate\Http\Request;
use Exception;

class TransferController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $transfers = Transfer::where('sender_id', $user->id)->latest()->take(10)->get();
        return view('customer.transfers.index', compact('transfers'));
    }

    public function create()
    {
        return view('customer.transfers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_account' => 'required|string|size:14',
            'amount' => 'required|numeric|min:1',
            'purpose' => 'nullable|string|max:200',
        ]);

        $sender = auth()->user();
        $senderAccount = $sender->primaryAccount;

        // Receiver dhundho
        $receiverAccount = BankAccount::where('account_number', $request->receiver_account)
            ->where('status', 'active')
            ->first();

        if (!$receiverAccount) {
            return back()->withErrors(['receiver_account' => 'Receiver account not found or inactive.']);
        }
        if ($receiverAccount->user_id === $sender->id) {
            return back()->withErrors(['receiver_account' => 'Cannot transfer to your own account.']);
        }

        try {
            // 3. Sender se paisa kato aur transaction record wapis lo
            $senderTxn = LedgerService::debit(
                $senderAccount, 
                $request->amount, 
                'transfer_out', 
                'Transfer to ' . $request->receiver_account
            );
            
            // 4. Receiver me paisa dalo aur transaction record wapis lo
            $receiverTxn = LedgerService::credit(
                $receiverAccount, 
                $request->amount, 
                'transfer_in', 
                'Transfer from ' . $sender->full_name
            );

            // 5. Sender ko email bhejo (Debit alert)
            Mail::to($sender->email)->send(new TransactionMail($senderTxn));

            // 6. Receiver ko email bhejo (Credit alert)
            Mail::to($receiverAccount->user->email)->send(new TransactionMail($receiverTxn));

            // 7. Transfer record banao
            Transfer::create([
                'reference' => LedgerService::generateRef('TRF'),
                'sender_id' => $sender->id,
                'sender_account_id' => $senderAccount->id,
                'receiver_id' => $receiverAccount->user_id,
                'receiver_account_id' => $receiverAccount->id,
                'amount' => $request->amount,
                'purpose' => $request->purpose,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            return redirect()->route('customer.transfers.index')
                ->with('success', 'Transfer successful! Money sent & emails dispatched. 📧');
                
        } catch (Exception $e) {
            return back()->withErrors(['amount' => $e->getMessage()]);
        }
    }
}