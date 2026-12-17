<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'interest_rate', 'min_balance', 'is_active'];

    public function accounts()
    {
        return $this->hasMany(BankAccount::class, 'account_type_id');
    }
}