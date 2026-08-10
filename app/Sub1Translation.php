<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sub1Translation extends Model
{
    protected $table = 'sub1_translation';
    protected $fillable = ['name','sub1_id','locale'];

    public function sub1()
    {
        return $this->belongsTo(Sub1::class,'sub1_id');
    }
}