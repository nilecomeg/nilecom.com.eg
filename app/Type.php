<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Type extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'types';
    protected $fillable = ['status'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'type_id';

    public function translations()
    {
        return $this->hasMany(TypeTranslation::class,'type_id');
    }

    public function articles()
    {
        return $this->hasMany(Blog::class);
    }
    
}
