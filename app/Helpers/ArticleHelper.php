<?php

namespace App\Helpers;

use App\Blog;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class ArticleHelper{
	
	public static function addArticle($request)
	{
        $avatar = $request->image;
        $file = $request->file;
        $path = public_path('images/articles');
        $path2 = public_path('files/articles');
        $article = Blog::create(RequestHelper::mergeTransAttrs($request));
        if($article){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                Blog::where('id',$article->id)->update([
                    'image' => $image,
                ]);
            }
            if($file != null) {
                $file2 = Uploader::upload($file,$path2);
                Blog::where('id',$article->id)->update([
                    'file' => $file2,
                ]);
            }
            return ['data' => $article];
        }       
    }

    public static function editArticle($request,$id)
	{		
		if($article = Blog::find($id)) {
            $avatar = $request->image;
            $file = $request->file;
            $path = public_path('images/articles');
            $path2 = public_path('files/articles');
            $article->update(RequestHelper::mergeTransAttrs($request));
            if($article){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Blog::where('id',$article->id)->update([
                        'image' => $image,
                    ]);
                }
                if($file != null) {
                    $file2 = Uploader::upload($file,$path2);
                    Blog::where('id',$article->id)->update([
                        'file' => $file2,
                    ]);
                }
                return ['data' => $article];
            }       
		}
    }
}