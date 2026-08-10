<?php

namespace App\Http\Controllers\Admin\Sub4;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Sub4\StoreSub4Request;
use App\Http\Requests\Sub4\UpdateSub4Request;
use App\Helpers\Sub4Helper;
use App\Sub3;
use App\Sub4;
use Illuminate\Http\Request;
use Auth;

class Sub4Controller extends MainController
{
    public $model = Sub4::class;

    public function insert(StoreSub4Request $request){
        $sub4 = Sub4Helper::addSub4($request);
        if($sub4){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateSub4Request $request){
        $id = $request->id;
        $sub4 = Sub4Helper::editSub4($request,$id);
        if($sub4){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $sub4 = Sub4::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sub4.index.index', compact('sub4'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin'){
            $groups = Sub3::all();
            return view('admin.pages.sub4.add.index', compact('groups'));
        }
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $sub4 = Sub4::find($id);
            $groups = Sub3::all();
            if($sub4)
            return view('admin.pages.sub4.edit.index', compact('sub4','groups')); 
            else
            return redirect('/admin/sub4');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$sub4 = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Sub4::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}