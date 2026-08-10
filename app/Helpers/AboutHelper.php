<?php

namespace App\Helpers;

use App\About;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class AboutHelper{

    public static function editAbout($request,$id)
	{		
        $avatar = $request->report;
        $path = public_path('images/about');
		if($about = About::find($id)) {
            $about->update(RequestHelper::mergeTransAttrs($request));
            if($about){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    About::where('id',$about->id)->update([
                        'report' => $image,
                    ]);
                }
                return ['data' => $about];
            }      
		}
	}
}