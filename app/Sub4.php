<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Sub4 extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'sub4';
    protected $fillable = ['status','sub3_id'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'sub4_id';

    public function translations()
    {
        return $this->hasMany(Sub4Translation::class);
    }

    public function sub3()
    {
        return $this->belongsTo(Sub3::class,'sub3_id');
    }
    
    public function factories()
    {
        return $this->hasMany(Factory::class);
    }
}
