<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EventTranslation extends Model
{
    protected $table = 'events_translation';
    protected $fillable = ['name','header','description','user_id','event_id','locale'];

    public function event()
    {
        return $this->belongsTo(Event::class,'event_id');
    }
}