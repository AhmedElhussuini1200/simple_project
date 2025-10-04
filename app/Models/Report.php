<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Report extends Model
{

    use SoftDeletes;
    protected $guarded = ['id'];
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
    public function missions()
    {
        return $this->belongsToMany(Mission::class)
            ->withTimestamps();
    }

    public function getNameAttribute()
    {
        return $this->attributes['name_' . app()->getLocale()];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function providers()
    {
        // many-to-many بين التقارير والمزوّدين عبر professional_reports
        return $this->belongsToMany(User::class, 'professional_reports', 'report_id', 'user_id')
            ->withPivot(['reason', 'created_at'])
            ->withTimestamps();
    }
}
