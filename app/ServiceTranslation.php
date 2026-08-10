<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ServiceTranslation extends Model
{
    protected $table = 'services_translation';
    protected $fillable = ['name','header','description','service_id','locale'];

    public function service()
    {
        return $this->belongsTo(Service::class,'service_id');
    }
}