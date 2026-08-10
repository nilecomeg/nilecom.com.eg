<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FactoryCategory extends Model 
{
    protected $table = 'factory_category';
    protected $fillable = ['category_id','factory_id'];
    
}
