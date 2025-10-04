<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalReport extends Model
{
    protected $fillable = [
        'user_id',
        'provider_id',
        'report_id',
        'reason',
    ];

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
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }
}
