<?php

namespace App\Helpers;

use App\Research;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class ResearchHelper{
	
	public static function addResearch($request)
	{
        $avatar = $request->image;
        $file = $request->file;
        $path = public_path('images/articles');
        $path2 = public_path('files/articles');
        $research = Research::create(RequestHelper::mergeTransAttrs($request));
        if($research){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                Research::where('id',$research->id)->update([
                    'image' => $image,
                ]);
            }
            if($file != null) {
                $file2 = Uploader::upload($file,$path2);
                Research::where('id',$research->id)->update([
                    'file' => $file2,
                ]);
            }
            return ['data' => $research];
        }       
    }

    public static function editResearch($request,$id)
	{		
		if($research = Research::find($id)) {
            $avatar = $request->image;
            $file = $request->file;
            $path = public_path('images/articles');
            $path2 = public_path('files/articles');
            $research->update(RequestHelper::mergeTransAttrs($request));
            if($research){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Research::where('id',$research->id)->update([
                        'image' => $image,
                    ]);
                }
                if($file != null) {
                    $file2 = Uploader::upload($file,$path2);
                    Research::where('id',$research->id)->update([
                        'file' => $file2,
                    ]);
                }
                return ['data' => $research];
            }       
		}
    }
}