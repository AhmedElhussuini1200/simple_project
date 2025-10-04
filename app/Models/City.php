<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];
    protected $appends = ['name'];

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
    public function missions()
    {
        return $this->hasMany(Mission::class, 'city_id', 'id');
    }
     public function municipalities()
    {
        return $this->hasMany(Municipality::class,'city_id');
    }

    public function admins()
{
    return $this->hasMany(Admin::class, 'city_id');
}
public function municipality()
{
    return $this->belongsTo(Municipality::class, 'municipality_id');
}
public function sectors()
{
    return $this->hasMany(Sector::class);
}
public function warehoueses()
{
    return $this->hasMany(Warehouse::class, 'city_id');

}

}
