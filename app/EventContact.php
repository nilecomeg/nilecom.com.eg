<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventContact extends Model
{
    use SoftDeletes;
    protected $table = 'event_contacts';
    protected $fillable = ['name' ,'venue' ,'date_from','date_to','contact_name','phone','email','url'];
    
    public function event()
    {
        return $this->belongsTo(Event::class,'event_id');
    }
}
