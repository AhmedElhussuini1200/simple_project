<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    protected $fillable = [
        'mission_id',
        'profissionalist_id',
        'rate',
        'comment',
        'mission_owner',
    ];

    protected $casts = [
        'rate' => 'float',
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
    ];

    public function mission()
    {
        return $this->belongsTo(Mission::class, 'mission_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'profissionalist_id');
    }
    public function userOwner()
    {
        return $this->belongsTo(User::class, 'mission_owner');
    }
    public function getHumanCreatedAtAttribute()
    {
        return $this->created_at->setTimezone('Asia/Riyadh')
            ->diffForHumans();
    }
}
