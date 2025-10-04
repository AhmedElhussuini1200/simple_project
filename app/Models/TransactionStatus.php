<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionStatus extends Model
{
    protected $guarded = ['id'];
    protected $fillable = ['name_ar', 'name_en'];
    protected $appends = ['name'];

    public function transactionHistories()
    {
        return $this->hasMany(TransactionHistroy::class);
    }
    public function transaction()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }
}
