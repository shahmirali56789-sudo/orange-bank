<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankCard extends Model
{
    protected $fillable = [
        'user_id', 'account_id', 'card_number_masked', 'cardholder_name',
        'expiry_month', 'expiry_year', 'cvv_hash', 'card_type',
        'network', 'daily_limit', 'is_frozen', 'is_active'
    ];

    protected function casts(): array
    {
        return [
            'is_frozen' => 'boolean',
            'is_active' => 'boolean',
            'daily_limit' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function account()
    {
        return $this->belongsTo(BankAccount::class, 'account_id');
    }

    // 16-digit card number generate karna
    public static function generateCardNumber(): string
    {
        $prefix = '4821';
        $last4  = str_pad(random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
        $middle = str_repeat('•', 4) . ' ' . str_repeat('•', 4);
        return "$prefix $middle $last4";
    }
}