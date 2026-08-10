<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;
    protected $table = 'messages';
    protected $fillable = ['subject' ,'from' ,'message','user_id','type'];
    
    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    
    public function sender()
    {
        return $this->belongsTo(User::class,'from');
    }
}
