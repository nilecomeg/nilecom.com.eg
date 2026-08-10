<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CityTranslation extends Model
{
    protected $table = 'cities_translation';
    protected $fillable = ['name','city_id','description','locale'];

    public function cities()
    {
        return $this->belongsTo(City::class,'city_id');
    }
}