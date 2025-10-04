<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoApplicable extends Model
{
    //
        protected $table = 'promo_applicable_to';
        protected $guarded = [];
        protected $appends = ['name'];
    //
    public function promoCodes()
{
    return $this->belongsToMany(PromoCode::class);
}

 public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }
}
