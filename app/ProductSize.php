<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductSize extends Model 
{
    protected $table = 'product_size';
    protected $fillable = ['size_id','product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
}
