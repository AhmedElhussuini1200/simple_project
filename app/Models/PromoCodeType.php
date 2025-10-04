<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class PromoCodeType extends Model
{
    //
        protected $guarded = [];
        protected $appends = ['name'];

    public function promoCodes()
{
    return $this->belongsToMany(PromoCode::class, 'promo_applicable_to');
}

 public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }
}
