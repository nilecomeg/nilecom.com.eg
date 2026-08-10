<?php

namespace App\Helpers;

use App\Sub3;
use App\Helpers\Request as RequestHelper;

class Sub3Helper{
	
	public static function addSub3($request)
	{
        $sub3 = Sub3::create(RequestHelper::mergeTransAttrs($request));
        if($sub3){
            return ['data' => $sub3];
        }       
	}

    public static function editSub3($request,$id)
	{		
		if($sub3 = Sub3::find($id)) {
            $sub3->update(RequestHelper::mergeTransAttrs($request));
            if($sub3){
                return ['data' => $sub3];
            }       
		}
	}
}