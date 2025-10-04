<?php

namespace App\Models;

use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Image;

class Mission extends Model
{
    use SoftDeletes,HasFactory;  // <<< مهم جداً
    // use Notifiable;

    protected $guarded = ['id'];

    protected $appends = [''];

    protected $casts = [
        'created_at' => 'date:Y-m-d',
        'updated_at' => 'date:Y-m-d',
        'is_publish' => 'boolean',
        'available_attachment' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new SortingScope);
    }

    // 🔗 Many-to-many relationship with skills
    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'mission_skills');
    }

    // 📎 One-to-many relationship with mission attachments
    public function attachments(): HasMany
    {
        return $this->hasMany(MissionAttachment::class);
    }
    public function field()
    {
        return $this->hasOne(Field::class, 'id', 'field_id'); // if you want to track created_at/updated_at
    }
    public function specialist()
    {
        return $this->hasOne(Specialist::class, 'id', 'specialist_id'); // if you want to track created_at/updated_at
    }
    public function payment()
    {
        return $this->hasOne(Payment_way::class, 'id', 'payment_way_id'); // if you want to track created_at/updated_at
    }
    // public function city()
    // {
    //     return $this->hasOne(City::class, 'id', 'city_id'); // if you want to track created_at/updated_at
    // }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    // public function statue(): HasMany
    // {
    //     return $this->hasMany(Status::class, 'mission_id');
    // }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function lastStatue()
    {
        return $this->hasOne(MissionStatue::class)->latestOfMany();
    }
    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    public function OfferLogs()
    {
        return $this->hasMany(OfferLogs::class);
    }


    public function rates()
    {
        return $this->hasMany(Rate::class);
    }

    public function reports()
    {
        return $this->belongsToMany(Report::class, 'mission_reports')->withTimestamps()
            ->withoutGlobalScopes()->withPivot(['created_at']);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'mission_id', 'id');
    }

    public function offerAccepted()
    {
        return $this->hasOne(Offer::class)->whereHas('status', fn($q) => $q->where('name_en', 'Accepted'));
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

  public function images()
{
    return $this->hasMany(MissionImage::class);
}


    public function municipality(){
        return $this->belongsTo(Municipality::class);
    }

         public function license()
    {
        return $this->belongsTo(License::class);
    }
            public function priority()
    {
        return $this->belongsTo(Priority::class,'priority_id');
    }
    // Neighborhood_id category_id
              public function Neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }
               public function category()
    {
        return $this->belongsTo(category::class);
    }


    public function status()
    {
        return $this->belongsTo(Status::class, 'statue_id');
    }

//     public function priority()
//     {
//         return $this->belongsTo(Status::class, 'status_id');
//     }
}




