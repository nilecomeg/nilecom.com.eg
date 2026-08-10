<?php

namespace App\Helpers;

use App\Service;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class ServiceHelper{
	
	public static function addService($request)
	{
        $file = $request->file('image');
        $path = public_path('images/services');
        $service = Service::create(RequestHelper::mergeTransAttrs($request));
        if($service){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Service::where('id',$service->id)->update([
                    'image' => $image,
                ]);
                return ['data' => $service];
            }
        }       
	}

    public static function editService($request,$id)
	{		
		if($service = Service::find($id)) {
            $file = $request->file('image');
            $path = public_path('images/services');
            $service->update(RequestHelper::mergeTransAttrs($request));
            if($service){
                if($request->hasFile('image')){
                    $image = Uploader::upload($file,$path);
                    Service::where('id',$service->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $service];
            }       
		}
	}
}