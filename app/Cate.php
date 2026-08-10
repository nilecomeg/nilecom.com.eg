<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Cate extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'cates';
    protected $fillable = ['status'];
    
    public $translatedAttributes = ['name'];
    public $translationForeignKey = 'cate_id';

    public function translations()
    {
        return $this->hasMany(CateTranslation::class,'cate_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
    
}
