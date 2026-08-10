<?php

namespace App\Helpers;

use App\Seo;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class SeoHelper{

    public static function editSeo($request,$id)
	{		
        $avatar = $request->image;
        $path = public_path('images/seo');
		if($seo = Seo::find($id)) {
            $seo->update(RequestHelper::mergeTransAttrs($request));
            if($seo){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Seo::where('id',$seo->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $seo];
            }      
		}
	}
}