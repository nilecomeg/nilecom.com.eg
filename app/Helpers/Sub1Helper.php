<?php

namespace App\Helpers;

use App\Sub1;
use App\Helpers\Request as RequestHelper;

class Sub1Helper{
	
	public static function addSub1($request)
	{
        $sub1 = Sub1::create(RequestHelper::mergeTransAttrs($request));
        if($sub1){
            return ['data' => $sub1];
        }       
	}

    public static function editSub1($request,$id)
	{		
		if($sub1 = Sub1::find($id)) {
            $sub1->update(RequestHelper::mergeTransAttrs($request));
            if($sub1){
                return ['data' => $sub1];
            }       
		}
	}
}