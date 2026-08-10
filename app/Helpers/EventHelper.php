<?php

namespace App\Helpers;

use App\Event;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class EventHelper{
	
	public static function addEvent($request)
	{
        $avatar = $request->image;
        $avatar2 = $request->logo;
        $path = public_path('images/articles');
        $event = Event::create(RequestHelper::mergeTransAttrs($request));
        if($event){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                $logo = Uploader::upload($avatar2,$path);
                Event::where('id',$event->id)->update([
                    'image' => $image,
                    'logo' => $logo,
                ]);
            }
            return ['data' => $event];
        }       
    }

    public static function editEvent($request,$id)
	{		
		if($event = Event::find($id)) {
            $avatar = $request->image;
            $avatar2 = $request->logo;
            $path = public_path('images/articles');
            $event->update(RequestHelper::mergeTransAttrs($request));
            if($event){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Event::where('id',$event->id)->update([
                        'image' => $image,
                    ]);
                }
                if($avatar2 != null) {
                    $logo = Uploader::upload($avatar2,$path);
                    Event::where('id',$event->id)->update([
                        'logo' => $logo,
                    ]);
                }
                return ['data' => $event];
            }       
		}
    }
}