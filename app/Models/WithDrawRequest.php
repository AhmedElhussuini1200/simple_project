<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;

class WithDrawRequest extends Model
{
    protected $guarded = ['id'];
    protected function casts(): array
    {
        return [
            'created_at' => 'date:Y-m-d',
            'updated_at' => 'date:Y-m-d',
        ];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new SortingScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }
    public function status()
    {
        return $this->belongsTo(TransactionStatus::class, 'transaction_status_id');
    }

    public function statusTransaction()
    {
        return $this->belongsTo(TransactionStatus::class, 'transaction_status_id');
    }

    public function UserCollecting()
    {
        return $this->hasOne(UserCollecting::class,'with_draw_id');
    }
}
