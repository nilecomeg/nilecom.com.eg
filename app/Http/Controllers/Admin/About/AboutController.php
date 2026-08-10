<?php

namespace App\Http\Controllers\Admin\About;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\About\UpdateAboutRequest;
use App\About;
use App\MBA;
use Illuminate\Http\Request;
use App\Helpers\AboutHelper;
use Auth;

class AboutController extends MainController
{
    public $model = About::class;

    public function index(){
        $about = About::find(1);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.index', compact('about'));
        else
        return redirect()->back();
    }

    public function update(UpdateAboutRequest $request){
        $id = 1;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function mba(){
        $about = About::find(2);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.mba', compact('about'));
        else
        return redirect()->back();
    }

    public function mbaupdate(UpdateAboutRequest $request){
        $id = 2;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function dba(){
        $about = About::find(3);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.dba', compact('about'));
        else
        return redirect()->back();
    }

    public function dbaupdate(UpdateAboutRequest $request){
        $id = 3;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function bba(){
        $about = About::find(4);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.bba', compact('about'));
        else
        return redirect()->back();
    }

    public function bbaupdate(UpdateAboutRequest $request){
        $id = 4;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function phd(){
        $about = About::find(5);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.phd', compact('about'));
        else
        return redirect()->back();
    }

    public function phdupdate(UpdateAboutRequest $request){
        $id = 5;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function exclusivemba(){
        $about = About::find(6);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.exclusivemba', compact('about'));
        else
        return redirect()->back();
    }

    public function exclusivembaupdate(UpdateAboutRequest $request){
        $id = 6;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function exclusivedba(){
        $about = About::find(7);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.exclusivedba', compact('about'));
        else
        return redirect()->back();
    }

    public function exclusivedbaupdate(UpdateAboutRequest $request){
        $id = 7;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function marketingMaster(){
        $about = About::find(8);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.marketingMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function marketingMasterupdate(UpdateAboutRequest $request){
        $id = 8;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function educationMaster(){
        $about = About::find(9);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.educationMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function educationMasterupdate(UpdateAboutRequest $request){
        $id = 9;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function financialMaster(){
        $about = About::find(10);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.financialMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function financialMasterupdate(UpdateAboutRequest $request){
        $id = 10;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function businessMaster(){
        $about = About::find(11);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.businessMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function businessMasterupdate(UpdateAboutRequest $request){
        $id = 11;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function aiMaster(){
        $about = About::find(12);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.aiMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function aiMasterupdate(UpdateAboutRequest $request){
        $id = 12;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function hrmMaster(){
        $about = About::find(13);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.hrmMaster', compact('about'));
        else
        return redirect()->back();
    }

    public function hrmMasterupdate(UpdateAboutRequest $request){
        $id = 13;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function businessdiploma(){
        $about = About::find(14);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.businessdiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function businessdiplomaupdate(UpdateAboutRequest $request){
        $id = 14;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function hrDiploma(){
        $about = About::find(15);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.hrDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function hrDiplomaupdate(UpdateAboutRequest $request){
        $id = 15;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function marketingDiploma(){
        $about = About::find(16);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.marketingDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function marketingDiplomaupdate(UpdateAboutRequest $request){
        $id = 16;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function digitalMarketing(){
        $about = About::find(17);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.digitalMarketing', compact('about'));
        else
        return redirect()->back();
    }

    public function digitalMarketingupdate(UpdateAboutRequest $request){
        $id = 17;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function entrepreneurshipDiploma(){
        $about = About::find(18);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.entrepreneurshipDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function entrepreneurshipDiplomaupdate(UpdateAboutRequest $request){
        $id = 18;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function project(){
        $about = About::find(19);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.project', compact('about'));
        else
        return redirect()->back();
    }

    public function projectupdate(UpdateAboutRequest $request){
        $id = 19;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function financialDiploma(){
        $about = About::find(20);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.financialDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function financialDiplomaupdate(UpdateAboutRequest $request){
        $id = 20;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function supplyDiploma(){
        $about = About::find(21);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.supplyDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function supplyDiplomaupdate(UpdateAboutRequest $request){
        $id = 21;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function businessPsychologyDiploma(){
        $about = About::find(22);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.businessPsychologyDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function businessPsychologyDiplomaupdate(UpdateAboutRequest $request){
        $id = 22;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
    
    public function educationDiploma(){
        $about = About::find(23);
        if($about && Auth::user()->role == 'admin')
        return view('admin.pages.about.educationDiploma', compact('about'));
        else
        return redirect()->back();
    }

    public function educationDiplomaupdate(UpdateAboutRequest $request){
        $id = 23;
        $about = AboutHelper::editAbout($request,$id);
        if($about)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new  $this->model))
        ])));
    }
}