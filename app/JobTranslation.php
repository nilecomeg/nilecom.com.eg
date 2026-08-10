<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JobTranslation extends Model
{
    protected $table = 'jobs_translation';
    protected $fillable = ['name','header','description','details','requirements','user_id','job_id','locale'];

    public function job()
    {
        return $this->belongsTo(Job::class,'job_id');
    }
}