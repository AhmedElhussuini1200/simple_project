<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $appends = ['name','full_stamp_path'];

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

    /**
     * Accessor for name (locale based).
     */
    public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }

      public function getFullStampPathAttribute()
    {
        return asset(getImagePathFromDirectory($this->stamp, 'Stamps', "default.svg"));
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function admins()
    {
        return $this->hasMany(Admin::class);
    }
}
