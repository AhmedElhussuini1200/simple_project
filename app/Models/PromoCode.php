<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use SoftDeletes;
    // Notifiable;

    protected $guarded = [];
    protected $appends = ['status_text', 'status'];
    protected $dates = ['deleted_at', 'created_at', 'updated_at', 'expires_at'];

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
        'expires_at' => 'date:Y-m-d',
        'starts_promo' => 'date:Y-m-d',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new SortingScope);
    }

    // Relationships
    public function redemptions()
    {
        return $this->hasMany(PromoCodeRedemption::class);
    }

    // Scopes
    public function scopeUsedByOthers($query)
    {
        return $query->whereHas('redemptions', function ($q) {
            $q->where('user_id', auth()->id());
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->whereDate('starts_promo', '<=', now())
            ->whereDate('expires_at', '>=', now());
    }
    //not available
    public function scopeUpcoming($query)
    {
        return $query->where('is_active', true)
            ->whereDate('starts_promo', '>', now());
    }


    public function scopeExpired($query)
    {
        return $query->whereDate('expires_at', '<', now());
    }
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
    public function scopeAllStatuses($query)
    {
        return $query;
    }


    // Accessors
    // public function getStatusAttribute()
    // {
    //     if (now()->gt($this->expires_at)) {
    //         return 'expired';
    //     }

    //     if ($this->is_active) {
    //         return 'available';
    //     }

    //     return 'inactive';
    // }
public function getStatusAttribute()
{
    if (now()->gte($this->expires_at)) {
        return __('expired');
    }
    elseif ($this->is_active && now()->between($this->starts_promo, $this->expires_at)) {
        return __('available');
    }
    elseif ($this->is_active && now()->lt($this->starts_promo)) {
        return __('notAvailable');
    }

    return __('inactive');
}


    public function getStatusTextAttribute()
    {
        return match ($this->status) {
            'expired' => __('The code has expired'),
            'available' => __('The code is available'),
            'inactive' => __('The code is not available'),
            'used' => __('The code has been used'),
            'All' => __('The All codes'),

            default => __('Failure to use the code'),
        };
    }



    public function usages()
    {
        return $this->hasMany(UserTransactionPromocode::class);
    }

    public function promoCodeType()
    {
        return $this->belongsTo(PromoCodeType::class);
    }

    public function promoApplicableTo()
    {
        return $this->belongsTo(PromoApplicable::class);
    }
}
