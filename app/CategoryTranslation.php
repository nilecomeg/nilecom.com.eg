<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryTranslation extends Model
{
    protected $table = 'categories_translation';
    protected $fillable = ['name','category_id','header','description','locale'];

    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }
}