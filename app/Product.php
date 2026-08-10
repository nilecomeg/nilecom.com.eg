<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Product extends Model 
{
    use Translatable,SoftDeletes;
    protected $table = 'products';
    protected $fillable = ['image','price','discount','stock','status','home','category_id'];
    
    public $translatedAttributes = ['name','header','description'];
    public $translationForeignKey = 'product_id';

    public function translations()
    {
        return $this->hasMany(ProductTranslation::class,'product_id');
    }

    public function gallery()
    {
        return $this->hasMany(ProductGallery::class,'product_id');
    }

    public function colors()
    {
        return $this->hasMany(ProductColor::class,'color_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class);
    }

    public function reviews()
    {
        return $this->HasMany(ProductReview::class,'product_id');
    }
    
    public function order()
    {
        return $this->belongsToMany(Order::class);
    }
}
