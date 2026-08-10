<?php

namespace App\Http\Controllers\Admin\Seo;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Seo\UpdateSeoRequest;
use App\Seo;
use Illuminate\Http\Request;
use App\Helpers\SeoHelper;
use Auth;

class SeoController extends MainController
{
    public $model = Seo::class;

    public function index(){
        $seo = Seo::find(1);
        if($seo && Auth::user()->role == 'admin')
        return view('admin.pages.seo.index', compact('seo'));
        else
        return redirect()->back();
    }

    public function update(UpdateSeoRequest $request){
        $id = 1;
        $seo = SeoHelper::editSeo($request,$id);
        if($seo)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }
}