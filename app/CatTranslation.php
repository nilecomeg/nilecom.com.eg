<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CatTranslation extends Model
{
    protected $table = 'cats_translation';
    protected $fillable = ['name','cat_id','description','locale'];

    public function cat()
    {
        return $this->belongsTo(Cat::class,'cat_id');
    }
}