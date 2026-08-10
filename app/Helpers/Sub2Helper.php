<?php

namespace App\Helpers;

use App\Sub2;
use App\Helpers\Request as RequestHelper;

class Sub2Helper{
	
	public static function addSub2($request)
	{
        $sub2 = Sub2::create(RequestHelper::mergeTransAttrs($request));
        if($sub2){
            return ['data' => $sub2];
        }       
	}

    public static function editSub2($request,$id)
	{		
		if($sub2 = Sub2::find($id)) {
            $sub2->update(RequestHelper::mergeTransAttrs($request));
            if($sub2){
                return ['data' => $sub2];
            }       
		}
	}
}