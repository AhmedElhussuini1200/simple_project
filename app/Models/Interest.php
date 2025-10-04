<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;

class Interest extends Model
{
    protected $guarded = [];
    protected $appends = ['name', 'is_selected'];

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
    public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }


    public function getIsSelectedAttribute(): bool
    {
        if (!auth()->check()) {
            return false;
        }
        return auth()->user()->interests?->pluck('id')->contains($this->id) ?? false;
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_interests')->withoutGlobalScopes();
    }
}
