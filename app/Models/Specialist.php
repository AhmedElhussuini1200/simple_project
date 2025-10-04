<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specialist extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];
    protected $appends = ['name'];
    // protected $with = ['fields'];

    protected function casts(): array
    {
        return [
            'created_at' => 'date:Y-m-d',
            'updated_at' => 'date:Y-m-d',
            'deleted_at' => 'date:Y-m-d',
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
    // public function fields()
    // {
    //     return $this->belongsToMany(Field::class, 'field_specialists')

    // }
    public function fields()
    {
        return $this->belongsToMany(Field::class, 'field_specialists', 'specialist_id', 'field_id')->withoutGlobalScopes();
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'specialist_users', 'specialist_id', 'user_id');
    }
    public function missions()
    {
        return $this->hasMany(Mission::class, 'specialist_id');
    }
}