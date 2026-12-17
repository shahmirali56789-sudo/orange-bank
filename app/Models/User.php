<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

  protected $fillable = [
    'full_name',
    'customer_id',
    'email',
    'phone',
    'cnic',
    'date_of_birth',
    'address',
    'password',
    'role_id',
    'is_active',
    'status',
    'google2fa_secret', // Add this
    'google2fa_enabled', // Add this
     // Ye 3 lines add karein:
    'kyc_status',
    'cnic_front_image',
    'cnic_back_image',
];
    

    protected $hidden = [
        'password', 'remember_token', 'transaction_pin'
    ];

    protected function casts(): array
    {
        return [
            'email_verified' => 'boolean',
            'is_active' => 'boolean',
            'date_of_birth' => 'date',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'google2fa_enabled' => 'boolean'
        ];
    }
    // User ke tickets ka relationship
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    // ---------- RELATIONSHIPS ----------
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function accounts()
    {
        return $this->hasMany(BankAccount::class);
    }

    public function primaryAccount()
    {
        return $this->hasOne(BankAccount::class)->where('is_primary', true);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
        public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }
    public function cards()
    {
        return $this->hasMany(BankCard::class);
    }
    public function sentTransfers()
    {
        return $this->hasMany(Transfer::class, 'sender_id');
    }

    // ---------- HELPERS ----------

    // Customer ID generate karna (OB-XXXXXX)
    public static function generateCustomerId(): string
    {
        do {
            $id = 'OB-' . strtoupper(substr(md5(uniqid()), 0, 6));
        } while (static::where('customer_id', $id)->exists());

        return $id;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role->name ?? '', ['admin', 'super_admin']);
    }
}