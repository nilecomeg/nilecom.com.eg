<?php

namespace App\Http\Controllers\Admin\Cates;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Cate\StoreCateRequest;
use App\Http\Requests\Cate\UpdateCateRequest;
use App\Helpers\CateHelper;
use App\Cate;
use Illuminate\Http\Request;
use Auth;

class CatesController extends MainController
{
    public $model = Cate::class;

    public function insert(StoreCateRequest $request){
        $cate = CateHelper::addCate($request);
        if($cate){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateCateRequest $request){
        $id = $request->id;
        $cate = CateHelper::editCate($request,$id);
        if($cate){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $cates = Cate::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.cates.index.index', compact('cates'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin')
        return view('admin.pages.cates.add.index');
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $cate = Cate::find($id);
            if($cate)
            return view('admin.pages.cates.edit.index', compact('cate')); 
            else
            return redirect('/admin/cates');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$cate = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Cate::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}