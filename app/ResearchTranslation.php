<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResearchTranslation extends Model
{
    protected $table = 'researches_translation';
    protected $fillable = ['name','header','description','user_id','research_id','locale'];

    public function research()
    {
        return $this->belongsTo(Research::class,'research_id');
    }
}