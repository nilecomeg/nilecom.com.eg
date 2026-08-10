<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Blog extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'blog';
    protected $fillable = ['image','status','top','user_id','type_id','country_id','highlight','source','type','hits','date','file'];
    
    public $translatedAttributes = ['name','header','description','details'];
    public $translationForeignKey = 'blog_id';

    public function translations()
    {
        return $this->hasMany(BlogTranslation::class,'blog_id');
    }

    public function category()
    {
        return $this->belongsTo(Type::class,'type_id');
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
