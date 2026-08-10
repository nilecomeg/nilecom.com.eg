<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sub4Translation extends Model
{
    protected $table = 'sub4_translation';
    protected $fillable = ['name','sub4_id','locale'];

    public function sub4()
    {
        return $this->belongsTo(Sub4::class,'sub4_id');
    }
}