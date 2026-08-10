<?php

namespace App\Http\Controllers\Admin\Advertising;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Advertising\StoreAdvertisingRequest;
use App\Http\Requests\Advertising\UpdateAdvertisingRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\AdvertisingHelper;
use App\Advertising;
use App\Categ;
use Illuminate\Http\Request;
use Auth;

class AdvertisingController extends MainController
{
    public $model = Advertising::class;

    public function insert(StoreAdvertisingRequest $request){
        $advertising = AdvertisingHelper::addAdvertising($request);
        if($advertising)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateAdvertisingRequest $request){
        $id = $request->id;
        $advertising = AdvertisingHelper::editAdvertising($request,$id);
        if($advertising)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $advertising = Advertising::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.advertising.index.index', compact('advertising'));
        else
        return redirect()->back();
    }

    public static function add(){
        $groups = Categ::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.advertising.add.index', compact('groups'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $advertising = Advertising::find($id);
            if($advertising){
                $groups = Categ::all();
                return view('admin.pages.advertising.edit.index', compact('advertising','groups'));
            }else{
                return redirect('/admin/advertising');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$advertising = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Advertising::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($advertising = ($this->model)::find($id)) {
            $advertising->status = 1;
            $advertising->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($advertising = ($this->model)::find($id)) {
            $advertising->status = 0;
            $advertising->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $advertising = Advertising::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.advertising.index.index', compact('advertising'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $advertising = Advertising::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.advertising.index.index', compact('advertising'));
        else
        return redirect()->back();
    }
}