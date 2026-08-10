<?php

namespace App\Helpers;

use App\Size;
use App\Helpers\Request as RequestHelper;

class SizeHelper{
	
	public static function addSize($request)
	{
        $size = Size::create(RequestHelper::mergeTransAttrs($request));
        if($size){
            return ['data' => $size];
        }       
	}

    public static function editSize($request,$id)
	{		
		if($size = Size::find($id)) {
            $size->update(RequestHelper::mergeTransAttrs($request));
            if($size){
                return ['data' => $size];
            }       
		}
	}
}