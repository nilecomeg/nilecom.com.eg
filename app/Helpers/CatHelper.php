<?php

namespace App\Helpers;

use App\Cat;
use App\Helpers\Request as RequestHelper;

class CatHelper{
	
	public static function addCat($request)
	{
        $cat = Cat::create(RequestHelper::mergeTransAttrs($request));
        if($cat){
            return ['data' => $cat];
        }       
	}

    public static function editCat($request,$id)
	{		
		if($cat = Cat::find($id)) {
            $cat->update(RequestHelper::mergeTransAttrs($request));
            if($cat){
                return ['data' => $cat];
            }       
		}
	}
}