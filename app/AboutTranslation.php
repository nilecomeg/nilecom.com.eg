<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AboutTranslation extends Model
{
    protected $table = 'about_translation';
    protected $fillable = ['title','content','tax','shipping','about_id','locale','address','overview','objectives','structure','benefits','admission','graduation','accreditation'];

    public function about()
    {
        return $this->belongsTo(About::class,'about_id');
    }
}