<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FeatureTranslation extends Model
{
    protected $table = 'features_translation';
    protected $fillable = ['name','feature_id','locale'];

    public function feature()
    {
        return $this->belongsTo(Feature::class,'feature_id');
    }
}