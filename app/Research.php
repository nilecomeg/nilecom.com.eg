<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Research extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'researches';
    protected $fillable = ['image','file','status','top','user_id','cat_id','country','type','date'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'research_id';

    public function translations()
    {
        return $this->hasMany(ResearchTranslation::class,'research_id');
    }

    public function group()
    {
        return $this->belongsTo(Cat::class,'cat_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
