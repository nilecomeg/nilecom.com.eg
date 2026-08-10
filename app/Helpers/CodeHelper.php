<?php

namespace App\Helpers;

use App\Code;
use App\Helpers\Request as RequestHelper;

class CodeHelper{
	
	public static function addCode($request)
	{
        $code = Code::create(RequestHelper::mergeTransAttrs($request));
        if($code){
            return ['data' => $code];
        }       
	}

    public static function editCode($request,$id)
	{		
		if($code = Code::find($id)) {
            $code->update(RequestHelper::mergeTransAttrs($request));
            if($code){
                return ['data' => $code];
            }       
		}
	}
}