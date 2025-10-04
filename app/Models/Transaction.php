<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Transaction extends Model
{
    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'date:Y-m-d',
            'updated_at' => 'date:Y-m-d',
        ];
    }
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new SortingScope);
    }
    public function transactionHistories()
    {
        return $this->hasMany(TransactionHistroy::class);
    }

    public function userpaid()
    {
        return $this->belongsTo(User::class, 'user_id_paid');
    }
    public function userDelivered()
    {
        return $this->belongsTo(User::class, 'user_id_delivered');
    }

    public function transactionStatus()
    {
        return $this->belongsTo(TransactionStatus::class);
    }

    public function lastTransactionHistory()
    {
        return $this->hasOne(TransactionHistroy::class)->latest()->with('transactionStatus');
    }
    public function promocodeUsage()
    {
        return $this->hasMany(UserTransactionPromocode::class);
    }

    public function mission()
{
    return $this->belongsTo(Mission::class);
}

    public function payment()
    {
        return $this->hasOne(Payment_way::class, 'id', 'payment_way_id'); // if you want to track created_at/updated_at
    }

    // Transaction.php
    public function ownerPromocodeUsage()
    {
        return $this->hasOne(UserTransactionPromocode::class, 'transaction_id')
            ->where('role', 1)
            ->with('promocode.promoCodeType');
    }

    public function providerPromocodeUsage()
    {
        return $this->hasOne(UserTransactionPromocode::class, 'transaction_id')
            ->where('role', 2)
            ->with('promocode.promoCodeType');
    }

    public function calculator()
    {
        return $this->hasOne(Calculator::class, 'transaction_id');
    }
}
