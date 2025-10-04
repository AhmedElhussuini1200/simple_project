<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Status extends Model
{
        use HasFactory, SoftDeletes;

    protected $table = 'status';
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

    // Example of appending the name attribute (adjust according to your data)
    public function getNameAttribute()
    {
        return app()->getLocale() == 'ar'? $this->name_ar : $this->name_en; // Assuming you have name_ar and name_en fields
    }

//  public function mission()
//     {
//         return $this->hasMany(Mission::class, 'statue_id');
//     }




}
