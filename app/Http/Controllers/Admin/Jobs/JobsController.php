<?php

namespace App\Http\Controllers\Admin\Jobs;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Job\StoreJobRequest;
use App\Http\Requests\Job\UpdateJobRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\JobHelper;
use App\Job;
use App\Cate;
use App\City;
use Illuminate\Http\Request;
use Auth;

class JobsController extends MainController
{
    public $model = Job::class;

    public function insert(StoreJobRequest $request){
        $job = JobHelper::addJob($request);
        if($job)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateJobRequest $request){
        $id = $request->id;
        $job = JobHelper::editJob($request,$id);
        if($job)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $jobs = Job::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.jobs.index.index', compact('jobs'));
        else
        return redirect()->back();
    }

    public static function add(){
        $groups = Cate::all();
        $cities = City::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.jobs.add.index', compact('groups','cities'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $job = Job::find($id);
            if($job){
                $groups = Cate::all();
                $cities = City::all();
                return view('admin.pages.jobs.edit.index', compact('job','groups','cities'));
            }else{
                return redirect('/admin/jobs');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$job = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Job::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($job = ($this->model)::find($id)) {
            $job->status = 1;
            $job->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($job = ($this->model)::find($id)) {
            $job->status = 0;
            $job->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $jobs = Job::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.jobs.index.index', compact('jobs'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $jobs = Job::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.jobs.index.index', compact('jobs'));
        else
        return redirect()->back();
    }
}