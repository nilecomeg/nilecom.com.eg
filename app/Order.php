<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model 
{
    use SoftDeletes;
    protected $table = 'orders';
    protected $fillable = ['code','status','total','subtotal','name','user_id','mobile','email','notes','product_id'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    
    // public function products()
    // {
    //     return $this->belongsToMany(Product::class)->withPivot('size','quantity');
    // }
}
