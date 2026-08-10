<?php

namespace App\Helpers;

use App\Country;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class CountryHelper{
	
	public static function addCountry($request)
	{
        $file = $request->file('image');
        $path = public_path('images/cities');
        $country = Country::create(RequestHelper::mergeTransAttrs($request));
        if($country){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Country::where('id',$country->id)->update([
                    'image' => $image,
                ]);
                return ['data' => $country];
            }
        }       
	}

    public static function editCountry($request,$id)
	{		
		if($country = Country::find($id)) {
            $file = $request->file('image');
            $path = public_path('images/cities');
            $country->update(RequestHelper::mergeTransAttrs($request));
            if($country){
                if($request->hasFile('image')){
                    $image = Uploader::upload($file,$path);
                    Country::where('id',$country->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $country];
            }       
		}
	}
}