<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Sub3 extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'sub3';
    protected $fillable = ['status','sub2_id'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'sub3_id';

    public function translations()
    {
        return $this->hasMany(Sub3Translation::class);
    }

    public function subs()
    {
        return $this->hasMany(Sub4::class);
    }

    public function sub2()
    {
        return $this->belongsTo(Sub2::class,'sub2_id');
    }
    
    public function factories()
    {
        return $this->hasMany(Factory::class);
    }
}
