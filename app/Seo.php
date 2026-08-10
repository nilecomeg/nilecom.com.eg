<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Astrotomic\Translatable\Translatable;

class Seo extends Model 
{
    use Translatable;
    protected $table = 'seo';
    protected $fillable = ['image'];
    
    public $translatedAttributes = ['title','description'];
    public $translationForeignKey = 'seo_id';

    public function translations()
    {
        return $this->hasMany(SeoTranslation::class,'seo_id');
    }
    
}
