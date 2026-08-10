<?php

namespace App\Http\Controllers\Admin\Sub3;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Sub3\StoreSub3Request;
use App\Http\Requests\Sub3\UpdateSub3Request;
use App\Helpers\Sub3Helper;
use App\Sub2;
use App\Sub3;
use Illuminate\Http\Request;
use Auth;

class Sub3Controller extends MainController
{
    public $model = Sub3::class;

    public function insert(StoreSub3Request $request){
        $sub3 = Sub3Helper::addSub3($request);
        if($sub3){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateSub3Request $request){
        $id = $request->id;
        $sub3 = Sub3Helper::editSub3($request,$id);
        if($sub3){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $sub3 = Sub3::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sub3.index.index', compact('sub3'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin'){
            $groups = Sub2::all();
            return view('admin.pages.sub3.add.index', compact('groups'));
        }
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $sub3 = Sub3::find($id);
            $groups = Sub2::all();
            if($sub3)
            return view('admin.pages.sub3.edit.index', compact('sub3','groups')); 
            else
            return redirect('/admin/sub3');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$sub3 = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Sub3::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}