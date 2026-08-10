<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SeoTranslation extends Model
{
    protected $table = 'seo_translation';
    protected $fillable = ['title','description','seo_id','locale'];

    public function seo()
    {
        return $this->belongsTo(Seo::class,'seo_id');
    }
}