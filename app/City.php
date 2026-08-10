<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class City extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'cities';
    protected $fillable = ['status','image'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'city_id';

    public function translations()
    {
        return $this->hasMany(CityTranslation::class,'city_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
    
}
