<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Apply extends Model
{
    use SoftDeletes;
    protected $table = 'apply';
    protected $fillable = ['name' ,'email' ,'mobile' ,'company','program'];
}
