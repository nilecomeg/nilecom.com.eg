<?php

namespace App\Helpers;

use App\Children;
use App\User;
use App\Document;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class ChildrenHelper{
	
	public static function addChildren($request)
	{
        $file = $request->file('image');
        if($file != null){
            $path = public_path('/images/children');
            $image = Uploader::upload($file,$path);
            $user = Children::create([
                'image' => $image,
                'name' => $request['name'],
                'image' => $image,
                'email' => $request['email'],
                'phone' => $request['phone'],
                'class_id' => $request['class_id'],
                'grade' => $request['grade'],
                'parent_id' => $request['parent_id'],
            ]);
        }else{
            $user = Children::create([
                'name' => $request['name'],
                'image' => $request['image'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'class_id' => $request['class_id'],
                'grade' => $request['grade'],
                'parent_id' => $request['parent_id'],
            ]);
        }
        
        
        if($user){
            return ['data' => $user];
        }       
    }
    

    public static function editChildren($request,$id)
	{		
		if($user = Children::find($id)) {
		    $file = $request->file('image');
                $path = public_path('/images/children');
                if($file != null) {
                    $image = Uploader::upload($file,$path);
                    Children::where('id',$user->id)->update([
                        'image' => $image,
                    ]);
                }
            Children::where('id',$id)->update([
                'name' => $request['name'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'class_id' => $request['class_id'],
                'grade' => $request['grade'],
                'parent_id' => $request['parent_id'],
            ]);
            
            if($user){
                return ['data' => $user];
            }      
		}
    }
    
    public static function upload($request,$id)
	{
	    $student = User::find($id);
        $file = $request->file('file');
        $path = public_path('documents');
        if($file != null){
            $image = Uploader::upload($file,$path);
            Document::create([
                'child_id' => $id,
                'type_id' => $request->type_id,
                'file' => $image
            ]);
            
        }  
        return ['data' => $student];
	}
}