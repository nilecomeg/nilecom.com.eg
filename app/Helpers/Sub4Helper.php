<?php

namespace App\Helpers;

use App\Sub4;
use App\Helpers\Request as RequestHelper;

class Sub4Helper{
	
	public static function addSub4($request)
	{
        $sub4 = Sub4::create(RequestHelper::mergeTransAttrs($request));
        if($sub4){
            return ['data' => $sub4];
        }       
	}

    public static function editSub4($request,$id)
	{		
		if($sub4 = Sub4::find($id)) {
            $sub4->update(RequestHelper::mergeTransAttrs($request));
            if($sub4){
                return ['data' => $sub4];
            }       
		}
	}
}