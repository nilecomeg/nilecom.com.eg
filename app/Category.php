<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Category extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'categories';
    protected $fillable = ['status','image','type'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'category_id';

    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class,'category_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function subs()
    {
        return $this->hasMany(Sub1::class,'category_id');
    }
    
}
