<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategTranslation extends Model
{
    protected $table = 'categs_translation';
    protected $fillable = ['name','categ_id','header','description','locale'];

    public function categ()
    {
        return $this->belongsTo(Categ::class,'categ_id');
    }
}