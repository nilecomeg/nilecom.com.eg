<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model 
{
    use SoftDeletes;
    protected $table = 'countries';
    protected $fillable = ['name','code','image'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function factories()
    {
        return $this->hasMany(Factory::class);
    }
    
    public function events()
    {
        return $this->hasMany(Event::class);
    }
    
}
