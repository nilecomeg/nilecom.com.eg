<?php

namespace App\Http\Controllers\Admin\Categs;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Categ\StoreCategRequest;
use App\Http\Requests\Categ\UpdateCategRequest;
use App\Helpers\CategHelper;
use App\Categ;
use Illuminate\Http\Request;
use Auth;

class CategsController extends MainController
{
    public $model = Categ::class;

    public function insert(StoreCategRequest $request){
        $categ = CategHelper::addCateg($request);
        if($categ){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateCategRequest $request){
        $id = $request->id;
        $categ = CategHelper::editCateg($request,$id);
        if($categ){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $categs = Categ::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.categs.index.index', compact('categs'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin')
        return view('admin.pages.categs.add.index');
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $categ = Categ::find($id);
            if($categ)
            return view('admin.pages.categs.edit.index', compact('categ')); 
            else
            return redirect('/admin/categs');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$categ = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Categ::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}