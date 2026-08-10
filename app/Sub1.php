<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Sub1 extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'sub1';
    protected $fillable = ['status','category_id'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'sub1_id';

    public function translations()
    {
        return $this->hasMany(Sub1Translation::class);
    }

    public function subs()
    {
        return $this->hasMany(Sub2::class);
    }
    
    public function factories()
    {
        return $this->hasMany(Factory::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
