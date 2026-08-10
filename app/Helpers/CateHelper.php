<?php

namespace App\Helpers;

use App\Cate;
use App\Helpers\Request as RequestHelper;

class CateHelper{
	
	public static function addCate($request)
	{
        $cate = Cate::create(RequestHelper::mergeTransAttrs($request));
        $file = $request->file('image');
        $path = public_path('images/cates');
        if($cate){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Cate::where('id',$cate->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $cate];
        }       
	}

    public static function editCate($request,$id)
	{		
		if($cate = Cate::find($id)) {
            $cate->update(RequestHelper::mergeTransAttrs($request));
            $file = $request->file('image');
            $path = public_path('images/cates');
            if($cate){
                if($file != null){
                    $image = Uploader::upload($file,$path);
                    Cate::where('id',$cate->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $cate];
            }       
		}
	}
}