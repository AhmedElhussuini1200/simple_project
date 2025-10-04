<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;

class OfferReport extends Model
{
    protected $guarded = [];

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

    public function offer()
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }
    public function report()
    {
        return $this->hasOne(Report::class, 'id', 'report_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
