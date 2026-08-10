<?php

namespace App\Http\Controllers\Admin\Classes;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Classes\StoreClassesRequest;
use App\Http\Requests\Classes\UpdateClassesRequest;
use App\Helpers\ClassesHelper;
use App\Classes;
use App\DocumentType;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class ClassesController extends MainController
{
    public $model = Classes::class;

    public function insert(StoreClassesRequest $request){
        $class = ClassesHelper::addClasses($request);
        if($class)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateClassesRequest $request){
        $id = $request->id;
        $class = ClassesHelper::editClasses($request,$id);
        if($class)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $classes = Classes::all();
        return view('admin.pages.classes.index.index', compact('classes'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        return view('admin.pages.classes.add.index');
        }
    }
    
    public static function uploadDocs($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $documents = DocumentType::all();
            $class = Classes::find($id);
            return view('admin.pages.classes.upload.index', compact('documents','class'));
        }
    }
    
    public function upload(Request $request){
        $id = $request->id;
        $class = ClassesHelper::upload($request,$id);
        if($class)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $class = Classes::find($id);
        if($class)
        return view('admin.pages.classes.edit.index', compact('class'));
        else
        return redirect('/admin/classes');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$class = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Classes::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}