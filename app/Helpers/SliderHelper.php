<?php

namespace App\Helpers;

use App\Slider;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class SliderHelper{
	
	public static function addSlider($request)
	{
        $avatar = $request->image;
        $path = public_path('images/sliders');
        $slider = Slider::create(RequestHelper::mergeTransAttrs($request));
        if($slider){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                Slider::where('id',$slider->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $slider];
        }  
	}

    public static function editSlider($request,$id)
	{		
		if($slider = Slider::find($id)) {
            $avatar = $request->image;
            $path = public_path('images/sliders');
            $slider->update(RequestHelper::mergeTransAttrs($request));
            if($slider){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Slider::where('id',$slider->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $slider];
            }       
		}
	}
}