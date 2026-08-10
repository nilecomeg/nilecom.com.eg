<?php

namespace App\Helpers;

use App\Solution;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class SolutionHelper{
	
	public static function addSolution($request)
	{
        $file = $request->file('image');
        $path = public_path('images/solutions');
        $solution = Solution::create(RequestHelper::mergeTransAttrs($request));
        if($solution){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Solution::where('id',$solution->id)->update([
                    'image' => $image,
                ]);
                return ['data' => $solution];
            }
        }       
	}

    public static function editSolution($request,$id)
	{		
		if($solution = Solution::find($id)) {
            $file = $request->file('image');
            $path = public_path('images/solutions');
            $solution->update(RequestHelper::mergeTransAttrs($request));
            if($solution){
                if($request->hasFile('image')){
                    $image = Uploader::upload($file,$path);
                    Solution::where('id',$solution->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $solution];
            }       
		}
	}
}