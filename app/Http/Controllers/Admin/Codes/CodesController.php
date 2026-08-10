<?php

namespace App\Http\Controllers\Admin\Codes;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Code\StoreCodeRequest;
use App\Http\Requests\Code\UpdateCodeRequest;
use App\Helpers\CodeHelper;
use App\Code;
use App\City;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class CodesController extends MainController
{
    public $model = Code::class;

    public function insert(StoreCodeRequest $request){
        $code = CodeHelper::addCode($request);
        if($code)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateCodeRequest $request){
        $id = $request->id;
        $code = CodeHelper::editCode($request,$id);
        if($code)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }elseif(Auth::user()->role == "admin"){
        $codes = Code::all();
        return view('admin.pages.codes.index.index', compact('codes'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }elseif(Auth::user()->role == "admin"){
        return view('admin.pages.codes.add.index');
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }elseif(Auth::user()->role == "admin"){
        $code = Code::find($id);
        if($code)
        return view('admin.pages.codes.edit.index', compact('code'));
        else
        return redirect('/admin/codes');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$code = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Code::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}