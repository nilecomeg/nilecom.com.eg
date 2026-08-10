<?php

namespace App\Http\Controllers\Admin\Services;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Helpers\ServiceHelper;
use App\Helpers\Uploader;
use App\Service;
use App\Category;
use Illuminate\Http\Request;
use Auth;

class ServicesController extends MainController
{
    public $model = Service::class;

    public function insert(StoreServiceRequest $request){
        $service = ServiceHelper::addService($request);
        if($service){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateServiceRequest $request){
        $id = $request->id;
        $service = ServiceHelper::editService($request,$id);
        if($service){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $services = Service::orderBy('created_at','desc')->get();
        return view('admin.pages.services.index.index', compact('services'));
    }

    public static function add(){
        $categories = Category::all();
        return view('admin.pages.services.add.index',compact('categories'));
    }

    public static function edit($id){
        $categories = Category::all();
        $service = Service::find($id);
        if($service)
        return view('admin.pages.services.edit.index', compact('service','categories')); 
        else
        return redirect('/admin/services');
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$service = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Service::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function activateService($id){
        $service = Service::where('id',$id)->update(['status'=>'1']);
        return redirect()->back();
    }
    
    public function deactivateService($id){
        $service = Service::where('id',$id)->update(['status'=>'0']);
        return redirect()->back();
    }
}