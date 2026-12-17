<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $fillable = [
        'reference', 'sender_id', 'sender_account_id', 'receiver_id',
        'receiver_account_id', 'amount', 'purpose', 'status', 'completed_at'
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function senderAccount()
    {
        return $this->belongsTo(BankAccount::class, 'sender_account_id');
    }

    public function receiverAccount()
    {
        return $this->belongsTo(BankAccount::class, 'receiver_account_id');
    }
}