<?php

namespace App\Helpers;

use App\Job;
use Illuminate\Support\Str;
use App\Helpers\Request as RequestHelper;
use App\Helpers\Uploader;

class JobHelper{
	
	public static function addJob($request)
	{
        $avatar = $request->image;
        $path = public_path('images/jobs');
        $job = Job::create(RequestHelper::mergeTransAttrs($request));
        if($job){
            if($avatar != null) {
                $image = Uploader::upload($avatar,$path);
                Job::where('id',$job->id)->update([
                    'image' => $image,
                ]);
            }
            return ['data' => $job];
        }       
    }

    public static function editJob($request,$id)
	{		
		if($job = Job::find($id)) {
            $avatar = $request->image;
            $path = public_path('images/jobs');
            $job->update(RequestHelper::mergeTransAttrs($request));
            if($job){
                if($avatar != null) {
                    $image = Uploader::upload($avatar,$path);
                    Job::where('id',$job->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $job];
            }       
		}
    }
}