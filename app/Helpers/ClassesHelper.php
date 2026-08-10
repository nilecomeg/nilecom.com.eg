<?php

namespace App\Helpers;

use App\Classes;
use App\Children;
use App\Document;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class ClassesHelper{
	
	public static function addClasses($request)
	{
        $class = Classes::create(RequestHelper::mergeTransAttrs($request));
        if($class){
            return ['data' => $class];
        }       
	}

    public static function editClasses($request,$id)
	{		
		if($class = Classes::find($id)) {
            $class->update(RequestHelper::mergeTransAttrs($request));
            if($class){
                return ['data' => $class];
            }       
		}
	}
	
	public static function upload($request,$id)
	{
	    $class = Classes::find($id);
        $file = $request->file('file');
        $path = public_path('documents');
        if($file != null){
            $image = Uploader::upload($file,$path);
            //$class = Classes::find($request->id);
            $children = Children::where('class_id',$id)->get();
            foreach($children as $child){
                Document::create([
                    'child_id' => $child->id,
                    'type_id' => $request->type_id,
                    'file' => $image
                ]);
            }
            
        }  
        return ['data' => $class];
	}
}