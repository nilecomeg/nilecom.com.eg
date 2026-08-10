<?php

namespace App\Helpers;

use App\Type;
use App\Helpers\Request as RequestHelper;

class TypeHelper{
	
	public static function addType($request)
	{
        $type = Type::create(RequestHelper::mergeTransAttrs($request));
        if($type){
            return ['data' => $type];
        }       
	}

    public static function editType($request,$id)
	{		
		if($type = Type::find($id)) {
            $type->update(RequestHelper::mergeTransAttrs($request));
            if($type){
                return ['data' => $type];
            }       
		}
	}
}