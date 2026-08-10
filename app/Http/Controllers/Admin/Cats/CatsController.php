<?php

namespace App\Http\Controllers\Admin\Cats;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Cat\StoreCatRequest;
use App\Http\Requests\Cat\UpdateCatRequest;
use App\Helpers\CatHelper;
use App\Cat;
use Illuminate\Http\Request;
use Auth;

class CatsController extends MainController
{
    public $model = Cat::class;

    public function insert(StoreCatRequest $request){
        $cat = CatHelper::addCat($request);
        if($cat){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateCatRequest $request){
        $id = $request->id;
        $cat = CatHelper::editCat($request,$id);
        if($cat){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $cats = Cat::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.cats.index.index', compact('cats'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin')
        return view('admin.pages.cats.add.index');
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $cat = Cat::find($id);
            if($cat)
            return view('admin.pages.cats.edit.index', compact('cat')); 
            else
            return redirect('/admin/cats');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$cat = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Cat::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}