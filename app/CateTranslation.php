<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CateTranslation extends Model
{
    protected $table = 'cates_translation';
    protected $fillable = ['name','cate_id','description','locale'];

    public function cate()
    {
        return $this->belongsTo(Cate::class,'cate_id');
    }
}