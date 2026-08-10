<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model 
{
    protected $table = 'product_review';
    protected $fillable = ['review','name','email','phone','product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
}
