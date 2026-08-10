<?php

namespace App\Http\Controllers\Admin\Sub1;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Sub1\StoreSub1Request;
use App\Http\Requests\Sub1\UpdateSub1Request;
use App\Helpers\Sub1Helper;
use App\Sub1;
use App\Category;
use Illuminate\Http\Request;
use Auth;

class Sub1Controller extends MainController
{
    public $model = Sub1::class;

    public function insert(StoreSub1Request $request){
        $sub1 = Sub1Helper::addSub1($request);
        if($sub1){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateSub1Request $request){
        $id = $request->id;
        $sub1 = Sub1Helper::editSub1($request,$id);
        if($sub1){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $sub1 = Sub1::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sub1.index.index', compact('sub1'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin'){
            $groups = Category::all();
            return view('admin.pages.sub1.add.index',compact('groups'));
        }
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $sub1 = Sub1::find($id);
            $groups = Category::all();
            if($sub1)
            return view('admin.pages.sub1.edit.index', compact('sub1','groups')); 
            else
            return redirect('/admin/sub1');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$sub1 = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Sub1::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}