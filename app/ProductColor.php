<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model 
{
    protected $table = 'product_colors';
    protected $fillable = ['color_id','product_id','color'];

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function color()
    {
        return $this->belongsTo(Product::class,'color_id');
    }
    
}
