<?php

namespace App\Http\Controllers\Admin\Types;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Type\StoreTypeRequest;
use App\Http\Requests\Type\UpdateTypeRequest;
use App\Helpers\TypeHelper;
use App\Type;
use Illuminate\Http\Request;
use Auth;

class TypesController extends MainController
{
    public $model = Type::class;

    public function insert(StoreTypeRequest $request){
        $type = TypeHelper::addType($request);
        if($type)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateTypeRequest $request){
        $id = $request->id;
        $type = TypeHelper::editType($request,$id);
        if($type)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $types = Type::all();
        $locale = env('LOCALE');
        return view('admin.pages.types.index.index', compact('types'));
            
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else
        return view('admin.pages.types.add.index');
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $type = Type::find($id);
        if($type)
        return view('admin.pages.types.edit.index', compact('type'));
        else
        return redirect('/admin/types');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$type = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Type::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}