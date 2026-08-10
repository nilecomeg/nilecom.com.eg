<?php

namespace App\Http\Controllers\Admin\Sub2;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Sub2\StoreSub2Request;
use App\Http\Requests\Sub2\UpdateSub2Request;
use App\Helpers\Sub2Helper;
use App\Sub1;
use App\Sub2;
use Illuminate\Http\Request;
use Auth;

class Sub2Controller extends MainController
{
    public $model = Sub2::class;

    public function insert(StoreSub2Request $request){
        $sub2 = Sub2Helper::addSub2($request);
        if($sub2){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateSub2Request $request){
        $id = $request->id;
        $sub2 = Sub2Helper::editSub2($request,$id);
        if($sub2){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $sub2 = Sub2::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sub2.index.index', compact('sub2'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin'){
            $groups = Sub1::all();
            return view('admin.pages.sub2.add.index',compact('groups'));
        }
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $sub2 = Sub2::find($id);
            $groups = Sub1::all();
            if($sub2)
            return view('admin.pages.sub2.edit.index', compact('sub2','groups')); 
            else
            return redirect('/admin/sub2');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$sub2 = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Sub2::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}