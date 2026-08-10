<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Job extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'jobs';
    protected $fillable = ['image','status','top','user_id','cate_id','city_id'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'job_id';

    public function translations()
    {
        return $this->hasMany(JobTranslation::class,'job_id');
    }

    public function group()
    {
        return $this->belongsTo(Cate::class,'cate_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    
}
