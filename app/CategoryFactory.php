<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryFactory extends Model 
{
    protected $table = 'category_factory';
    protected $fillable = ['category_id','factory_id'];
    
}
