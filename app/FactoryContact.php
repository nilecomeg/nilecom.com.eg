<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FactoryContact extends Model
{
    use SoftDeletes;
    protected $table = 'factory_contacts';
    protected $fillable = ['factory_id' ,'type' ,'product' ,'company','name','email','phone','country','city','job_title','job_function'];
    
    public function factory()
    {
        return $this->belongsTo(Factory::class,'factory_id');
    }
}
