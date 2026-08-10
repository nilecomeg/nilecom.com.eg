<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sub3Translation extends Model
{
    protected $table = 'sub3_translation';
    protected $fillable = ['name','sub3_id','locale'];

    public function sub3()
    {
        return $this->belongsTo(Sub3::class,'sub3_id');
    }
}