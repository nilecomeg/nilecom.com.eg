<?php

namespace App\Http\Controllers\Admin\Sizes;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Size\StoreSizeRequest;
use App\Http\Requests\Size\UpdateSizeRequest;
use App\Helpers\SizeHelper;
use App\Size;
use App\City;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class SizesController extends MainController
{
    public $model = Size::class;

    public function insert(StoreSizeRequest $request){
        $size = SizeHelper::addSize($request);
        if($size)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateSizeRequest $request){
        $id = $request->id;
        $size = SizeHelper::editSize($request,$id);
        if($size)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $sizes = Size::all();
        return view('admin.pages.sizes.index.index', compact('sizes'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        return view('admin.pages.sizes.add.index');
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $size = Size::find($id);
        if($size)
        return view('admin.pages.sizes.edit.index', compact('size'));
        else
        return redirect('/admin/sizes');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$size = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Size::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}