<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;

class TaxCollecting extends Model
{
    protected $guarded = [];
    protected $appends = ['full_image_path'];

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

    public function getFullImagePathAttribute()
    {
        return asset(getImagePathFromDirectory($this->payment_image, 'Taxes', "default.svg"));
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
