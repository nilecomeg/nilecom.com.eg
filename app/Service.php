<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Service extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'services';
    protected $fillable = ['image','status','home','category_id'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'service_id';

    public function translations()
    {
        return $this->hasMany(ServiceTranslation::class,'service_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
