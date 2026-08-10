<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Cat extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'cats';
    protected $fillable = ['status'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'cat_id';

    public function translations()
    {
        return $this->hasMany(CatTranslation::class,'cat_id');
    }

    public function researches()
    {
        return $this->hasMany(Research::class);
    }
    
}
