<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TypeTranslation extends Model
{
    protected $table = 'types_translation';
    protected $fillable = ['name','type_id','locale'];

    public function type()
    {
        return $this->belongsTo(Type::class,'type_id');
    }
}