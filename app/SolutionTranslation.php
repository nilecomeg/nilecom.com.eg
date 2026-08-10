<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SolutionTranslation extends Model
{
    protected $table = 'solutions_translation';
    protected $fillable = ['name','header','description','solution_id','locale'];

    public function solution()
    {
        return $this->belongsTo(Solution::class,'solution_id');
    }
}