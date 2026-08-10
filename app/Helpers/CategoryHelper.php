<?php

namespace App\Helpers;

use App\Category;
use App\Helpers\Request as RequestHelper;

class CategoryHelper{
	
	public static function addCategory($request)
	{
        $category = Category::create(RequestHelper::mergeTransAttrs($request));
        $file = $request->file('image');
        $path = public_path('images/categories');
        if($category){
            if($file != null){
                $image = Uploader::upload($file,$path);
                Category::where('id',$category->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $category];
        }       
	}

    public static function editCategory($request,$id)
	{		
		if($category = Category::find($id)) {
            $category->update(RequestHelper::mergeTransAttrs($request));
            $file = $request->file('image');
            $path = public_path('images/categories');
            if($category){
                if($file != null){
                    $image = Uploader::upload($file,$path);
                    Category::where('id',$category->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $category];
            }       
		}
	}
}