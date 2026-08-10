<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Code extends Model 
{
    use SoftDeletes;
    protected $table = 'codes';
    protected $fillable = ['name','amount','percentage','usage','status'];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
