<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionHistroy extends Model
{
    protected $guarded = ['id'];
    protected $table = 'transaction_histroys';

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
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    public function userPaid()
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
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
