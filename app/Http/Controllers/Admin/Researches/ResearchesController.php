<?php

namespace App\Http\Controllers\Admin\Researches;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Research\StoreResearchRequest;
use App\Http\Requests\Research\UpdateResearchRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\ResearchHelper;
use App\Research;
use App\Cat;
use Illuminate\Http\Request;
use Auth;
use Carbon;

class ResearchesController extends MainController
{
    public $model = Research::class;

    public function insert(StoreResearchRequest $request){
        $research = ResearchHelper::addResearch($request);
        if($research)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateResearchRequest $request){
        $id = $request->id;
        $research = ResearchHelper::editResearch($request,$id);
        if($research)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $researches = Research::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.researches.index.index', compact('researches'));
        else
        return redirect()->back();
    }

    public static function add(){
        $now = Carbon::now();
        $groups = Cat::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.researches.add.index', compact('groups','now'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $research = Research::find($id);
            if($research){
                $groups = Cat::all();
                return view('admin.pages.researches.edit.index', compact('research','groups'));
            }else{
                return redirect('/admin/researches');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$research = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Research::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($research = ($this->model)::find($id)) {
            $research->status = 1;
            $research->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($research = ($this->model)::find($id)) {
            $research->status = 0;
            $research->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $researches = Research::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.researches.index.index', compact('researches'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $researches = Research::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.researches.index.index', compact('researches'));
        else
        return redirect()->back();
    }
}