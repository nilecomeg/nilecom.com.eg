<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Factory extends Model 
{
    use SoftDeletes;
    protected $table = 'factories';
    protected $fillable = ['id','image','logo','status','top','user_id','category_id','name','activities','contact','year','address','country_id','city','phone','fax','website'
                            ,'employees','rating','url','sub1_id','sub2_id','sub3_id','sub4_id','imports','exports','purchase','sales','capital','production','email','products','postal'];

    public function group()
    {
        return $this->belongsTo(Category::class,'category_id');
    }
    
    public function contacts()
    {
        return $this->hasMany(FactoryContact::class);
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
    
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
    
    public function sub1()
    {
        return $this->belongsTo(Sub1::class,'sub1_id');
    }
    
    public function sub2()
    {
        return $this->belongsTo(Sub2::class,'sub2_id');
    }
    
    public function sub3()
    {
        return $this->belongsTo(Sub3::class,'sub3_id');
    }
    
    public function sub4()
    {
        return $this->belongsTo(Sub4::class,'sub4_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
