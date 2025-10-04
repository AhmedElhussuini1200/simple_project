<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTransactionPromocode extends Model
{
     protected $table = 'user_transaction_promocodes';
     protected $fillable = [
        'user_id',
        'promocode_id',
        'promocode_value',
        'transaction_id',
        'role',
        'status_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function promocode()
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
    
}
