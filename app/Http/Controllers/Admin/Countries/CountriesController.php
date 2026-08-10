<?php

namespace App\Http\Controllers\Admin\Countries;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Country\StoreCountryRequest;
use App\Http\Requests\Country\UpdateCountryRequest;
use App\Helpers\CountryHelper;
use App\Country;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class CountriesController extends MainController
{
    public $model = Country::class;

    public function insert(StoreCountryRequest $request){
        $country = CountryHelper::addCountry($request);
        if($country)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateCountryRequest $request){
        $id = $request->id;
        $country = CountryHelper::editCountry($request,$id);
        if($country)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $countries = Country::all();
        $locale = env('LOCALE');
        return view('admin.pages.countries.index.index', compact('countries'));
            
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else
        return view('admin.pages.countries.add.index');
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $country = Country::find($id);
        if($country)
        return view('admin.pages.countries.edit.index', compact('country'));
        else
        return redirect('/admin/countries');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$country = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Country::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}