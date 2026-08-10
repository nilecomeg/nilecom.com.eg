<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sub2Translation extends Model
{
    protected $table = 'sub2_translation';
    protected $fillable = ['name','sub2_id','locale'];

    public function sub2()
    {
        return $this->belongsTo(Sub2::class,'sub2_id');
    }
}