<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BlogTranslation extends Model
{
    protected $table = 'blog_translation';
    protected $fillable = ['name','header','description','details','user_id','blog_id','locale'];

    public function blog()
    {
        return $this->belongsTo(Blog::class,'blog_id');
    }
}