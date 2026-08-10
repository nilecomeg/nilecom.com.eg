<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Event extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'events';
    protected $fillable = ['image','status','top','user_id','categ_id','type','date','to','country_id','city','contact','website','email','location','logo','venu','mobile','fax'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'event_id';

    public function translations()
    {
        return $this->hasMany(EventTranslation::class,'event_id');
    }
    
    public function contacts()
    {
        return $this->hasMany(EventContact::class);
    }

    public function group()
    {
        return $this->belongsTo(Categ::class,'categ_id');
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class,'country_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
