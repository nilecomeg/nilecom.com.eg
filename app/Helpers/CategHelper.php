<?php

namespace App\Helpers;

use App\Categ;
use App\Helpers\Request as RequestHelper;

class CategHelper{
	
	public static function addCateg($request)
	{
        $categ = Categ::create(RequestHelper::mergeTransAttrs($request));
        $file = $request->file('image');
        $path = public_path('images/categs');
        if($categ){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Categ::where('id',$categ->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $categ];
        }       
	}

    public static function editCateg($request,$id)
	{		
		if($categ = Categ::find($id)) {
            $categ->update(RequestHelper::mergeTransAttrs($request));
            $file = $request->file('image');
            $path = public_path('images/categs');
            if($categ){
                if($file != null){
                    $image = Uploader::upload($file,$path);
                    Categ::where('id',$categ->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $categ];
            }       
		}
	}
}