<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model 
{
    use SoftDeletes;
    protected $table = 'courses';
    protected $fillable = ['name','user_id','date','status'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    
}
