<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_number', 'iban', 'user_id', 'account_type_id', 'currency',
        'available_balance', 'savings_balance', 'total_deposits', 
        'total_withdrawals', 'total_transfers', 'status', 'is_primary', 'opened_at'
    ];

    protected function casts(): array
    {
        return [
            'available_balance' => 'decimal:2',
            'savings_balance' => 'decimal:2',
            'is_primary' => 'boolean',
            'opened_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function type()
    {
        return $this->belongsTo(AccountType::class, 'account_type_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'account_id');
    }

    // Helper: 14-digit unique account number generate karna
    public static function generateAccountNumber(): string
    {
        do {
            $num = '1000' . str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (static::where('account_number', $num)->exists());
        
        return $num;
    }
}