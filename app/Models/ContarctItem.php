<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\SortingScope;


class ContarctItem extends Model
{
    //

    use HasFactory, SoftDeletes;
    protected $guarded = [];
    protected $appends = ['name'];
    protected $table = 'contract_items';

    protected function casts(): array
    {
        return [
            'created_at' => 'date:Y-m-d',
            'updated_at' => 'date:Y-m-d',
            'deleted_at' => 'date:Y-m-d',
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

    public function unit(){

        return $this->belongsTo(Unit::class,'unit_id');

    }

    public function contract(){

        return $this->belongsTo(Contract::class,'contract_id');

    }


}
