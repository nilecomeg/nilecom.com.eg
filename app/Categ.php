<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Categ extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'categs';
    protected $fillable = ['status'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'categ_id';

    public function translations()
    {
        return $this->hasMany(CategTranslation::class,'categ_id');
    }

    public function solutions()
    {
        return $this->hasMany(Solution::class);
    }
    
}
