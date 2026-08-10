<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Slider\StoreSliderRequest;
use App\Http\Requests\Slider\UpdateSliderRequest;
use App\Helpers\SliderHelper;
use App\Slider;
use Illuminate\Http\Request;
use Auth;

class SlidersController extends MainController
{
    public $model = Slider::class;

    public function insert(StoreSliderRequest $request){
        $slider = SliderHelper::addSlider($request);
        if($slider){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateSliderRequest $request){
        $id = $request->id;
        $slider = SliderHelper::editSlider($request,$id);
        if($slider){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $sliders = Slider::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sliders.index.index', compact('sliders'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sliders.add.index');
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $slider = Slider::find($id);
            if($slider)
            return view('admin.pages.sliders.edit.index', compact('slider')); 
            else
            return redirect('/admin/sliders');
        }else
        return redirect()->back();
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$slider = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Slider::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
    
    public function publish($id){
        if ($slider = ($this->model)::find($id)) {
            $slider->status = 1;
            $slider->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($slider = ($this->model)::find($id)) {
            $slider->status = 0;
            $slider->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $sliders = Slider::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sliders.index.index', compact('sliders'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $sliders = Slider::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.sliders.index.index', compact('sliders'));
        else
        return redirect()->back();
    }
}