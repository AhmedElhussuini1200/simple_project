<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Priority extends Model
{
    //
     use HasFactory, SoftDeletes;

    protected $table = 'priorities';
    protected $guarded = [];
    protected $appends = ['name'];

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

    // Example of appending the name attribute (adjust according to your data)
    public function getNameAttribute()
    {
        return app()->getLocale() == 'ar'? $this->name_ar : $this->name_en; // Assuming you have name_ar and name_en fields
    }

}
