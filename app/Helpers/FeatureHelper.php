<?php

namespace App\Helpers;

use App\Feature;
use App\Helpers\Request as RequestHelper;

class FeatureHelper{
	
	public static function addFeature($request)
	{
        $feature = Feature::create(RequestHelper::mergeTransAttrs($request));
        if($feature){
            return ['data' => $feature];
        }       
	}

    public static function editFeature($request,$id)
	{		
		if($feature = Feature::find($id)) {
            $feature->update(RequestHelper::mergeTransAttrs($request));
            if($feature){
                return ['data' => $feature];
            }       
		}
	}
}