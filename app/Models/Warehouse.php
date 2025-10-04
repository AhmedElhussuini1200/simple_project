<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\SortingScope;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    //

    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $appends = ['name'];
    protected $table = 'warehouses';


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

    public function district()
    {
        return $this->belongsTo(District::class,'district_id');
    }

       public function city()
    {
        return $this->belongsTo(City::class,'city_id');
    }

       public function municipality()
    {
        return $this->belongsTo(Municipality::class,'municipality_id');
    }

    public function manager(){
        return $this->belongsTo(Admin::class,'manager_id');
    }


}













