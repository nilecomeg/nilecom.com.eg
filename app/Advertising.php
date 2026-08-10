<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Astrotomic\Translatable\Translatable;

class Advertising extends Model 
{
    use SoftDeletes;
    protected $table = 'advertising';
    protected $fillable = ['image','url','status','size','page','clicks','position'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
