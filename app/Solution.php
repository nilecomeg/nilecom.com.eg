<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Solution extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'solutions';
    protected $fillable = ['image','status','home','categ_id'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'Solution_id';

    public function translations()
    {
        return $this->hasMany(SolutionTranslation::class,'Solution_id');
    }

    public function categs()
    {
        return $this->belongsToMany(Categ::class);
    }
}
