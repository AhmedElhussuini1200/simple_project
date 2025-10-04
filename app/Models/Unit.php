<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\SortingScope;
use App\Models\ContarctItem;

class Unit extends Model
{
    //

    use HasFactory, SoftDeletes;
    protected $guarded = [];
    protected $appends = ['name'];
    protected $table = 'unites';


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
    public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }

    public function contractItems(){

        return $this->hasMany(ContarctItem::class,'contractItem_id');

    }


}
