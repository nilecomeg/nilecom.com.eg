<?php

namespace App\Helpers;

use App\Advertising;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class AdvertisingHelper{
	
	public static function addAdvertising($request)
	{
        $avatar = $request->image;
        $path = public_path('images/advertising');
        $advertising = Advertising::create(RequestHelper::mergeTransAttrs($request));
        if($advertising){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                Advertising::where('id',$advertising->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $advertising];
        }       
    }

    public static function editAdvertising($request,$id)
	{		
		if($advertising = Advertising::find($id)) {
            $avatar = $request->image;
            $path = public_path('images/advertising');
            $advertising->update(RequestHelper::mergeTransAttrs($request));
            if($advertising){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Advertising::where('id',$advertising->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $advertising];
            }       
		}
    }
}