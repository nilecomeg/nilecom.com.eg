<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Sub2 extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'sub2';
    protected $fillable = ['status','sub1_id'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'sub2_id';

    public function translations()
    {
        return $this->hasMany(Sub2Translation::class);
    }

    public function subs()
    {
        return $this->hasMany(Sub3::class);
    }

    public function sub1()
    {
        return $this->belongsTo(Sub1::class,'sub1_id');
    }
    
    public function factories()
    {
        return $this->hasMany(Factory::class);
    }
}
