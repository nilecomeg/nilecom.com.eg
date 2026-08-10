<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Feature extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'features';
    protected $fillable = ['status'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'feature_id';

    public function translations()
    {
        return $this->hasMany(FeatureTranslation::class,'feature_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    
}
