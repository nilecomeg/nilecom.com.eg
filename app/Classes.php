<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classes extends Model 
{
    use SoftDeletes;
    protected $table = 'classes';
    protected $fillable = ['name','status'];
    
    public function students()
    {
        return $this->hasMany(Children::class);
    }
}
