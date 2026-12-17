<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Exception;

class LedgerService
{
    // Unique Reference Number generate karna
    public static function generateRef($prefix): string
    {
        return $prefix . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    // Account me Paisa Jama Karna (Credit)
    public static function credit(BankAccount $account, float $amount, string $type, string $description)
    {
        return DB::transaction(function () use ($account, $amount, $type, $description) {
            // Row lock taake koi aur transaction same time pe balance change na kare
            $lockedAccount = BankAccount::where('id', $account->id)->lockForUpdate()->first();
            
            $balanceBefore = (float) $lockedAccount->available_balance;
            $balanceAfter = $balanceBefore + $amount;

            // Balance update karo
            $lockedAccount->available_balance = $balanceAfter;
            if ($type === 'deposit') {
                $lockedAccount->total_deposits = (float)$lockedAccount->total_deposits + $amount;
            }
            if ($type === 'transfer_in') {
                $lockedAccount->total_transfers = (float)$lockedAccount->total_transfers + $amount;
            }
            $lockedAccount->save();

            // Transaction record banao
            return Transaction::create([
                'reference' => self::generateRef('TXN'),
                'account_id' => $lockedAccount->id,
                'user_id' => $lockedAccount->user_id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
                'status' => 'completed',
                'processed_at' => now(),
            ]);
        });
    }

    // Account se Paisa Nikalna (Debit)
    public static function debit(BankAccount $account, float $amount, string $type, string $description)
    {
        return DB::transaction(function () use ($account, $amount, $type, $description) {
            $lockedAccount = BankAccount::where('id', $account->id)->lockForUpdate()->first();
            
            $balanceBefore = (float) $lockedAccount->available_balance;
            
            // Check karo balance kafi hai ya nahi
            if ($balanceBefore < $amount) {
                throw new Exception('Insufficient balance in your account.');
            }

            $balanceAfter = $balanceBefore - $amount;

            // Balance update karo
            $lockedAccount->available_balance = $balanceAfter;
            if ($type === 'withdrawal') {
                $lockedAccount->total_withdrawals = (float)$lockedAccount->total_withdrawals + $amount;
            }
            if ($type === 'transfer_out') {
                $lockedAccount->total_transfers = (float)$lockedAccount->total_transfers + $amount;
            }
            $lockedAccount->save();

            // Transaction record banao
            return Transaction::create([
                'reference' => self::generateRef('TXN'),
                'account_id' => $lockedAccount->id,
                'user_id' => $lockedAccount->user_id,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => $description,
                'status' => 'completed',
                'processed_at' => now(),
            ]);
        });
    }
}