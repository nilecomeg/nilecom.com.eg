<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductTranslation extends Model
{
    protected $table = 'products_translation';
    protected $fillable = ['name','header','description','product_id','locale'];

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}