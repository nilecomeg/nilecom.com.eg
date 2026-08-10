<?php

namespace App\Http\Controllers\Admin\Factories;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Factory\StoreFactoryRequest;
use App\Http\Requests\Factory\UpdateFactoryRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\FactoryHelper;
use App\Factory;
use App\Category;
use App\Country;
use App\Sub1;
use App\Sub2;
use App\Sub3;
use App\Sub4;
use Illuminate\Http\Request;
use Auth;
use Carbon;

class FactoriesController extends MainController
{
    public $model = Factory::class;

    public function insert(StoreFactoryRequest $request){
        $factory = FactoryHelper::addFactory($request);
        if($factory)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateFactoryRequest $request){
        $id = $request->id;
        $factory = FactoryHelper::editFactory($request,$id);
        if($factory)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $factories = Factory::get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.factories.index.index', compact('factories'));
        else
        return redirect()->back();
    }
    
    public function factorylist($id)
    {
        $now = Carbon::now();
        $category = Category::find($id);
        $factories = $category->factories()->get();
        return view('admin.pages.factories.index.index',compact('factories'));
    }

    public static function add(){
        $groups = Category::all();
        $countries = Country::all();
        $subs1 = Sub1::all();
        $subs2 = Sub2::all();
        $subs3 = Sub3::all();
        $subs4 = Sub4::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.factories.add.index', compact('groups','subs1','subs2','subs3','subs4','countries'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $factory = Factory::find($id);
            if($factory){
                $groups = Category::all();
                $subs1 = Sub1::all();
                $subs2 = Sub2::all();
                $subs3 = Sub3::all();
                $subs4 = Sub4::all();
                $countries = Country::all();
                return view('admin.pages.factories.edit.index', compact('factory','groups','subs1','subs2','subs3','subs4','countries'));
            }else{
                return redirect('/admin/factories');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$factory = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Factory::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($factory = ($this->model)::find($id)) {
            $factory->status = 1;
            $factory->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($factory = ($this->model)::find($id)) {
            $factory->status = 0;
            $factory->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $factories = Factory::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.factories.index.index', compact('factories'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $factories = Factory::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.factories.index.index', compact('factories'));
        else
        return redirect()->back();
    }
}