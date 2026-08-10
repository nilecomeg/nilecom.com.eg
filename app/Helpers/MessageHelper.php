<?php

namespace App\Helpers;

use App\Message;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class MessageHelper{
	
	public static function addMessage($request)
	{
        $parents = $request->parents;
        if($parents != null) {
            foreach($parents as $parent){
                Message::create([
                    'subject' => $request->subject ,
                    'about' => $request->about ,
                    'from' => $request->from ,
                    'message' => $request->message ,
                    'parent_id' => $parent ,
                    'type' => $request->type
                ]);
            }
        }
        return ['data' => $parents];     
	}
	
	public static function sendMessage($request,$id)
	{
        $message = Message::create([
            'subject' => $request->subject ,
            'about' => $request->about ,
            'from' => $request->from ,
            'message' => $request->message ,
            'parent_id' => $id ,
            'type' => $request->type
        ]);
        return ['data' => $message];
	}
}